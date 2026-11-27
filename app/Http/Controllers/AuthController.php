<?php

namespace App\Http\Controllers;

use App\Support\MockUsers;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('pages.login', ['pageTitle' => 'Entrar']);
    }

    public function login(Request $request, MockUsers $users): RedirectResponse
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // Mock auth: any non-empty email/password logs in.
        $user = $users->authenticate($data['email'], $data['password']);
        if (! $user) {
            return back()->withErrors(['global' => 'Não foi possível entrar. Verifique os dados.'])->withInput();
        }

        $request->session()->put('user', $user);

        // Redirect: explicit ?redirect, else the management dashboard.
        return redirect($request->input('redirect') ?: route('dashboard'));
    }

    public function showRegister(): View
    {
        return view('pages.register', ['pageTitle' => 'Criar conta']);
    }

    public function register(Request $request, MockUsers $users): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|min:2',
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        $request->session()->put('user', $users->register($data['name'], $data['email']));

        return redirect()->route('dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('user');

        return redirect()->route('home');
    }
}
