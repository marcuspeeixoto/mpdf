<?php

use Illuminate\Support\Facades\Route;

// Rotas específicas para o módulo de cadastros
Route::prefix('cadastros')->group(function () {
    require __DIR__ . '/identificacaoResponsaveisLicitacao/identificacaoResponsaveisLicitacao.php';
});
