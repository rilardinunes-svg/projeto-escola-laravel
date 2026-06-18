<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CursosController;
use App\Http\Controllers\EstudantesController;
use App\Http\Controllers\LoginController;


Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'autenticar']);
Route::get('/logout', [LoginController::class, 'logout']);




Route::middleware('auth')->group(function () {

    Route::get('/', function () {
        return redirect('/cursos');
    });


    Route::get('/cursos', [CursosController::class, 'index']);
    Route::get('/cursos/novo', [CursosController::class, 'create']);
    Route::post('/cursos', [CursosController::class, 'store']);
    Route::get('/cursos/editar/{id}', [CursosController::class, 'edit']);
    Route::put('/cursos/{id}', [CursosController::class, 'update']);
    Route::delete('/cursos/{id}', [CursosController::class, 'destroy']);
    Route::get('/cursos/relatorio', [CursosController::class, 'relatorio']);
    Route::delete('/cursos/{curso}/estudantes/{estudante}', [CursosController::class, 'removerEstudante']);


    Route::get('/estudantes', [EstudantesController::class, 'index']);
    Route::get('/estudantes/novo', [EstudantesController::class, 'create']);
    Route::post('/estudantes', [EstudantesController::class, 'store']);
    Route::get('/estudantes/editar/{id}', [EstudantesController::class, 'edit']);
    Route::put('/estudantes/{id}', [EstudantesController::class, 'update']);
    Route::delete('/estudantes/{id}', [EstudantesController::class, 'destroy']);
    Route::post('/estudantes/{id}/adicionar-curso', [EstudantesController::class, 'adicionarCurso']);
});