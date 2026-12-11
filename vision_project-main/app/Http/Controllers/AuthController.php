<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Exibe o formulário de login (Session Auth).
     */
    public function showLogin(): View
    {
        return view('auth.login');
    }

    /**
     * Autentica o usuário e inicia a sessão no Laravel.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->route('home')
                ->with('success', 'Bem-vindo(a), '.Auth::user()->name.'! Sessão iniciada com sucesso.');
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'E-mail ou senha inválidos. Verifique suas credenciais e tente novamente.']);
    }

    /**
     * Exibe o formulário de cadastro de novo usuário.
     */
    public function showRegister(): View
    {
        return view('auth.register');
    }

    /**
     * Registra um novo usuário e inicia a sessão automaticamente.
     */
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home')
            ->with('success', 'Conta criada e sessão iniciada com sucesso!');
    }

    /**
     * Encerra a sessão do usuário autenticado.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Você saiu do sistema com segurança.');
    }
}
