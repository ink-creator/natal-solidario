<?php

namespace App\Http\Controllers;

use App\Models\Goal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GoalController extends Controller
{
    public function index(): View
    {
        $goals = Goal::with('children')->whereNull('parent_id')->orderBy('name')->get();

        return view('admin.goals', compact('goals'));
    }

    public function create(Request $request): View
    {
        $goal = new Goal;
        $hasChildren = false;
        $selectedParent = null;

        $parentId = $request->query('parent_id');
        if (is_numeric($parentId)) {
            $selectedParent = Goal::whereNull('parent_id')->find($parentId);
            $goal->parent_id = $selectedParent?->id;
        }

        return view('admin.goal-form', compact('goal', 'hasChildren', 'selectedParent'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->removeEmptySubtopics($request);
        $validated = $this->validatedGoal($request, withSubtopics: true);
        $subtopics = $validated['subtopics'] ?? [];
        unset($validated['subtopics']);

        DB::transaction(function () use ($validated, $subtopics): void {
            $goal = Goal::create($validated);

            foreach ($subtopics as $subtopic) {
                $goal->children()->create($subtopic);
            }
        });

        return redirect()->route('admin.goals.index')->with(
            'success',
            $subtopics === [] ? 'Meta adicionada.' : 'Tópico e subtópicos adicionados.'
        );
    }

    public function edit(Goal $goal): View
    {
        $hasChildren = $goal->children()->exists();
        $selectedParent = $goal->parent;

        return view('admin.goal-form', compact('goal', 'hasChildren', 'selectedParent'));
    }

    public function update(Request $request, Goal $goal): RedirectResponse
    {
        $goal->update($this->validatedGoal($request, $goal));

        return redirect()->route('admin.goals.index')->with('success', 'Meta atualizada.');
    }

    public function destroy(Goal $goal): RedirectResponse
    {
        DB::transaction(fn () => $goal->delete());

        return redirect()->route('admin.goals.index')
            ->with('success', 'Meta excluída junto com as quantidades informadas pelas turmas.');
    }

    private function validatedGoal(Request $request, ?Goal $goal = null, bool $withSubtopics = false): array
    {
        $rules = [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('goals', 'name')->ignore($goal?->id),
            ],
            'parent_id' => ['nullable', 'integer', Rule::exists('goals', 'id')->whereNull('parent_id')],
            'unit' => ['required', 'string', 'max:50'],
            'target_quantity' => ['required', 'numeric', 'gt:0', 'max:999999999.999', 'decimal:0,3'],
            'minimum_quantity' => ['nullable', 'numeric', 'min:0', 'max:999999999.999', 'decimal:0,3'],
            'maximum_quantity' => ['nullable', 'numeric', 'min:0', 'max:999999999.999', 'decimal:0,3'],
        ];

        if ($withSubtopics) {
            $rules = array_merge($rules, [
                'subtopics' => ['sometimes', 'array'],
                'subtopics.*' => ['array:name,unit,target_quantity,minimum_quantity,maximum_quantity'],
                'subtopics.*.name' => ['required', 'string', 'max:255', Rule::unique('goals', 'name')],
                'subtopics.*.unit' => ['required', 'string', 'max:50'],
                'subtopics.*.target_quantity' => ['required', 'numeric', 'gt:0', 'max:999999999.999', 'decimal:0,3'],
                'subtopics.*.minimum_quantity' => ['nullable', 'numeric', 'min:0', 'max:999999999.999', 'decimal:0,3'],
                'subtopics.*.maximum_quantity' => ['nullable', 'numeric', 'min:0', 'max:999999999.999', 'decimal:0,3'],
            ]);
        }

        $validator = Validator::make($request->all(), $rules);

        $validator->after(function ($validator) use ($request, $goal, $withSubtopics): void {
            $this->validateRange(
                $validator,
                $request->input('minimum_quantity'),
                $request->input('maximum_quantity'),
                'maximum_quantity',
            );

            $parentId = $request->input('parent_id');

            if ($goal !== null && $parentId !== null && (string) $parentId === (string) $goal->id) {
                $validator->errors()->add('parent_id', 'Uma meta não pode ser subtópico de si mesma.');
            }

            if ($goal !== null && $goal->children()->exists() && $parentId !== null && $parentId !== '') {
                $validator->errors()->add('parent_id', 'Uma meta que já possui subtópicos não pode ser movida para outra meta.');
            }

            $subtopics = $request->input('subtopics', []);

            if (! $withSubtopics || ! is_array($subtopics)) {
                return;
            }

            if ($parentId !== null && $subtopics !== []) {
                $validator->errors()->add('subtopics', 'Subtópicos só podem ser criados junto com um tópico principal.');
            }

            $seen = [];
            $topicName = mb_strtolower(trim((string) $request->input('name', '')));
            if ($topicName !== '') {
                $seen[$topicName] = true;
            }

            foreach ($subtopics as $index => $subtopic) {
                if (! is_array($subtopic)) {
                    continue;
                }

                $name = trim((string) ($subtopic['name'] ?? ''));
                $key = mb_strtolower($name);

                if ($key !== '' && isset($seen[$key])) {
                    $validator->errors()->add("subtopics.{$index}.name", 'O nome já foi usado neste tópico.');
                }

                if ($key !== '') {
                    $seen[$key] = true;
                }

                $this->validateRange(
                    $validator,
                    $subtopic['minimum_quantity'] ?? null,
                    $subtopic['maximum_quantity'] ?? null,
                    "subtopics.{$index}.maximum_quantity",
                );
            }
        });

        return $validator->validate();
    }

    private function removeEmptySubtopics(Request $request): void
    {
        $subtopics = $request->input('subtopics');

        if (! is_array($subtopics)) {
            return;
        }

        $subtopics = array_filter($subtopics, function ($subtopic): bool {
            if (! is_array($subtopic)) {
                return true;
            }

            foreach ($subtopic as $value) {
                if ($value !== null && (! is_string($value) || trim($value) !== '')) {
                    return true;
                }
            }

            return false;
        });

        $request->merge(['subtopics' => array_values($subtopics)]);
    }

    private function validateRange($validator, mixed $minimum, mixed $maximum, string $errorKey): void
    {
        if (is_numeric($minimum) && is_numeric($maximum) && (float) $maximum < (float) $minimum) {
            $validator->errors()->add($errorKey, 'O máximo deve ser igual ou maior que o mínimo.');
        }
    }
}
