<?php

use App\Http\Controllers\AgendamentoController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PerfilController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('inicio');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/cadastro', [AuthController::class, 'showCadastro'])->name('register');
Route::post('/cadastro', [AuthController::class, 'cadastro']);
Route::post('/logout', [AuthController::class, 'logout']);

Route::middleware('auth')->group(function () {
    Route::get('/agenda', [AgendamentoController::class, 'index']);
    Route::get('/agenda/pdf', [AgendamentoController::class, 'exportarPdf']);
    Route::post('/agendar', [AgendamentoController::class, 'store']);
    Route::get('/agenda/{agendamento}/editar', [AgendamentoController::class, 'edit']);
    Route::put('/agenda/{agendamento}', [AgendamentoController::class, 'update']);
    Route::delete('/agenda/{agendamento}', [AgendamentoController::class, 'destroy']);

    Route::get('/perfil', [PerfilController::class, 'edit']);
    Route::put('/perfil', [PerfilController::class, 'update']);
});
Route::redirect('/dashboard', '/agenda');
