<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\LangController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;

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
| Rutas Protegidas por Autenticación
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Perfil de usuario
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware('verified')->name('dashboard');

    // Recursos
    Route::resource('teachers', TeacherController::class);
    Route::resource('students', StudentController::class);
    Route::resource('projects', ProjectController::class);
});

/*
|--------------------------------------------------------------------------
| Rutas de Autenticación
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';

/*
|--------------------------------------------------------------------------
| Fallback
|--------------------------------------------------------------------------
*/

Route::fallback(function () {
    $url = request()->path();
    // Aquí puedes manejar URLs no encontradas
});
