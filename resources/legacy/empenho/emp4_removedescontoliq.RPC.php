<?php

use App\Services\Financeiro\Contabilidade\ConlancamempService;

$requiredFiles = [
    "libs/db_stdlib.php",
    "libs/db_utils.php",
    "libs/db_app.utils.php",
    "std/db_stdClass.php",
    "libs/db_conecta.php",
    "libs/db_sessoes.php",
    "libs/JSON.php",
    "libs/db_usuariosonline.php",
    "dbforms/db_funcoes.php",
    "libs/db_libcontabilidade.php",
    "libs/db_liborcamento.php",
    "classes/db_scripts_classe.php",
];

foreach ($requiredFiles as $file) {
    require_once(modification($file));
}

$oParam = JSON::create()->parse(str_replace('\\', "", $_POST["json"]));
$oJson = new services_json();
$oRetorno = new stdClass();

$conlancamService = new ConlancamempService;

try {
    switch ($oParam->exec) {

        case "getDadosOpComDesc":

            $aDados = $conlancamService->buscarDadosDeDescontos(
                $oParam->e82_codord,
                $oParam->e82_codord2,
                $oParam->e60_codemp,
                $oParam->dataordeminicial,
                $oParam->dataordemfinal,
                $oParam->z01_numcgm,
                $oParam->o15_codigo
            );

            if ($aDados['status'] === true) {
                $oRetorno->getDadosOpComDesc = $aDados['dados'];
            } else {
                $oRetorno->msgStatus = $aDados['message'];
            }
            break;

        case "removerDesconto":

            $aRetorno = $conlancamService->excluirDescontos($oParam->e82_codord,$oParam->e94_codanu);                                   
            
            $oRetorno->msgStatus = $aRetorno['message'];
            break;
    }

} catch (Exception $e) {
    error_log($e->getMessage());
}

echo $oJson->encode($oRetorno);
