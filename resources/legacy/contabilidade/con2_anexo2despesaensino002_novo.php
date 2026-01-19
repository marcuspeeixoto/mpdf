<?
/*
 *     E-cidade Software Publico para Gestao Municipal
 *  Copyright (C) 2014  DBSeller Servicos de Informatica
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

require_once("dbforms/db_funcoes.php");
require_once("libs/db_stdlib.php");
require_once("libs/db_conecta.php");
require_once("libs/db_sessoes.php");
require_once("libs/db_usuariosonline.php");

use Mpdf\Mpdf;
use Mpdf\MpdfException;

require_once("libs/db_liborcamento.php");
require_once("libs/db_libcontabilidade.php");
require_once("libs/db_sql.php");
require_once("classes/db_cgm_classe.php");
require_once("classes/db_slip_classe.php");
require_once("classes/db_infocomplementaresinstit_classe.php");
require_once("classes/db_empresto_classe.php");
require_once("classes/db_empempenho_classe.php");
require_once("model/contabilidade/relatorios/ensino/RelatorioReceitaeDespesaEnsino.model.php");


$clselorcdotacao = new cl_selorcdotacao();
$clrotulo = new rotulocampo;

db_postmemory($HTTP_POST_VARS);

$dtini = implode("-", array_reverse(explode("/", $DBtxt21)));
$dtfim = implode("-", array_reverse(explode("/", $DBtxt22)));

$clinfocomplementaresinstit = new cl_infocomplementaresinstit();
$clSlip = new cl_slip();

$instits = str_replace('-', ', ', $db_selinstit);
$aInstits = explode(",", $instits);

if (count($aInstits) > 1) {
    $oInstit = new Instituicao();
    $oInstit = $oInstit->getDadosPrefeitura();
} else {
    foreach ($aInstits as $iInstit) {
        $oInstit = new Instituicao($iInstit);
    }
}

function getEmpenhosApagar($aFontes, $dtini, $dtfim, $instits, $tipo, $where = null)
{
    $clempempenho = new cl_empempenho();
    $sSqlOrder    = "";
    $sCampos      = "o15_codtri, sum(e60_vlremp) as vlremp, sum(vlranu) as vlranu,  sum(vlrpag) as vlrpago, sum(vlrliq) as vlrliq ";
    $sSqlWhere    = " o15_codigo in (" . implode(",", $aFontes) . ") ";
    if ($where) {
        $sSqlWhere .= " AND " . $where;
    }
    $sSqlWhere .= " group by 1 ";

    $aEmpEmpenho  = $clempempenho->getEmpenhosMovimentosPeriodo(db_getsession("DB_anousu"), $dtini, $dtfim, $instits, $sCampos, $sSqlWhere, $sSqlOrder);
    $valorEmpLQDAPagar = 0;
    $valorEmpNaoLQDAPagar = 0;
    foreach ($aEmpEmpenho as $oEmp) {
        $valorEmpLQDAPagar += ($oEmp->vlrliq - $oEmp->vlrpago);
        $valorEmpNaoLQDAPagar += ($oEmp->vlremp - $oEmp->vlranu - $oEmp->vlrliq);
    }

    if ($tipo == 'lqd') {
        return  $valorEmpLQDAPagar;
    }
    return  $valorEmpNaoLQDAPagar;
}

function getDespesasCusteadosComSuperavit($aFontes, $dtini, $dtfim, $instits)
{
    $clempempenho = new cl_empempenho();
    $sSqlOrder = "";
    $sCampos = " o15_codtri, sum(vlrpag) as vlrpag ";
    $sSqlWhere = " o15_codigo in (" . implode(",", $aFontes) . ") group by 1";
    $dtfim = db_getsession("DB_anousu") . "-04-30";
    $aEmpEmpenho = $clempempenho->getDespesasCusteadosComSuperavit(db_getsession("DB_anousu"), $dtini, $dtfim, $instits,  $sCampos, $sSqlWhere, $sSqlOrder);
    $valorEmpPagoSuperavit = 0;
    foreach ($aEmpEmpenho as $oEmp) {
        $valorEmpPagoSuperavit += $oEmp->vlrpag;
    }
    return  $valorEmpPagoSuperavit;
}

function getValorNaturezaReceita($aNaturecaReceita, $aFontes, $anoUsu, $dtIni, $dtFim, $instits)
{
    $nReceitaTotal = 0;
    $sWhereReceita      = " o70_instit in ({$instits}) ";
    $sWhereReceita      .= " and o70_codigo in ( select o15_codigo from orctiporec where o15_codigo in ({$aFontes}) )";
    $rsReceitas = db_receitasaldo(11, 1, 3, true, $sWhereReceita, $anoUsu, $dtIni, $dtFim, false, ' * ', true, 0);
    $aReceitas = db_utils::getColectionByRecord($rsReceitas);
    db_query("drop table if exists work_receita");
    criarWorkReceita($sWhereReceita, array($anoUsu), $dtIni, $dtFim);
    foreach ($aNaturecaReceita as $sNatureza) {
        $aReceitas = getSaldoReceita(null, "sum(saldo_arrecadado_acumulado) as saldo_arrecadado_acumulado", null, "o57_fonte like '{$sNatureza}'");
        $nReceita = count($aReceitas) > 0 ? $aReceitas[0]->saldo_arrecadado_acumulado : 0;
        $nReceitaTotal = $nReceitaTotal + $nReceita;
    }

    db_query("drop table if exists work_receita");
    return $nReceitaTotal;
}

function getCancelamentoRestosComDisponilibidade($aFontes, $dtini, $dtfim, $instits)
{
    $aCodEmp = array();
    db_inicio_transacao();
    $clEmpResto = new cl_empresto();
    $sSqlOrder = "";
    $sCampos = " o15_codtri, e60_codemp, sum(vlrpag) as pagorpp, sum(vlrpagnproc) as pagorpnp ";
    $sSqlWhere = " o15_codigo in (" . implode(",", $aFontes) . ") ";
    $sSqlWhere .= " group by 1, 2 ";
    $aEmpRestos = $clEmpResto->getRestosPagarFontePeriodo(db_getsession("DB_anousu"), $dtini, $dtfim, $instits, $sCampos, $sSqlWhere, $sSqlOrder);

    foreach ($aEmpRestos as $oEmpResto) {
        $aCodEmp[] = $oEmpResto->e60_codemp;
    }

    db_query("drop table if exists work_pl");
    db_fim_transacao();

    $aDadosEmpenhos = getDespesasInscritasRPComDisponibilidade(db_getsession("DB_anousu"), $instits, $aCodEmp);

    $clempresto = new cl_empresto();
    $sSqlOrder = "";
    $sSqlWhere = "";
    $sCampos = " o15_codtri, o15_codigo, sum(vlranu) as vlranu ";
    $sSqlWhere = " {$aDadosEmpenhos} group by o15_codtri, o15_codigo";
    $aEmpRestos = $clempresto->getRestosPagarInscritosComDisponibilidadeFin(db_getsession("DB_anousu"), $dtini, $dtfim, $instits, $sCampos, $sSqlWhere, $sSqlOrder);
    $valorRpAnulado = 0;
    foreach ($aEmpRestos as $oEmpResto) {
        $valorRpAnulado += $oEmpResto->vlranu;
    }
    return $valorRpAnulado;
}

function getRestosSemDisponilibidadeFundeb($aFontes, $dtIni, $dtFim, $aInstits, $where = null)
{
    $iSaldoRestosAPagarSemDisponibilidade = 0;
    $aCodEmp = array();
    foreach ($aFontes as $sFonte) {
        db_inicio_transacao();
        $clEmpResto = new cl_empresto();
        $sSqlOrder = "";
        $sCampos = " o15_codtri, e60_codemp, sum(vlrpag) as pagorpp, sum(vlrpagnproc) as pagorpnp ";
        $sSqlWhere = " o15_codigo in ($sFonte) ";
        if ($where) {
            $sSqlWhere .= " AND " . $where;
        }
        $sSqlWhere .= " group by 1, 2 ";
        $aEmpRestos = $clEmpResto->getRestosPagarFontePeriodo(db_getsession("DB_anousu"), $dtIni, $dtFim, $aInstits, $sCampos, $sSqlWhere, $sSqlOrder);

        foreach ($aEmpRestos as $oEmpResto) {
            if ($oEmpResto->pagorpp + $oEmpResto->pagorpnp > 0) {
                $aCodEmp[] = $oEmpResto->e60_codemp;
            }
        }

        db_query("drop table if exists work_pl");
        db_fim_transacao();
    }

    $aDadosEmpenhos = getDespesasInscritasRP(db_getsession("DB_anousu"), $aInstits, $aCodEmp);

    db_inicio_transacao();

    $clEmpResto = new cl_empresto();
    $sSqlOrder = "";
    $sCampos = " sum(vlrpag) as pagorpp, sum(vlrpagnproc) as pagorpnp ";
    $sSqlWhere = " {$aDadosEmpenhos} ";
    $aEmpRestos = $clEmpResto->getRestosPagarFontePeriodo(db_getsession("DB_anousu"), $dtIni, $dtFim, $aInstits, $sCampos, $sSqlWhere, $sSqlOrder);

    foreach ($aEmpRestos as $oEmpResto) {
        if ($oEmpResto->pagorpp + $oEmpResto->pagorpnp > 0) {
            $iSaldoRestosAPagarSemDisponibilidade += $oEmpResto->pagorpp + $oEmpResto->pagorpnp;
        }
    }

    db_query("drop table if exists work_pl");
    db_fim_transacao();

    $resultado = $iSaldoRestosAPagarSemDisponibilidade;

    return $resultado < 0 ? 0 : $resultado;
}

function getDespesasInscritasRP($ano, $instits, $codEmp = null)
{

    $sql = "
        SELECT 
            c223_codemp,
            c223_anousu
        FROM despesasinscritasrp 
        WHERE 
            c223_anousu < " . ($ano) . "
            AND c223_instit IN ({$instits}) 
            AND (c223_vlrsemdisrpnp + c223_vlrsemdisrpp) > 0 ";
    $sql .= " AND c223_codemp IN (" . implode(",", $codEmp) . ") ";

    $result = db_query($sql);
    $empenhosanos = [];

    if ($result && pg_num_rows($result) > 0) {

        $rows = db_utils::getColectionByRecord($result);

        foreach ($rows as $row) {
            $empenhosanos[] = "(e60_codemp = '{$row->c223_codemp}' AND e60_anousu = '{$row->c223_anousu}')";
        }
    }
    return implode(" OR ", $empenhosanos);
}

function getDespesasInscritasRPComDisponibilidade($ano, $instits, $codEmp = null)
{

    $sql = "
        SELECT 
            c223_codemp,
            c223_anousu
        FROM despesasinscritasrp 
        WHERE 
            c223_anousu < " . ($ano) . "
            AND c223_instit IN ({$instits}) 
            AND (c223_vlrdisrpnp + c223_vlrdisrpp) > 0 ";
    $sql .= " AND c223_codemp IN (" . implode(",", $codEmp) . ") ";

    $result = db_query($sql);
    $empenhosanos = [];

    if ($result && pg_num_rows($result) > 0) {

        $rows = db_utils::getColectionByRecord($result);

        foreach ($rows as $row) {
            $empenhosanos[] = "(e60_codemp = '{$row->c223_codemp}' AND e60_anousu = '{$row->c223_anousu}')";
        }
    }
    return implode(" OR ", $empenhosanos);
}

db_inicio_transacao();

/**
 * pego todas as instituições;
 */
