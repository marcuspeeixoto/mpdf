<?php

use App\DTOs\Empenho\EmpautorizaDTO;
use App\Models\Empenho\EmpAutoriza;
use App\Models\Financeiro\Empenho\Empauthist;
use App\Models\Financeiro\Empenho\Empautitem;
use App\Repositories\Configuracao\AssinaturaDigitalAssinatesRepository;
use App\Repositories\Contabilidade\CondataconfRepository;
use App\Repositories\Patrimonial\Compras\PcParamRepository;
use App\Repositories\Patrimonial\Protocolo\CgmRepository;
use App\Services\Configuracao\Empenho\EmpAutorizaService;
use App\Services\Financeiro\EmpEmpenhoService;
use App\Services\Financeiro\Empenho\EmpauthistService;
use App\Services\Financeiro\Empenho\EmpautidotService;
use App\Services\Financeiro\Empenho\EmpautitemService;
use App\Services\Financeiro\Empenho\EmpefdreinfService;
use App\Services\Financeiro\Empenho\EmpelementoService;
use App\Services\Financeiro\Empenho\EmpempautService;
use App\Services\Financeiro\Empenho\EmpempenhonlService;
use App\Services\Financeiro\Empenho\EmpemphistService;
use App\Services\Financeiro\Empenho\EmpempitemService;
use App\Services\Financeiro\Empenho\EmpparametroService;
use App\Services\Financeiro\Empenho\EmpparamnumService;
use App\Services\Financeiro\Empenho\OperacaodecreditoService;
use App\Services\Financeiro\Orcamento\OrcdotacaoService;
use App\Services\Patrimonial\compras\PcmaterService;
use App\Services\Sicom\InfocomplementaresinstitService;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Event;

require_once('libs/db_stdlib.php');
require_once('libs/db_utils.php');
require_once('libs/db_app.utils.php');
require_once('libs/db_conecta.php');
require_once('libs/db_sessoes.php');
require_once('dbforms/db_funcoes.php');
require_once('libs/JSON.php');
require_once(Modification::getFile("classes/empenho.php"));

$oJson = new services_json();
$oParam = $oJson->decode(str_replace("\\","",$_POST["json"]));
$oRetorno = new stdClass();
$oRetorno->status = 200;
$oRetorno->message = '';

$orcdotacaoService   = new OrcdotacaoService;
$empparametroService = new EmpparametroService;

