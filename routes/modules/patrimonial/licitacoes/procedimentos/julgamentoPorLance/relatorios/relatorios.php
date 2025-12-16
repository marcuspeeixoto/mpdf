<?php

use App\Http\Controllers\Modules\Patrimonial\Licitacoes\Procedimentos\JulgamentoPorLance\Relatorios\RelatoriosController;
use Illuminate\Support\Facades\Route;

// Rotas específicas para o módulo de relatorios
Route::prefix('relatorios')->group(function () {
    Route::get('/', [RelatoriosController::class, 'index'])->name('relatorios.index');
    Route::get('/listar-licitacoes', [RelatoriosController::class, 'listGridData'])->name('relatorios.getLicitacoes');
    Route::get('/gerar-relatorio', [RelatoriosController::class, 'gerarRelatorio'])->name('relatorios.gerarRelatorio');
    Route::get('/get-liclicita', [RelatoriosController::class, 'getLiclicita'])->name('relatorios.getLiclicita');
});
