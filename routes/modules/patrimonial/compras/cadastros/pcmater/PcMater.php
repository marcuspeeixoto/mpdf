<?php

use App\Http\Controllers\Modules\Patrimonial\Compras\Cadastros\PcMater\PcMaterController;
use Illuminate\Support\Facades\Route;

Route::prefix('pcmater')->group(function () {
    Route::get('/search', [PcMaterController::class, 'search'])->name('pcmater.search');
    Route::get('/find', [PcMaterController::class, 'find'])->name('pcmater.find');
});
