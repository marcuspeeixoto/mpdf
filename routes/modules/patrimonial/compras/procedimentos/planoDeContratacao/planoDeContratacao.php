<?php

use App\Http\Controllers\Modules\Patrimonial\Compras\Procedimentos\PlanoDeContratacao\PlanoDeContratacaoController;
use App\Http\Controllers\Modules\Patrimonial\Compras\Procedimentos\PlanoDeContratacao\PlanoDeContratacaoItensController;
use Illuminate\Support\Facades\Route;

Route::prefix('plano-de-contratacao')->group(function(){
    Route::get('/', [PlanoDeContratacaoController::class, 'index'])->name('PlanoDeContratacao.index');
    Route::get('/get', [PlanoDeContratacaoController::class, 'get'])->name('PlanoDeContratacao.get');
    Route::post('/create', [PlanoDeContratacaoController::class, 'store'])->name('PlanoDeContratacao.store');
    Route::post('/destroy', [PlanoDeContratacaoController::class, 'destroy'])->name('PlanoDeContratacao.destroy');
    Route::post('/publish', [PlanoDeContratacaoController::class, 'publish'])->name('PlanoDeContratacao.publish');
    Route::post('/unpublish', [PlanoDeContratacaoController::class, 'unpublish'])->name('PlanoDeContratacao.unpublish');
    Route::get('/load-grafico/{mpc01_codigo}', [PlanoDeContratacaoController::class, 'getGraficos'])->name('PlanoDeContratacao.getGraficos');
    Route::get('/load-valores/{mpc01_codigo}', [PlanoDeContratacaoController::class, 'getValores'])->name('PlanoDeContratacao.getValores');
    Route::get('/donwload/{mpc01_codigo}', [PlanoDeContratacaoController::class, 'downloadItens'])->name('PlanoDeContratacao.downloadItens');

    Route::get('/itens', [PlanoDeContratacaoItensController::class, 'index'])->name('PlanoDeContratacaoItem.index');
    Route::post('/create-item', [PlanoDeContratacaoItensController::class, 'create'])->name('PlanoDeContratacaoItem.create');
    Route::get('/find-item', [PlanoDeContratacaoItensController::class, 'get'])->name('PlanoDeContratacaoItem.get');
    Route::post('/update-item', [PlanoDeContratacaoItensController::class, 'update'])->name('PlanoDeContratacaoItem.update');
    Route::post('/delete-item', [PlanoDeContratacaoItensController::class, 'destroy'])->name('PlanoDeContratacaoItem.destroy');
    Route::post('/create-itens', [PlanoDeContratacaoItensController::class, 'createItens'])->name('PlanoDeContratacaoItem.createItens');
    Route::post('/update-itens', [PlanoDeContratacaoItensController::class, 'updateItens'])->name('PlanoDeContratacaoItem.updateItens');
    Route::post('/delete-itens', [PlanoDeContratacaoItensController::class, 'deleteItens'])->name('PlanoDeContratacaoItem.deleteItens');
});