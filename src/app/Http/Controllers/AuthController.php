<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    // display login form
    public function login(): View
    {

        return view(
            'auth.login',
            [
                'title' => 'Log in'
            ]
        );
    }

    // authenticate user
    public function authenticate(Request $request): RedirectResponse
    {
        $credentials = $request->only('name', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            // We'll later change redirect URL to /drinks
            return redirect('/countries');
        }

        return back()->withErrors([
            'name' => 'Failed to authenticate',
        ]);
    }

    // end user session
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}