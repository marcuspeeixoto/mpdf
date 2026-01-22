<?php

use Illuminate\Support\Facades\Route;

// Rotas específicas para o módulo de cadastros
Route::prefix('cadastros')->group(function () {
    require __DIR__ . '/perfilAprovacaoSolicitacaoCompras/perfilAprovacaoSolicitacaoCompras.php';
    require __DIR__ . '/pcmater/PcMater.php';
    require __DIR__ . '/subgrupo/SubGrupo.php';
    require __DIR__ . '/orcelemento/OrcElemento.php';
});
