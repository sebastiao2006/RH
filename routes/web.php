<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\FuncionarioController;
use App\Http\Controllers\FolhaSalarioController;
use App\Http\Controllers\ReciboController;
use App\Http\Controllers\OutroDocumentoController;
use App\Http\Controllers\EmailController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CaixaEmailController;



// Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');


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


Route::post('/empresa/{id}/enviar-folha', [EmailController::class, 'enviarFolhaSalario'])->name('empresa.enviar-folha');
Route::post('/funcionario/{id}/enviar-recibo', [EmailController::class, 'enviarReciboPagamento'])->name('funcionario.enviar-recibo');

// Settings
Route::get('/settings', fn() => view('settings.index'))->name('settings.index');





    Route::prefix('caixa-email')->name('caixa-email.')->group(function () {
        Route::get('/',                [CaixaEmailController::class, 'index'])  ->name('index');
        Route::get('/{caixaEmail}',    [CaixaEmailController::class, 'show'])   ->name('show');
        Route::delete('/{caixaEmail}', [CaixaEmailController::class, 'destroy'])->name('destroy');
    });




/* Route::post('/funcionario/{funcionario}/enviar-recibo', 
    [FuncionarioController::class, 'enviarRecibo']
)->name('funcionario.enviar-recibo'); */