$rsInstits = $clinfocomplementaresinstit->sql_record($clinfocomplementaresinstit->sql_query(null, "si09_instit, si09_tipoinstit", null, null));

$ainstitunticoes = array();
for ($i = 0; $i < pg_num_rows($rsInstits); $i++) {
    $odadosInstint = db_utils::fieldsMemory($rsInstits, $i);
    $ainstitunticoes[] = $odadosInstint->si09_instit;
}
$iInstituicoes = implode(',', $ainstitunticoes);

$rsTipoinstit = $clinfocomplementaresinstit->sql_record($clinfocomplementaresinstit->sql_query(null, "si09_sequencial, si09_tipoinstit", null, "si09_instit in( {$instits})"));

/**
 * busco o tipo de instituicao
 */
$ainstitunticoes = array();
$aTipoistituicao = array();

for ($i = 0; $i < pg_num_rows($rsTipoinstit); $i++) {
    $odadosInstint = db_utils::fieldsMemory($rsTipoinstit, $i);
    $aTipoistituicao[] = $odadosInstint->si09_tipoinstit;
    $iCont = pg_num_rows($rsTipoinstit);
}


$sWhereDespesa      = " o58_instit in({$instits})";
db_query("drop table if exists work_dotacao");
criaWorkDotacao($sWhereDespesa, array($anousu), $dtini, $dtfim);

$sWhereReceita      = "o70_instit in ({$instits})";
$rsReceitas = db_receitasaldo(11, 1, 3, true, $sWhereReceita, $anousu, $dtini, $dtfim, false, ' * ', true, 0);
$aReceitas = db_utils::getColectionByRecord($rsReceitas);
db_query("drop table if exists work_receita");
criarWorkReceita($sWhereReceita, array($anousu), $dtini, $dtfim);


$nTotalReceitasRecebidasFundeb = 0;
$nContribuicaoFundeb = 0;

$nDevolucaoRecursoFundeb = 0;
$rsSlip = $clSlip->sql_record($clSlip->sql_query_fundeb($dtini, $dtfim, $aInstits));
$nDevolucaoRecursoFundeb = db_utils::fieldsMemory($rsSlip, 0)->k17_valor;

$nTransferenciaRecebidaFundeb = 0;

$aTransferenciasRecebidasFundeb = getSaldoReceita(null, "sum(saldo_arrecadado_acumulado) as saldo_arrecadado_acumulado", null, "o57_fonte like '417515001%'");

$nTransferenciaRecebidaFundeb = count($aTransferenciasRecebidasFundeb) > 0 ? $aTransferenciasRecebidasFundeb[0]->saldo_arrecadado_acumulado : 0;

$aTotalContribuicaoFundeb = getSaldoReceita(null, "sum(saldo_arrecadado_acumulado) as saldo_arrecadado_acumulado", null, "o57_fonte like '495%'");
$nTotalContribuicaoFundeb = count($aTotalContribuicaoFundeb) > 0 ? $aTotalContribuicaoFundeb[0]->saldo_arrecadado_acumulado : 0;

$nTotalReceitasRecebidasFundeb = abs($nDevolucaoRecursoFundeb) + abs($nTransferenciaRecebidaFundeb);
$nResulatadoLiquidoTransfFundeb = $nTotalReceitasRecebidasFundeb - abs($nTotalContribuicaoFundeb);


$fSubTotal    = 0;
$aSubFuncoes  = array(122, 272, 271, 361, 365, 366, 367, 843);
$sFuncao      = "12, 28";
$aFonte       = array("'15000001','25000001'");
$aFonte2      = array("'17180000'");
$aFonteFundeb = array("'15020001','15400000'");
$oReceitaeDespesaEnsino = new RelatorioReceitaeDespesaEnsino();

/**
 * mPDF
 * @param string $mode | padrão: BLANK
 * @param mixed $format | padrão: A4
 * @param float $default_font_size | padrão: 0
 * @param string $default_font | padrão: ''
 * @param float $margin_left | padrão: 15
 * @param float $margin_right | padrão: 15
 * @param float $margin_top | padrão: 16
 * @param float $margin_bottom | padrão: 16
 * @param float $margin_header | padrão: 9
 * @param float $margin_footer | padrão: 9
 *
 * Nenhum dos parâmetros é obrigatório
 */

