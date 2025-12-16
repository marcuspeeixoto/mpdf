<?php

use App\Http\Controllers\Modules\Protocolo\CgmController;
use Illuminate\Support\Facades\Route;

Route::prefix('cgm')->group(function () {
    Route::get('/find', [CgmController::class, 'find'])->name('cgm.find');
    Route::get('/get-cgms', [CgmController::class, 'getCgms'])->name('cgm.getCgms');
    Route::get('/get-cgms-login', [CgmController::class, 'getCgmsLogin'])->name('cgm.getCgmsLogin');
    Route::get('/search-cgms-login', [CgmController::class, 'searchCgmsLogin'])->name('cgm.searchCgmsLogin');
    Route::get('/find-login', [CgmController::class, 'findLogin'])->name('cgm.findLogin');
});
