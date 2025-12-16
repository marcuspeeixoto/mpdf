<?php

use App\Http\Controllers\Modules\Patrimonial\Compras\Procedimentos\LiberarSolicitacaoCompras\LiberarSolicitacaoComprasController;
use Illuminate\Support\Facades\Route;

Route::prefix('liberar-solicitacao-compras')->group(function(){
    Route::get('/', [LiberarSolicitacaoComprasController::class, 'index'])->name('LiberarSolicitacaoCompras.index');
    Route::post('/list', [LiberarSolicitacaoComprasController::class, 'list'])->name('LiberarSolicitacaoCompras.list');
    Route::post('/list-itens', [LiberarSolicitacaoComprasController::class, 'listItens'])->name('LiberarSolicitacaoCompras.listItens');
    Route::post('/list-dotacoes', [LiberarSolicitacaoComprasController::class, 'listDotacoes'])->name('LiberarSolicitacaoCompras.listDotacoes');
    Route::post('/opcoes-listagem', [LiberarSolicitacaoComprasController::class, 'opcoesListagem'])->name('LiberarSolicitacaoCompras.opcoesListagem');
    Route::post('/aprovar-solicitacao', [LiberarSolicitacaoComprasController::class, 'aprovarSolicitacao'])->name('LiberarSolicitacaoCompras.aprovarSolicitacao');
    Route::post('/reprovar-solicitacao', [LiberarSolicitacaoComprasController::class, 'reprovarSolicitacao'])->name('LiberarSolicitacaoCompras.reprovarSolicitacao');
    Route::post('/cancelar-solicitacao', [LiberarSolicitacaoComprasController::class, 'cancelarSolicitacao'])->name('LiberarSolicitacaoCompras.cancelarSolicitacao');
    Route::get('/detalhes-solicitacao', [LiberarSolicitacaoComprasController::class, 'detalhesSolicitacao'])->name('LiberarSolicitacaoCompras.detalhesSolicitacao');
});