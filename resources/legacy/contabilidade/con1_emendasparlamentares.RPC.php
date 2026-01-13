<?php
use App\Services\Financeiro\Contabilidade\EmendasParlamentaresService;
use App\Repositories\Financeiro\Orcamento\OrcFuncaoRepository;
use App\Repositories\Financeiro\Orcamento\OrcSubFuncaoRepository;

require_once("dbforms/db_funcoes.php");
require_once("libs/JSON.php");
require_once("libs/db_stdlib.php");
require_once("libs/db_utils.php");
require_once('libs/db_app.utils.php');
require_once("std/db_stdClass.php");
require_once("libs/db_conecta.php");
require_once("libs/db_sessoes.php");
require_once("std/DBTime.php");
require_once("std/DBDate.php");

$oJson             = new services_json();
$oParam            = $oJson->decode(str_replace("\\", "", $_POST["json"]));
$orcfuncaorepository  = new OrcFuncaoRepository;
$orcsubfuncaorepository  = new OrcSubFuncaoRepository;
$emendasparlamentaresservice = new EmendasParlamentaresService;

switch ($oParam->exec) {

    case 'salvarEmenda':
        try {

            $retorno = $emendasparlamentaresservice->salvar($oParam);

            echo json_encode([
                'status' => 200,
                'data'   => $retorno
            ]);

        } catch (Exception $e) {

            echo json_encode([
                'status'  => 500,
                'message' => $e->getMessage()
            ]);
        }

        break;
    case 'listarEmendasParlamentares':
        try {

            $retorno = $emendasparlamentaresservice->listar();
            echo json_encode([
                'status' => 200,
                'data'   => $retorno
            ]);

        } catch (Exception $e) {

            echo json_encode([
                'status'  => 500,
                'message' => $e->getMessage()
            ]);
        }

        break;

    // case 'atualizarEmenda':
    //     atualizarEmenda($oJson->params[0]);
    //     break;
     
    case 'listagemFuncaoObjeto':
        try {

            $lista = $orcfuncaorepository->listar();
           
            echo json_encode([
                'status' => 200,
                'data'   => $lista
            ]);

        } catch (Exception $e) {

            echo json_encode([
                'status'  => 500,
                'message' => $e->getMessage()
            ]);
        }
        break; 
    case 'listagemSubFuncaoObjeto':
        try {

            $lista = $orcsubfuncaorepository->listar();
           
            echo json_encode([
                'status' => 200,
                'data'   => $lista
            ]);

        } catch (Exception $e) {

            echo json_encode([
                'status'  => 500,
                'message' => $e->getMessage()
            ]);
        }
        break;     
    default:
        echo json_encode([
            'status' => 400,
            'message' => 'Operação não reconhecida'
        ]);
        break;
}
