<?php

namespace App\Http\Controllers;

use App\Models\ClassAccess;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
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
