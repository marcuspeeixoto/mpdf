<?php

use App\Services\Financeiro\Orcamento\OrcparametroService;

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
$orcparametroService = new OrcparametroService;
$oRetorno->status = 200;
$oRetorno->message = '';

switch($oParam->exec) {
    case 'getDados':

        $oDados = $oParam->dados;                
        
        $aDados = $orcparametroService->buscar($oDados->iAno);

        if ($aDados['status'] === true) {
            $oRetorno->message = 'Dados encontrados com sucesso.';
            $oRetorno->dados = $aDados['dados'];
        } else {
            $oRetorno->status = 500;
            $oRetorno->message = $aDados['message'];
        }

    break;

    case 'alterarDados':

        $oDados = (array)$oParam->dados;            
        
        $aDados = $orcparametroService->atualizar($oParam->iAno, $oDados);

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