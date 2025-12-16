<?php

use App\Http\Controllers\Modules\Patrimonial\Compras\Cadastros\PerfilAprovacaoSolicitacaoCompras\PerfilAprovacaoSolicitacaoComprasController;
use Illuminate\Support\Facades\Route;

Route::prefix('perfil-aprovacao-solicitacao-compras')->group(function(){
    Route::get('/', [PerfilAprovacaoSolicitacaoComprasController::class, 'index'])->name('perfilAprovacaoSolicitacaoCompras.index');
    Route::post('/create', [PerfilAprovacaoSolicitacaoComprasController::class, 'store'])->name('perfilAprovacaoSolicitacaoCompras.store');
    Route::get('/get', [PerfilAprovacaoSolicitacaoComprasController::class, 'get'])->name('perfilAprovacaoSolicitacaoCompras.get');
    Route::post('/update', [PerfilAprovacaoSolicitacaoComprasController::class, 'update'])->name('perfilAprovacaoSolicitacaoCompras.update');
    Route::post('/destroy', [PerfilAprovacaoSolicitacaoComprasController::class, 'destroy'])->name('perfilAprovacaoSolicitacaoCompras.destroy');

    Route::get('/list-cgm', [PerfilAprovacaoSolicitacaoComprasController::class, 'listCgm'])->name('perfilAprovacaoSolicitacaoCompras.listCgm');
    Route::post('/create-tramite-cgm', [PerfilAprovacaoSolicitacaoComprasController::class, 'createTramiteCgm'])->name('perfilAprovacaoSolicitacaoCompras.createTramiteCgm');
    Route::post('/destroy-tramite-cgm', [PerfilAprovacaoSolicitacaoComprasController::class, 'destroyTramiteCgm'])->name('perfilAprovacaoSolicitacaoCompras.destroyTramiteCgm');
    Route::post('/destroy-selecionandos-tramite-cgm', [PerfilAprovacaoSolicitacaoComprasController::class, 'destroySelecionandosTramiteCgm'])->name('perfilAprovacaoSolicitacaoCompras.destroySelecionandosTramiteCgm');
    Route::post('/destroy-all-tramite-cgm', [PerfilAprovacaoSolicitacaoComprasController::class, 'destroyAllTramiteCgm'])->name('perfilAprovacaoSolicitacaoCompras.destroyAllTramiteCgm');
});