<?php

use App\Helpers\MontarJoins;
use App\Services\Financeiro\Orcamento\OrcprogramaService;
use App\Services\Financeiro\Orcamento\OrcprojativService;
use App\Services\Financeiro\Orcamento\PpadotacaoService;
use App\Services\Financeiro\Orcamento\PpaversaoService;
use Illuminate\Support\Facades\DB;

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
$orcprogramaService = new OrcprogramaService;
$orcprojativService = new OrcprojativService;
$ppaversaoService = new PpaversaoService;
$ppadotacaoService = new PpadotacaoService;
$oRetorno->status = 200;
$oRetorno->message = '';

switch($oParam->exec) {
    case 'getProgramas':

        $aDados = $orcprogramaService->buscarPorLei($oParam->ppaLei, $oParam->filtroCodigo, $oParam->versao, $oParam->ordenacao);

        if ($aDados['status'] === true && count($aDados['dados']) > 0) {
            $oRetorno->data = $aDados['dados'];
            $oRetorno->message = 'Dados encontrados.';
        } else if ($aDados['status'] === true && count($aDados['dados']) === 0){
            $oRetorno->status = 500;
            $oRetorno->message = 'Não foi encontrado dados.';
        } else {
            $oRetorno->status = 500;
            $oRetorno->message = $aDados['message'];
        }
    break;

    case 'editarProgramas':
        
        $aDados = $orcprogramaService->editarEmLote($oParam->ppaLei, $oParam->programas, $oParam->dados);

        if ($aDados['status'] === true) {
            $oRetorno->message = 'Dados alterados com sucesso.';    
        } else {
            $oRetorno->status = 500;
            $oRetorno->message = $aDados['message'];
        }
    break;

    case 'getProjAtiv':

        $aDados = $orcprojativService->buscarPorLei($oParam->ppaLei, $oParam->filtroCodigo, $oParam->versao, $oParam->ordenacao);
        
        if ($aDados['status'] === true && count($aDados['dados']) > 0) {
            $oRetorno->data = $aDados['dados'];
                $oRetorno->message = 'Dados encontrados.';
        } else if ($aDados['status'] === true && count($aDados['dados']) === 0){
            $oRetorno->status = 500;
            $oRetorno->message = 'Não foi encontrado dados.';
        } else {
            $oRetorno->status = 500;
            $oRetorno->message = $aDados['message'];
        }
    break;

    case 'editarProjAtiv':

        $aDados = $orcprojativService->editarEmLote($oParam->ppaLei, $oParam->projativ, $oParam->dados);

        if ($aDados['status'] === true) {
            $oRetorno->message = 'Dados alterados com sucesso.';    
        } else {
            $oRetorno->status = 500;
            $oRetorno->message = $aDados['message'];
        }
    break;

    case 'getVersao':
                
        $aDados = $ppaversaoService->buscarPorPpalei($oParam->ppaLei);

        if ($aDados['status'] === true) {
            $oRetorno->data = $aDados['dados'];
        } else {
            $oRetorno->status = 500;
            $oRetorno->message = $aDados['message'];
        }
    break;

    case 'getDotacao':
             
        $aDados = $ppadotacaoService->buscarPorVersao($oParam->ppaLei, $oParam->versao, (array)$oParam->dados, $oParam->ordem);

        if ($aDados['status'] === true) {
            $oRetorno->data = $aDados['dados'];
        } else {
            $oRetorno->status = 500;
            $oRetorno->message = $aDados['message'];
        }
    break;

        case 'editarDotacao':
        
        $aDados = $ppadotacaoService->editarEmLote($oParam->ppaLei, $oParam->dotacoes, (array)$oParam->dados, $oParam->versao);

        if ($aDados['status'] === true) {
            $oRetorno->message = 'Dados alterados com sucesso.';    
        } else {
            $oRetorno->status = 500;
            $oRetorno->message = $aDados['message'];
        }
    break;
}

echo $oJson->encode($oRetorno);
?>