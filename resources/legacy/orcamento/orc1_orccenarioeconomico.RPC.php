<?php

use App\Services\Configuracoes\DbConfigService;
use App\Services\Financeiro\Orcamento\OrccenarioeconomicoparamService;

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
$orccenarioeconomicoparamService = new OrccenarioeconomicoparamService;
$oRetorno->status = 200;
$oRetorno->message = '';

switch($oParam->exec) {
    case 'incluirDados':

        $oDados = $oParam->dados;

        try {
            foreach ($oDados->aValores as $oAnoValor) {
                
                $aDados = [
                    'o03_orccenarioeconomico' => $oDados->sCenarioEconomico,
                    'o03_anoorcamento'        => $oDados->iAnoOrcamento,
                    'o03_anoreferencia'       => $oAnoValor->iAno,
                    'o03_descricao'           => mb_convert_encoding($oDados->sDescricao, 'ISO-8859-1', 'UTF-8'),
                    'o03_tipovalor'           => $oDados->iTipoValor,
                    'o03_valorparam'          => $oAnoValor->iValor,
                    'o03_fonte'               => mb_convert_encoding($oDados->sFonte, 'ISO-8859-1', 'UTF-8'),
                    'o03_instit'              => db_getsession('DB_instit'),
                ];

                $aDados = $orccenarioeconomicoparamService->criar($aDados);
                if ($aDados['status'] === false) {
                    throw new \Exception($aDados['message']);
                }

                $oDbConfigService = new DbConfigService();
                if ($oDbConfigService->prefeitura(db_getsession('DB_instit'))) {
                    $aDadosInstituicoes = $oDbConfigService->getInstituicoesAtivas();
                    foreach ($aDadosInstituicoes as $aDadosInstituicao) {
                        if ($aDadosInstituicao->codigo != db_getsession('DB_instit')) {
                            $aDados['dados']['o03_instit'] = $aDadosInstituicao->codigo;
                            $aDados = $orccenarioeconomicoparamService->criar($aDados['dados']);
                            if ($aDados['status'] === false) {
                                throw new \Exception($aDados['message']);
                            }
                        }
                    }
                }
            }

            $oRetorno->message = 'Dados cadastrados com sucesso.';
        } catch(\Exception $e) {
            $oRetorno->status = 500;
            $oRetorno->message = "Houve um erro na inclusão de dados.\nErro: ".$e->getMessage();
        }
    break;

    case 'alterarDados':

        $oDados = $oParam->dados;
                
        $aDados = [
            'o03_orccenarioeconomico' => $oDados->sCenarioEconomico,
            'o03_anoorcamento'        => $oDados->iAnoOrcamento,
            'o03_anoreferencia'       => $oDados->iAnoRef,
            'o03_descricao'           => $oDados->sDescricao,
            'o03_tipovalor'           => $oDados->iTipoValor,
            'o03_fonte'               => $oDados->sFonte,
            'o03_valorparam'          => $oDados->iValor,
        ];
                
        $aDados = $orccenarioeconomicoparamService->atualizar($oDados->iSequencial, $aDados);

        if ($aDados['status'] === true) {
            $oRetorno->message = 'Dados alterados com sucesso.';    
        } else {
            $oRetorno->status = 500;
            $oRetorno->message = $aDados['message'];
        }
    break;

    case 'excluirDados':

        $oDados = $oParam->dados;            
                
        $aDados = $orccenarioeconomicoparamService->deletar($oDados->iSequencial);

        if ($aDados['status'] === true) {
            $oRetorno->message = 'Registro excluido com sucesso.';    
        } else {
            $oRetorno->status = 500;
            $oRetorno->message = $aDados['message'];
        }

    break;

}

echo $oJson->encode($oRetorno);
?>