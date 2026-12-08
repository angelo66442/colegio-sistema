<?php
use App\Http\Controllers\ColegioController as C;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect('/colegio'));
Route::get('/login', [C::class, 'loginForm'])->name('login');
Route::post('/login', [C::class, 'login']);

Route::middleware('auth')->group(function () {
    Route::get('/colegio', [C::class, 'index']);
    Route::post('/logout', [C::class, 'logout']);
    Route::post('/cursos', [C::class, 'curso']);
    Route::post('/estudiantes', [C::class, 'estudiante']);
    Route::post('/materias', [C::class, 'materia']);
    Route::post('/notas', [C::class, 'nota']);
    Route::post('/asistencias', [C::class, 'asistencia']);
    Route::delete('/borrar/{tipo}/{id}', [C::class, 'borrar']);
});
