<?php

use App\Domain\Patrimonial\Licitacao\Controller\LicitarDigitalController;
use App\Http\Controllers\SicomLicitacaoController;
use Illuminate\Support\Facades\Route;

// Rotas específicas para o modulo de procedimentos
Route::prefix('procedimentos')->group(function () {
    require __DIR__ . '/julgamentoPorLance/julgamentoPorLance.php';
    require __DIR__ . '/revogarLicitacoes/revogarLicitacoes.php';
    require __DIR__ . '/licitacoes/licitacoes.php';
    require __DIR__ . '/anularLicitacoes/anularLicitacoes.php';

    Route::post('sicom/getProcessos', [SicomLicitacaoController::class, 'getProcessos'])->name('getProcessos');
    Route::post('sicom/validacaoCadastroInicial', [SicomLicitacaoController::class, 'validacaoCadastroInicial'])->name('validacaoCadastroInicial');
    Route::post('sicom/validacaoFornecedoresHabilitados', [SicomLicitacaoController::class, 'validacaoFornecedoresHabilitados'])->name('validacaoFornecedoresHabilitados');
    Route::post('sicom/getCodigoRemessa', [SicomLicitacaoController::class, 'getCodigoRemessa'])->name('getCodigoRemessa');
    Route::post('sicom/gerarArquivos', [SicomLicitacaoController::class, 'gerarArquivos'])->name('gerarArquivos');
    Route::post('sicom/salvarRemessa', [SicomLicitacaoController::class, 'salvarRemessa'])->name('salvarRemessa');
    Route::post('envioLicitar', [LicitarDigitalController::class, 'envioLicitar'])->name('envioLicitar');
    Route::post('resultadoLicitar', [LicitarDigitalController::class, 'resultadoLicitar'])->name('resultadoLicitar');
    Route::post('getParam', [LicitarDigitalController::class, 'getParam'])->name('getParam');
    Route::post('sicom/validacaoParecer', [SicomLicitacaoController::class, 'validacaoParecer'])->name('validacaoParecer');

});
