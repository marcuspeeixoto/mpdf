<?php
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

require_once("fpdf151/pdfnovo.php");
require_once("libs/db_sql.php");
require_once("libs/JSON.php");
require_once("libs/db_utils.php");

$oJson = new services_json();
$oGet  = $oJson->decode(str_replace("\\", "", $_GET["json"]));

$oDaoAfasta = db_utils::getDao("afasta");

$iAfastadosInicio  = $oGet->iAfastadosInicio;
$iAfastadosFim     = $oGet->iAfastadosFim;
$iRetornadosInicio = $oGet->iRetornadosInicio;
$iRetornadosFim    = $oGet->iRetornadosFim;
$iLancadosInicio   = $oGet->iLancadosInicio;
$iLancadosFim      = $oGet->iLancadosFim;
$lQuebra           = $oGet->iQuebra;

$sWhere = "";

$oPdf = new PDFNovo();
$oPdf->addHeader("RELATÓRIO DE AFASTADOS");
$oPdf->addHeader("");

if ($iAfastadosInicio != '' && $iAfastadosFim != '') {
    $sWhere .= " and r45_dtafas >= '$iAfastadosInicio' and r45_dtafas <= '$iAfastadosFim'";
} else if ($iAfastadosInicio != '') {
    $sWhere .= " and r45_dtafas >= '$iAfastadosInicio'";
} else if ($iAfastadosFim != '') {
    $sWhere .= " and r45_dtafas <= '$iAfastadosFim'";
}

if ($iRetornadosInicio != '' &&  $iRetornadosFim != '') {
    $sWhere .= " and r45_dtreto >= '$iRetornadosInicio' and r45_dtreto <= '$iRetornadosFim'";
} else if ($iRetornadosInicio != '') {
    $sWhere .= " and r45_dtreto >= '$iRetornadosInicio'";
} else if ($iRetornadosFim != '') {
    $sWhere .= " and r45_dtreto <= '$iRetornadosFim'";
}

if ($iLancadosInicio != '' &&  $iLancadosFim != '') {
    $sWhere .= " and r45_dtlanc >= '$iLancadosInicio' and r45_dtlanc <= '$iLancadosFim'";
} else if ($iLancadosInicio != '') {
    $sWhere .= " and r45_dtlanc >= '$iLancadosInicio'";
} else if ($iLancadosFim != '') {
    $sWhere .= " and r45_dtlanc <= '$iLancadosFim'";
}

if ($oGet->iAfastamentos != "0") {
    $sWhere .= " and r45_situac = $oGet->iAfastamentos ";
}

/**
 * Caso "Emite Retornados" estiver selecionado;
 * Coloca a data de retorno igual a data final dos afastados ou a data atual.
 */
if ($oGet->iEmiteRetornados == "0") {

    if ($iAfastadosFim == '') {
        $iAfastadosFim = date('d-m-Y');
    }

    $iAnoRetorno = substr($iAfastadosFim, 6, 4);
    $iMesRetorno = substr($iAfastadosFim, 3, 2);

    /**
     * Pega todos que tenho data de retorno até o último dia do mês da data selecionada acima,
     * Ou todos que não possuam data de retorno
     */
    $dtRetorno = implode('-', array_reverse(explode('/', $iAfastadosFim)));
    //var_dump($dtRetorno);
    $sWhere .= " and (r45_dtreto is null  or r45_dtreto >= '$dtRetorno' )";
}

$sCondicao = "";
$sOrdem = " order by ";
$aCamposOrdem = array();
$sCampos = "r45_dtafas, z01_nome, r45_dtlanc, r45_situac, r45_regist, r45_dtreto, r45_medico, r45_crm, r45_cid";

/**
 * Utilizado o campo correto para os tipos de filtro
 */
switch ($oGet->iTipoRelatorio) {
    case 0:
        $sCampos       .= ", rh37_descr, o40_descr, rh30_descr";

        $aCamposDescricaoQuebra = array("o40_orgao", "o40_descr");
        break;
    case 1:
        $sCampo         = "o40_orgao ";
        $aCamposOrdem[] = $sCampo;
        $sCampos       .= ", " . $sCampo . ", o40_descr, rh37_descr, rh30_descr";

        $aCamposDescricaoQuebra = array("o40_orgao", "o40_descr");
        break;
    case 2:
        $sCampo         = "r70_codigo ";
        $aCamposOrdem[] = $sCampo;
        $sCampos       .= ", " . $sCampo . ", o40_descr, r70_descr, rh37_descr, rh30_descr";

        $aCamposDescricaoQuebra = array("r70_codigo", "r70_descr");
        break;
    case 3:
        $sCampo         = "rh01_regist ";
        $aCamposOrdem[] = $sCampo;
        $sCampos       .= ", " . $sCampo . ", z01_nome, o40_descr, rh37_descr, rh30_descr";

        $aCamposDescricaoQuebra = array("rh01_regist", "z01_nome");
        break;
    case 5:
        $sCampo         = "rh37_funcao ";
        $aCamposOrdem[] = $sCampo;
        $sCampos       .= ", " . $sCampo . ", o40_descr, rh37_descr, rh30_descr";

        $aCamposDescricaoQuebra = array("rh37_funcao", "rh37_descr");
        break;
    default:
        $sCampo = "";
        $aCamposDescricaoQuebra = array();

        if ($lQuebra) {
            $sCampo         = "rh01_regist ";
            $sCampos       .= ", " . $sCampo . ", z01_nome";

            $aCamposDescricaoQuebra = array("rh01_regist", "z01_nome");
        }
        break;
}

