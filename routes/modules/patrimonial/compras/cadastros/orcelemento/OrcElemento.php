<?php

use App\Http\Controllers\Modules\Patrimonial\Compras\Cadastros\OrcOrcamento\OrcOrcamentoController;
use Illuminate\Support\Facades\Route;

Route::prefix('orcelemento')->group(function () {
    Route::get('/search', [OrcOrcamentoController::class, 'search'])->name('orcelemento.search');
});
