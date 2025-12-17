<?php
/*
 *     E-cidade Software Publico para Gestao Municipal
 *  Copyright (C) 2013  DBselller Servicos de Informatica
 *                            www.dbseller.com.br
 *                         e-cidade@dbseller.com.br
 *
 *  Este programa e software livre; voce pode redistribui-lo e/ou
 *  modifica-lo sob os termos da Licenca Publica Geral GNU, conforme
 *  publicada pela Free Software Foundation; tanto a versao 2 da
 *  Licenca como (a seu criterio) qualquer versao mais nova.
 *
 *  Este programa e distribuido na expectativa de ser util, mas SEM
 *  QUALQUER GARANTIA; sem mesmo a garantia implicita de
 *  COMERCIALIZACAO ou de ADEQUACAO A QUALQUER PROPOSITO EM
 *  PARTICULAR. Consulte a Licenca Publica Geral GNU para obter mais
 *  detalhes.
 *
 *  Voce deve ter recebido uma copia da Licenca Publica Geral GNU
 *  junto com este programa; se nao, escreva para a Free Software
 *  Foundation, Inc., 59 Temple Place, Suite 330, Boston, MA
 *  02111-1307, USA.
 *
 *  Copia da licenca no diretorio licenca/licenca_en.txt
 *                                licenca/licenca_pt.txt
 */

require_once("libs/db_stdlib.php");
require_once("libs/db_utils.php");
require_once("std/db_stdClass.php");
require_once("libs/db_conecta.php");
require_once("libs/db_sessoes.php");
require_once("dbforms/db_funcoes.php");
require_once("libs/JSON.php");

$oJson    = new services_json();
$oParam   = $oJson->decode(str_replace("\\", "", $_POST["json"]));
$oRetorno = new stdClass();
$oRetorno->status  = 1;
$oRetorno->itens   = array();
$oRetorno->message = "";

$aParametros         = db_stdClass::getParametro("orcparametro", array(db_getsession("DB_anousu")));
$oParametroOrcamento = $aParametros[0];

$fontesFuncao12 = [15000001, 15020001, 15400007, 15420007, 25000001, 25020001, 25400007, 25420007];
$fontesFuncao10 = [15000002, 15020002, 25000002, 25020002];
$funcoesPermitidas = [
    12 => $fontesFuncao12,
    10 => $fontesFuncao10,
    28 => array_merge($fontesFuncao12, $fontesFuncao10)
];

