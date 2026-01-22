<?php

use App\Http\Controllers\Modules\Patrimonial\Licitacoes\Procedimentos\AnularLicitacoes\AnularLicitacoesController;
use Illuminate\Support\Facades\Route;

Route::prefix('anular-licitacoes')->group(function(){
    Route::get('/', [AnularLicitacoesController::class, 'index'])->name('AnularLicitacoes.index');
    Route::post('/create', [AnularLicitacoesController::class, 'store'])->name('AnularLicitacoes.store');
    Route::get('/get', [AnularLicitacoesController::class, 'get'])->name('AnularLicitacoes.get');
    Route::post('/update', [AnularLicitacoesController::class, 'update'])->name('AnularLicitacoes.update');
    Route::post('/delete', [AnularLicitacoesController::class, 'delete'])->name('AnularLicitacoes.delete');
    Route::post('/upload-anexo', [AnularLicitacoesController::class, 'uploadAnexo'])->name('AnularLicitacoes.uploadAnexo');
    Route::get('/get-anexos', [AnularLicitacoesController::class, 'getAnexos'])->name('AnularLicitacoes.getAnexos');
    Route::get('/download-anexo', [AnularLicitacoesController::class, 'downloadAnexo'])->name('AnularLicitacoes.downloadAnexo');
    Route::get('/delete-anexo', [AnularLicitacoesController::class, 'deleteAnexo'])->name('AnularLicitacoes.deleteAnexo');
});