switch($oParam->exec) {
    case 'getInfoItem':

        $pcmaterService = new PcmaterService;
        $clpcmater = new cl_pcmater;
        $aItemStatus = $pcmaterService->buscarItemERecurso($oParam->item, db_getsession('DB_anousu'));

        if ($aItemStatus['status'] === true) {

            foreach ($aItemStatus['dados'] as $item) {

                $oRetorno->eleitens[] = $item;

                $chave = $item->elemento;
                $oRetorno->elementos[$chave] = [
                    'elemento'      => $item->estrutural,
                    'elementoDescr' => $item->descr,
                ];
            }

            $oRetorno->message = 'Dados encontrados.';
        } else {
            $oRetorno->status = 500;
            $oRetorno->message = $aDados['message'];
        }
    break;

    case 'verificaDotacao':

        $assinaturaDigital = new AssinaturaDigitalAssinatesRepository();
        $cgmRepository = new CgmRepository();

        $iExercicio = db_getsession('DB_anousu');
        $iInstituicao = db_getsession('DB_instit');

        $aParametrosRetorno = $empparametroService->buscarPorExercicio($iExercicio);

        if ($aParametrosRetorno['status'] === true) {
            $oParametros = $aParametrosRetorno['dados'][0];
            $oRetorno->parametroOrdenador = $oParametros->buscarordenadores;
        }
        
        if ($oParametros->buscarordenadores === 1) {
            $oRetorno->ordenador = $cgmRepository->buscarOrdenadorDespesaPorDotacao($oParam->dotacao, $iInstituicao, $iExercicio)[0];
        } else if ($oParametros->buscarordenadores === 2) {
            $oRetorno->assinantes = $assinaturaDigital->getAssinantesPorDotacao($oParam->dotacao, $iExercicio, 0, Carbon::parse(db_getsession('DB_datausu'))->format('Y-m-d'), 1);
        }     

        $aDotacaoStatus = $orcdotacaoService->buscarDotacaoAno($oParam->dotacao, $iExercicio);

        if ($aDotacaoStatus['status'] === true) {
            $oDotacao = $aDotacaoStatus['dados'];

            $aFontesEmenda = [
                '551000', '552000', '553000', 
                '569000', '570000', '571000', 
                '576000', '576001', '600000', 
                '601000', '602000', '603000', 
                '621000', '631000', '632000', 
                '660000', '661000', '665000', 
                '700000', '700007', '701000', 
                '710000', '706000' 
            ];        
    
            $oRetorno->lEmendaParlamentar = in_array(substr($oDotacao->codigo, 1, 6), $aFontesEmenda);
            $oRetorno->lEmendaIndividual = in_array(substr($oDotacao->codigo, 1, 6), ['706000']);
            $oRetorno->lEmendaIndividualEBancada = in_array(substr($oDotacao->codigo, 1, 6), ['710000']);
            $oRetorno->lEsferaEmendaParlamentar = substr($oDotacao->codigo, 1, 6) === '665000' ? true: false;

            $aFontesConvenio = [
                '15700000', '16310000', '17000000', 
                '16650000', '17130070', '15710000', 
                '15720000', '15750000', '16320000', 
                '16330000', '16360000', '17010000', 
                '17020000', '17030000'
            ];

            $oRetorno->lConvenio = in_array($oDotacao->codigo, $aFontesConvenio);
            
            $sDataSaldo = $oParam->dataempenho;
            $iExercicio = substr($oParam->dataempenho, 0, 4);

            $rsSaldoDotacao = db_dotacaosaldo(8,2,2,"true","o58_coddot = {$oParam->dotacao}" ,$iExercicio, $sDataSaldo, $sDataSaldo) ;

            $oSaldoDotacao = db_utils::fieldsMemory($rsSaldoDotacao, 0);

            $oRetorno->saldo = $oSaldoDotacao->atual_menos_reservado;

        } else {
            $oRetorno->status = 500;
            $oRetorno->message = $aDados['message'];
        }

    break;

    case 'emitirEmpenhos':

        $cgmRepository          = new CgmRepository;
        $pcParamRepository      = new PcParamRepository;
        $empautorizaService     = new EmpAutorizaService;
        $empauthistService      = new EmpauthistService;
        $empautitemService      = new EmpautitemService;
        $empautidotService      = new EmpautidotService;
        $empempenhoService      = new EmpEmpenhoService;  
        $empparamnumService     = new EmpparamnumService;
        $empempenhoService      = new EmpEmpenhoService;
        $empempitemService      = new EmpempitemService;
        $empelementoService     = new EmpelementoService;
        $empemphistService      = new EmpemphistService;
        $empempautService       = new EmpempautService;
        $empempenhonlService    = new EmpempenhonlService;
        $condataconfRepository  = new CondataconfRepository;
        $empefdreinfService     = new EmpefdreinfService;
        $operacaocreditoService = new OperacaodecreditoService;

        $sDataEmpenho = $oParam->dataempenho;
        $iAnoEmpenho = Carbon::parse($sDataEmpenho)->year;
        $oDataUsu = Carbon::parse(db_getsession('DB_datausu'));
        $sDataUsu = $oDataUsu->toDateString();
        $iAnoUsu  = $oDataUsu->year;
        $iExercicio = (int) db_getsession("DB_anousu");
        $iInstituicao = db_getsession("DB_instit");

        $aCredores           = explode(',', $oParam->credores);
        $iQuantidadeEmpenho  = count($aCredores);
        $iCodigoEmpenho      = $oParam->codigoempenho;
        $iTipoCompra         = $oParam->tipocompra;
        $sTipoEmpenho        = $oParam->tipoempenho;
        $iOrdenador          = $oParam->ordenador;
        $sResumo             = $oParam->resumo;
        $sInfoOp             = $oParam->infoop;
        $iItem               = $oParam->item;
        $iCodElemento        = $oParam->codele;
        $sElemento           = $oParam->elemento;
        $iUnidade            = $oParam->unidade;
        $iQuantidade         = $oParam->quantidade;
        $fValorUnidade       = $oParam->valorunidade;
        $fValorTotal         = $oParam->valortotal;
        $lControlaQuantidade = $oParam->controlaquantidade;
        $iDotacao            = $oParam->dotacao;
        $iEmenda             = $oParam->emendapalamentar;
        $iEsfera             = $oParam->esferaemenda;
        $iConvenio           = $oParam->convenio;
        $iDivida             = $oParam->divida;
        $sSentenca           = $oParam->sentenca;
        $iTipoDespesa        = $oParam->tipodespesa;
        $iReinfCessao        = $oParam->reinfcessao;
        $iEmendaImpositiva   = $oParam->emendaimpositiva;
        $iReinfCno           = $oParam->reinfcno;
        $iReinfNumeroCno     = $oParam->reinfnumcno;
        $iReinfPrestacaoServ = $oParam->reinfprestserv;
        $iReinfCprb          = $oParam->reinfcprb;
        $iReinfTipoServ      = $oParam->reinftiposerv;
        $iReinfAquisicaoRural= $oParam->reinfaquisicaorural;
        $iReinfOptaCp        = $oParam->reinfoptacp;
        $iHistorico          = $oParam->historico ?? 0;
        $iTipoAutorizacao    = 1;
        $sConcarPeculiar     = '000';
        $iGestaut            = 0;
        $iIdUsuario          = db_getsession("DB_id_usuario");
        $iDepartamento       = db_getsession("DB_coddepto");
        $fTotalEmpenhos      = $iQuantidadeEmpenho * $fValorTotal;

        $dataPeriodoContabil = $condataconfRepository->getEncerramentoPatrimonial($iExercicio, $iInstituicao, ['c99_data as data_encerramento'])->data_encerramento;
        
        if ($dataPeriodoContabil >= $sDataEmpenho) {
            $oRetorno->status = 500;
            $sMsgRetorno = "Periodo Contabil Encerrado!";
            $oRetorno->message = mb_convert_encoding($sMsgRetorno, 'UTF-8', 'ISO-8859-1');
            break;
        }

        if ($iExercicio !== $iAnoUsu) {
            $oRetorno->status = 500;
            $sMsgRetorno = "Ano da Sessão ($iExercicio) diferente do Ano da Data Atual ($sDataUsu)!";
            $oRetorno->message = mb_convert_encoding($sMsgRetorno, 'UTF-8', 'ISO-8859-1');
            break;
        }

        if ($sDataEmpenho > $sDataUsu) {
            $oRetorno->status = 500;
            $sMsgRetorno = "A data do empenho não pode ser posterior a data do sistema!";
            $oRetorno->message = mb_convert_encoding($sMsgRetorno, 'UTF-8', 'ISO-8859-1');
            break;
        }

        if ($iAnoEmpenho !== $iExercicio) {
            $oRetorno->status = 500;
            $sMsgRetorno = "A ano do empenho não pode ser diferente do ano do sistema!";
            $oRetorno->message = mb_convert_encoding($sMsgRetorno, 'UTF-8', 'ISO-8859-1');
            break;
        }

        /**
         * Verifica saldo da dotação
         */

        $rsSaldoDotacaoEmpenho = db_dotacaosaldo(8,2,2,"true","o58_coddot = {$iDotacao}" ,$iExercicio, $sDataEmpenho, $sDataEmpenho);
        $rsSaldoDotacaoAtual = db_dotacaosaldo(8,2,2,"true","o58_coddot = {$iDotacao}" ,$iExercicio, $sDataUsu, $sDataUsu);

        $oSaldoDotacaoEmpenho = db_utils::fieldsMemory($rsSaldoDotacaoEmpenho, 0);
        $oSaldoDotacaoAtual = db_utils::fieldsMemory($rsSaldoDotacaoAtual, 0);

        if (($oSaldoDotacaoEmpenho->atual_menos_reservado - $fTotalEmpenhos) < 0 
            || ($oSaldoDotacaoAtual->atual_menos_reservado - $fTotalEmpenhos) < 0)  {
            $oRetorno->status = 500;
            $sMsgRetorno = "A dotação não possui saldo disponivel para a quantidade empenhos.";
            $oRetorno->message = mb_convert_encoding($sMsgRetorno, 'UTF-8', 'ISO-8859-1');
            break;
        }
        
        /**
         * Define CO
         */

        $aDotacaoStatus = $orcdotacaoService->buscarDotacaoAno($iDotacao, $iExercicio);

        if ($aDotacaoStatus['status'] === true) {
            $oDotacao = $aDotacaoStatus['dados'];

            $oCodigoAcompanhamento = new ControleOrcamentario();
            $oCodigoAcompanhamento->setTipoDespesa($iTipoDespesa);
            $oCodigoAcompanhamento->setFonte($oDotacao->codigo);
            $oCodigoAcompanhamento->setEmendaParlamentar($iEmenda);
            $oCodigoAcompanhamento->setEsferaEmendaParlamentar($iEsfera);
            $oCodigoAcompanhamento->setDeParaFonteCompleta();
            $iCodCO = $oCodigoAcompanhamento->getCodigoParaEmpenho();
        } else {
            $oRetorno->status = 500;
            $sMsgRetorno = "Erro ao definir o CO.";
            $oRetorno->message = mb_convert_encoding($sMsgRetorno, 'UTF-8', 'ISO-8859-1');
            break;
        }

        /**
         * Verifica Codemp
         */

        if ($iCodigoEmpenho !== "") {

            $aCodEmpStatus = $empempenhoService->buscarEmpenhosPorRangeDeCodemp($iInstituicao, $iExercicio, $iCodigoEmpenho, ($iCodigoEmpenho + $iQuantidadeEmpenho - 1));
            
            if ($aCodEmpStatus['status']){
                $oRetorno->status = 500;
                $sMsgRetorno = "O intervalo das numerações de empenhos é insuficiente para quantidade de empenhos a serem emitidos.";
                $oRetorno->message = mb_convert_encoding($sMsgRetorno, 'UTF-8', 'ISO-8859-1');
                break;
            }
        } 
        
        $aErroMsg = [
            1 => "Fornecedores com débito na prefeitura",
            2 => "Credores com problema no CPF/CNPJ cadastrado",
            3 => "A data de cadastro dos seguintes CGMs são superiores a data do procedimento que está sendo realizado",
            4 => "Houve um erro ao incluir a autorização dos seguintes credores",
            5 => "Houve um erro ao incluir os registros de historico dos seguintes credores",
            6 => "Houve um erro ao incluir os registros de item dos seguintes credores",
            7 => "Dotação sem saldo para empenhar os seguintes credores",
            8 => "Houve um erro ao incluir o vinculo de autorização e dotação dos seguintes credores",
            9 => "Houve um erro na emissão do empenho",
            10 => "Número de empenho gerado para os seguintes credores ja existe",
            11 => "Problema com os parametros de empenho! Verifique!",
            12 => "Empenho dos credores fora da ordem cronológica",
            13 => "Houve um erro ao incluir os registros de elemento dos seguintes credores",
            14 => "Houve um erro ao incluir os registros de nota dos seguintes credores",
            15 => "Houve um erro ao incluir lançamento contabil.",
            16 => "Tipo de pessoa invalido para o tipo de Aquisição Rural.",
            17 => "Erro ao incluir registro de EFD-Reinf.",
            18 => "Divida selecionada não valida para o credor.",
        ];

        $aCredoresEmitidos    = [];
        $aCredoresNaoEmitidos = [];
        $aEmpenhosEmitidos    = [];
        $aRegistrosInseridos  = [];
        
        $lPessoaFisica   = false;
        $lPessoaJuridica = false;
        $lAquisicaoRuralFisica   = in_array($iReinfAquisicaoRural, ['1', '2', '4', '5', '7']);
        $lAquisicaoRuralJuridica = in_array($iReinfAquisicaoRural, ['3', '6']);

        foreach($aCredores as $sCredor){

            try{
                $oFornecedor = new fornecedor($sCredor);
                $oFornecedor->verificaBloqueioAutorizacaoEmpenho(null);

                $iStatusBloqueio = $oFornecedor->getStatusBloqueio();

                if ($iStatusBloqueio === 2) {
                    throw new \Exception($sCredor, 1);
                }

                $aParametros = $pcParamRepository->getDados($iInstituicao);

                if ($aParametros) {

                    $sStatus = $cgmRepository->verificaDebito(
                        $sCredor,
                        $oDataUsu->toDateString()
                    )[0];

                    if ($sStatus->status === "positiva" 
                        && $aParametros->pc30_fornecdeb === 3 
                        && $iStatusBloqueio !== 1) {

                        throw new \Exception($sCredor, 1);
                    }
                }

                $oCgm = $cgmRepository->getCgm($sCredor, 'z01_cgccpf as cgc');

                if ((strlen($oCgm->cgc) !== 14 
                    && strlen($oCgm->cgc) !== 11)
                    || (trim($oCgm->cgc, '0') === '')) {
                    throw new \Exception($sCredor, 2);
                }

                if ((strlen($oCgm->cgc) === 11 && $lAquisicaoRuralFisica)
                    || (strlen($oCgm->cgc) === 14 && $lAquisicaoRuralJuridica)) {
                    throw new \Exception($sCredor, 16);
                }

                $sDataCadastro = $cgmRepository->buscarDataHistoricoCgm($sCredor)[0]->datacadastro;

                if ($sDataEmpenho < $sDataCadastro) {
                    throw new \Exception($sCredor, 3);
                }

                if ($iDivida) {
                    $aOperacaoCreditoRetorno = $operacaocreditoService->validarDividaParaCredor($sElemento, $sCredor, $iDivida);

                    if ($aOperacaoCreditoRetorno['status'] === false) {
                        throw new \Exception($sCredor, 18);
                    }
                }

            }catch(\Exception $e){
                $oRetorno->status = 500;
                $sMsgRetorno = $aErroMsg[$e->getCode()]." : ".$e->getMessage();
                $oRetorno->message = mb_convert_encoding($sMsgRetorno, 'UTF-8', 'ISO-8859-1');
                break 2;
            }
        }

        foreach($aCredores as $sCredor){

            try{
                DB::beginTransaction();

                /**
                 * Emissão de Autorização
                 */

                /**
                 * Insere em Empautoriza
                 */

                $aDados = [                
                    'numcgm'          => $sCredor,
                    'login'           => $iIdUsuario,
                    'codcom'          => $iTipoCompra,
                    'valor'           => $fValorTotal,
                    'anousu'          => $iExercicio,
                    'emiss'           => $sDataEmpenho,
                    'resumo'          => $sResumo,
                    'codtipo'         => $sTipoEmpenho,
                    'instit'          => $iInstituicao,
                    'depto'           => $iDepartamento,
                    'concarpeculiar'  => $sConcarPeculiar,
                    'gestaut'         => $iGestaut,
                    'tipoautorizacao' => $iTipoAutorizacao,
                    'datainclusao'    => $oDataUsu->format('Y-m-d H:i:s'),
                ];

                $aStatusEmpautoriza = $empautorizaService->inserirEmTransaction($aDados);
                
                
                if ($aStatusEmpautoriza['status'] === false) {
                    throw new \Exception($sCredor, 4);
                }
                $oAutorizacao = $aStatusEmpautoriza['dados'];
                $iAutorizacao = $oAutorizacao->autori;
                $aRegistrosInseridos['empautorizaService'] = $aStatusEmpautoriza['dados'];

                /**
                 * Insere em Empautitem
                 */

                $aDados = [
                    'autori'  => $iAutorizacao,
                    'codhist' => $iHistorico,
                    'sequen'  => 1,
                ];
                
                $aAuthistStatus = $empauthistService->inserirEmTransaction($aDados);

                if ($aAuthistStatus['status'] === false) {
                    throw new \Exception($sCredor, 5);
                }

                $aRegistrosInseridos['empauthistService'] = $aAuthistStatus['dados'];

                $rsSaldoDotacao = db_dotacaosaldo(8,2,2,"true","o58_coddot = {$iDotacao}" ,$iExercicio, $sDataEmpenho, $sDataEmpenho) ;

                $oSaldoDotacao = db_utils::fieldsMemory($rsSaldoDotacao, 0);

                $fSaldoDotacao = (($oSaldoDotacao->atual_menos_reservado) - ($fValorTotal) );

                if($fSaldoDotacao < 0){
                    throw new \Exception($sCredor, 7);
                }

                /**
                 * Insere em Empautidot
                 */
                
                $aDados = [
                    'autori' => $iAutorizacao,
                    'coddot' => $iDotacao,
                    'anousu' => $iExercicio,
                ];

                $aAutidotStatus = $empautidotService->inserirEmTransaction($aDados);

                if ($aAutidotStatus['status'] === false) {
                    throw new \Exception($sCredor, 8);
                }

                $aRegistrosInseridos['empautidotService'] = $aAutidotStatus['dados'];

                /**
                 * Emissão de Empenho
                 */

                /**
                 * Verifica Empenho
                 */

                $aVerificacao = $empempenhoService->verificaLancamento($iAutorizacao, $sDataEmpenho);

                if ($aVerificacao['status'] === false) {
                    throw new \Exception($sCredor, 9);
                }

                /**
                 * Instancia Parametros
                 */

                $aParametrosStatus = $empparametroService->buscarPorExercicio($iExercicio);

                if ($aParametrosStatus['status'] === true) {
                    $aParametros = $aParametrosStatus['dados'][0];
                } else {
                    throw new \Exception('', 11);
                }

                /**
                 * Verifica CodEmp
                 */

                if ($iCodigoEmpenho === '' || $iCodigoEmpenho === null) {
                    $aParamnumStatus = $empparamnumService->buscarPorExercicio($iExercicio, $iInstituicao);
                    
                    if ($aParamnumStatus['status'] === true) {
                        $aParamnum = $aParamnumStatus['dados'][0];
                        $iCodigoEmpenho = $aParamnum->codemp + 1;
            
                    } else {
                        if ($aParametros) {
                            $iCodigoEmpenho = $aParametros->codemp + 1;
            
                            $aParametrosAtualizadosStatus = $empparametroService->atualizar($iExercicio, ['codemp' => $iCodigoEmpenho]);
            
                            if ($aParametrosAtualizadosStatus['status'] === false) {
                                throw new \Exception('', 11);
                            }
                        } else {
                            throw new \Exception('', 11);
                        }
                    }
                }

                if ($empempenhoService->buscarPorCodigo($iCodigoEmpenho, $iExercicio)['status'] === true) {
                    throw new \Exception($sCredor, 10);
                }

                $aParamnumStatus = $empparamnumService->atualizar($iExercicio, $iInstituicao, ['codemp' => $iCodigoEmpenho]);

                if ($aParamnumStatus === false) {
                    throw new \Exception('', 11);
                }

                /**
                 * Verifica se empenho esta fora da cronologia:
                 */
                if($aParametros->empordemcron === false){
                    
                    $aCronologiaStatus = $empempenhoService->buscarCronologiaEmpenho($iCodigoEmpenho, $iInstituicao, $iExercicio);
                    if ($aCronologiaStatus['status'] === true) {
                        $oCronologia = $aCronologiaStatus['dados'];

                        if (($oCronologia->data_maior && $oCronologia->data_maior < $sDataEmpenho) 
                        || ($oCronologia->data_menor && $oCronologia->data_menor > $sDataEmpenho)) {
                            throw new \Exception($sCredor, 12);
                        }
                    }
                }

                /**
                 * Insere em Empempenho
                 */

                $aDados = [
                    'anousu'            => $iExercicio,
                    'coddot'            => $iDotacao,
                    'numcgm'            => $sCredor,
                    'numcgmordenador'   => $iOrdenador,
                    'emiss'             => $sDataEmpenho,
                    'vencim'            => $sDataEmpenho,
                    'id_usuario'        => $iIdUsuario,
                    'vlremp'            => $fValorTotal,
                    'salant'            => $oSaldoDotacao->atual,
                    'vlrliq'            => '0',
                    'vlrpag'            => '0',
                    'vlranu'            => '0',
                    'vlrorc'            => $oSaldoDotacao->dot_ini,
                    'codcom'            => $iTipoCompra,
                    'codtipo'           => $sTipoEmpenho,
                    'resumo'            => $sResumo,
                    'informacaoop'      => $sInfoOp,
                    'instit'            => $iInstituicao,
                    'concarpeculiar'    => $sConcarPeculiar,
                    'codco'             => $iCodCO,
                    'codemp'            => $iCodigoEmpenho,
                    'dividaconsolidada' => $iDivida,
                    'datasentenca'      => $sSentenca,
                    'numconvenio'       => $iConvenio,
                    'emendaparlamentar' => $iEmenda,
                    'tipodespesa'       => $iTipoDespesa,
                    'esferaemendaparlamentar' => $iEsfera,
                    'emendaimpositiva'  => $iEmendaImpositiva,
                ];

                $aEmpempenhoStatus = $empempenhoService->inserirEmTransaction($aDados);
                
                if($aEmpempenhoStatus['status'] === false) {
                    throw new \Exception($sCredor, 9);
                } else {
                    $oEmpempenho = $aEmpempenhoStatus['dados'];
                    $sNumeroEmpenho = $oEmpempenho->numemp;
                    $aRegistrosInseridos['empempenhoService'] = $oEmpempenho;
                }

                /**
                 * Insere em Empempitem
                 */

                $aDados = [
                    'numemp'            => $sNumeroEmpenho,
                    'item'              => $iItem,
                    'quant'             => $iQuantidade,
                    'vltot'             => $fValorTotal,
                    'vlrun'             => $fValorUnidade,
                    'servicoquantidade' => $lControlaQuantidade,
                    'codele'            => $iCodElemento,
                    'sequen'            => 1,
                ];

                $aEmpempitemStatus = $empempitemService->inserirEmTransaction($aDados);

                if($aEmpempenhoStatus['status'] === false) {
                    throw new \Exception($sCredor, 6);
                }

                $aRegistrosInseridos['empempitemService'] = $aEmpempitemStatus['dados'];

                /**
                 * Insere em Empelemento
                 */

                $aDados = [
                    'numemp' => $sNumeroEmpenho,
                    'codele' => $iCodElemento,
                    'vlremp' => $fValorTotal
                ];

                $aEmpelementoStatus = $empelementoService->inserirEmTransaction($aDados);
                
                if($aEmpelementoStatus['status'] === false) {
                    throw new \Exception($sCredor, 13);
                }
                
                $aRegistrosInseridos['empelementoService'] = $aEmpelementoStatus['dados'];

                /**
                 * Insere em Empemphist
                 */

                $aDados = [
                    'numemp'  => $sNumeroEmpenho,
                    'codhist' => $iHistorico,
                ];

                $aEmpemphistStatus = $empemphistService->inserirEmTransaction($aDados);

                if($aEmpemphistStatus['status'] === false) {
                    throw new \Exception($sCredor, 5);
                }

                $aRegistrosInseridos['empemphistService'] = $aEmpemphistStatus['dados'];

                /**
                 * Insere em Empempaut
                 */

                $aDados = [
                    'numemp' => $sNumeroEmpenho,
                    'autori' => $iAutorizacao,
                ];

                $aEmpempautStatus = $empempautService->inserirEmTransaction($aDados);

                if($aEmpempautStatus['status'] === false) {
                    throw new \Exception($sCredor, 4);
                }
              
                $aRegistrosInseridos['empempautService'] = $aEmpempautStatus['dados'];

                /**
                 * Insere em Empautitem
                 */

                $aDados = [
                    'autori'            => $iAutorizacao,
                    'item'              => $iItem,
                    'quant'             => $iQuantidade,
                    'codele'            => $iCodElemento,
                    'vlrun'             => $fValorUnidade,
                    'marca'             => '',
                    'unid'              => $iUnidade,
                    'servicoquantidade' => $lControlaQuantidade,
                    'sequen'            => 1,
                ];
                
                $aAutitemStatus = $empautitemService->inserirEmTransaction($aDados);

                if ($aAutitemStatus['status'] === false) {
                    throw new \Exception($sCredor, 6);
                }

                $aRegistrosInseridos['empautitemService'] = $aAutitemStatus['dados'];

                /**
                 * Insere em Empempenhonl
                 */

                $aDados = [
                    'numemp' => $sNumeroEmpenho,
                    'data' => $sDataEmpenho,
                ];

                $aEmpempenhonlStatus = $empempenhonlService->inserirEmTransaction($aDados);

                if($aEmpempenhonlStatus['status'] === false) {
                    throw new \Exception($sCredor, 14);
                }

                $aRegistrosInseridos['empempenhonlService'] = $aEmpempenhonlStatus['dados'];

                $aDados = [
                    'numemp' => $sNumeroEmpenho,
                    'codemp' => $iCodigoEmpenho,
                    'anousu' => $iExercicio,
                    'instit' => $iInstituicao,
                    'aquisicaoprodrural' => $iReinfAquisicaoRural,
                    'prodoptacp' => $iReinfOptaCp,
                ];

                if ($iReinfCessao === '2') {
                    $aDados = array_merge($aDados, [
                    'cessaomaoobra' => $iReinfCessao,
                    'possuicno' => $iReinfCno,
                    'numcno' => $iReinfNumeroCno,
                    'indprestservico' => $iReinfPrestacaoServ,
                    'prescontricprb' => $iReinfCprb,
                    'tiposervico' => $iReinfTipoServ,
                    ]);
                }

                $aEmpefdreinftatus = $empefdreinfService->inserirEmTransaction($aDados);

                if($aEmpefdreinftatus['status'] === false) {
                    throw new \Exception($sCredor, 17);
                }

                $aRegistrosInseridos['empefdreinfService'] = $aEmpefdreinftatus['dados'];


                DB::commit();                

                $iCodigoEmpenho++;
                
            } catch(Exception $e) {
                DB::rollback();
                $aCredoresNaoEmitidos[$e->getCode()][] = $e->getMessage();
                continue;
            }

            try{
                db_inicio_transacao();

                $oEmpenhoFinanceiro = new EmpenhoFinanceiro($sNumeroEmpenho);

                if (!empty($oEmpenhoFinanceiro)) {
                    $sComplemento = "
                    Lançamento do Empenho " . $oEmpenhoFinanceiro->getNumero() . "/" . $oEmpenhoFinanceiro->getAnoUso();

                    $oDotacao              = new Dotacao($iDotacao, $oEmpenhoFinanceiro->getAnoUso());
                    $oContaCorrenteDetalhe = new ContaCorrenteDetalhe();
                    $oContaCorrenteDetalhe->setDotacao($oDotacao);
                    $oContaCorrenteDetalhe->setEmpenho($oEmpenhoFinanceiro);
                    $oContaCorrenteDetalhe->setRecurso($oDotacao->getDadosRecurso());


                    $oEventoContabil     = new EventoContabil('1', $iExercicio);
                    $oLancamentoAuxiliar = new LancamentoAuxiliarEmpenho();
                    $oLancamentoAuxiliar->setCaracteristicaPeculiar($sConcarPeculiar);
                    $oLancamentoAuxiliar->setCodigoElemento($iCodElemento);
                    $oLancamentoAuxiliar->setFavorecido($oEmpenhoFinanceiro->getCgm()->getCodigo());
                    $oLancamentoAuxiliar->setNumeroEmpenho($sNumeroEmpenho);
                    $oLancamentoAuxiliar->setValorTotal($oEmpenhoFinanceiro->getValorEmpenho());
                    $oLancamentoAuxiliar->setObservacaoHistorico($sComplemento);
                    $oLancamentoAuxiliar->setEmpenhoFinanceiro($oEmpenhoFinanceiro);
                    $oLancamentoAuxiliar->setCodigoDotacao($iDotacao);
                    $oLancamentoAuxiliar->setContaCorrenteDetalhe($oContaCorrenteDetalhe);
                    $oEventoContabil->executaLancamento($oLancamentoAuxiliar, $sDataEmpenho);
                } else {                    
                    throw new \Exception($sCredor, 15);
                }

                db_fim_transacao(false);

                $aCredoresEmitidos[] = $sCredor;
               
                $aEmpenhosEmitidos[] = $sNumeroEmpenho;
            } catch(\Exception $e) {
                db_fim_transacao(true);
                $aCredoresNaoEmitidos[$e->getCode()][] = $e->getMessage();

                foreach (array_reverse($aRegistrosInseridos) as $sService => $oRegistro) {
                    $$sService->excluirPorRegistro((array) $oRegistro);
                }
            }
        }

        if (count($aCredoresNaoEmitidos) === 0) {
            $sMsgRetorno = "Empenhos emitidos com sucesso!";
            $oRetorno->empenhos = implode(',', $aEmpenhosEmitidos);
        } else if (count($aCredoresEmitidos) > 0 && count($aCredoresNaoEmitidos) > 0){
            $sMsgRetorno = "Houve falha na emissão de alguns empenhos!</br>";
            
            $sCredoresSucesso = implode(', ', $aCredoresEmitidos);
            $sMsgRetorno .= "Empenhos dos seguintes credores foram emitidos com sucesso: {$sCredoresSucesso}</br>";
            $oRetorno->empenhos = implode(',', $aEmpenhosEmitidos);

            foreach ($aCredoresNaoEmitidos as $iCodErro => $aFalhas) {
                $sCredoresFalha = implode(', ', $aFalhas);
                $sMsgErro = $aErroMsg[$iCodErro];
                $sMsgRetorno .= "{$sMsgErro}: {$sCredoresFalha} </br>";
            }
            $oRetorno->status = 500;
        } else {
            $sMsgRetorno = "Houve falha na emissão dos empenhos!</br>";
            
            foreach ($aCredoresNaoEmitidos as $iCodErro => $aFalhas) {
                $sCredoresFalha = implode(', ', $aFalhas);
                $sMsgErro = $aErroMsg[$iCodErro];
                $sMsgRetorno .= "{$sMsgErro}: {$sCredoresFalha} </br>";
            }
            $oRetorno->status = 500;
        }
        $oRetorno->message = mb_convert_encoding($sMsgRetorno, 'UTF-8', 'ISO-8859-1');
    break;

    case "solicitarAssinatura":
        $assinaturaDigital = new AssinaturaDigital();

        try {

            $assinaturaDigital->solicitarAssinaturaEmpenhoLote($oParam->empenhos);
            
            $oRetorno->status = 200;
            $sMensagem = "Documentos enviados para assinatura digital com sucesso.";
            $oRetorno->message = mb_convert_encoding($sMensagem, 'UTF-8', 'ISO-8859-1');
        } catch(\Exception $e) {
            $oRetorno->status = 500;
            $sMensagem = "Empenhos emitidos, porém houve um erro ao solicitar assinatura digital.\n Erro: ".$e->getMessage();
            $oRetorno->message = mb_convert_encoding($sMensagem, 'UTF-8', 'ISO-8859-1');
        }

    break;
}

echo $oJson->encode($oRetorno);
?>