if ($oParam->exec == "getElementosFromAcao") {
    /**
     * @todo - remover
     * Ativa PCASP quando arquivo de configuração com ano do PCASP existir
     */
    if (!USE_PCASP && file_exists("legacy_config/pcasp.txt")) {
        $_SESSION["DB_use_pcasp"] = "t";
    }

    $oRetorno->leivalida = false;
    $oDaoLei             = db_utils::getDao("ppaversao");
    $sSqlPPALei          = $oDaoLei->sql_query($oParam->o08_ppaversao);
    $rsPPALei            = $oDaoLei->sql_record($sSqlPPALei);
    if ($oDaoLei->numrows > 0) {
        $oDadosLei = db_utils::fieldsMemory($rsPPALei, 0);
        /**
         * Verifica se o ano base da lei é o ano da sessao.
         */
        if ($oDadosLei->o01_anoinicio - 1 == db_getsession("DB_anousu")) {
            $oRetorno->leivalida = true;
        }
    }
    $oDaoPPaDotacao = db_utils::getDao("ppaestimativadespesa");
    $sCampos        = "distinct o08_orgao,
                     orcorgao.o40_descr,
                     o08_unidade,
                     o41_descr,
                     o08_funcao,
                     o52_descr,
                     o08_subfuncao,
                     o53_descr,
                     o08_programa,
                     o54_descr,
                     o08_projativ,
                     o55_descr,
                     o05_ppaversao,
                     o01_anoinicio,
                     o01_anofinal,
                     o08_concarpeculiar,
                     CASE 
                        WHEN o08_emendaimpositiva = 't' THEN 'Sim'
                        ELSE 'Não'
                        END AS o08_emendaimpositiva,
                     'P'||o119_versao||' - '||to_char(o119_datainicio, 'dd/mm/YYYY') as o01_descricao";

    $sWhere       =  " o08_instit=" . db_getsession("DB_instit");
    $sWhere      .=  " and o08_orgao     = {$oParam->o40_orgao}";
    $sWhere      .=  " and o08_unidade   = {$oParam->o41_unidade}";
    $sWhere      .=  " and o08_funcao    = {$oParam->o52_funcao}";
    $sWhere      .=  " and o08_subfuncao = {$oParam->o53_subfuncao}";
    $sWhere      .=  " and o08_programa  = {$oParam->o54_programa}";
    $sWhere      .=  " and o08_projativ  = {$oParam->o55_projativ}";
    $sWhere      .=  " and o08_ppaversao = {$oParam->o08_ppaversao}";
    
    $sSqlDotacao  = $oDaoPPaDotacao->sql_query_conplano(null, $sCampos, null, $sWhere);
    $rsDotacao  = $oDaoPPaDotacao->sql_record(analiseQueryPlanoOrcamento($sSqlDotacao));
    $oDotacao   = db_utils::fieldsMemory($rsDotacao, 0, false, false, true);

    $oRetorno->o08_orgao              = $oDotacao->o08_orgao;
    $oRetorno->o08_orgao_original     = $oDotacao->o08_orgao;
    $oRetorno->o40_descr              = $oDotacao->o40_descr;
    $oRetorno->o08_unidade            = $oDotacao->o08_unidade;
    $oRetorno->o08_unidade_original   = $oDotacao->o08_unidade;
    $oRetorno->o41_descr              = $oDotacao->o41_descr;
    $oRetorno->o08_funcao             = $oDotacao->o08_funcao;
    $oRetorno->o08_funcao_original    = $oDotacao->o08_funcao;
    $oRetorno->o52_descr              = $oDotacao->o52_descr;
    $oRetorno->o08_subfuncao          = $oDotacao->o08_subfuncao;
    $oRetorno->o08_subfuncao_original = $oDotacao->o08_subfuncao;
    $oRetorno->o53_descr              = $oDotacao->o53_descr;
    $oRetorno->o08_programa           = $oDotacao->o08_programa;
    $oRetorno->o08_programa_original  = $oDotacao->o08_programa;
    $oRetorno->o54_descr              = $oDotacao->o54_descr;
    $oRetorno->o08_projativ           = $oDotacao->o08_projativ;
    $oRetorno->o08_projativ_original  = $oDotacao->o08_projativ;
    $oRetorno->o55_descr              = $oDotacao->o55_descr;
    $oRetorno->o05_ppaversao          = $oDotacao->o05_ppaversao;
    $oRetorno->o01_descricao          = $oDotacao->o01_descricao;
    $oRetorno->o01_anoinicio          = $oDotacao->o01_anoinicio;
    $oRetorno->o01_anofinal           = $oDotacao->o01_anofinal;
    $oRetorno->o08_concarpeculiar     = $oDotacao->o08_concarpeculiar;
    $oRetorno->o08_emendaimpositiva   = $oDotacao->o08_emendaimpositiva;
    
    /**
     * Retornamos todos os elementos dessa dotacao;s
     *
     */
    $sCampos  = "o05_sequencial,";
    $sCampos .= "o08_sequencial,";
    $sCampos .= "o05_anoreferencia,";
    $sCampos .= "o08_elemento,";
    $sCampos .= "o56_descr,";
    $sCampos .= "o56_elemento,";
    $sCampos .= "o08_concarpeculiar,";
    $sCampos .= "o08_recurso,";
    $sCampos .= "o15_descr,";
    $sCampos .= "o08_localizadorgastos,";
    $sCampos .= "o11_descricao,";
    $sCampos .= "o05_valor,";
    $sCampos .= "o19_coddot,";
    $sCampos .= "CASE 
                        WHEN o08_emendaimpositiva = 't' THEN 'Sim'
                        ELSE 'Não'
                        END AS o08_emendaimpositiva";
    $sWhere  .= " and o05_base is false";
    $sSqlDotacaoItens  = $oDaoPPaDotacao->sql_query_conplano(null, $sCampos, "o08_elemento, o08_recurso, o08_localizadorgastos, o05_anoreferencia", $sWhere);
    $rsDotacaoItens  = $oDaoPPaDotacao->sql_record(analiseQueryPlanoOrcamento($sSqlDotacaoItens));
    /**
     * @todo - remover
     * Ativa PCASP quando arquivo de configuração com ano do PCASP existir
     */
    if (!USE_PCASP && file_exists("legacy_config/pcasp.txt")) {
        $_SESSION["DB_use_pcasp"] = "f";
    }
    $itensDotacao = db_utils::getColectionByRecord($rsDotacaoItens, false, false, true);
    $itens = array();
    $anosDotacao = array($oDadosLei->o01_anoinicio, $oDadosLei->o01_anoinicio + 1, $oDadosLei->o01_anoinicio + 2, $oDadosLei->o01_anoinicio + 3);
    foreach ($itensDotacao as $item) {
        $chave = $item->o08_elemento . $item->o56_descr . $item->o56_elemento . $item->o08_recurso;
        if (!array_key_exists($chave, $itens)) {
            $itens[$chave] = $item;
        }
        $itens[$chave]->sequenciais[$item->o05_anoreferencia] = $item->o05_sequencial;
        $itens[$chave]->valor_ano[$item->o05_anoreferencia] = $item->o05_valor;
    }
    // Conferencia de ano faltando
    foreach ($itens as $chave => $item) {
        if (count($item->valor_ano) < 4) { // Temos um problema no retorno dos anos
            foreach ($anosDotacao as $ano) {
                if (!array_key_exists($ano, $item->valor_ano)) {
                    $itens[$chave]->sequenciais[$ano] = 0;
                    $itens[$chave]->valor_ano[$ano] = 0;
                }
            }
        }
    }
    $oRetorno->itens = $itens;
} else if ($oParam->exec == "getInformacaoEstivativa") {
    $oDaoLei             = db_utils::getDao("ppaversao");
    $sSqlPPALei          = $oDaoLei->sql_query($oParam->o08_ppaversao);
    $rsPPALei            = $oDaoLei->sql_record($sSqlPPALei);
    if ($oDaoLei->numrows > 0) {
        $oDadosLei = db_utils::fieldsMemory($rsPPALei, 0);
    }
    $sCampos           = "o05_sequencial,";
    $sCampos          .= "o08_sequencial,";
    $sCampos          .= "o08_emendaimpositiva,";
    $sCampos          .= "o05_anoreferencia,";
    $sCampos          .= "o08_elemento,";
    $sCampos          .= "o56_descr,";
    $sCampos          .= "o56_elemento,";
    $sCampos          .= "o08_recurso,";
    $sCampos          .= "o15_descr,";
    $sCampos          .= "o08_localizadorgastos,";
    $sCampos          .= "o08_concarpeculiar,";
    $sCampos          .= "o11_descricao,";
    $sCampos          .= "round(o05_valor,2) as o05_valor, ";
    $sCampos          .= "o19_coddot";
    $oDaoPPaDotacao    = db_utils::getDao("ppaestimativadespesa");
    $sWhere            = "o05_sequencial IN ( " . str_replace("|", ",", $oParam->o05_sequencial) . ")";
    $sSqlDotacaoItens  = $oDaoPPaDotacao->sql_query_conplano(null, $sCampos, "o05_anoreferencia", $sWhere);

    $rsDotacaoItens  = $oDaoPPaDotacao->sql_record($sSqlDotacaoItens);
    $itensDotacao =  db_utils::getColectionByRecord($rsDotacaoItens, false, false, true);
    $itens = array();
    $i = 1;

    foreach ($itensDotacao as $item) {
        $chave = $item->o08_elemento . $item->o56_descr . $item->o56_elemento . $item->o08_recurso . $item->o08_emendaimpositiva;
        if (!array_key_exists($chave, $itens)) {
            $itens[$chave] = $item;
        }
        $itens[$chave]->sequenciais[$item->o05_anoreferencia] = $item->o05_sequencial;
        $itens[$chave]->ano[$item->o05_anoreferencia] = $item->o05_valor;   
    }

    $anosDotacao = array($oDadosLei->o01_anoinicio, $oDadosLei->o01_anoinicio + 1, $oDadosLei->o01_anoinicio + 2, $oDadosLei->o01_anoinicio + 3);
    // foreach ($anosDotacao as $anoDotacao) {
        foreach ($itens as $chave => $item) {
            foreach ($anosDotacao as $anoDotacao) {
            // foreach ($item->ano as $ano => $valor) {
                if (!array_key_exists($anoDotacao, $item->ano)) {
                    $itens[$chave]->ano[$anoDotacao] = 0;
                    $itens[$chave]->sequenciais[$anoDotacao] = 0;
                }
            }
        }

        foreach ($itens as $chave => $item) {
            $i = 1;
            ksort($itens[$chave]->ano);
            foreach ($item->ano as $ano => $valor) {
                $label = "ano_$i";
                $labelValor = "label_ano_$i";
                $itens[$chave]->$label = $valor;
                $itens[$chave]->$labelValor = $ano;
                $i++;
            }
        }

    $oRetorno->itens = $itens[$chave];
} else if ($oParam->exec == "salvarElemento") {
    require("model/ppadespesa.model.php");

    db_inicio_transacao();

    $oPPADespesa = new ppaDespesa($oParam->o08_ppaversao);
    $oDaoPPaDotacao = db_utils::getDao("ppadotacao");
    $oDaoppaVersao = db_utils::getDao("ppaversao");
    $sSqlVersao    = $oDaoppaVersao->sql_query($oParam->o08_ppaversao);
    $rsPPaVersao   = $oDaoppaVersao->sql_record($sSqlVersao);
    $oVersao       = db_utils::fieldsMemory($rsPPaVersao, 0);

    $sSqlDadosEstimativa = $oDaoPPaDotacao->sql_query_file($oParam->o08_sequencial);
    $rsDadosEstimativa   = $oDaoPPaDotacao->sql_record($sSqlDadosEstimativa);
    
    try {
        if ($oDaoPPaDotacao->numrows == 1) {
            $oDadosEstimativa = db_utils::fieldsMemory($rsDadosEstimativa, 0);
            if ($oDadosEstimativa->o08_elemento != $oParam->o08_elemento OR $oDadosEstimativa->o08_recurso != $oParam->o08_recurso) {
                $oDadosEstimativa->iAno = $oDadosEstimativa->o08_ano;
                $oDadosEstimativa->o08_recurso = $oParam->o08_recurso;
                $oDadosEstimativa->o08_elemento = $oParam->o08_elemento;
                $oPPADespesa->existeEstimativa($oDadosEstimativa);
            }
        }
    } catch (Exception $eErroDotacao) {
        $oRetorno->status = 2;
        $oRetorno->message = urlencode($eErroDotacao->getMessage());
    }
  
    $sSql = "   SELECT p2.o08_sequencial,
                       o05_sequencial,
                       o05_valor,
                       p2.o08_ano
                    FROM ppadotacao p1
                    INNER JOIN ppadotacao p2
                        ON p1.o08_orgao         = p2.o08_orgao
                        AND p1.o08_unidade      = p2.o08_unidade
                        AND p1.o08_funcao       = p2.o08_funcao
                        AND p1.o08_subfuncao    = p2.o08_subfuncao
                        AND p1.o08_programa     = p2.o08_programa
                        AND p1.o08_projativ     = p2.o08_projativ
                        AND p1.o08_ppaversao    = p2.o08_ppaversao
                        AND p1.o08_elemento     = p2.o08_elemento
                        AND p1.o08_recurso      = p2.o08_recurso
                    INNER JOIN ppaestimativadespesa on o07_coddot = p2.o08_sequencial
                    INNER JOIN ppaestimativa ON ppaestimativa.o05_sequencial = ppaestimativadespesa.o07_ppaestimativa
                WHERE p1.o08_sequencial = {$oParam->o08_sequencial} ";

    $sSql .= " AND p2.o08_ano >= p1.o08_ano ";
    $sSql .= " ORDER BY o05_sequencial";

    $rsPpaAnos = db_query($sSql);
    $sequenciais = explode("|", $oParam->o05_sequencial);

    $fontesOutraFuncao = $oParam->o08_funcao == 12 ? $fontesFuncao10 : $fontesFuncao12;
    if (isset($funcoesPermitidas[$oParam->o08_funcao]) && in_array($oParam->o08_recurso, $fontesOutraFuncao)) {
        $sErroMsg = "[2] A função informada ({$oParam->o08_funcao}) é incompatível com a fonte de recursos.";
        $oRetorno->status = 2;
        $oRetorno->message = urlencode($sErroMsg);
    }

    for ($iCont = 0; $iCont < pg_num_rows($rsPpaAnos); $iCont++) {
        $lSqlErro = false;

        $oPPAano = db_utils::fieldsMemory($rsPpaAnos, $iCont);
        if ($iCont == 0) {
            $iAnoInicio = $oPPAano->o08_ano;
        }
        /**
         * Apenas alteramos a cadastro da dotacao do ppa caso nao seje estimativa gerada pelo sistema
         */
        $oDaoPPaDotacao = db_utils::getDao("ppadotacao");
        if ($oParam->o19_coddot == "") {
            $oDaoPPaDotacao->o08_localizadorgastos = $oParam->o08_localizadorgastos;
            $oDaoPPaDotacao->o08_elemento          = $oParam->o08_elemento;
            $oDaoPPaDotacao->o08_recurso           = $oParam->o08_recurso;
            $oDaoPPaDotacao->o08_sequencial        = $oPPAano->o08_sequencial;
            $oDaoPPaDotacao->o08_concarpeculiar    = $oParam->o08_concarpeculiar;
            $oDaoPPaDotacao->o08_emendaimpositiva  = $oParam->o08_emendaimpositiva;
            $oDaoPPaDotacao->alterar($oPPAano->o08_sequencial);
        } else {
            $oDaoPPaDotacao->o08_recurso           = $oParam->o08_recurso;
            $oDaoPPaDotacao->o08_localizadorgastos = $oParam->o08_localizadorgastos;
            $oDaoPPaDotacao->o08_sequencial        = $oPPAano->o08_sequencial;
            $oDaoPPaDotacao->o08_concarpeculiar    = $oParam->o08_concarpeculiar;
            $oDaoPPaDotacao->o08_emendaimpositiva  = $oParam->o08_emendaimpositiva;
            $oDaoPPaDotacao->alterar($oPPAano->o08_sequencial);
            /**
             *
             * excluimos o vinculo da dotacao com a estimativa, caso houve modificacao no localizador de gastos da estimativa
             * do ppa.
             */
            $sSqlDadosEstimativa = $oDaoPPaDotacao->sql_query_file($oPPAano->o08_sequencial);
            $rsDadosEstimativa   = $oDaoPPaDotacao->sql_record($sSqlDadosEstimativa);
            if ($oDaoPPaDotacao->numrows == 1) {
                $oDadosEstimativa = db_utils::fieldsMemory($rsDadosEstimativa, 0);
                if ($oParam->o08_localizadorgastos != $oDadosEstimativa->o08_localizadorgastos) {
                    $oDaoPPaOrcDotacao = db_utils::getDao("ppadotacaoorcdotacao");
                    $oDaoPPaOrcDotacao->excluir(null, "o19_ppadotacao={$oPPAano->o08_sequencial}");
                    if ($oDaoPPaOrcDotacao->erro_status == 0) {
                        $oRetorno->status = 2;
                        $oRetorno->message = urlencode("Não foi possível alterar a dotação.\n{$oDaoPPaOrcDotacao->erro_msg}");
                    }
                }
            }
        }

        if ($oDaoPPaDotacao->erro_status == 0) {
            $oRetorno->status = 2;
            $oRetorno->message = urlencode("Não foi possível alterar a dotação.\n{$oDaoPPaDotacao->erro_msg}");
        }
        /**
         * Alteramos  valor da estimativa
         */
        // foreach ($sequenciais as $id => $sequencial) {
        $oDaoPPaestimativa = db_utils::getDao("ppaestimativa");
        $oDaoPPaestimativa->o05_sequencial = $sequenciais[$iCont];

        $nValorParam = 0; // ppa::getAcrescimosEstimativa($oParam->o08_elemento, $oPPAano->o08_ano);
        $posicao = "ano_" . ($iCont + 1);
        $nValor = $oParam->$posicao;

        if ($oPPAano->o08_ano > $iAnoInicio) {
            if ($nValorParam > 0) {
                $nValor *= $nValorParam;
            }
            $oParam->$posicao = $nValor;
        }

        $nValorSalvar = round($oParam->$posicao);
        if ($oParametroOrcamento->o50_liberadecimalppa == "t") {
            $nValorSalvar = round($oParam->$posicao, 2);
        }
        $oDaoPPaestimativa->o05_valor = "{$nValorSalvar}";
        if ($sequenciais[$iCont] == 0) {
            try {
                $dotacao = new stdClass();
                $dotacao = $oParam;
                $dotacao->nValor = "{$nValorSalvar}";
                $dotacao->iAno = $oVersao->o01_anoinicio + $iCont;
                $dotacao->o08_concarpeculiar = '000';
                $oPPADespesa->adicionarEstimativa($dotacao, $oParametroOrcamento);
            } catch (Exception $eErroDotacao) {
                $oRetorno->status = 2;
                $oRetorno->message = urlencode($eErroDotacao->getMessage());
            }
        } else {
            $oDaoPPaestimativa->alterar($sequenciais[$iCont]);
            if ($oDaoPPaestimativa->erro_status == 0) {
                $oRetorno->status = 2;
                $oRetorno->message = urlencode("Não foi possível alterar a dotação.\n{$oDaoPPaestimativa->erro_msg}");
            }
        }

        if ($oRetorno->status == 2) {
            db_fim_transacao(true);
        } else {
            db_fim_transacao(false);
        }
    }
} else if ($oParam->exec == "excluirElemento") {
    DB::statement('BEGIN');
    $oDaoPPaEstimativaDespesa = db_utils::getDao("ppaestimativadespesa");
    $oDaoPPaDotacao           = db_utils::getDao('ppadotacao');
    $oDaoPPaOrcDotacao        = db_utils::getDao("ppadotacaoorcdotacao");
    $oDaoPPaEstimativa        = db_utils::getDao("ppaestimativa");

    $sSqlPPaEstimativaDespesa = $oDaoPPaEstimativaDespesa->sql_query(null, "*", null, "o07_ppaestimativa IN (" . str_replace("|", ",", $oParam->o05_sequencial) . ")");
    $rsPPaEstimativaDespesa   = $oDaoPPaEstimativaDespesa->sql_record($sSqlPPaEstimativaDespesa);

    for ($iCont = 0; $iCont < pg_num_rows($rsPPaEstimativaDespesa); $iCont++) {
        $oPPaEstimativaDespesa = db_utils::fieldsMemory($rsPPaEstimativaDespesa, $iCont);
        $oRetorno = excluirDotacao($oDaoPPaOrcDotacao, null, 'o19_ppadotacao = ' . $oPPaEstimativaDespesa->o07_coddot);
        if (!$oRetorno->lSqlErro) {
            $oRetorno = excluirDotacao($oDaoPPaDotacao, $oPPaEstimativaDespesa->o07_coddot);
        }
    }

    if (!$oRetorno->lSqlErro) {
        $oRetorno = excluirDotacao($oDaoPPaEstimativaDespesa, null, "o07_ppaestimativa IN (" . str_replace("|", ",", $oParam->o05_sequencial) . ")");
    }

    if (!$oRetorno->lSqlErro) {
        $sequenciais = explode("|", $oParam->o05_sequencial);
        foreach ($sequenciais as $sequencial) {
            $oRetorno = excluirDotacao($oDaoPPaEstimativa, $sequencial);
            $oDaoPPaEstimativa->excluir($sequencial);
        }
    }

    if ($oRetorno->lSqlErro == true) {
        DB::statement('ROLLBACK');
    } else {
        DB::statement('COMMIT');
    }
} else if ($oParam->exec == "alterarAcoesGrupo") {
    /**
     * Selecionamos todos as dotações que pertencem ao grupo
     */
    $sCampos           = "o05_sequencial,";
    $sCampos          .= "o08_sequencial,";
    $sCampos          .= "o05_anoreferencia,";
    $sCampos          .= "o08_elemento,";
    $sCampos          .= "o56_descr,";
    $sCampos          .= "o08_concarpeculiar,";
    $sCampos          .= "o08_recurso,";
    $sCampos          .= "o15_descr,";
    $sCampos          .= "o08_localizadorgastos,";
    $sCampos          .= "o11_descricao,";
    $sCampos          .= "round(o05_valor,2) as o05_valor, ";
    $sCampos          .= "o19_sequencial,";
    $sCampos          .= "o19_coddot,";
    $sCampos          .= "o19_anousu";
    $oDaoPPaDotacao    = db_utils::getDao("ppaestimativadespesa");
    $sWhere       =  " o08_instit=" . db_getsession("DB_instit");
    $sWhere      .=  " and o08_orgao          = {$oParam->o40_orgao}";
    $sWhere      .=  " and o08_unidade        = {$oParam->o41_unidade}";
    $sWhere      .=  " and o08_funcao         = {$oParam->o52_funcao}";
    $sWhere      .=  " and o08_subfuncao      = {$oParam->o53_subfuncao}";
    $sWhere      .=  " and o08_programa       = {$oParam->o54_programa}";
    $sWhere      .=  " and o08_projativ       = {$oParam->o55_projativ}";
    $sWhere      .=  " and o08_ppaversao      = {$oParam->o08_ppaversao}";

    $sSqlDotacaoItens  = $oDaoPPaDotacao->sql_query_conplano(
        null,
        $sCampos,
        'o05_sequencial',
        $sWhere
    );
    $rsDotacaoItens  = $oDaoPPaDotacao->sql_record($sSqlDotacaoItens);
    $oRetorno->itens = db_utils::getColectionByRecord($rsDotacaoItens);

    /**
     * percorremos as dotações, e verificamos se com a modificação feita pelo usuário já existe uma
     * outra dotacao con as mesmas informações.
     * nesse caso, Devemso cancelar o procedimento e informar ao usário
     */

    db_inicio_transacao();
    $oDaoPPaDotacao = db_utils::getDao("ppadotacao");
    foreach ($oRetorno->itens  as $oDotacao) {

        $oDaoPPaDotacao->o08_sequencial       = $oDotacao->o08_sequencial;
        $oDaoPPaDotacao->o08_funcao           = $oParam->oAlterar->o08_funcao;
        $oDaoPPaDotacao->o08_subfuncao        = $oParam->oAlterar->o08_subfuncao;
        $oDaoPPaDotacao->o08_unidade          = $oParam->oAlterar->o08_unidade;
        $oDaoPPaDotacao->o08_orgao            = $oParam->oAlterar->o08_orgao;
        $oDaoPPaDotacao->o08_projativ         = $oParam->oAlterar->o08_projativ;
        $oDaoPPaDotacao->o08_programa         = $oParam->oAlterar->o08_programa;
        //$oDaoPPaDotacao->o08_concarpeculiar   = $oParam->oAlterar->o08_concarpeculiar;
        $oDaoPPaDotacao->alterar($oDotacao->o08_sequencial);

        if ($oDaoPPaDotacao->erro_status == 0) {

            $oRetorno->status  = 2;
            $oRetorno->message = urlencode($oDaoPPaDotacao->erro_msg);
            break;
        }

        //Verifica se existe a nova dotação
        $oDaoDotacao    = db_utils::getDao("orcdotacao");
        $sWhere         = " o58_orgao = {$oParam->oAlterar->o08_orgao} ";
        $sWhere        .= " and o58_unidade = {$oParam->oAlterar->o08_unidade} ";
        $sWhere        .= " and o58_funcao = {$oParam->oAlterar->o08_funcao} ";
        $sWhere        .= " and o58_subfuncao = {$oParam->oAlterar->o08_subfuncao} ";
        $sWhere        .= " and o58_programa = {$oParam->oAlterar->o08_programa} ";
        $sWhere        .= " and o58_projativ = {$oParam->oAlterar->o08_projativ} ";
        $sWhere        .= " and o58_codele = {$oDotacao->o08_elemento} ";
        if ($oDotacao->o19_anousu != '') {
            $sWhere    .= " and o58_anousu = {$oDotacao->o19_anousu} ";
        } else {
            $sWhere    .= " and o58_anousu = ";
            $sWhere    .= $oDotacao->o05_anoreferencia > db_getsession("DB_anousu") ? db_getsession("DB_anousu") : $oDotacao->o05_anoreferencia;
        }

        $sSqlDotacao    = $oDaoDotacao->sql_query_file(null, null, "o58_coddot", null, $sWhere);
        $rsDotacao      = $oDaoDotacao->sql_record($sSqlDotacao);

        if ($oDaoDotacao->numrows > 0) {

            $oOrcDotacao = db_utils::fieldsMemory($rsDotacao, 0);

            /**
             * Caso não exista vinculo na ppadotacaoorcdotacao, cria
             */
            if ($oDotacao->o19_coddot == '') {
                $oDaoPPaOrcDotacao = db_utils::getDao("ppadotacaoorcdotacao");
                $oDaoPPaOrcDotacao->o19_ppadotacao = $oDotacao->o08_sequencial;
                $oDaoPPaOrcDotacao->o19_coddot = $oOrcDotacao->o58_coddot;
                $oDaoPPaOrcDotacao->o19_anousu = $oDotacao->o05_anoreferencia < db_getsession("DB_anousu") ? $oDotacao->o05_anoreferencia : db_getsession("DB_anousu");
                $oDaoPPaOrcDotacao->incluir();

                if ($oDaoPPaOrcDotacao->erro_status == 0) {
                    $oRetorno->status = 2;
                    echo $oDaoPPaOrcDotacao->erro_msg;
                    die;
                    $oRetorno->message = urlencode("Não foi possível alterar a dotação.\n{$oDaoPPaOrcDotacao->erro_msg}");
                    break;
                }
            } elseif ($oOrcDotacao->o58_coddot != $oDotacao->o19_coddot) {

                /**
                 * Caso exista e o cod dotação seja diferente do existente na ppadotacaoorcdotacao,
                 * atualiza a ppadotacaoorcdotacao
                 */

                $oDaoPPaOrcDotacao = db_utils::getDao("ppadotacaoorcdotacao");
                $oDaoPPaOrcDotacao->o19_sequencial = $oDotacao->o19_sequencial;
                $oDaoPPaOrcDotacao->o19_coddot = $oOrcDotacao->o58_coddot;
                $oDaoPPaOrcDotacao->alterar($oDotacao->o19_sequencial);
                if ($oDaoPPaOrcDotacao->erro_status == 0) {
                    $oRetorno->status = 2;
                    $oRetorno->message = urlencode("Não foi possível alterar a dotação.\n{$oDaoPPaOrcDotacao->erro_msg}");
                    break;
                }
            }
        } else {

            //Exclui o registro da ppadotacaoorcdotacao
            if ($oDotacao->o19_sequencial != '') {
                $oDaoPPaOrcDotacao = db_utils::getDao("ppadotacaoorcdotacao");
                $oDaoPPaOrcDotacao->excluir(null, "o19_sequencial={$oDotacao->o19_sequencial}");
                if ($oDaoPPaOrcDotacao->erro_status == 0) {

                    $oRetorno->status = 2;
                    $oRetorno->message = urlencode("Não foi possível alterar a dotação.\n{$oDaoPPaOrcDotacao->erro_msg}");
                }
            }
        }
    }

    if ($oRetorno->status == 1) {
        db_fim_transacao(false);
    } else {
        db_fim_transacao(true);
    }
} else if ($oParam->exec == "incluirAcao") {
    require("model/ppadespesa.model.php");
    $oPPADespesa = new ppaDespesa($oParam->o08_ppaversao);
    try {

        if (isset($funcoesPermitidas[$oParam->o08_funcao]) && !in_array($oParam->o08_recurso, $funcoesPermitidas[$oParam->o08_funcao])) {
            $sErroMsg = "[3] A função informada ({$oParam->o08_funcao}) é incompatível com a fonte de recursos.";
            $oRetorno->status = 2;
            $oRetorno->message = urlencode($sErroMsg);
        }

        $oDaoppaVersao = db_utils::getDao("ppaversao");
        $sSqlVersao    = $oDaoppaVersao->sql_query($oParam->o08_ppaversao);
        $rsPPaVersao   = $oDaoppaVersao->sql_record($sSqlVersao);
        $oVersao       = db_utils::fieldsMemory($rsPPaVersao, 0);
        // db_inicio_transacao();
        $idxAno = 1;
        for ($iAno = $oVersao->o01_anoinicio; $iAno <= $oVersao->o01_anofinal; $iAno++) {
            $oParam->oDotacao->o08_concarpeculiar = '000';
            $posicao = "ano_{$idxAno}";
            $idxAno++;
            $nValor = $oParam->oDotacao->$posicao;
            if ($iAno >= $oVersao->o01_anoinicio) {
                $oParam->oDotacao->nValor = $nValor;
                $oParam->oDotacao->iAno   = $iAno;
                $oPPADespesa->adicionarEstimativa($oParam->oDotacao, $oParametroOrcamento);
            }
        }

        // db_fim_transacao(false);
    } catch (Exception $eErroDotacao) {
        $oRetorno->status = 2;
        $oRetorno->message = urlencode($eErroDotacao->getMessage());
        // db_fim_transacao(true);
    }
} else if ($oParam->exec == "buscarAcrescimoEstimativa") {
    try {
        $valor_2  = ppa::getAcrescimosEstimativa($oParam->o08_elemento, $oParam->ano_2);
        if ($valor_2 > 0) {
            $oParam->valor_2 *= $valor_2;
        }

        if ($oParametroOrcamento->o50_arredondavaloresppa == "t") $oParam->valor_2 = ppa::arredondaValor($oParam->valor_2);
        $oParam->valor_2 = $oParam->valor_2 > 0 ? $oParam->valor_2 : 0;

        $valor_3  = ppa::getAcrescimosEstimativa($oParam->o08_elemento, $oParam->ano_3);
        if ($valor_3 > 0) {
            $oParam->valor_3 = $oParam->valor_2 * $valor_3;
        }

        if ($oParametroOrcamento->o50_arredondavaloresppa == "t") $oParam->valor_3 = ppa::arredondaValor($oParam->valor_3);
        $oParam->valor_3 = $oParam->valor_3 > 0 ? $oParam->valor_3 : 0;
        
        $valor_4  = ppa::getAcrescimosEstimativa($oParam->o08_elemento, $oParam->ano_4);
        if ($valor_4 > 0) {
            $oParam->valor_4 = $oParam->valor_3 * $valor_4;
        }

        if ($oParametroOrcamento->o50_arredondavaloresppa == "t") $oParam->valor_4 = ppa::arredondaValor($oParam->valor_4);
        $oParam->valor_4 = $oParam->valor_4 > 0 ? $oParam->valor_4 : 0;

        if ($oParametroOrcamento->o50_liberadecimalppa == "t") {
            $oRetorno->valor_2 = number_format($oParam->valor_2, 2, '.', '');
            $oRetorno->valor_3 = number_format($oParam->valor_3, 2, '.', '');
            $oRetorno->valor_4 = number_format($oParam->valor_4, 2, '.', '');
        } else {
            $oRetorno->valor_2 = round($oParam->valor_2);
            $oRetorno->valor_3 = round($oParam->valor_3);
            $oRetorno->valor_4 = round($oParam->valor_4);
        }
    } catch (Exception $eErroDotacao) {
        $oRetorno->status = 2;
        $oRetorno->message = urlencode($eErroDotacao->getMessage());
    }
}
echo $oJson->encode($oRetorno);

function excluirDotacao($classe, $sequencial, $where = null) 
{
    $retorno           = new stdClass();
    $retorno->lSqlErro = false;
    $retorno->status   = 1;
    $retorno->message  = '';
    $classe->excluir($sequencial, $where);

    if ($classe->erro_status == 0) {
        $retorno->status  = 2;
        $retorno->message = 'Erro ao excluir: ' . urlencode($oDaoPPaOrcDotacao->erro_msg);
        $retorno->lSqlErro = true;
    }
    return $retorno;
}