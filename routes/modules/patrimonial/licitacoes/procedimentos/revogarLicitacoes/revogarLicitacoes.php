<?php

use App\Http\Controllers\Modules\Patrimonial\Licitacoes\Procedimentos\RevogarLicitacoes\RevogarLicitacoesController;
use Illuminate\Support\Facades\Route;

Route::prefix('revogar-licitacoes')->group(function(){
    Route::get('/', [RevogarLicitacoesController::class, 'index'])->name('RevogarLicitacoes.index');
    Route::post('/create', [RevogarLicitacoesController::class, 'store'])->name('RevogarLicitacoes.store');
    Route::get('/get', [RevogarLicitacoesController::class, 'get'])->name('RevogarLicitacoes.get');
    Route::post('/update', [RevogarLicitacoesController::class, 'update'])->name('RevogarLicitacoes.update');
    Route::post('/delete', [RevogarLicitacoesController::class, 'delete'])->name('RevogarLicitacoes.delete');
    Route::post('/upload-anexo', [RevogarLicitacoesController::class, 'uploadAnexo'])->name('RevogarLicitacoes.uploadAnexo');
    Route::get('/get-anexos', [RevogarLicitacoesController::class, 'getAnexos'])->name('RevogarLicitacoes.getAnexos');
    Route::get('/download-anexo', [RevogarLicitacoesController::class, 'downloadAnexo'])->name('RevogarLicitacoes.downloadAnexo');
    Route::get('/delete-anexo', [RevogarLicitacoesController::class, 'deleteAnexo'])->name('RevogarLicitacoes.deleteAnexo');
});
