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


// ─── Adicionar ao seu routes/web.php ───────────────────────────────────────


Route::prefix('folhas-salario')->name('folhas-salario.')->group(function () {

    Route::get('/',          [FolhaSalarioController::class, 'index'])        ->name('index');
    Route::get('/create',    [FolhaSalarioController::class, 'create'])       ->name('create');
    Route::post('/',         [FolhaSalarioController::class, 'store'])        ->name('store');
    
    
    Route::post('/config',   [FolhaSalarioController::class, 'guardarConfig'])->name('guardar-config');
    Route::get('/exportar',  [FolhaSalarioController::class, 'exportar'])     ->name('exportar');

    
    Route::get('/{id}',      [FolhaSalarioController::class, 'show'])         ->name('show');

});

// Recibos

 
Route::prefix('recibos')->name('recibos.')->group(function () {
    Route::get('/',              [ReciboController::class, 'index'])       ->name('index');
    Route::get('/criar',         [ReciboController::class, 'create'])      ->name('create');
    Route::post('/',             [ReciboController::class, 'store'])        ->name('store');
    Route::post('/dados-folha',  [ReciboController::class, 'dadosFolha'])  ->name('dados-folha');
    Route::get('/{id}',          [ReciboController::class, 'show'])         ->name('show');
    Route::get('/{id}/pdf',      [ReciboController::class, 'exportarPdf']) ->name('pdf');
    Route::delete('/{id}',       [ReciboController::class, 'destroy'])     ->name('destroy');
});

// Outros Documentos
Route::resource('outros-documentos', OutroDocumentoController::class);

// Email
Route::get('/emails', fn() => view('emails.index'))->name('emails.index');

// Settings
Route::get('/settings', fn() => view('settings.index'))->name('settings.index');