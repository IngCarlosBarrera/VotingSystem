<?php

namespace App\Http\Controllers\Auth;
 
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class Register extends Controller
{
     public function __invoke(Request $request)
    {
        // validar datos
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);
 
        // Crear usuario
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);
 
        // Loguearse
        Auth::login($user);
 
        // Ruta de redirección una vez logueado
        return redirect('/')->with('success', 'Bienvenido a la plataforma, ' . $user->name . '!');  //con el redirect de routes/web se ira al dashboard
    }
}
