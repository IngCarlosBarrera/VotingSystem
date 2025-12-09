<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Muestra una lista de los recursos.
     */
    public function index()
    {
        // 1. Obtener los posts y cargar las relaciones necesarias (como los votos)
        // 'latest()' asegura que los más nuevos estén primero.
        $posts = Post::with('votes', 'user')->latest()->get();

        // 2. Retornar la vista 'posts/index.blade.php' y pasarle la variable $posts
        return view('posts.index', compact('posts'));
    }

    /**
     * Maneja la acción de votar en un post.
     */

    public function vote(Request $request, Post $post)
    {
    // Validar que el campo 'type' sea 'YES' o 'NO'
    $request->validate(['type' => 'required|in:YES,NO']);

    // 1. Encontrar o Crear el voto
    $vote = $post->votes()->firstOrNew([
        'user_id' => auth()->id()
    ]);

    // 2. Actualizar o establecer el tipo de voto
    $vote->type = $request->type;
    $vote->save();

    // 3. (Paso Clave para el Tiempo Real) Disparar el evento de broadcasting
    $post->refresh(); 
    event(new \App\Events\VoteCast($post));
    
    return redirect()->back()->with('status', 'Tu voto ha sido registrado!');
    }

}
