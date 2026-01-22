<?php

use App\Http\Controllers\Modules\Patrimonial\Compras\Cadastros\PcSubGrupo\PcSubGrupoController;
use Illuminate\Support\Facades\Route;

Route::prefix('sub-grupo')->group(function () {
    Route::get('/get-list-pc-sub-grupo', [PcSubGrupoController::class, 'getListPcSubGrupo'])->name('subgrupo.getListPcSubGrupo');
    Route::get('/search', [PcSubGrupoController::class, 'search'])->name('subgrupo.search');
    Route::get('/find', [PcSubGrupoController::class, 'find'])->name('subgrupo.find');
});
