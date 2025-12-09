<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vote extends Model
{
    protected $fillable = [
        'user_id',
        'post_id',
        'type',   //para registrar el voto como 'YES' o 'NO'
    ];

    // Un Voto pertenece a un Usuario (User).
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Un Voto pertenece a un Post.
    public function post()
    {
        return $this->belongsTo(Post::class);
    }
}
