<?php

use App\Http\Controllers\AuditController;
use App\Http\Controllers\Components\AutocompleteController;
use App\Http\Controllers\IptuFotosController;
use App\Http\Controllers\Modules\Patrimonial\Compras\Cadastros\PcMater\PcMaterController;
use App\Http\Controllers\Modules\Patrimonial\Compras\Cadastros\PerfilAprovacaoSolicitacaoCompras\PerfilAprovacaoSolicitacaoComprasController;
use App\Http\Controllers\Modules\Patrimonial\Compras\Procedimentos\PlanoDeContratacao\PlanoDeContratacaoController;
use App\Http\Controllers\Modules\Patrimonial\Compras\Procedimentos\PlanoDeContratacao\PlanoDeContratacaoItensController;
use App\Http\Controllers\Modules\Patrimonial\Licitacoes\Cadastros\IdentificacaoResponsaveisLicitacao\IdentificacaoResponsaveisLicitacaoController;
use App\Http\Controllers\Modules\Regulacao\VeiculoDestinoController;
use App\Http\Controllers\Modules\Patrimonial\Licitacoes\Procedimentos\AnularLicitacoes\AnularLicitacoesController;
use App\Http\Controllers\RedesimController;
use App\Http\Controllers\RegulacaoTFDController;
use \App\Http\Controllers\RegulacaoAgendamentosController;
use App\Http\Controllers\Modules\Patrimonial\Licitacoes\Procedimentos\JulgamentoPorLance\FaseDeLances\FaseDeLancesController;
use App\Http\Controllers\Modules\Patrimonial\Licitacoes\Procedimentos\Licitacoes\LicitacoesController;
use App\Http\Controllers\Modules\Patrimonial\Licitacoes\Procedimentos\RevogarLicitacoes\RevogarLicitacoesController;
use App\Http\Controllers\Modules\Protocolo\CgmController;
use App\Http\Controllers\RegulacaoVeiculoController;
use Illuminate\Support\Facades\Route;

Route::get('pwa/imagem/{filename}', function ($filename) {

    $path = 'imagens/files/' . $filename;

    if (!file_exists($path)) {
        abort(404);
    }
    return response()->file($path);
});

Route::group(['prefix' => 'pwa'], function () {

    Route::get('/regulacao/lista/prioridades', [ RegulacaoTFDController::class, 'index' ]);
    Route::get('/regulacao/acompanhamento', [ RegulacaoAgendamentosController::class, 'index' ]);
    Route::post('/regulacao/acompanhamento/consulta', [ RegulacaoAgendamentosController::class, 'consulta' ])->name('consulta.pedidotfd');
    Route::get('/tfd/pdf/{dl_pedido}', [RegulacaoAgendamentosController::class, 'gerarPedido'])->name('consulta.pdf.pedido');
    Route::get('/tfd/regular/', [RegulacaoAgendamentosController::class, 'regular'])->name('regular.pedido');
    Route::post('/pedidos/pesquisar', [RegulacaoAgendamentosController::class, 'pesquisar'])->name('pedidos.pesquisar');
    Route::post('/pedidos/confirmar', [RegulacaoAgendamentosController::class, 'confirmar'])->name('pedidos.confirmar');
    Route::get('/relatorio/regulados', [RegulacaoAgendamentosController::class, 'regulados'])->name('relatorio.regulados');
    Route::get('/relatorio/nao-regulados', [RegulacaoAgendamentosController::class, 'naoRegulados'])->name('relatorio.nao_regulados');

});


