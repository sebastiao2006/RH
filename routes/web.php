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
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\AgendamentoEnvioController;
use App\Http\Controllers\FaturaController;

/*
|--------------------------------------------------------------------------
| Rotas PÚBLICAS (sem autenticação)
|--------------------------------------------------------------------------
*/
Route::get('/',       [AuthController::class, 'showLogin'])->name('login');
Route::get('/login',  [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout',[AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Rotas PROTEGIDAS (requerem login)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'force.first.login'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Definições do utilizador
    Route::prefix('definicoes')->name('settings.')->group(function () {
        Route::get('/',               [SettingsController::class, 'index'])         ->name('index');
        Route::post('/perfil',        [SettingsController::class, 'updateProfile']) ->name('profile');
        Route::post('/palavra-passe', [SettingsController::class, 'updatePassword'])->name('password');
        Route::post('/configurar',    [SettingsController::class, 'completeSetup']) ->name('setup');
    
    
        });
// routes/web.php
Route::post('/settings/avatar', [SettingsController::class, 'updateAvatar'])->name('settings.avatar');
Route::post('/settings/locale', [SettingsController::class, 'updateLocale'])->name('settings.locale');
    // Empresas
    Route::resource('empresas', EmpresaController::class);

    // Funcionários
    Route::resource('funcionarios', FuncionarioController::class);

    // Folhas de Salário
    Route::prefix('folhas-salario')->name('folhas-salario.')->group(function () {
        Route::get('/',         [FolhaSalarioController::class, 'index'])        ->name('index');
        Route::get('/create',   [FolhaSalarioController::class, 'create'])       ->name('create');
        Route::post('/',        [FolhaSalarioController::class, 'store'])         ->name('store');
        Route::post('/config',  [FolhaSalarioController::class, 'guardarConfig'])->name('guardar-config');
        Route::get('/exportar', [FolhaSalarioController::class, 'exportar'])     ->name('exportar');
        Route::get('/{id}',     [FolhaSalarioController::class, 'show'])          ->name('show');
    });

    // Recibos
    Route::prefix('recibos')->name('recibos.')->group(function () {
        Route::get('/',             [ReciboController::class, 'index'])      ->name('index');
        Route::get('/criar',        [ReciboController::class, 'create'])     ->name('create');
        Route::post('/',            [ReciboController::class, 'store'])       ->name('store');
        Route::post('/dados-folha', [ReciboController::class, 'dadosFolha'])->name('dados-folha');
        Route::get('/{id}',         [ReciboController::class, 'show'])        ->name('show');
        Route::get('/{id}/pdf',     [ReciboController::class, 'exportarPdf'])->name('pdf');
        Route::delete('/{id}',      [ReciboController::class, 'destroy'])    ->name('destroy');
    });

    // Outros Documentos
    Route::resource('outros-documentos', OutroDocumentoController::class);

    // Email
    Route::post('/empresa/{id}/enviar-folha',      [EmailController::class, 'enviarFolhaSalario'])    ->name('empresa.enviar-folha');
    Route::post('/funcionario/{id}/enviar-recibo', [EmailController::class, 'enviarReciboPagamento']) ->name('funcionario.enviar-recibo');

    // Caixa de Email
    Route::prefix('caixa-email')->name('caixa-email.')->group(function () {
        Route::get('/',                [CaixaEmailController::class, 'index'])  ->name('index');
        Route::get('/{caixaEmail}',    [CaixaEmailController::class, 'show'])   ->name('show');
        Route::delete('/{caixaEmail}', [CaixaEmailController::class, 'destroy'])->name('destroy');
    });


    // ── Agendamentos de Envio ──────────────────────────────
    Route::prefix('agendamentos')->name('agendamentos.')->middleware('auth')->group(function () {
        Route::get('/',           [App\Http\Controllers\AgendamentoEnvioController::class, 'index'])   ->name('index');
        Route::get('/criar',      [App\Http\Controllers\AgendamentoEnvioController::class, 'create'])  ->name('create');
        Route::post('/',          [App\Http\Controllers\AgendamentoEnvioController::class, 'store'])   ->name('store');
        Route::get('/{id}/editar',[App\Http\Controllers\AgendamentoEnvioController::class, 'edit'])    ->name('edit');
        Route::put('/{id}',       [App\Http\Controllers\AgendamentoEnvioController::class, 'update'])  ->name('update');
        Route::delete('/{id}',    [App\Http\Controllers\AgendamentoEnvioController::class, 'destroy']) ->name('destroy');
        Route::post('/{id}/toggle',[App\Http\Controllers\AgendamentoEnvioController::class,'toggleAtivo'])->name('toggle');
    });



        Route::prefix('faturas')->name('faturas.')->group(function () {
        Route::get('/', [FaturaController::class, 'index'])->name('index');
        Route::get('/emitir', [FaturaController::class, 'create'])->name('create');
        Route::post('/', [FaturaController::class, 'store'])->name('store');
        Route::post('/pre-calcular', [FaturaController::class, 'preCalcular'])->name('pre-calcular');

        Route::get('/{fatura}', [FaturaController::class, 'show'])->name('show');
        Route::get('/{fatura}/editar', [FaturaController::class, 'edit'])->name('edit');
        Route::put('/{fatura}', [FaturaController::class, 'update'])->name('update');
        Route::delete('/{fatura}', [FaturaController::class, 'destroy'])->name('destroy');

        Route::get('/{fatura}/pdf', [FaturaController::class, 'exportarPdf'])->name('pdf');
        Route::get('/{fatura}/word', [FaturaController::class, 'exportarWord'])->name('word');
        Route::get('/{fatura}/excel', [FaturaController::class, 'exportarExcel'])->name('excel');
    });


});