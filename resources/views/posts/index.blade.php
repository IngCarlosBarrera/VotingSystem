@foreach ($posts as $post)
<div id="post-card-{{ $post->id }}">
    <div class="vote-counts">
        <span class="yes-count" data-post-id="{{ $post->id }}">
            {{ $post->votes()->where('type', 'YES')->count() }}
        </span> Sí
        |
        <span class="no-count" data-post-id="{{ $post->id }}">
            {{ $post->votes()->where('type', 'NO')->count() }}
        </span> No
    </div>
</div>
@endforeach

<script type="module">
    //Echo debe estar inicializado (resources/js/bootstrap.js)

    document.querySelectorAll('[data-post-id]').forEach(element => {
        const postId = element.dataset.postId;
        
        // Escuchamos el canal específico de este post
        window.Echo.channel(`post.${postId}`)
            .listen('VoteCast', (event) => {
                // Seleccionamos los contadores usando el ID del post
                document.querySelector(`.yes-count[data-post-id="${postId}"]`).textContent = event.yes_count;
                document.querySelector(`.no-count[data-post-id="${postId}"]`).textContent = event.no_count;
            });
    });
</script>