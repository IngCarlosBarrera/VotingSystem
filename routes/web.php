    <?php
    use App\Http\Controllers\Auth\Register;
    use Illuminate\Support\Facades\Route;
    use App\Http\Controllers\PostController;

    //Rutas de registro habilitadas incluso para users no registrados
    Route::view('/register', 'auth.register')
    ->middleware('guest')
    ->name('register');
 
    Route::post('/register', Register::class)
    ->middleware('guest');


    Route::get('/', function () {
        return redirect()->to('dashboard');   //colocar un redirect a dashboard si el usuario está autenticado
    });

    //Rutas de autenticación (login y logout)

    use App\Http\Controllers\Auth\Login;
    use App\Http\Controllers\Auth\Logout;
 
    // Login routes
    Route::view('/login', 'auth.login')
    ->middleware('guest')
    ->name('login');
 
    Route::post('/login', Login::class)
    ->middleware('guest');
 
    // Logout route
    Route::post('/logout', Logout::class)
    ->middleware('auth')
    ->name('logout');



    //RUTAS PROTEGIDAS PARA USUARIOS AUTENTICADOS
    
    Route::middleware(['auth'])->group(function () {
        // Rutas de recurso para el CRUD de Posts
        //Esto hace que /posts (index) ahora sea la ruta principal /
        Route::get('/dashboard', [PostController::class, 'index'])->name('dashboard');



        // Modificamos Route::resource: Usamos 'except' para evitar que se cree la ruta /posts
        // ya que la hemos "movido" al dashboard.
        Route::resource('posts', PostController::class)->except(['index']);
        
        // Ruta dedicada para manejar la acción de voto (la llamaremos 'vote' en el controlador)
        Route::post('/posts/{post}/vote', [PostController::class, 'vote'])->name('posts.vote');
    });
