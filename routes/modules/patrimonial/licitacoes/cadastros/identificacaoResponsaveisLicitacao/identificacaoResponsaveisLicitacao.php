<?php

use App\Http\Controllers\Modules\Patrimonial\Licitacoes\Cadastros\IdentificacaoResponsaveisLicitacao\IdentificacaoResponsaveisLicitacaoController;
use Illuminate\Support\Facades\Route;

Route::prefix('identificacao-responsaveis-licitacao')->group(function () {
    Route::get('/', [IdentificacaoResponsaveisLicitacaoController::class, 'index'])->name('identificacaoResponsaveisLicitacao.index');
    Route::post('/', [IdentificacaoResponsaveisLicitacaoController::class, 'destroy'])->name('identificacaoResponsaveisLicitacao.destroy');
    Route::post('/create', [IdentificacaoResponsaveisLicitacaoController::class, 'store'])->name('identificacaoResponsaveisLicitacao.store');
    Route::get('/get', [IdentificacaoResponsaveisLicitacaoController::class, 'get'])->name('identificacaoResponsaveisLicitacao.get');
    Route::post('/update', [IdentificacaoResponsaveisLicitacaoController::class, 'update'])->name('identificacaoResponsaveisLicitacao.update');
});
