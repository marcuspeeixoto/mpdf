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


$orcfuncaorepository  = new OrcFuncaoRepository;
$orcsubfuncaorepository  = new OrcSubFuncaoRepository;
$emendasparlamentaresservice = new EmendasParlamentaresService;
$oParam = new stdClass();

if (!empty($_POST["json"])) {
    $oJson  = new services_json();
    $oParam = $oJson->decode(str_replace("\\", "", $_POST["json"]));
} else {
    foreach ($_POST as $key => $value) {
        $oParam->$key = $value;
    }
}

switch ($oParam->exec) {

    case 'salvarEmenda':
        try {
            if (!empty($oParam->codigo)) {
                $retorno = $emendasparlamentaresservice->atualizar($oParam);
            } else {
                $retorno = $emendasparlamentaresservice->salvar($oParam);
            }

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

            $retorno = $emendasparlamentaresservice->listar(
                $oParam->search ?? null,
                $oParam->orderable ?? [],
                $oParam->limit ?? 30,
                $oParam->offset ?? 1,
                $oParam->c04_codigo ?? null,
                $oParam->c04_esfera ?? null,
                $oParam->c04_tipoemenda ?? null,
                $oParam->c04_parlamentarproponente ?? null,
                $oParam->c04_identificacaoemenda ?? null
            );

            echo json_encode([
                'status' => 200,
                'data'   => $retorno['data'],
                'total'  => $retorno['total']
            ]);

        } catch (Exception $e) {

            echo json_encode([
                'status'  => 500,
                'message' => $e->getMessage()
            ]);
        }

        break;

    case 'abrirAnexoEmenda':

        $retorno = $emendasparlamentaresservice->buscar($oParam->c04_codigo);

        if (empty($retorno['data'][0])) {
            http_response_code(404);
            exit;
        }

        $registro = $retorno['data'][0];

        if ($oParam->tipo === 'plano') {
            $oid  = $registro->c04_planotrabalho;
            $nome = $registro->c04_planotrabalho_nome;
        } elseif ($oParam->tipo === 'relatorio') {
            $oid  = $registro->c04_relatoriogestaorecursos;
            $nome = $registro->c04_relatoriogestaorecursos_nome;
        } else {
            http_response_code(400);
            exit;
        }

        if (!$oid || !$nome) {
            http_response_code(404);
            exit;
        }

        // Detecta MIME pela extensão
        $mime = $emendasparlamentaresservice->getMimeByExtension($nome);

        // Large Object exige transação
        pg_query("BEGIN");

        $lo = pg_lo_open($oid, 'r');

        if (!$lo) {
            pg_query("ROLLBACK");
            http_response_code(404);
            exit;
        }

        if (ob_get_level()) {
            ob_end_clean();
        }

        header('Content-Type: ' . $mime);
        header('Content-Disposition: inline; filename="' . basename($nome) . '"');
        header('Content-Transfer-Encoding: binary');
        header('Cache-Control: private');

        pg_lo_read_all($lo);

        pg_lo_close($lo);
        pg_query("COMMIT");
    

    
        break;
    case 'buscarEmendaParlamentar':

        $retorno = $emendasparlamentaresservice->buscar($oParam->c04_codigo );
        $recebimentos = $emendasparlamentaresservice->buscarPorEmenda($oParam->c04_codigo );
        $retorno['data'][0]->c04_valoralocado = $emendasparlamentaresservice->formatarValorFormulario($retorno['data'][0]->c04_valoralocado);
            echo json_encode([
                'status' => 200,
                'data'   => $retorno['data'],
                'recebimentos' => $recebimentos
            ]);
        break;
     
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
    case 'excluirEmendaParlamentar' :
         try {

            $excluir = $emendasparlamentaresservice->delete($oParam->c04_codigo);
           
            echo json_encode([
                'status' => 200,
                'data'   => $excluir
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
