<?php

require_once("libs/db_stdlib.php");
require_once("libs/db_conecta.php");
require_once("libs/db_utils.php");
require_once("libs/JSON.php");

db_postmemory($_POST);

$oJson             = new services_json();
$oParam            =  json_decode(str_replace('\\', '', $_POST["json"]));

$sequencial = $oParam->sequencial;
$tabela = $oParam->tabela;
$observacao = utf8_decode(db_stdClass::db_stripTagsJson($oParam->observacao));

$oRetorno          = new stdClass();
$oRetorno->status  = 1;
$oRetorno->erro  = '';

try {

  switch ($tabela) {

    case "solicita":

        db_query("update solicita set pc10_resumo= '$observacao' where pc10_numero = $sequencial;");
        if(isset($oParam->departamento)){
          db_query("update solicita set pc10_depto= $oParam->departamento where pc10_numero = $sequencial;");
        }
        break;

    case "pcproc":
      db_query("update pcproc 
                set pc80_resumo = '$observacao',
                    pc80_tipoprocesso = $oParam->tipoprocesso,
                    pc80_criterioadjudicacao = $oParam->criterioadjudicacao,
                    pc80_dispvalor = '$oParam->dispvalor' 
              where pc80_codproc = $sequencial;");

              if($oParam->dispvalor == 't'){
                db_query("update pcproc 
                          set pc80_numdispensa = $oParam->numdispensa,
                              pc80_orcsigiloso = '$oParam->orcsigiloso',
                              pc80_subcontratacao = '$oParam->subcontratacao',
                              pc80_categoriaprocesso = $oParam->categoriaprocesso,
                              pc80_modalidadecontratacao = $oParam->modalidadecontratacao,
                              pc80_amparolegal = $oParam->amparolegal,
                              pc80_criteriojulgamento = $oParam->criteriojulgamento
                        where pc80_codproc = $sequencial;");
              }
    break;

    case "empautoriza":

      db_query("update empautoriza set e54_resumo = '$observacao' where e54_autori = $sequencial;");
      break;

    case "empempenho":
      $aEmpenho = explode("/", $sequencial);
      $e60_codemp = $aEmpenho[0];
      $e60_anousu = $aEmpenho[1];
      db_query("update empempenho set e60_resumo = '$observacao' where e60_codemp = '$e60_codemp' and e60_anousu = $e60_anousu;");
      break;

    case "matordem":

      db_query("update matordem set m51_obs = '$observacao' where m51_codordem = $sequencial;");
      break;
  }

} catch (Exception $e) {
  $oRetorno->erro   = urlencode($e->getMessage());
  $oRetorno->status = 2;
}

echo $oJson->encode($oRetorno);
