<?php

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

$oJson    = new Services_JSON();
$oParam   = $oJson->decode(str_replace("\\", "", $_POST["json"]));
$oRetorno = new stdClass();

$oRetorno->dados   = array();
$oRetorno->status  = 1;
$oRetorno->message = '';

try {

    switch ($oParam->exec) {

        case 'getDesdobramento':

    $elemento = (int)$oParam->pc07_codele;
    $materiaisSemElemento = [];

    // Verifica quais materiais não possuem o elemento
    foreach ($oParam->ac20_pcmater as $i => $codmater) {
        $codmater = (int)$codmater;

        $sqlCheck = "
            SELECT 1 FROM pcmaterele 
            WHERE pc07_codmater = $codmater AND pc07_codele = $elemento
            LIMIT 1
        ";
        $rsCheck = db_query($sqlCheck);

        if (pg_num_rows($rsCheck) == 0) {
            $materiaisSemElemento[] = $codmater;
        }
    }

    if (count($materiaisSemElemento) > 0 && (!isset($oParam->confirmarInsercao) || $oParam->confirmarInsercao != 1)) {
        $oRetorno->status = 2;
        $oRetorno->materiaisSemElemento = $materiaisSemElemento;
        $oRetorno->message = utf8_encode("O(s) material(ais) " . implode(', ', $materiaisSemElemento) . " não possuem o elemento $elemento cadastrado. Deseja que seja inserido(s)?");
    } else {
        foreach ($oParam->itemAcordo as $i => $itemacordo) {
            $codmater = (int)$oParam->ac20_pcmater[$i];
            $itemacordo = (int)$itemacordo;
            if (in_array($codmater, $materiaisSemElemento)) {
                $sqlInsert = "
                    INSERT INTO pcmaterele (pc07_codmater, pc07_codele)
                    VALUES ($codmater, $elemento)
                ";
                db_query($sqlInsert);
            }
            $sqlUpdate = "
                UPDATE acordoitem
                SET ac20_elemento = $elemento
                WHERE ac20_sequencial = $itemacordo
            ";
            db_query($sqlUpdate);

        }

        $oRetorno->status = 1;
        $oRetorno->message = "Elemento inserido com sucesso!";
    }
    break;
    }
}catch(Exception $e){
    $oRetorno->message = $e->getMessage();
    $oRetorno->status = 2;
}
echo $oJson->encode($oRetorno);
