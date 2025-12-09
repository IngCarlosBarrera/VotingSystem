<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\Post; // Importar el modelo Post

class VoteCast implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $postId;
    public $yesCount;
    public $noCount;

    public function __construct(Post $post)
    {
        $this->postId = $post->id;
        $this->yesCount = $post->votes()->where('type', 'YES')->count();
        $this->noCount = $post->votes()->where('type', 'NO')->count();
    }

    // El canal público al que se suscribirán los usuarios
    public function broadcastOn(): array
    {
        return [
            new Channel('post.' . $this->postId),
        ];
    }
    
    // Lo que enviamos a los suscriptores (datos)
    public function broadcastWith(): array
    {
        return [
            'post_id' => $this->postId,
            'yes_count' => $this->yesCount,
            'no_count' => $this->noCount,
        ];
    }
}