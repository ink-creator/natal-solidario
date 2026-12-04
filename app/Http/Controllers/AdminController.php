<?php

namespace App\Http\Controllers;

use App\Models\ClassAccess;
use App\Models\ClassOption;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function loginForm(): View|RedirectResponse
    {
        if (session('admin_authenticated')) {
            return redirect()->route('admin.requests');
        }

        return view('admin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        $configuredEmail = config('natal.admin_email');
        $passwordHash = config('natal.admin_password_hash');
        $validEmail = is_string($configuredEmail)
            && $configuredEmail !== ''
            && hash_equals(mb_strtolower($configuredEmail), mb_strtolower(trim($validated['email'])));
        $validPassword = is_string($passwordHash)
            && $passwordHash !== ''
            && Hash::check($validated['password'], $passwordHash);

        if (! $validEmail || ! $validPassword) {
            return back()->withErrors(['email' => 'As credenciais administrativas são inválidas.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();
        $request->session()->put('admin_authenticated', true);

        return redirect()->intended(route('admin.requests'));
    }

    public function requests(): View
    {
        $requests = ClassAccess::where('status', 'pending')->orderBy('created_at')->get();

        return view('admin.requests', compact('requests'));
    }

    public function classes(): View
    {
        $classes = ClassOption::orderBy('name')->get();

        return view('admin.classes', compact('classes'));
    }

    public function storeClass(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'names' => ['required', 'string'],
        ]);

        $entries = [];

        foreach (preg_split('/\R/u', $validated['names']) ?: [] as $index => $name) {
            $name = trim($name);

            if ($name !== '') {
                $entries[] = ['name' => $name, 'line' => $index + 1];
            }
        }

        if ($entries === []) {
            return back()->withErrors(['names' => 'Informe ao menos um nome de turma.'])->withInput();
        }

        $errors = [];
        $seen = [];

        foreach ($entries as $entry) {
            $validator = Validator::make(['name' => $entry['name']], [
                'name' => ['required', 'string', 'max:255', Rule::unique('class_options', 'name')],
            ]);

            foreach ($validator->errors()->all() as $error) {
                $errors[] = "Linha {$entry['line']}: {$error}";
            }

            $key = mb_strtolower($entry['name']);

            if (isset($seen[$key])) {
                $errors[] = "Linha {$entry['line']}: o nome aparece mais de uma vez nesta lista.";
            }

            $seen[$key] = true;
        }

        if ($errors !== []) {
            return back()->withErrors(['names' => $errors])->withInput();
        }

        DB::transaction(function () use ($entries): void {
            foreach ($entries as $entry) {
                ClassOption::create(['name' => $entry['name']]);
            }
        });

        return redirect()->route('admin.classes')
            ->with('success', 'Turmas adicionadas. Elas já estão disponíveis no formulário de solicitação.');
    }

    public function editClass(ClassOption $classOption): View
    {
        return view('admin.class-edit', compact('classOption'));
    }

    public function updateClass(Request $request, ClassOption $classOption): RedirectResponse
    {
        if (is_string($request->input('name'))) {
            $request->merge(['name' => trim($request->input('name'))]);
        }

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('class_options', 'name')->ignore($classOption->id),
                Rule::unique('class_accesses', 'class_name')->ignore($classOption->name, 'class_name'),
            ],
        ]);

        $oldName = $classOption->name;

        DB::transaction(function () use ($classOption, $validated, $oldName): void {
            $classOption->update($validated);

            ClassAccess::where('class_name', $oldName)->update([
                'class_name' => $validated['name'],
                'updated_at' => now(),
            ]);
        });

        return redirect()->route('admin.classes')->with('success', 'Turma atualizada.');
    }

    public function deleteClass(ClassOption $classOption): RedirectResponse
    {
        DB::transaction(function () use ($classOption): void {
            ClassAccess::where('class_name', $classOption->name)->delete();
            $classOption->delete();
        });

        return redirect()->route('admin.classes')
            ->with('success', 'Turma excluída junto com as solicitações e contas vinculadas.');
    }

    public function approve(ClassAccess $classAccess): RedirectResponse
    {
        $approved = ClassAccess::whereKey($classAccess->id)
            ->where('status', 'pending')
            ->update([
                'status' => 'approved',
                'approved_at' => now(),
                'updated_at' => now(),
            ]);

        return redirect()->route('admin.requests')->with(
            'status',
            $approved ? 'Acesso da turma aprovado.' : 'Esta solicitação já foi processada.'
        );
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('admin_authenticated');
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
