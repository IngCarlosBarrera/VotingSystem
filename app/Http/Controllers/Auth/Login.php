<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

namespace App\Http\Controllers\Auth;

class Login extends Controller
{
    public function __invoke(Request $request)
    {
        // Validar datos
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Intento de login
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            // Regenerar sesion por seguridad
            $request->session()->regenerate();

            // redireccionar al usuario
            return redirect()->intended('/')->with('success', 'Welcome back!');
        }

        // Login fallido
        return back()
            ->withErrors(['email' => 'The provided credentials do not match our records.'])
            ->onlyInput('email');
    }
}