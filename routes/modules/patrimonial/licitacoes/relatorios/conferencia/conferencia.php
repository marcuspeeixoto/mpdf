<?php

use Illuminate\Support\Facades\Route;

// Rotas específicas para o módulo de conferencia
Route::prefix('conferencia')->group(function () {
    require __DIR__ . '/termosAVencer/termosAVencer.php';
});
