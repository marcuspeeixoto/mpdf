<?php

use App\Http\Controllers\Modules\Patrimonial\Contratos\Procedimentos\AtribuicaoDeResponsaveis\AtribuicaoDeResponsaveisController;
use Illuminate\Support\Facades\Route;

// Rotas específicas para o módulo de fase de lances
Route::prefix('atribuicao-de-responsaveis')->group(function () {
    Route::get('/', [AtribuicaoDeResponsaveisController::class, 'index'])->name('atribuicaoDeResponsaveis.index');

    Route::get('/obter-contrato', [AtribuicaoDeResponsaveisController::class, 'getContract'])->name('atribuicaoDeResponsaveis.getContract');
    Route::get('/obter-contratos-datagrid', [AtribuicaoDeResponsaveisController::class, 'getDatagridContracts'])->name('atribuicaoDeResponsaveis.getDatagridContracts');
    Route::get('/listar-contratos', [AtribuicaoDeResponsaveisController::class, 'getContracts'])->name('atribuicaoDeResponsaveis.getContracts');
    
    Route::get('/obter-cgm', [AtribuicaoDeResponsaveisController::class, 'getCgm'])->name('atribuicaoDeResponsaveis.getCgm');
    Route::get('/obter-cgms-datagrid', [AtribuicaoDeResponsaveisController::class, 'getDatagridCgms'])->name('atribuicaoDeResponsaveis.getDatagridCgms');
    Route::get('/listar-cgms', [AtribuicaoDeResponsaveisController::class, 'getCgms'])->name('atribuicaoDeResponsaveis.getCgms');
    
    Route::get('/obter-responsaveis-datagrid', [AtribuicaoDeResponsaveisController::class, 'getDatagridResponsaveis'])->name('atribuicaoDeResponsaveis.getDatagridResponsaveis');
    
    Route::post('/salvar-responsavel', [AtribuicaoDeResponsaveisController::class, 'store'])->name('atribuicaoDeResponsaveis.store');
    Route::get('/editar-responsavel/{codigoResponsavel}/edit', [AtribuicaoDeResponsaveisController::class, 'edit'])->name('atribuicaoDeResponsaveis.edit');
    Route::post('/atualizar-responsavel/{codigoResponsavel}', [AtribuicaoDeResponsaveisController::class, 'update'])->name('atribuicaoDeResponsaveis.update');
    Route::post('/remover-responsavel/{codigoResponsavel}', [AtribuicaoDeResponsaveisController::class, 'destroy'])->name('atribuicaoDeResponsaveis.destroy');
});
