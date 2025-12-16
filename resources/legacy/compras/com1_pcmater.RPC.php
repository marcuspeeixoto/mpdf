<?php
use App\Services\Patrimonial\compras\PcMaterService;
use App\Repositories\Patrimonial\Compras\PcMaterRepository;
global $oErro;
require_once("libs/db_stdlib.php");
require_once("libs/db_conecta.php");
require_once("libs/db_sessoes.php");
require_once("libs/db_utils.php");
require_once("libs/db_usuariosonline.php");
require_once("libs/db_app.utils.php");
require_once("libs/JSON.php");
require_once("std/db_stdClass.php");
require_once("std/DBDate.php");

header('Content-Type: application/json; charset=utf-8');

$oJson    = new Services_JSON();
$oParam   = $oJson->decode(str_replace("\\", "", $_POST["json"]));
$oRetorno = new stdClass();

$oRetorno->status  = 1;
$oRetorno->message = '';

try {

    switch ($oParam->exec) {

        case 'verificaUnidade':
            $pcMaterRepository = new PcMaterRepository();  

            $codMater     = intval($oParam->pc01_codmater);
            $novaUnidade  = intval($oParam->nova_unid);
            $unidadeMedida = $pcMaterRepository->getUnidadeMedida($codMater);

            if (!$unidadeMedida) {
            throw new Exception("Material não encontrado.");
            }
            $unidadeAtual = $unidadeMedida->pc01_unid;

            if ($unidadeAtual != $novaUnidade) {
                $service = new PcMaterService();

                $vinculos = $service->verificaVinculoPcmater($codMater, $novaUnidade);
                $mensagens = [];

                if ($vinculos['tem_solicitacao']) {
                    $mensagens[] = "Solicitações de compras";
                }
                if ($vinculos['tem_licitacao']) {
                    $mensagens[] = "Licitações";
                }
                if ($vinculos['tem_contrato']) {
                    $mensagens[] = "Contratos";
                }
                if ($vinculos['tem_autorizacao']) {
                    $mensagens[] = "Autorizações não Empenhadas";
                }

                if (count($mensagens) > 0) {

                    $oRetorno->status = 2;
                    $oRetorno->message = utf8_encode(
                        "Existem " . implode(", ", $mensagens) . 
                        " vinculadas a este material em que já foi utilizada a unidade {$m61_descr}. " .
                        "Confira em Patrimonial > Compras > Consultas > Consulta Item antes de alterar. Deseja continuar?"
                    );

                } else {
                    $oRetorno->status  = 1;
                    $oRetorno->message = "Alterado com sucesso!";
                }

            } else {
                $oRetorno->status  = 1;
                $oRetorno->message = "";
            }

            break;

    }

} catch(Exception $e){
    $oRetorno->message = urlencode($e->getMessage());
    $oRetorno->status  = 2;
}

echo $oJson->encode($oRetorno);
