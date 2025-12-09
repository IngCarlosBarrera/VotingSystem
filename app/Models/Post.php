<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable= [
        'title',
        'content', 
        'user_id'
    ];

    //Un Post pertenece a un Usuario (User).
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    //Un Post puede tener muchos Votos (Vote).

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }
     

}
