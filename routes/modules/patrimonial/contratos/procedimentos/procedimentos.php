<?php

use Illuminate\Support\Facades\Route;

// Rotas específicas para o módulo de procedimentos
Route::prefix('procedimentos')->group(function () {
    require __DIR__ . '/atribuicaoDeResponsaveis/atribuicaoDeResponsaveis.php';
});