/**
 * Monta a query quando o filtro for por intervalo do tipo selecionado
 */
if (!empty($oGet->iIntervaloInicial) || !empty($oGet->iIntervaloFinal)) {

    $sCondicao = " and {$sCampo} between {$oGet->iIntervaloInicial} and {$oGet->iIntervaloFinal}";
}

/**
 * Monta a query quando o filtro for pela seleção do tipo selecionado
 */
if (!empty($oGet->iRegistros)) {
    $sCondicao = " and {$sCampo} in (" . implode(", ", $oGet->iRegistros) . ")";
}

$sWhere .= $sCondicao;

if ($oGet->sOrdem == 'a') {
    $aCamposOrdem[] = "z01_nome";
} elseif ($oGet->sOrdem == 'n') {
    $aCamposOrdem[] = "r45_regist";
} elseif ($oGet->sOrdem == 'f') {
    $aCamposOrdem[] = "r45_dtafas";
} elseif ($oGet->sOrdem == 'r') {
    $aCamposOrdem[] = "r45_dtreto";
} elseif ($oGet->sOrdem == 'l') {
    $aCamposOrdem[] = "r45_dtlanc";
}

/**
 * Define a ordem do relatório
 */
$sOrdem .= implode(",", $aCamposOrdem);


$sSql = $oDaoAfasta->sql_relatorioAfastados($oGet->iTipoRelatorio, $sCampos, $sOrdem, $sWhere);
//die($sSql);
$rsServidoresAfastados = db_query($sSql);

if (pg_num_rows($rsServidoresAfastados) == 0) {
    db_redireciona('db_erros.php?fechar=true&db_erro=Não existem afastamentos cadastrados no período');
}

$aSituacoes = array(
    2 => "Afastado sem remuneração",
    3 => "Afastado acidente de trabalho +15 dias",
    4 => "Afastado serviço militar",
    5 => "Afastado licença gestante",
    6 => "Afastado doença +15 dias",
    7 => "Licença sem vencimento, cessão sem ônus",
    8 => "Afastado doença +30 dias",
    10 => "Afastado doença -15 dias",
    11 => "11 - Licença para concorrer a mandato eletivo",
    // 12 => "12 - Prorrogação Licença Maternidade",
    13 => "13 - Outras licenças remuneradas"
);

$cabeçalho = array();
$cabeçalho[] = "Matrícula";
$cabeçalho[] = "Nome";
$cabeçalho[] = "Cargo";
$cabeçalho[] = "Secretaria";
$cabeçalho[] = "Vinculo";
$cabeçalho[] = "Data Afastamento";
$cabeçalho[] = "Data Lançamento";
$cabeçalho[] = "Data Retorno";
$cabeçalho[] = "Situação";
$cabeçalho[] = "Médico Responsável";
$cabeçalho[] = "CRM";
$cabeçalho[] = "CID";

echo implode(';', $cabeçalho) . "\n";

$aLinhas = array();
for ($i = 0; $i < pg_num_rows($rsServidoresAfastados); $i++) {
    $oLinha = db_utils::fieldsMemory($rsServidoresAfastados, $i);

    $aLinha = array();
    $aLinha['r45_regist'] = $oLinha->r45_regist;
    $aLinha['z01_nome']   = $oLinha->z01_nome;
    $aLinha['rh37_descr'] = isset($oLinha->rh37_descr) ? $oLinha->rh37_descr : '';
    $aLinha['o40_descr']  = isset($oLinha->o40_descr) ? $oLinha->o40_descr : '';
    $aLinha['rh30_descr']  = isset($oLinha->rh30_descr) ? $oLinha->rh30_descr : '';
    $aLinha['r45_dtafas'] = str_replace('/', '', db_formatar($oLinha->r45_dtafas, 'd'));
    $aLinha['r45_dtlanc'] = str_replace('/', '', db_formatar($oLinha->r45_dtlanc, 'd'));
    $aLinha['r45_dtreto'] = $oLinha->r45_dtreto != '' ? str_replace('/', '', db_formatar($oLinha->r45_dtreto, 'd')) : '';
    $aLinha['r45_situac'] = $aSituacoes[$oLinha->r45_situac];
    $aLinha['r45_medico'] = $oLinha->r45_medico;
    $aLinha['r45_crm']    = $oLinha->r45_crm;
    $aLinha['r45_cid']    = $oLinha->r45_cid;
    $aLinhas[] = $aLinha;
}

$csv = fopen('php://output', "w");

header("Content-type: text/csv");
header("Content-Disposition: attachment; filename=RelatorioAfastados.csv");
header("Pragma: no-cache");

foreach ($aLinhas as $aLinha) {
    fputcsv($csv, $aLinha, ';');
}

fclose($csv);