Route::group(['middleware' => ['legacySession', 'authEcidadeUser', 'auth.basic'], 'prefix' => 'web'], function () {
    Route::get('/welcome', function () {
        return view('modelo');
    })->name('welcome');
    Route::post('iptufoto/upload', [IptuFotosController::class, 'upload'])->name('iptufotos-upload');
    Route::get('iptufoto/list/{matric}', [IptuFotosController::class, 'list'])->name('iptufotos-list');
    Route::post('iptufoto/update', [IptuFotosController::class, 'update'])->name('iptufotos-update');
    Route::delete('iptufoto/delete/{id}/{matric}', [IptuFotosController::class, 'delete'])->name('iptufotos-delete');
    Route::get('iptufoto/show/{id}', [IptuFotosController::class, 'show'])->name('iptufotos-show');

    //audit
    Route::get('/audits', [AuditController::class, 'index'])->name('audits.index');

    //redesim
    Route::group(['prefix' => 'redesim'], function () {
        Route::post('/companiesReport', [RedesimController::class, 'companiesReport'])
            ->name('redesim.companies.report');
        Route::get('/alvara', [RedesimController::class, 'alvara'])
            ->name('redesim.alvara');
        Route::post('/alvara/create', [RedesimController::class, 'create'])
            ->name('redesim.alvara.create');
    });

    require base_path('routes/modules/patrimonial/patrimonial.php');
    require base_path('routes/modules/configuracao/configuracao.php');

    Route::prefix('datagrid')->group(function () {
        Route::get('/get-liclicita', [FaseDeLancesController::class, 'getLiclicita'])->name('datagrid.getLiclicita');
        Route::get('/get-liclicita-item', [FaseDeLancesController::class, 'getLiclicitaItens'])->name('datagrid.getLiclicitaItens');
        Route::get('/get-licresp', [IdentificacaoResponsaveisLicitacaoController::class, 'getLicresp'])->name('datagrid.getLicresp');
        Route::get('/get-cgm', [CgmController::class, 'getCgm'])->name('datagrid.getCgm');
        Route::get('/get-tramite-perfil', [PerfilAprovacaoSolicitacaoComprasController::class, 'getTramitePerfil'])->name('datagrid.getTramitePerfil');
        Route::get('/get-tramite-cgm', [PerfilAprovacaoSolicitacaoComprasController::class, 'getTramiteCgm'])->name('datagrid.getTramiteCgm');
        Route::get('/get-plano-contratacao', [PlanoDeContratacaoController::class, 'getPlanoContratacao'])->name('datagrid.getPlanoContratacao');
        Route::get('/get-plano-contratacao-itens/{mpc01_codigo}', [PlanoDeContratacaoItensController::class, 'getPlanoContratacaoItens'])->name('datagrid.getPlanoContratacaoItens');
        Route::get('/get-pc-mater', [PcMaterController::class, 'getPcMater'])->name('datagrid.getPcMater');
        Route::get('/get-revogacoes', [RevogarLicitacoesController::class, 'getRevogacoes'])->name('datagrid.getRevogacoes');
        Route::get('/get-anulacoes', [AnularLicitacoesController::class, 'getAnulacoes'])->name('datagrid.getAnulacoes');
        Route::get('/get-licitacoes', [LicitacoesController::class, 'getLicitacoes'])->name('datagrid.getLicitacoes');
    });

    Route::prefix('regulacao')->group(function () {
        Route::get('/relatorio/pedidos', [ RegulacaoTFDController::class, 'relatorioPedidos' ]);
        Route::get('/procedimentos/buscar', [ RegulacaoTFDController::class, 'buscaProcedimentos' ]);
        Route::get('/especialidades/buscar', [ RegulacaoTFDController::class, 'buscaEspecialidades' ]);
        Route::get('/prestadoras/buscar', [ RegulacaoTFDController::class, 'buscarPrestadoras' ]);
        Route::get('/relatorio/pedidos/emitir', [ RegulacaoTFDController::class, 'emitirRelatorioPedidos' ]);
        Route::get('/veiculo/saida', [ RegulacaoVeiculoController::class, 'index' ]);
        Route::get('/cgs/lista', [ RegulacaoVeiculoController::class, 'cgsLista' ]);
        Route::get('/cgs/emitir', [ RegulacaoVeiculoController::class, 'emitirRelatorioCGS' ]);
        Route::get('/veiculos/cgs/buscar', [ RegulacaoVeiculoController::class, 'buscarCGS' ])->name('regulacao.veiculos.cgs.buscar');
        Route::get('/veiculos/solicitacoes', [ VeiculoDestinoController::class, 'index' ])->name('regulacao.veiculos.solicitacoes');
        Route::get('/veiculos/lista', [ RegulacaoVeiculoController::class, 'listaSaidas' ])->name('regulacao.veiculos.lista');
        Route::get('/veiculos/saidas', [RegulacaoVeiculoController::class, 'saidas'])->name('regulacao.veiculos.saidas');
        Route::get('/destinos/buscar', [ RegulacaoVeiculoController::class, 'buscarDestinos' ])->name('regulacao.veiculos.destinos');
        Route::get('/motoristas/buscar', [ RegulacaoTFDController::class, 'buscarMotorista' ])->name('regulacao.motoristas.buscar');
        Route::get('/veiculos/destinos/buscar', [ VeiculoDestinoController::class, 'buscarSaidas' ])->name('regulacao.veiculos.buscar.saidas');
        Route::get('/veiculos/destino/show', [VeiculoDestinoController::class, 'show' ])->name('regulacao.veiculos.destino.show');
        Route::get('/veiculos/destino/create', [VeiculoDestinoController::class, 'create' ])->name('regulacao.veiculos.destino.create');
        Route::get('/veiculos/passageiros/{veiculoDestino}/create', [VeiculoDestinoController::class, 'passageiroCreate' ])->name('regulacao.veiculos.passageiros.create');
        Route::post('/veiculos/passageiros/store', [VeiculoDestinoController::class, 'passageiroStore' ])->name('regulacao.veiculos.passageiros.store');
        Route::get('/veiculos/passageiros/{passageiro}/edit', [ VeiculoDestinoController::class, 'passageiroEdit' ])->name('regulacao.veiculos.passageiros.edit');
        Route::put('/veiculos/passageiros/{passageiro}/update', [ VeiculoDestinoController::class, 'passageiroUpdate' ])->name('regulacao.veiculos.passageiros.update');
        Route::delete('/veiculos/destino/{passageiroVeiculo}', [VeiculoDestinoController::class, 'excluirPassageiro' ])->name('regulacao.veiculos.destino.delete');
        Route::post('/veiculos/destinos/store', [VeiculoDestinoController::class, 'store' ])->name('regulacao.veiculos.destinos.store');
        Route::put('/veiculos/destinos/update', [VeiculoDestinoController::class, 'update' ])->name('regulacao.veiculos.destinos.update');
        Route::post('/veiculos/viagem/store', [VeiculoDestinoController::class, 'storeViagem' ])->name('regulacao.veiculos.viagem.store');
        Route::get('/veiculos/viagens/create', [VeiculoDestinoController::class, 'createViagem' ])->name('regulacao.veiculos.viagens.create');
        Route::put('/veiculos/viagem/{veiculodestino}/update', [VeiculoDestinoController::class, 'updateViagem' ])->name('regulacao.veiculos.viagem.update');
        Route::delete('/veiculos/viagens/{veiculoDestino}', [VeiculoDestinoController::class, 'excluirViagem' ])->name('regulacao.veiculos.viagens.delete');
        Route::get('/veiculos/destinos/{veiculoDestino}/edit', [VeiculoDestinoController::class, 'edit'])->name('regulacao.veiculo.destinos.edit');
        Route::get('/veiculos/capacidade/{destino}/{veiculo}',[VeiculoDestinoController::class, 'capacidadeVeiculo'])->name('regulacao.veiculos.capacidade');
        Route::get('/veiculos/passageiros/{viagem}', [VeiculoDestinoController::class, 'passageiros'])->name('regulacao.veiculos.passageiros');
    });

    Route::get('/autocomplete/{tabela}/{campoId}/{campoDescr}', [AutocompleteController::class, 'buscar'])->name('autocomplete.buscar');

});

Route::fallback(function () {
    abort(404);
});
