<?php

use Illuminate\Support\Facades\Route;

// Rotas específicas para o módulo de conferencia
Route::prefix('relatorios')->group(function () {
    require __DIR__ . '/conferencia/conferencia.php';
});
