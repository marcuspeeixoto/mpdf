<?php

use App\Http\Controllers\Modules\Patrimonial\Licitacoes\Relatorios\Conferencia\TermosAVencerController;
use Illuminate\Support\Facades\Route;

// Rotas específicas para o módulo de relatorios
Route::prefix('termos-a-vencer')->group(function () {
    Route::get('/', [TermosAVencerController::class, 'index'])->name('termos-a-vencer.index');
    Route::get('/listar-cgm', [TermosAVencerController::class, 'getCgm'])->name('termos-a-vencer.getCgm');
    Route::get('/gerar-relatorio', [TermosAVencerController::class, 'gerarRelatorio'])->name('termos-a-vencer.gerarRelatorio');
    Route::get('/get-cgm', [TermosAVencerController::class, 'getCgms'])->name('termos-a-vencer.getCgms');
});
