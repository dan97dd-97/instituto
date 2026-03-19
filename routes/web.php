<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LangController;
use App\Http\Controllers\CrudController;

/*
|--------------------------------------------------------------------------
| Rutas Públicas
|--------------------------------------------------------------------------
*/

// Página principal
Route::get('/', [MainController::class, 'index'])->name('main');

// Vistas estáticas
Route::view('sobre_nosotros', 'about')->name('about');
Route::view('noticias', 'noticias');
Route::view('alumnos', 'alumnos');
Route::view('profesores', 'profesores');

// Pruebas con parámetros opcionales
Route::get('/alumno/{numero?}/{seccion?}', fn($numero = 10, $seccion = "nada") => view('alumno', [
    'numero' => $numero,
    'seccion' => $seccion
]));

// Cambio de idioma
Route::post('set_lang', LangController::class)->name('set_lang');

/*
|--------------------------------------------------------------------------
| Rutas de Autenticación
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';

/*
|--------------------------------------------------------------------------
| Rutas Protegidas por Autenticación
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // Perfil de usuario
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware('verified')->name('dashboard');



    Route::middleware('auth')->group(function () {
        Route::get('{resource}', [CrudController::class,'index'])->name('crud.index');
        Route::get('{resource}/create', [CrudController::class,'create'])->name('crud.create');
        Route::post('{resource}', [CrudController::class,'store'])->name('crud.store');
        Route::get('{resource}/{id}/edit', [CrudController::class,'edit'])->name('crud.edit');
        Route::put('{resource}/{id}', [CrudController::class,'update'])->name('crud.update');
        Route::delete('{resource}/{id}', [CrudController::class,'destroy'])->name('crud.destroy');
    });
});

/*
|--------------------------------------------------------------------------
| Fallback
|--------------------------------------------------------------------------
*/
Route::fallback(function () {
    return view('404'); // o puedes redirigir a la página principal
});