try {
    $mPDF = new Mpdf([
        'mode' => '',
        'format' => 'A4',
        'orientation' => 'L',
        'margin_left' => 10,
        'margin_right' => 10,
        'margin_top' => 20,
        'margin_bottom' => 10,
        'margin_header' => 5,
        'margin_footer' => 11,
    ]);
    // DEFINE O FUSO HORARIO COMO O HORARIO DE BRASILIA
    date_default_timezone_set('America/Sao_Paulo');
    // CRIA UMA VARIAVEL E ARMAZENA A HORA ATUAL DO FUSO-HORÀRIO DEFINIDO (BRASÍLIA)
    $dataLocal = date('d/m/Y H:i:s', time());

    $header = " <header>
                <div style=\" height: 120px; font-family:Arial\">
                    <div style=\"width:33%; float:left; padding:5px; font-size:10px;\">
                        <b><i>{$oInstit->getDescricao()}</i></b><br/>
                        <i>{$oInstit->getLogradouro()}, {$oInstit->getNumero()}</i><br/>
                        <i>{$oInstit->getMunicipio()} - {$oInstit->getUf()}</i><br/>
                        <i>{$oInstit->getTelefone()} - CNPJ: " . db_formatar($oInstit->getCNPJ(), "cnpj") . "</i><br/>
                        <i>{$oInstit->getSite()}</i>
                    </div>
                    <div style=\"width:25%; float:right\" class=\"box\">
                        <b>Relatório Despesa Ensino - Anexo III</b><br/>
                        <b>INSTITUIÇÕES:</b> ";
    foreach ($aInstits as $iInstit) {
        $oInstituicao = new Instituicao($iInstit);
        $header .= "(" . trim($oInstituicao->getCodigo()) . ") " . $oInstituicao->getDescricao() . " ";
    }
    $header .= "<br/> <b>PERÍODO:</b> {$DBtxt21} A {$DBtxt22} <br/>
                    </div>
                </div>
           </header>";

    $footer = "<footer>
                <div style='border-top:1px solid #000;width:100%;font-family:sans-serif;font-size:10px;height:10px;'>
                    <div style='text-align:left;font-style:italic;width:90%;float:left;'>
                        Financeiro>Contabilidade>Relatórios de Acompanhamento>Receita Despesa Ensino - Anexo III
                        Emissor: " . db_getsession("DB_login") . " Exerc: " . db_getsession("DB_anousu") . " Data:" . $dataLocal  . "
                    <div style='text-align:right;float:right;width:10%;'>
                        {PAGENO}
                    </div>
                </div>
            </footer>";

    $mPDF->WriteHTML(file_get_contents('estilos/tab_relatorio.css'), 1);
    $mPDF->setHTMLHeader(utf8_encode($header), 'O', true);
    $mPDF->setHTMLFooter(utf8_encode($footer), 'O', true);
    $mPDF->shrink_tables_to_fit = 1;

    ob_start();
?>
    <html>

    <head>
        <style type="text/css">
            .ritz .waffle {
                color: inherit;
                font-family: 'Arial';
                font-size: 10px;
                width: 100%;
            }

            .title-relatorio {
                text-align: center;
                padding-top: 50px;
            }

            .tr-table {
                height: 20px;
            }

            .body-relatorio {
                width: 100%;
                height: 80%;
            }

            .footer-row {
                height: 20px;
                background-color: #d8d8d8;
                width: 80%;
                border: 1px SOLID #000000;
                font-family: 'Arial';
                font-size: 10px;
                font-weight: bold;
                padding: 2px 3px 2px 3px;
                text-align: right;
                vertical-align: bottom;
                white-space: nowrap;
            }

            .footer-row-valor {
                height: 20px;
                background-color: #d8d8d8;
                width: 20%;
                border-right: 1px SOLID #000000;
                border-top: 1px SOLID #000000;
                border-bottom: 1px SOLID #000000;
                font-family: 'Arial', Calibre;
                font-size: 10px;
                font-weight: bold;
                padding: 2px 3px 2px 3px;
                text-align: right;
                vertical-align: bottom;
                white-space: nowrap;
            }

            .footer-total-row {
                height: 20px;
                background-color: #d8d8d8;
                width: 80%;
                border: 1px SOLID #000000;
                font-family: 'Arial';
                font-size: 10px;
                font-weight: bold;
                padding: 2px 3px 2px 3px;
                text-align: left;
                vertical-align: bottom;
                white-space: nowrap;
            }

            .footer-total-row-valor {
                height: 20px;
                background-color: #d8d8d8;
                width: 20%;
                border-right: 1px SOLID #000000;
                border-top: 1px SOLID #000000;
                border-bottom: 1px SOLID #000000;
                font-family: 'Arial', Calibre;
                font-size: 10px;
                font-weight: bold;
                padding: 2px 3px 2px 3px;
                text-align: right;
                vertical-align: bottom;
                white-space: nowrap;
            }

            .title-row {
                background-color: #ffffff;
                direction: ltr;
                padding: 2px 3px 2px 3px;
                font-size: 10px;
                font-weight: bold;
            }

            .subtitle-2-row {
                background-color: #d8d8d8;
                direction: ltr;
                padding: 2px 3px 2px 3px;
                font-size: 10px;
                border-left: 1px SOLID #000000;
                border-right: 1px SOLID #000000;
                font-weight: bold;
            }

            .subtitle-4-row {
                background-color: #d8d8d8;
                direction: ltr;
                padding: 2px 3px 2px 3px;
                font-size: 10px;
                font-weight: bold;
            }

            .subtitle-3-row {
                background-color: #d8d8d8;
                direction: ltr;
                padding: 2px 3px 2px 3px;
                font-size: 10px;
                border-left: 1px SOLID #000000;
                border-right: 1px SOLID #000000;
                font-weight: bold;
            }

            .subtitle-row {
                background-color: #d8d8d8;
                direction: ltr;
                border: 0.5px SOLID #000000;
                font-size: 10px;
                padding: 2px 3px 2px 3px;
                font-weight: bold;
            }

            .text-row {
                background-color: #ffffff;
                color: #000000;
                direction: ltr;
                font-size: 10px;
                vertical-align: bottom;
                white-space: nowrap;
                padding: 2px 2px 2px 2px;
            }

            .ritz .waffle .clear {
                background-color: #ffffff;
                color: #000000;
                direction: ltr;
                font-size: 10pt;
                padding: 2px 3px 2px 3px;
                white-space: nowrap;
            }
        </style>
    </head>

    <body>
        <div class="ritz ">
            <div class="title-relatorio">
                <strong>Anexo III</strong><br />
                <strong>Demonstrativo dos Gastos com Manutenção e Desenvolvimento do Ensino</strong><br />
                <strong> (Art. 212 da CR/88; EC nº53/06, Leis 9.394/96, 14.113/2020 e IN 05/2012)</strong><br /><br />
            </div>
            <div class="body-relatorio">
                <table class="waffle" width="600px" cellspacing="0" cellpadding="0" style="border: 1px #000" autosize="1">
                    <tbody>
                        <tr>
                            <td class="title-row" colspan="5">I - DESPESAS</td>
                        </tr>
                        <tr>
                            <td class="subtitle-row" style="width: 300px;">FUNÇÃO / SUBFUNÇÃO/ PROGRAMA</td>
                            <td class="subtitle-row" style="width: 100px; text-align: center;">VALOR PAGO</td>
                            <td class="subtitle-row" style="text-align: center;">VALOR EMPENHADO E NÃO LIQUIDADO</td>
                            <td class="subtitle-row" style="text-align: center;">VALOR LIQUIDADO A PAGAR</td>
                            <td class="subtitle-row" style="width: 100px; text-align: center;">TOTAL</td>
                        </tr>
                        <tr>
                            <td class="subtitle-2-row" colspan="5">1 - FUNÇÕES 12 E 28 - IMPOSTOS E TRANSFERÊNCIAS DE IMPOSTOS</td>
                        </tr>
                        <?php
                        /**
                         * @todo loop de cada subfuncao
                         *
                         */
                        $nValorTotalPago = 0;
                        $nValorTotalEmpenhadoENaoLiquidado = 0;
                        $nValorTotalLiquidadoAPagar = 0;
                        $nValorTotalGeral = 0;
                        foreach ($aSubFuncoes as $iSubFuncao) {
                            $oReceitaeDespesaEnsino->setAnousu($anousu);
                            $oReceitaeDespesaEnsino->setSubFuncao($iSubFuncao);
                            $oReceitaeDespesaEnsino->setFuncao($sFuncao);
                            $oReceitaeDespesaEnsino->setFontes($aFonte);
                            $oReceitaeDespesaEnsino->setInstits($instits);
                            $dadosLinha1 = $oReceitaeDespesaEnsino->getLinha1FuncaoeSubfuncao();
                            $sDescrSubfuncao                       = $dadosLinha1['0'];
                            $nValorPagoSubFuncao                   = $dadosLinha1['2'];
                            $nValorEmpenhadoENaoLiquidadoSubFuncao = $dadosLinha1['3'];
                            $nValorLiquidadoAPagarSubFuncao        = $dadosLinha1['4'];
                            $nValorTotalSubFuncao                  = $dadosLinha1['5'];
                            if (count($dadosLinha1['1']) > 0) {
                        ?>
                                <tr>
                                    <td class="text-row" style="text-align: left; border-left: 1px SOLID #000000; width: 300px;"><?php echo db_formatar($iSubFuncao, 'subfuncao') . " " . $sDescrSubfuncao ?></td>
                                    <td class="text-row" style="text-align: right; "><?php echo db_formatar($nValorPagoSubFuncao, "f"); ?></td>
                                    <td class="text-row" style="text-align: right; "><?php echo db_formatar($nValorEmpenhadoENaoLiquidadoSubFuncao, "f"); ?></td>
                                    <td class="text-row" style="text-align: right; "><?php echo db_formatar($nValorLiquidadoAPagarSubFuncao, "f"); ?></td>
                                    <td class="text-row" style="text-align: right; border-right: 1px SOLID #000000;"><?php echo db_formatar($nValorTotalSubFuncao, "f"); ?></td>
                                </tr>
                                <?php
                                /**
                                 * @todo para cada subfuncao lista os programas
                                 */

                                foreach ($dadosLinha1['1'] as $oDespesaPrograma) {
                                    $oReceitaeDespesaEnsino->setDespesaPrograma($oDespesaPrograma);
                                    $oReceitaeDespesaEnsino->setSubTotal($fSubTotal);
                                    $oReceitaeDespesaEnsino->setValorTotalPago($nValorTotalPago);
                                    $oReceitaeDespesaEnsino->setValorTotalEmpenhadoENaoLiquidado($nValorTotalEmpenhadoENaoLiquidado);
                                    $oReceitaeDespesaEnsino->setValorTotalLiquidadoAPagar($nValorTotalLiquidadoAPagar);
                                    $oReceitaeDespesaEnsino->setValorTotalGeral($nValorTotalGeral);
                                    $dadoslinha2                  = $oReceitaeDespesaEnsino->getLinha2FuncaoeSubfuncao();
                                    $oPrograma                    = $dadoslinha2['0'];
                                    $fSubTotal                   += $dadoslinha2['1'];
                                    $nValorPago                   = $dadoslinha2['2'];
                                    $nValorEmpenhadoENaoLiquidado = $dadoslinha2['3'];
                                    $nValorLiquidadoAPagar        = $dadoslinha2['4'];
                                    $nValorTotal                  = $dadoslinha2['5'];
                                    $nValorTotalPago             += $dadoslinha2['6'];
                                    $nValorTotalEmpenhadoENaoLiquidado += $dadoslinha2['7'];
                                    $nValorTotalLiquidadoAPagar  += $dadoslinha2['8'];
                                    $nValorTotalGeral            += $dadoslinha2['9'];
                                ?>
                                    <tr>
                                        <td class="text-row" style="text-align: left; border-left: 1px SOLID #000000; width: 300px;"><?php echo db_formatar($oPrograma->getCodigoPrograma(), "programa") . " " . $oPrograma->getDescricao(); ?></td>
                                        <td class="text-row" style="text-align: right; "><?php echo db_formatar($nValorPago, "f"); ?></td>
                                        <td class="text-row" style="text-align: right; "><?php echo db_formatar($nValorEmpenhadoENaoLiquidado, "f"); ?></td>
                                        <td class="text-row" style="text-align: right; "><?php echo db_formatar($nValorLiquidadoAPagar, "f"); ?></td>
                                        <td class="text-row" style="text-align: right; border-right: 1px SOLID #000000;"><?php echo db_formatar($nValorTotal, "f"); ?></td>
                                    </tr>
                                <?php }
                                ?>
                                <tr>
                                    <td class="text-row" style="text-align: left; border-left: 1px SOLID #000000; width: 300px;">&nbsp;</td>
                                    <td class="text-row"></td>
                                    <td class="text-row"></td>
                                    <td class="text-row"></td>
                                    <td class="text-row" style="text-align: right; border-right: 1px SOLID #000000;"></td>
                                </tr>
                        <?php
                            }
                        }
                        ?>
                        <tr>
                            <td class="subtitle-2-row" colspan="5">2 - FUNÇÕES 12 E 28 - AUXÍLIO FINANCEIRO - OUTORGA CRÉDITO TRIBUTÁRIO ICMS - ART. 5º, INCISO V, EC Nº 123/2022 </td>
                        </tr>
                        <?php
                        foreach ($aSubFuncoes as $iSubFuncao) {
                            $oReceitaeDespesaEnsino->setAnousu($anousu);
                            $oReceitaeDespesaEnsino->setSubFuncao($iSubFuncao);
                            $oReceitaeDespesaEnsino->setFuncao($sFuncao);
                            $oReceitaeDespesaEnsino->setFontes($aFonte2);
                            $oReceitaeDespesaEnsino->setInstits($instits);
                            $dadosLinha1 = $oReceitaeDespesaEnsino->getLinha1FuncaoeSubfuncao();
                            $nValorPagoSubFuncao                   = $dadosLinha1['2'];
                            $nValorEmpenhadoENaoLiquidadoSubFuncao = $dadosLinha1['3'];
                            $nValorLiquidadoAPagarSubFuncao        = $dadosLinha1['4'];
                            $nValorTotalSubFuncao                  = $dadosLinha1['5'];
                            if (count($dadosLinha1['1']) > 0) {
                        ?>
                                <tr>
                                    <td class="text-row" style="text-align: left; border-left: 1px SOLID #000000; width: 300px;"><?php echo db_formatar($iSubFuncao, 'subfuncao') . " " . $sDescrSubfuncao ?></td>
                                    <td class="text-row" style="text-align: right; "><?php echo db_formatar($nValorPagoSubFuncao, "f"); ?></td>
                                    <td class="text-row" style="text-align: right; "><?php echo db_formatar($nValorEmpenhadoENaoLiquidadoSubFuncao, "f"); ?></td>
                                    <td class="text-row" style="text-align: right; "><?php echo db_formatar($nValorLiquidadoAPagarSubFuncao, "f"); ?></td>
                                    <td class="text-row" style="text-align: right; border-right: 1px SOLID #000000;"><?php echo db_formatar($nValorTotalSubFuncao, "f"); ?></td>
                                </tr>
                                <?php
                                /**
                                 * @todo para cada subfuncao lista os programas
                                 */
                                foreach ($dadosLinha1['1'] as $oDespesaPrograma) {
                                    $oReceitaeDespesaEnsino->setDespesaPrograma($oDespesaPrograma);
                                    $oReceitaeDespesaEnsino->setSubTotal($fSubTotal);
                                    $oReceitaeDespesaEnsino->setValorTotalPago($nValorTotalPago);
                                    $oReceitaeDespesaEnsino->setValorTotalEmpenhadoENaoLiquidado($nValorTotalEmpenhadoENaoLiquidado);
                                    $oReceitaeDespesaEnsino->setValorTotalLiquidadoAPagar($nValorTotalLiquidadoAPagar);
                                    $oReceitaeDespesaEnsino->setValorTotalGeral($nValorTotalGeral);
                                    $dadoslinha2                  = $oReceitaeDespesaEnsino->getLinha2FuncaoeSubfuncao();
                                    $oPrograma                    = $dadoslinha2['0'];
                                    $fSubTotal                   += $dadoslinha2['1'];
                                    $nValorPago                   = $dadoslinha2['2'];
                                    $nValorEmpenhadoENaoLiquidado = $dadoslinha2['3'];
                                    $nValorLiquidadoAPagar        = $dadoslinha2['4'];
                                    $nValorTotal                  = $dadoslinha2['5'];
                                    $nValorTotalPago             += $dadoslinha2['6'];
                                    $nValorTotalEmpenhadoENaoLiquidado += $dadoslinha2['7'];
                                    $nValorTotalLiquidadoAPagar  += $dadoslinha2['8'];
                                    $nValorTotalGeral            += $dadoslinha2['9'];
                                ?>
                                    <tr>
                                        <td class="text-row" style="text-align: left; border-left: 1px SOLID #000000; width: 300px;"><?php echo db_formatar($dadoslinha2['0']->getCodigoPrograma(), "programa") . " " . $dadoslinha2['0']->getDescricao(); ?></td>
                                        <td class="text-row" style="text-align: right; "><?php echo db_formatar($dadoslinha2['2'], "f"); ?></td>
                                        <td class="text-row" style="text-align: right; "><?php echo db_formatar($dadoslinha2['3'], "f"); ?></td>
                                        <td class="text-row" style="text-align: right; "><?php echo db_formatar($dadoslinha2['4'], "f"); ?></td>
                                        <td class="text-row" style="text-align: right; border-right: 1px SOLID #000000;"><?php echo db_formatar($dadoslinha2['5'], "f"); ?></td>
                                    </tr>
                                <?php }
                                ?>
                                <tr>
                                    <td class="text-row" style="text-align: left; border-left: 1px SOLID #000000; width: 300px;">&nbsp;</td>
                                    <td class="text-row"></td>
                                    <td class="text-row"></td>
                                    <td class="text-row"></td>
                                    <td class="text-row" style="text-align: right; border-right: 1px SOLID #000000;"></td>
                                </tr>
                        <?php
                            }
                        }
                        ?>
                        <tr>
                            <td class="subtitle-2-row" colspan="5">3 - FUNÇÕES 12 E 28 - RECURSOS NÃO VINCULADOS DA COMPENSAÇÃO DE IMPOSTOS - LC Nº 194/2022 </td>
                        </tr>
                        <?php
                        $nTotalDespesaLiquidaFundeb = 0;
                        foreach ($aSubFuncoes as $iSubFuncao) {
                            $oReceitaeDespesaEnsino->setSubFuncao($iSubFuncao);
                            $oReceitaeDespesaEnsino->setFuncao($sFuncao);
                            $oReceitaeDespesaEnsino->setFonteFundeb(array("'15020001'"));
                            $oReceitaeDespesaEnsino->setInstits($instits);
                            $dadoslinha3 =  $oReceitaeDespesaEnsino->getLinha1FuncaoFundeb();
                            $aDespesasProgramas = $dadoslinha3['1'];
                            if (count($aDespesasProgramas) > 0) {
                                $nValorPagoSubFuncao                    = $dadoslinha3['2'];
                                $nValorEmpenhadoENaoLiquidadoSubFuncao  = $dadoslinha3['3'];
                                $nValorLiquidadoAPagarSubFuncao         = $dadoslinha3['4'];
                                $nValorTotalSubFuncao                   = $dadoslinha3['5'];
                        ?>
                                <tr>
                                    <td class="text-row" style="text-align: left; border-left: 1px SOLID #000000; width: 300px;"><?php echo db_formatar($iSubFuncao, 'subfuncao') . " " . $dadoslinha3['0'] ?></td>
                                    <td class="text-row" style="text-align: right; "><?php echo db_formatar($nValorPagoSubFuncao, "f"); ?></td>
                                    <td class="text-row" style="text-align: right; "><?php echo db_formatar($nValorEmpenhadoENaoLiquidadoSubFuncao, "f"); ?></td>
                                    <td class="text-row" style="text-align: right; "><?php echo db_formatar($nValorLiquidadoAPagarSubFuncao, "f"); ?></td>
                                    <td class="text-row" style="text-align: right; border-right: 1px SOLID #000000;"><?php echo db_formatar($nValorTotalSubFuncao, "f"); ?></td>
                                </tr>
                                <?php
                                foreach ($aDespesasProgramas as $oDespesaPrograma) {
                                    $oReceitaeDespesaEnsino->setDespesaPrograma($oDespesaPrograma);
                                    $oReceitaeDespesaEnsino->setValorTotalPago($nValorTotalPago);
                                    $oReceitaeDespesaEnsino->setValorTotalEmpenhadoENaoLiquidado($nValorTotalEmpenhadoENaoLiquidado);
                                    $oReceitaeDespesaEnsino->setValorTotalLiquidadoAPagar($nValorTotalLiquidadoAPagar);
                                    $oReceitaeDespesaEnsino->setValorTotalGeral($nValorTotalGeral);
                                    $dadoslinha3 =  $oReceitaeDespesaEnsino->getLinha2FuncaoFundeb();

                                    $oPrograma                    = $dadoslinha3['0'];
                                    $nValorPago                   = $dadoslinha3['1'];
                                    $nValorEmpenhadoENaoLiquidado = $dadoslinha3['2'];
                                    $nValorLiquidadoAPagar        = $dadoslinha3['3'];
                                    $nValorTotal                  = $dadoslinha3['4'];
                                    $nValorTotalPago             += $dadoslinha3['5'];
                                    $nValorTotalEmpenhadoENaoLiquidado += $dadoslinha3['6'];
                                    $nValorTotalLiquidadoAPagar  += $dadoslinha3['7'];
                                    $nValorTotalGeral            += $dadoslinha3['8'];
                                ?>
                                    <tr>
                                        <td class="text-row" style="text-align: left; border-left: 1px SOLID #000000; width: 300px;"><?php echo db_formatar($oPrograma->getCodigoPrograma(), "programa") . " " . $oPrograma->getDescricao(); ?></td>
                                        <td class="text-row" style="text-align: right; "><?php echo db_formatar($nValorPago, "f"); ?></td>
                                        <td class="text-row" style="text-align: right; "><?php echo db_formatar($nValorEmpenhadoENaoLiquidado, "f"); ?></td>
                                        <td class="text-row" style="text-align: right; "><?php echo db_formatar($nValorLiquidadoAPagar, "f"); ?></td>
                                        <td class="text-row" style="text-align: right; border-right: 1px SOLID #000000;"><?php echo db_formatar($nValorTotal, "f"); ?></td>
                                    </tr>
                                <?php }
                                ?>
                                <tr>
                                    <td class="text-row" style="text-align: left; border-left: 1px SOLID #000000; width: 300px;">&nbsp;</td>
                                    <td class="text-row"></td>
                                    <td class="text-row"></td>
                                    <td class="text-row"></td>
                                    <td class="text-row" style="text-align: right; border-right: 1px SOLID #000000;"></td>
                                </tr>
                        <?php
                            }
                        }
                        ?>
                        <tr>
                            <td class="subtitle-row" style="width: 300px;">4 - TOTAL DESPESAS (1 + 2 + 3)</td>
                            <td class="subtitle-row" style="text-align: right;"><?php echo db_formatar($nValorTotalPago, "f"); ?></td>
                            <td class="subtitle-row" style="text-align: right;"><?php echo db_formatar($nValorTotalEmpenhadoENaoLiquidado, "f"); ?></td>
                            <td class="subtitle-row" style="text-align: right;"><?php echo db_formatar($nValorTotalLiquidadoAPagar, "f"); ?></td>
                            <td class="subtitle-row" style="width: 100px; text-align: right;"><?php echo db_formatar($nValorTotalGeral, "f"); ?></td>
                        </tr>
                    </tbody>
                </table>

            </div>
            <div class="body-relatorio" style="padding-top: 10px;">
                <table class="waffle" width="600px" cellspacing="0" cellpadding="0" style="border: 1px #000; margin-top: 50px;" autosize="1">
                    <tbody>
                        <tr>
                            <td class="title-row">II - TOTAL DA APLICAÇÃO NO ENSINO</td>
                        </tr>
                        <tr>
                            <td class="subtitle-row" style="width: 300px; text-align: center;">DESCRIÇÃO</td>
                            <td class="subtitle-row" style="width: 100px; text-align: center;">VALOR</td>
                        </tr>
                        <tr>
                            <td class="text-row" style="text-align: left; border-left: 1px SOLID #000000;">5 - VALOR PAGO </td>
                            <td class="text-row" style="text-align: right; border-right: 1px SOLID #000000;">
                                <?php
                                $nTotalAplicadoEntrada = 0;
                                $nTotalAplicadoEntrada = $nValorTotalPago;
                                echo db_formatar($nValorTotalPago, "f");
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-row" style="text-align: left; border-left: 1px SOLID #000000;">6 - TOTAL DAS RECEITAS TRANSFERIDAS AO FUNDEB</td>
                            <td class="text-row" style="text-align: right; border-right: 1px SOLID #000000;">
                                <?
                                $nTotalAplicadoEntrada = $nTotalAplicadoEntrada + abs($nTotalContribuicaoFundeb);
                                echo db_formatar(abs($nTotalContribuicaoFundeb), "f");
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-row" style="text-align: left; border-left: 1px SOLID #000000;">7 - RESTOS A PAGAR INSCRITOS NO EXERCÍCIO</td>
                            <td class="text-row" style="text-align: right; border-right: 1px SOLID #000000;">
                                <?php
                                $nLiqAPagar101 = 0;
                                $dtfimExercicio = db_getsession("DB_anousu") . "-12-31";
                                $aFonte3 = array("'15000001','25000001'");
                                if ($dtfim == $dtfimExercicio) {
                                    $oReceitaeDespesaEnsino->setFontes($aFonte3);
                                    $oReceitaeDespesaEnsino->setDataInicial($dtini);
                                    $oReceitaeDespesaEnsino->setDataFinal($dtfim);
                                    $oReceitaeDespesaEnsino->setInstits($instits);
                                    $oReceitaeDespesaEnsino->setTipo('ambos');
                                    $nLiqAPagar101 = $oReceitaeDespesaEnsino->getEmpenhosApagar();
                                }

                                $nLiqAPagar136 = 0;
                                $dtfimExercicio = db_getsession("DB_anousu") . "-12-31";
                                if ($dtfim == $dtfimExercicio) {
                                    $oReceitaeDespesaEnsino->setFontes(array("'17180000'"));
                                    $oReceitaeDespesaEnsino->setDataInicial($dtini);
                                    $oReceitaeDespesaEnsino->setDataFinal($dtfim);
                                    $oReceitaeDespesaEnsino->setInstits($instits);
                                    $oReceitaeDespesaEnsino->setTipo('ambos');
                                    $nLiqAPagar136 = $oReceitaeDespesaEnsino->getEmpenhosApagar();
                                }

                                $nLiqAPagar118_119 = 0;
                                $dtfimExercicio = db_getsession("DB_anousu") . "-12-31";
                                if ($dtfim == $dtfimExercicio) {
                                    $oReceitaeDespesaEnsino->setFontes(array("'15020001','25020001'"));
                                    $oReceitaeDespesaEnsino->setDataInicial($dtini);
                                    $oReceitaeDespesaEnsino->setDataFinal($dtfim);
                                    $oReceitaeDespesaEnsino->setInstits($instits);
                                    $oReceitaeDespesaEnsino->setTipo('ambos');
                                    $nLiqAPagar118_119 = $oReceitaeDespesaEnsino->getEmpenhosApagar();
                                }

                                $dadosLinha7 = $nLiqAPagar101 + $nLiqAPagar136 + $nLiqAPagar118_119;
                                $nTotalAplicadoEntrada = $nTotalAplicadoEntrada + $dadosLinha7;
                                echo db_formatar($dadosLinha7, "f");
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-row" style="text-align: left; border-left: 1px SOLID #000000; padding-left: 20px;">7.1 - IMPOSTOS E TRANSFERÊNCIAS DE IMPOSTOS</td>
                            <td class="text-row" style="text-align: right; border-right: 1px SOLID #000000;">
                                <?php
                                echo db_formatar($nLiqAPagar101, "f");
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-row" style="text-align: left; border-left: 1px SOLID #000000; padding-left: 20px;">7.2 - RECUSOS DO AUXÍLIO FINANCEIRO - OUTORGA CRÉDITO TRIBUTÁRIO ICMS - ART. 5º, INCISO V, EC Nº 123/2022 </td>
                            <td class="text-row" style="text-align: right; border-right: 1px SOLID #000000;">
                                <?php

                                echo db_formatar($nLiqAPagar136, "f");
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-row" style="text-align: left; border-left: 1px SOLID #000000; padding-left: 20px;">7.3 - RECURSOS NÃO VINCULADOS DA COMPENSAÇÃO DE IMPOSTOS</td>
                            <td class="text-row" style="text-align: right; border-right: 1px SOLID #000000;">
                                <?php
                                echo db_formatar($nLiqAPagar118_119, "f");
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-row" style="text-align: left; border-left: 1px SOLID #000000;">8 - RESTOS A PAGAR DE EXERCÍCIOS ANTERIORES SEM DISPONIBILIDADE FINANCEIRA PAGOS NO EXERCÍCIO ATUAL (CONSULTA 932.736)</td>
                            <td class="text-row" style="text-align: right; border-right: 1px SOLID #000000;">
                                <?php
                                $nValorRecursoFundeb101 = getRestosSemDisponilibidadeFundeb(array("'101','201','15000001','25000001'"), $dtini, $dtfim, $instits);
                                $nValorRecursoFundeb136 = getRestosSemDisponilibidadeFundeb(array("'136', '236', '17180000', '27180000'"), $dtini, $dtfim, $instits);
                                $nValorRecursoFundeb118_119 = getRestosSemDisponilibidadeFundeb(array("'15020001','25020001'"), $dtini, $dtfim, $instits);
                                $nValorRecursoTotal     = $nValorRecursoFundeb101 + $nValorRecursoFundeb136 + $nValorRecursoFundeb118_119;
                                $nTotalAplicadoEntrada  = $nTotalAplicadoEntrada + $nValorRecursoTotal;
                                echo db_formatar($nValorRecursoTotal, "f");
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-row" style="text-align: left; border-left: 1px SOLID #000000; padding-left: 20px;">8.1 - IMPOSTOS E TRANSFERÊNCIAS DE IMPOSTOS</td>
                            <td class="text-row" style="text-align: right; border-right: 1px SOLID #000000;">
                                <?php
                                echo db_formatar($nValorRecursoFundeb101, "f");
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-row" style="text-align: left; border-left: 1px SOLID #000000; padding-left: 20px;">8.2 - RECUSOS DO AUXÍLIO FINANCEIRO - OUTORGA CRÉDITO TRIBUTÁRIO ICMS - ART. 5º, INCISO V, EC Nº 123/2022</td>
                            <td class="text-row" style="text-align: right; border-right: 1px SOLID #000000;">
                                <?php
                                echo db_formatar($nValorRecursoFundeb136, "f");
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-row" style="text-align: left; border-left: 1px SOLID #000000; padding-left: 20px;">8.3 - RECURSOS NÃO VINCULADOS DA COMPENSAÇÃO DE IMPOSTOS</td>
                            <td class="text-row" style="text-align: right; border-right: 1px SOLID #000000;">
                                <?php
                                echo db_formatar($nValorRecursoFundeb118_119, "f");
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-row" style="text-align: left; border-left: 1px SOLID #000000;">9 - SUPERÁVIT PERMITIDO NO EXERCÍCIO IMEDIATAMENTE ANTERIOR NÃO APLICADO NO EXERCÍCIO ATUAL</td>
                            <?php
                            $cldadosexecicioanterior = new cl_dadosexercicioanterior();
                            $oDadosexecicioanterior = $cldadosexecicioanterior->getDadosExercicioAnterior(db_getsession("DB_anousu"), $instits, "*", "");
                            $nValorNaoAplicadoFundebImpostosTransfAnoAnterior = $oDadosexecicioanterior->c235_naoaplicfundebimposttransf;
                            $nValorNaoAplicadoFundebComplementacaoAnoAnterior = $oDadosexecicioanterior->c235_naoaplicfundebcompl;

                            $nValorAPlicadoSuperavit218_219 = getDespesasCusteadosComSuperavit(array("'218','219','25400007','25400000'"), $dtini, $dtfim, $instits);
                            $nValorAPlicadoSuperavit266_267 = getDespesasCusteadosComSuperavit(array("'266','267','25420007','25420007'"), $dtini, $dtfim, $instits);

                            $linha29_3 = ($nValorNaoAplicadoFundebImpostosTransfAnoAnterior - $nValorAPlicadoSuperavit218_219) + ($nValorNaoAplicadoFundebComplementacaoAnoAnterior - $nValorAPlicadoSuperavit266_267);

                            $linha29_3 = $linha29_3 >= 0 ? $linha29_3 : 0;
                            ?>
                            <td class="text-row" style="text-align: right; border-right: 1px SOLID #000000;"><?php echo db_formatar($linha29_3, "f"); ?></td>
                        </tr>
                        <tr>
                            <td class="text-row" style="text-align: left; border-left: 1px SOLID #000000;">10 - RESTOS A PAGAR INSCRITOS NO EXERCÍCIO SEM DISPONIBILIDADE FINANCEIRA</td>
                            <td class="text-row" style="text-align: right; border-right: 1px SOLID #000000;">
                                <?php
                                $nTotalAplicadoSaida   = 0;
                                $nRPIncritosSemDesponibilidade101     = 0;
                                $nRPIncritosSemDesponibilidade136     = 0;
                                $nRPIncritosSemDesponibilidade118_119 = 0;
                                $totalLInha11 = 0;

                                if ($dtfim == $dtfimExercicio) {
                                    $sql = 'SELECT SUM(c223_vlrsemdisrpnp) c223_vlrsemdisrpnp154000, SUM(c223_vlrsemdisrpp) c223_vlrsemdisrpp154000 FROM despesasinscritasrp
                                            join empempenho on c223_codemp = e60_codemp::int and e60_anousu = c223_anousu
                                            join orcdotacao on e60_coddot = o58_coddot and e60_anousu = o58_anousu
                                            join orctiporec on o58_codigo = o15_codigo 
                                            WHERE o15_codigo IN (101,1101,15000001,201,25000001) AND c223_anousu = ' . db_getsession("DB_anousu") . ' AND c223_instit IN (' . $instits . ') ';
                                    $result = db_query($sql);
                                    if ($result && pg_num_rows($result) > 0) {
                                        $oRow1540 = db_utils::fieldsMemory($result, 0);
                                    }

                                    $sql = 'SELECT SUM(c223_vlrsemdisrpnp) c223_vlrsemdisrpnp154100, SUM(c223_vlrsemdisrpp) c223_vlrsemdisrpp154100 FROM despesasinscritasrp join empempenho on c223_codemp = e60_codemp::int and e60_anousu = c223_anousu
                                            join orcdotacao on e60_coddot = o58_coddot and e60_anousu = o58_anousu
                                            join orctiporec on o58_codigo = o15_codigo 
                                            WHERE o15_codigo IN (136, 236, 17180000, 27180000) AND c223_anousu = ' . db_getsession("DB_anousu") . ' AND c223_instit IN (' . $instits . ') ';
                                    $result = db_query($sql);
                                    if ($result && pg_num_rows($result) > 0) {
                                        $oRow1541 = db_utils::fieldsMemory($result, 0);
                                    }

                                    $sql = 'SELECT SUM(c223_vlrsemdisrpnp) c223_vlrsemdisrpnp154200, SUM(c223_vlrsemdisrpp) c223_vlrsemdisrpp154200 FROM despesasinscritasrp join empempenho on c223_codemp = e60_codemp::int and e60_anousu = c223_anousu
                                            join orcdotacao on e60_coddot = o58_coddot and e60_anousu = o58_anousu
                                            join orctiporec on o58_codigo = o15_codigo 
                                            WHERE o15_codigo IN (15020001,25020001) AND c223_anousu = ' . db_getsession("DB_anousu") . ' AND c223_instit IN (' . $instits . ') ';
                                    $result = db_query($sql);
                                    if ($result && pg_num_rows($result) > 0) {
                                        $oRow1542 = db_utils::fieldsMemory($result, 0);
                                    }

                                    $nRPIncritosSemDesponibilidade101 = $oRow1540->c223_vlrsemdisrpnp154000 + $oRow1540->c223_vlrsemdisrpp154000;
                                    $nRPIncritosSemDesponibilidade136 = $oRow1541->c223_vlrsemdisrpnp154100 + $oRow1541->c223_vlrsemdisrpp154100;
                                    $nRPIncritosSemDesponibilidade118_119 = $oRow1542->c223_vlrsemdisrpnp154200 + $oRow1542->c223_vlrsemdisrpp154200;

                                    $totalLInha11 = $oRow1540->c223_vlrsemdisrpnp154000 + $oRow1540->c223_vlrsemdisrpp154000 + $oRow1541->c223_vlrsemdisrpnp154100 + $oRow1541->c223_vlrsemdisrpp154100 + $oRow1542->c223_vlrsemdisrpnp154200 + $oRow1542->c223_vlrsemdisrpp154200;
                                }

                                $nTotalAplicadoSaida = $nTotalAplicadoSaida + $totalLInha11;

                                echo db_formatar($totalLInha11, "f");
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-row" style="text-align: left; border-left: 1px SOLID #000000; padding-left: 20px;">10.1 - IMPOSTOS E TRANSFERÊNCIAS DE IMPOSTOS (8.1 - 17.1)</td>
                            <td class="text-row" style="text-align: right; border-right: 1px SOLID #000000;">
                                <?php echo db_formatar($nRPIncritosSemDesponibilidade101, "f"); ?>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-row" style="text-align: left; border-left: 1px SOLID #000000; padding-left: 20px;">10.2 - RECUSOS DO AUXÍLIO FINANCEIRO - OUTORGA CRÉDITO TRIBUTÁRIO ICMS - ART. 5º, INCISO V, EC Nº 123/2022 (8.2 - 17.2)</td>
                            <td class="text-row" style="text-align: right; border-right: 1px SOLID #000000;">
                                <?php echo db_formatar($nRPIncritosSemDesponibilidade136, "f"); ?>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-row" style="text-align: left; border-left: 1px SOLID #000000; padding-left: 20px;">10.3 - RECURSOS NÃO VINCULADOS DA COMPENSAÇÃO DE IMPOSTOS</td>
                            <td class="text-row" style="text-align: right; border-right: 1px SOLID #000000;">
                                <?php echo db_formatar($nRPIncritosSemDesponibilidade118_119, "f"); ?>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-row" style="text-align: left; border-left: 1px SOLID #000000;">11 - RECEITAS DO FUNDEB NÃO UTILIZADAS NO EXERCÍCIO, EM VALOR SUPERIOR A 10 %</td>
                            <td class="text-row" style="text-align: right; border-right: 1px SOLID #000000;">
                                <?php
                                $aReceitasImpostos = array(
                                    array('1 - FUNDEB - IMPOSTOS E TRANSFERÊNCIAS DE IMPOSTOS', 'title', array('417515001%', '41321010%', '41321020%', '41321030%', '41321050%', '41329990%', '41922510%',), "'118','119','1118','1119','15400007','15400000'"),
                                    array('1.1 - TRANSFERÊNCIAS DE RECURSOS DO FUNDO DE MANUTENÇÃO E DESENVOLVIMENTO DA EDUCAÇÃO BÁSICA E DE VALORIZAÇÃO DOS PROFISSIONAIS DA EDUCAÇÃO - FUNDEB (NR 1.7.5.1.50.0.1 )', 'text', array('417515001%'), "'118','119','1118','1119','15400007','15400000'"),
                                    array('1.2 - RENDIMENTOS DE APLICAÇÃO FINANCEIRA (NR 1.3.2.1.01.0.X + NR 1.3.2.1.02.0.X + NR 1.3.2.1.03.0.X + NR 1.3.2.1.05.0.X + NR 1.3.2.9.99.0.X)', 'text', array('41321010%', '41321020%', '41321030%', '41321050%', '41329990%'), "'118','119','1118','1119','15400007','15400000'"),
                                    array('1.3 - RESSARCIMENTO DE RECURSOS DO FUNDEB (NR 1.9.2.2.51.0.X)', 'text', array('41922510%'), "'118','119','1118','1119','15400007','15400000'"),
                                    array('2 - FUNDEB - COMPLEMENTAÇÃO DA UNIÃO - VAAF', 'title', array('41715510%', '41321010%', '41321020%', '41321030%', '41321050%', '41329990%', '41922510%'), "'15410007','15410000'"),
                                    array('2.1 - TRANSFERÊNCIAS DE RECURSOS DA COMPLEMENTAÇÃO DA UNIÃO AO FUNDEB VAAF (NR 1.7.1.5.51.0.X)', 'text', array('41715510%'), "'15410007','15410000'"),
                                    array('2.2 - RENDIMENTOS DE APLICAÇÃO FINANCEIRA (NR 1.3.2.1.01.0.X + NR 1.3.2.1.02.0.X + NR 1.3.2.1.03.0.X +  NR 1.3.2.1.05.0.X + NR 1.3.2.9.99.0.X)', 'text', array('41321010%', '41321020%', '41321030%', '41321050%', '41329990%'), "'15410007','15410000'"),
                                    array('2.3 - RESSARCIMENTO DE RECURSOS DO FUNDEB (NR 1.9.2.2.51.0.X)', 'text', array('41922510%'), "'15410007','15410000'"),
                                    array('3 - FUNDEB - COMPLEMENTAÇÃO DA UNIÃO - VAAT', 'title', array('417155001%', '41321010%', '41321020%', '41321030%', '41321050%', '41329990%', '41922510%'), "'166','167','1166','1167','15420007','15420000'"),
                                    array('3.1 - TRANSFERÊNCIAS DE RECURSOS DA COMPLEMENTAÇÃO DA UNIÃO AO FUNDO DE MANUTENÇÃO E DESENVOLVIMENTO DA EDUCAÇÃO BÁSICA E DE VALORIZAÇÃO DOS PROFISSIONAIS DA EDUCAÇÃO - FUNDEB (VAAT) (NR 1.7.1.5.50.0.1)', 'text', array('417155001%'), "'166','167','1166','1167','15420007','15420000'"),
                                    array('3.2 - RENDIMENTOS DE APLICAÇÃO FINANCEIRA (NR 1.3.2.1.01.0.X + NR 1.3.2.1.02.0.X + NR 1.3.2.1.03.0.X + NR 1.3.2.1.05.0.X + NR 1.3.2.9.99.0.X)', 'text', array('41321010%', '41321020%', '41321030%', '41321050%', '41329990%'), "'166','167','1166','1167','15420007','15420000'"),
                                    array('3.3 - RESSARCIMENTO DE RECURSOS DO FUNDEB (NR 1.9.2.2.51.0.X)', 'text', array('41922510%'), "'166','167','1166','1167','15420007','15420000'"),
                                    array('4 - FUNDEB - COMPLEMENTAÇÃO DA UNIÃO - VAAR', 'title', array('41715520%', '41321010%', '41321020%', '41321030%', '41321050%', '41329990%', '41922510%'), "'15430000'"),
                                    array('4.1 - TRANSFERÊNCIAS DE RECURSOS DA COMPLEMENTAÇÃO DA UNIÃO AO FUNDEB VAAR (NR 1.7.1.5.52.0.X )', 'text', array('41715520%'), "'15430000'"),
                                    array('4.2 - RENDIMENTOS DE APLICAÇÃO FINANCEIRA (NR 1.3.2.1.01.0.X + NR 1.3.2.1.02.0.X +  NR 1.3.2.1.03.0.X + NR 1.3.2.1.05.0.X + NR 1.3.2.9.99.0.X)', 'text', array('41321010%', '41321020%', '41321030%', '41321050%', '41329990%'), "'15430000'"),
                                    array('4.3 - RESSARCIMENTO DE RECURSOS DO FUNDEB (NR 1.9.2.2.51.0.X)', 'text', array('41922510%'), "'15430000'"),
                                );

                                $nTotalReceitaRecurso = 0;
                                foreach ($aReceitasImpostos as $receita) {
                                    $nReceita = getValorNaturezaReceita($receita[2], $receita[3], $anousu, $dtini, $dtfim, $instits);
                                    if ($receita[1] == 'title') {
                                        $nTotalReceitaRecurso += $nReceita;
                                    }
                                }

                                $aFuncoes     = array(12, 28);
                                $aSubFuncoes = array(122, 128, 271, 272, 273, 361, 365, 366, 367, 843, 844);

                                $pagoFuncao15400007_15400000 = 0;
                                $pagoFuncao15410007_15410000 = 0;
                                $pagoFuncao15420007_15420000 = 0;
                                $pagoFuncao15430000          = 0;
                                foreach ($aFuncoes as $iFuncao) {
                                    $aSubFuncoes = getSaldoDespesa(null, "o58_subfuncao, o58_anousu, coalesce(sum(pago),0) as pago ", null, "o58_funcao = {$iFuncao} and o15_codigo in (" . implode(",", array("'15400007','15400000','15410007','15410000','15420007','15420000','15430000'")) . ") and o58_instit in ($instits) group by 1,2 order by 1");

                                    foreach ($aSubFuncoes as $oSubFuncao) {
                                        $sDescrSubfuncao = db_utils::fieldsMemory(db_query("select o53_descr from orcsubfuncao where o53_codtri = '{$oSubFuncao->o58_subfuncao}'"), 0)->o53_descr;
                                        $aSubFuncao15400007_15400000 = getSaldoDespesa(null, "o58_subfuncao, o58_anousu, coalesce(sum(pago),0) as pago ", null, "o58_funcao = {$iFuncao} and o58_subfuncao in ({$oSubFuncao->o58_subfuncao}) and o15_codigo in (" . implode(",", array("'15400007','15400000'")) . ") and o58_instit in ($instits) group by 1,2 order by 1");
                                        $nValorPagoSubFuncao15400007_15400000 = count($aSubFuncao15400007_15400000) > 0 ? $aSubFuncao15400007_15400000[0]->pago : 0;
                                        $TotalFuncao15400007_15400000 += $nValorPagoSubFuncao15400007_15400000;
                                        $aSubFuncao15410007_15410000 = getSaldoDespesa(null, "o58_subfuncao, o58_anousu, coalesce(sum(pago),0) as pago ", null, "o58_funcao = {$iFuncao} and o58_subfuncao in ({$oSubFuncao->o58_subfuncao}) and o15_codigo in (" . implode(",", array("'15410007','15410000'")) . ") and o58_instit in ($instits) group by 1,2 order by 1");
                                        $nValorPagoSubFuncao15410007_15410000 = count($aSubFuncao15410007_15410000) > 0 ? $aSubFuncao15410007_15410000[0]->pago : 0;
                                        $TotalFuncao15410007_15410000 += $nValorPagoSubFuncao15410007_15410000;
                                        $aSubFuncao15420007_15420000 = getSaldoDespesa(null, "o58_subfuncao, o58_anousu, coalesce(sum(pago),0) as pago ", null, "o58_funcao = {$iFuncao} and o58_subfuncao in ({$oSubFuncao->o58_subfuncao}) and o15_codigo in (" . implode(",", array("'15420007','15420000'")) . ") and o58_instit in ($instits) group by 1,2 order by 1");
                                        $nValorPagoSubFuncao15420007_15420000 = count($aSubFuncao15420007_15420000) > 0 ? $aSubFuncao15420007_15420000[0]->pago : 0;
                                        $TotalFuncao15420007_15420000 += $nValorPagoSubFuncao15420007_15420000;
                                        $aSubFuncao15430000 = getSaldoDespesa(null, "o58_subfuncao, o58_anousu, coalesce(sum(pago),0) as pago ", null, "o58_funcao = {$iFuncao} and o58_subfuncao in ({$oSubFuncao->o58_subfuncao}) and o15_codigo in (" . implode(",", array("'15430000'")) . ") and o58_instit in ($instits) group by 1,2 order by 1");
                                        $nValorPagoSubFuncao15430000 = count($aSubFuncao15430000) > 0 ? $aSubFuncao15430000[0]->pago : 0;
                                        $TotalFuncao15430000          += $nValorPagoSubFuncao15430000;
                                    }
                                    foreach ($aSubFuncoes as $oSubFuncao) {
                                        $sDescrSubfuncao = db_utils::fieldsMemory(db_query("select o53_descr from orcsubfuncao where o53_codtri = '{$oSubFuncao->o58_subfuncao}'"), 0)->o53_descr;

                                        $aSubFuncao15400007_15400000 = getSaldoDespesa(null, "o58_subfuncao, o58_anousu, coalesce(sum(pago),0) as pago ", null, "o58_funcao = {$iFuncao} and o58_subfuncao in ({$oSubFuncao->o58_subfuncao}) and o15_codigo in (" . implode(",", array("'15400007','15400000'")) . ") and o58_instit in ($instits) group by 1,2 order by 1");
                                        $nValorPagoSubFuncao15400007_15400000 = count($aSubFuncao15400007_15400000) > 0 ? $aSubFuncao15400007_15400000[0]->pago : 0;
                                        $pagoFuncao15400007_15400000 += $nValorPagoSubFuncao15400007_15400000;
                                        $aSubFuncao15410007_15410000 = getSaldoDespesa(null, "o58_subfuncao, o58_anousu, coalesce(sum(pago),0) as pago ", null, "o58_funcao = {$iFuncao} and o58_subfuncao in ({$oSubFuncao->o58_subfuncao}) and o15_codigo in (" . implode(",", array("'15410007','15410000'")) . ") and o58_instit in ($instits) group by 1,2 order by 1");
                                        $nValorPagoSubFuncao15410007_15410000 = count($aSubFuncao15410007_15410000) > 0 ? $aSubFuncao15410007_15410000[0]->pago : 0;
                                        $pagoFuncao15410007_15410000 += $nValorPagoSubFuncao15410007_15410000;
                                        $aSubFuncao15420007_15420000 = getSaldoDespesa(null, "o58_subfuncao, o58_anousu, coalesce(sum(pago),0) as pago ", null, "o58_funcao = {$iFuncao} and o58_subfuncao in ({$oSubFuncao->o58_subfuncao}) and o15_codigo in (" . implode(",", array("'15420007','15420000'")) . ") and o58_instit in ($instits) group by 1,2 order by 1");
                                        $nValorPagoSubFuncao15420007_15420000 = count($aSubFuncao15420007_15420000) > 0 ? $aSubFuncao15420007_15420000[0]->pago : 0;
                                        $pagoFuncao15420007_15420000 += $nValorPagoSubFuncao15420007_15420000;
                                        $aSubFuncao15430000 = getSaldoDespesa(null, "o58_subfuncao, o58_anousu, coalesce(sum(pago),0) as pago ", null, "o58_funcao = {$iFuncao} and o58_subfuncao in ({$oSubFuncao->o58_subfuncao}) and o15_codigo in (" . implode(",", array("'15430000'")) . ") and o58_instit in ($instits) group by 1,2 order by 1");
                                        $nValorPagoSubFuncao15430000 = count($aSubFuncao15430000) > 0 ? $aSubFuncao15430000[0]->pago : 0;
                                        $pagoFuncao15430000          += $nValorPagoSubFuncao15430000;

                                        if ($nValorPagoSubFuncao15400007_15400000 + $nValorPagoSubFuncao15410007_15410000 + $nValorPagoSubFuncao15420007_15420000 + $nValorPagoSubFuncao15430000 > 0) {

                                            $aDespesasProgramas = getSaldoDespesa(null, "o58_programa, o58_anousu, coalesce(sum(pago),0) as pago ", null, "o58_funcao = {$iFuncao} and o58_subfuncao in ({$oSubFuncao->o58_subfuncao}) and o58_instit in ($instits) group by 1,2");
                                            foreach ($aDespesasProgramas as $oDespesaPrograma) {
                                                $oPrograma = new Programa($oDespesaPrograma->o58_programa, $oDespesaPrograma->o58_anousu);

                                                $aPrograma15400007_15400000 = getSaldoDespesa(null, "o15_codtri, o58_anousu, coalesce(sum(pago),0) as pago ", null, "o58_funcao = {$iFuncao} and o58_subfuncao in ({$oSubFuncao->o58_subfuncao}) and o58_programa in ({$oDespesaPrograma->o58_programa}) and o15_codigo in (" . implode(",", array("'15400007','15400000'")) . ") and o58_instit in ($instits) group by 1,2");
                                                $nValorPagoFonte15400007_15400000 = count($aPrograma15400007_15400000) > 0 ? $aPrograma15400007_15400000[0]->pago : 0;
                                                $aFonte15410007_15410000 = getSaldoDespesa(null, "o15_codtri, o58_anousu, coalesce(sum(pago),0) as pago ", null, "o58_funcao = {$iFuncao} and o58_subfuncao in ({$oSubFuncao->o58_subfuncao}) and o58_programa in ({$oDespesaPrograma->o58_programa}) and o15_codigo in (" . implode(",", array("'15410007','15410000'")) . ") and o58_instit in ($instits) group by 1,2");
                                                $nValorPagoFonte15410007_15410000 = count($aFonte15410007_15410000) > 0 ? $aFonte15410007_15410000[0]->pago : 0;
                                                $aFonte15420007_15420000 = getSaldoDespesa(null, "o15_codtri, o58_anousu, coalesce(sum(pago),0) as pago ", null, "o58_funcao = {$iFuncao} and o58_subfuncao in ({$oSubFuncao->o58_subfuncao}) and o58_programa in ({$oDespesaPrograma->o58_programa}) and o15_codigo in (" . implode(",", array("'15420007','15420000'")) . ") and o58_instit in ($instits) group by 1,2");
                                                $nValorPagoFonte15420007_15420000 = count($aFonte15420007_15420000) > 0 ? $aFonte15420007_15420000[0]->pago : 0;
                                                $aFonte15430000  = getSaldoDespesa(null, "o15_codtri, o58_anousu, coalesce(sum(pago),0) as pago ", null, "o58_funcao = {$iFuncao} and o58_subfuncao in ({$oSubFuncao->o58_subfuncao}) and o58_programa in ({$oDespesaPrograma->o58_programa}) and o15_codigo in (" . implode(",", array("'15430000'")) . ") and o58_instit in ($instits) group by 1,2");
                                                $nValorPagoFonte15430000  = count($aFonte15430000) > 0 ? $aFonte15430000[0]->pago : 0;
                                            }
                                        }
                                    }
                                }
                                $linha22_1 = $nTotalReceitaRecurso * 0.10;
                                $linha22_1 = $linha22_1 > 0 ? $linha22_1 : 0;

                                $nLiqAPagar15400007_15400000 = 0;
                                $nLiqAPagar15410007_15410000 = 0;
                                $nLiqAPagar15420007_15420000 = 0;
                                $nLiqAPagar15430000 = 0;
                                $dtfimExercicio = db_getsession("DB_anousu") . "-12-31";
                                if ($dtfim == $dtfimExercicio) {
                                    $nLiqAPagar15400007_15400000 = getEmpenhosApagar(array("'15400007','15400000'"), $dtini, $dtfim, $instits, 'lqd');
                                    $nLiqAPagar15410007_15410000 = getEmpenhosApagar(array("'15410007','15410000'"), $dtini, $dtfim, $instits, 'lqd');
                                    $nLiqAPagar15420007_15420000 = getEmpenhosApagar(array("'15420007','15420000'"), $dtini, $dtfim, $instits, 'lqd');
                                    $nLiqAPagar15430000          = getEmpenhosApagar(array("'15430000'"), $dtini, $dtfim, $instits, 'lqd');
                                    $nLiqAPagarTotal             = $nLiqAPagar15400007_15400000 + $nLiqAPagar15410007_15410000 + $nLiqAPagar15420007_15420000 + $nLiqAPagar15430000;
                                }

                                $nNaoLiqAPagar15400007_15400000 = 0;
                                $nNaoLiqAPagar15410007_15410000 = 0;
                                $nNaoLiqAPagar15420007_15420000 = 0;
                                $nNaoLiqAPagar15430000 = 0;
                                $dtfimExercicio = db_getsession("DB_anousu") . "-12-31";
                                if ($dtfim == $dtfimExercicio) {
                                    $nNaoLiqAPagar15400007_15400000 = getEmpenhosApagar(array("'15400007','15400000'"), $dtini, $dtfim, $instits, '');
                                    $nNaoLiqAPagar15410007_15410000 = getEmpenhosApagar(array("'15410007','15410000'"), $dtini, $dtfim, $instits, '');
                                    $nNaoLiqAPagar15420007_15420000 = getEmpenhosApagar(array("'15420007','15420000'"), $dtini, $dtfim, $instits, '');
                                    $nNaoLiqAPagar15430000 = getEmpenhosApagar(array("'15430000'"), $dtini, $dtfim, $instits, '');
                                    $nNaoLiqAPagarTotal             = $nNaoLiqAPagar15400007_15400000 + $nNaoLiqAPagar15410007_15410000 + $nNaoLiqAPagar15420007_15420000 + $nNaoLiqAPagar15430000;
                                }

                                $nRPNPAnteriorSemDispFonte15400007_15400000 = getRestosSemDisponilibidadeFundeb(array("'15400007','15400000'"), $dtini, $dtfim, $instits);
                                $nRPNPAnteriorSemDispFonte15410007_15410000 = getRestosSemDisponilibidade(array("'15400000'"), $dtini, $dtfim, $instits);
                                $nRPNPAnteriorSemDispFonte15420007_15420000 = getRestosSemDisponilibidadeFundeb(array("'15420007','15420000'"), $dtini, $dtfim, $instits);
                                $nRPNPAnteriorSemDispFonte15430000 = getRestosSemDisponilibidadeFundeb(array("'15430000'"), $dtini, $dtfim, $instits);
                                $totalLinha12 = $nRPNPAnteriorSemDispFonte15400007_15400000 + $nRPNPAnteriorSemDispFonte15430000 + $nRPNPAnteriorSemDispFonte15420007_15420000 + $nRPNPAnteriorSemDispFonte15410007_15410000;

                                $aTotalPago                  = $nLiqAPagarTotal + $nNaoLiqAPagarTotal;
                                
                                $nTotalPago = $aTotalPago + $pagoFuncao15400007_15400000 + $pagoFuncao15410007_15410000 + $pagoFuncao15420007_15420000 + $pagoFuncao15430000;                                
                                $totallinha13 = $nTotalPago - $totalLInha11 + $totalLinha12;
                                $linha22_2 = $nTotalReceitaRecurso - $totallinha13;
                                $dadosLinha11 = ($linha22_2 - $linha22_1) > 0 ? ($linha22_2 - $linha22_1) : 0;
                                $nTotalAplicadoSaida = $nTotalAplicadoSaida + $dadosLinha11;      
                                echo db_formatar($dadosLinha11, "f");
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-row" style="text-align: left; border-left: 1px SOLID #000000;">12 - CANCELAMENTO, NO EXERCÍCIO, DE RESTOS A PAGAR INSCRITOS COM DISPONIBILIDADE FINANCEIRA</td>
                            <td class="text-row" style="text-align: right; border-right: 1px SOLID #000000;">
                                <?php
                                $nValorRecursoTotal101  = getCancelamentoRestosComDisponilibidade(array("'101','1101','15000001','201','25000001'"), $dtini, $dtfim, $instits);
                                $nValorRecursoTotal136  = getCancelamentoRestosComDisponilibidade(array("'136', '236', '17180000', '27180000'"), $dtini, $dtfim, $instits);
                                $nValorRecursoTotal123 = getCancelamentoRestosComDisponilibidade(array("'15020001','25020001'"), $dtini, $dtfim, $instits);
                                $nValorRecursoTotal118  = getCancelamentoRestosComDisponilibidade(array("'118','119','1118','1119','218','219','15400007','15400000','25400007','25400000'"), $dtini, $dtfim, $instits);
                                $nTotalAplicadoSaida = $nTotalAplicadoSaida + $nValorRecursoTotal101 + $nValorRecursoTotal136 + $nValorRecursoTotal118 + $nValorRecursoTotal123;
                                echo db_formatar($nValorRecursoTotal101 + $nValorRecursoTotal136 + $nValorRecursoTotal118 + $nValorRecursoTotal123, "f");
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-row" style="text-align: left; border-left: 1px SOLID #000000; padding-left: 20px;">12.1 - IMPOSTOS E TRANSFERÊNCIAS DE IMPOSTOS</td>
                            <td class="text-row" style="text-align: right; border-right: 1px SOLID #000000;">
                                <?php
                                echo db_formatar($nValorRecursoTotal101, "f");
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-row" style="text-align: left; border-left: 1px SOLID #000000; padding-left: 20px;">12.2 - RECUSOS DO AUXÍLIO FINANCEIRO - OUTORGA CRÉDITO TRIBUTÁRIO ICMS - ART. 5º, INCISO V, EC Nº 123/2022 </td>
                            <td class="text-row" style="text-align: right; border-right: 1px SOLID #000000;">
                                <?php
                                echo db_formatar($nValorRecursoTotal136, "f");
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-row" style="text-align: left; border-left: 1px SOLID #000000; padding-left: 20px;">12.3 - RECURSOS NÃO VINCULADOS DA COMPENSAÇÃO DE IMPOSTOS</td>
                            <td class="text-row" style="text-align: right; border-right: 1px SOLID #000000;">
                                <?php
                                echo db_formatar($nValorRecursoTotal123, "f");
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-row" style="text-align: left; border-left: 1px SOLID #000000; padding-left: 20px;">12.4 - RECURSOS DO FUNDEB</td>
                            <td class="text-row" style="text-align: right; border-right: 1px SOLID #000000;">
                                <?php
                                echo db_formatar($nValorRecursoTotal118, "f");
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td class="subtitle-row" style="width: 300px;">13 - TOTAL APLICADO ((5 + 6 + 7 + 8 + 9) - ( 10 + 11 + 12))</td>
                            <td class="subtitle-row" style="width: 100px; text-align: right;">
                                <?php
                                echo db_formatar($nTotalAplicadoEntrada - $nTotalAplicadoSaida, "f");
                                ?>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </body>

    </html>

<?php

    $html = ob_get_contents();
    ob_end_clean();

    $mPDF->WriteHTML(utf8_encode($html));
    $mPDF->Output();

    /* ---- */


    db_query("drop table if exists work_dotacao");
    db_query("drop table if exists work_receita");

    db_fim_transacao();
} catch (MpdfException $e) {
    db_redireciona('db_erros.php?fechar=true&db_erro=' . $e->getMessage());
}
