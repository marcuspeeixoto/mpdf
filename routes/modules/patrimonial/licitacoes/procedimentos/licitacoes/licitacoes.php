<?php

use App\Http\Controllers\Modules\Patrimonial\Licitacoes\Procedimentos\Licitacoes\LicitacoesController;
use Illuminate\Support\Facades\Route;

Route::prefix('licitacoes')->group(function(){
    Route::get('/get', [LicitacoesController::class, 'get'])->name('Licitacoes.get');
});
