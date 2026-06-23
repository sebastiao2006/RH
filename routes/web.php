<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\FuncionarioController;
use App\Http\Controllers\FolhaSalarioController;
use App\Http\Controllers\ReciboController;
use App\Http\Controllers\OutroDocumentoController;

// Dashboard
Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

// Empresas
Route::resource('empresas', EmpresaController::class);

// Funcionários
Route::resource('funcionarios', FuncionarioController::class);

// Folha de Salário
Route::resource('folhas-salario', FolhaSalarioController::class);

// Recibos
Route::resource('recibos', ReciboController::class);

// Outros Documentos
Route::resource('outros-documentos', OutroDocumentoController::class);

// Email
Route::get('/emails', fn() => view('emails.index'))->name('emails.index');

// Settings
Route::get('/settings', fn() => view('settings.index'))->name('settings.index');