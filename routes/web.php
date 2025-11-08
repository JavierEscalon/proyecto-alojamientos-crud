<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlojamientoController;
use App\Models\Alojamiento;
use App\Http\Controllers\UserAlojamientoController;
use Illuminate\Support\Facades\Auth;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    // 1 buscar todos los registros de la tabla alojamientos
    $alojamientos = Alojamiento::all();
    
    // 2 pasar esos alojamientos a la vista welcome
    return view('welcome', [
        'alojamientos' => $alojamientos
    ]);
});


// --- RUTA DE DASHBOARD ---
Route::get('/dashboard', function () {
    /** @var \App\Models\User $usuario */ //docblock para Intelephense
    // 1 obtenemos al usuario logueado
    $usuario = Auth::user();
    
    // 2 usamos la relacion 'alojamientos()' para traer sus selecciones
    $mis_alojamientos = $usuario->alojamientos()->get();

    // 3 pasamos esos alojamientos a la vista 'dashboard'
    return view('dashboard', [
        'mis_alojamientos' => $mis_alojamientos
    ]);
    
})->middleware(['auth', 'verified'])->name('dashboard');


// --- RUTAS DE USUARIO AUTENTICADO (NORMALES) ---
// estas rutas solo requieren que el usuario este logueado ('auth')
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// --- RUTA PARA SELECCIONAR ALOJAMIENTO ---
// solo usuarios logeados pueden acceder
Route::post('/seleccionar-alojamiento', [UserAlojamientoController::class, 'store'])
    ->middleware('auth')
    ->name('alojamientos.seleccionar');


// --- RUTA PARA ELIMINAR ALOJAMIENTO DE LA CUENTA ---
Route::delete('/desvincular-alojamiento/{id}', [UserAlojamientoController::class, 'destroy'])
    ->middleware('auth')
    ->name('alojamientos.desvincular');

// --- RUTAS DE ADMINISTRADOR ---
// estas rutas requieren 'auth' y 'admin'
Route::middleware(['auth', 'admin'])
    ->name('admin.') // <-- esto añade 'admin.' al nombre de todas las rutas del grupo
    ->prefix('admin') // <-- esto añade '/admin' a la url de todas lasrutas del grupo
    ->group(function () {
        
        // ahora, laravel sabe que esta ruta es:
        // nombre: admin.alojamientos.store
        // url: /admin/alojamientos (post)
        Route::resource('alojamientos', AlojamientoController::class);
    });


require __DIR__.'/auth.php';