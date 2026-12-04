<?php

namespace App\Http\Controllers;

use App\Models\ClassAccess;
use App\Models\ClassGoalContribution;
use App\Models\ClassOption;
use App\Models\Goal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ClassAccessController extends Controller
{
    public function create(): View
    {
        $classes = ClassOption::orderBy('name')->get();

        return view('classes.register', compact('classes'));
    }

    public function store(Request $request): RedirectResponse
    {
        if (is_string($request->input('class_name'))) {
            $request->merge(['class_name' => trim($request->input('class_name'))]);
        }

        if (is_string($request->input('institutional_email'))) {
            $request->merge(['institutional_email' => mb_strtolower(trim($request->input('institutional_email')))]);
        }

        $validated = $request->validate([
            'class_name' => [
                'required',
                'string',
                'max:255',
                Rule::exists('class_options', 'name'),
                Rule::unique('class_accesses', 'class_name'),
            ],
            'institutional_email' => ['required', 'string', 'email', 'max:255', Rule::unique('class_accesses', 'institutional_email')],
            'password' => ['required', 'string', 'min:8'],
        ]);

        ClassAccess::create([
            'class_name' => $validated['class_name'],
            'institutional_email' => $validated['institutional_email'],
            'password' => Hash::make($validated['password']),
            'status' => 'pending',
        ]);

        return redirect()->route('classes.register')
            ->with('success', 'Solicitação enviada. Aguarde a aprovação da administração para acessar o sistema.');
    }

    public function loginForm(): View
    {
        return view('classes.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'institutional_email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        $classAccess = ClassAccess::where('institutional_email', mb_strtolower(trim($validated['institutional_email'])))->first();

        if (! $classAccess || ! Hash::check($validated['password'], $classAccess->password) || $classAccess->status !== 'approved') {
            return back()->withErrors([
                'institutional_email' => 'Não foi possível entrar. Verifique os dados ou aguarde a aprovação da solicitação.',
            ])->onlyInput('institutional_email');
        }

        $request->session()->regenerate();
        $request->session()->put('class_access_id', $classAccess->id);

        return redirect()->intended(route('classes.home'));
    }

    public function home(Request $request): View
    {
        $classAccess = ClassAccess::findOrFail($request->session()->get('class_access_id'));
        $goals = Goal::with('children')->whereNull('parent_id')->orderBy('name')->get();
        $quantities = ClassGoalContribution::where('class_access_id', $classAccess->id)
            ->pluck('quantity', 'goal_id');
        $childEquivalents = [];
        $basketProgress = [];

        foreach ($goals as $goal) {
            if ($goal->children->isEmpty()) {
                continue;
            }

            $limitingEquivalent = null;

            foreach ($goal->children as $child) {
                $quantityPerBasket = (float) $child->target_quantity;
                $quantityCollected = (float) ($quantities[$child->id] ?? 0);
                $equivalent = $this->basketEquivalent($quantityCollected, $quantityPerBasket);
                $childEquivalents[$child->id] = $equivalent['formatted'];

                if ($limitingEquivalent === null || $equivalent['value'] < $limitingEquivalent['value']) {
                    $limitingEquivalent = $equivalent;
                }
            }

            $basketProgress[$goal->id] = [
                'equivalent' => $limitingEquivalent['formatted'],
                'complete' => $limitingEquivalent['complete'],
                'fraction' => $limitingEquivalent['fraction'],
            ];
        }

        return view('classes.home', compact('classAccess', 'goals', 'quantities', 'childEquivalents', 'basketProgress'));
    }

    public function updateGoals(Request $request): RedirectResponse
    {
        $classAccess = ClassAccess::findOrFail($request->session()->get('class_access_id'));
        $goalIds = Goal::whereDoesntHave('children')->orderBy('id')->pluck('id')->map(fn ($id) => (string) $id)->all();
        $quantities = $request->input('quantities');
        $submittedIds = is_array($quantities) ? array_map('strval', array_keys($quantities)) : [];

        sort($goalIds);
        sort($submittedIds);

        if ($submittedIds !== $goalIds) {
            return back()->withErrors([
                'quantities' => 'As metas foram alteradas. Atualize a página e tente novamente.',
            ]);
        }

        $rules = ['quantities' => ['required', 'array']];

        foreach ($goalIds as $goalId) {
            $rules["quantities.{$goalId}"] = [
                'required',
                'numeric',
                'min:0',
                'max:999999999.999',
                'decimal:0,3',
            ];
        }

        $validated = $request->validate($rules);

        DB::transaction(function () use ($classAccess, $validated): void {
            foreach ($validated['quantities'] as $goalId => $quantity) {
                ClassGoalContribution::updateOrCreate(
                    ['class_access_id' => $classAccess->id, 'goal_id' => $goalId],
                    ['quantity' => $quantity],
                );
            }
        });

        return redirect()->route('classes.home')->with('success', 'Quantidades atualizadas.');
    }

    private function basketEquivalent(float $quantityCollected, float $quantityPerBasket): array
    {
        $collectedMilliunits = (int) round($quantityCollected * 1000);
        $requiredMilliunits = max(1, (int) round($quantityPerBasket * 1000));
        $completeBaskets = intdiv($collectedMilliunits, $requiredMilliunits);
        $remainder = $collectedMilliunits % $requiredMilliunits;
        $fraction = null;

        if ($remainder > 0) {
            $divisor = $this->greatestCommonDivisor($remainder, $requiredMilliunits);
            $fraction = ($remainder / $divisor).'/'.($requiredMilliunits / $divisor);
        }

        $formatted = $fraction === null
            ? (string) $completeBaskets
            : ($completeBaskets > 0 ? "{$completeBaskets} {$fraction}" : $fraction);

        return [
            'value' => $quantityPerBasket > 0 ? $quantityCollected / $quantityPerBasket : 0,
            'complete' => $completeBaskets,
            'fraction' => $fraction,
            'formatted' => $formatted,
        ];
    }

    private function greatestCommonDivisor(int $left, int $right): int
    {
        while ($right !== 0) {
            [$left, $right] = [$right, $left % $right];
        }

        return max($left, 1);
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('class_access_id');
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
