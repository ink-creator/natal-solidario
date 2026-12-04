<?php

namespace App\Http\Controllers;

use App\Models\ClassAccess;
use App\Models\ClassOption;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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

        return view('classes.home', compact('classAccess'));
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('class_access_id');
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
