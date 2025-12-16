<?php
include("fpdf151/pdf.php");
include("libs/db_libcontabilidade.php");
include("libs/db_liborcamento.php");

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

parse_str($HTTP_SERVER_VARS['QUERY_STRING'], $aFiltros);

function calculaReceita($sNatureza, $aFontes)
{
  foreach ($aFontes as $oFonte) {
    if (substr($sNatureza, 0, strlen($oFonte)) == $oFonte) {
      return true;
    }
  }
  return false;
}

function getDadosReceita($iAno, $sDataInicial1, $sDataFinal1, $sInstit, $aFontesReceita)
{
  $iTotalReceita = 0;
  $rsDadosReceita = db_receitasaldo(11, 2, 3, true,  " o70_instit in ({$sInstit}) ", $iAno, $sDataInicial1, $sDataFinal1, false, ' * ', true, 0);

  for ($i = 0; $i < pg_num_rows($rsDadosReceita); $i++) {
    $oDadosReceita = db_utils::fieldsMemory($rsDadosReceita, $i);
    if (calculaReceita($oDadosReceita->o57_fonte, $aFontesReceita)) {
      $iTotalReceita += $oDadosReceita->saldo_arrecadado;
    }
  }
  db_query("drop table if exists work_receita");
  return $iTotalReceita;
}

function getDadosDespesa($ano, $inicio, $fim, $sInstit, $iPeriodo = null)
{
  $sSql = "SELECT 
                  sum(substr(fc_dotacaosaldo({$ano}, o58_coddot, 2, '{$inicio}', '{$fim}'), 55, 12)::float8) AS total_mes
                FROM orcdotacao w
                INNER JOIN orcelemento e ON w.o58_codele = e.o56_codele AND e.o56_anousu = w.o58_anousu AND e.o56_orcado IS TRUE
                INNER JOIN orcprojativ ope ON w.o58_projativ = ope.o55_projativ AND ope.o55_anousu = w.o58_anousu
                INNER JOIN orctiporec ON orctiporec.o15_codigo = w.o58_codigo
                WHERE w.o58_anousu = {$ano}
                  AND w.o58_instit IN ({$sInstit})
                  and substr(e.o56_elemento, 1, 2) = '33'";
  $iValorDespesa = db_utils::fieldsMemory(db_query($sSql), 0)->total_mes;
  
  if ($iPeriodo == 12) {
    $sSqlAcumulado = "SELECT 
                sum(substr(p.dotacaosaldo, 29, 12)::float8) - sum(substr(p.dotacaosaldo, 42, 12)::float8) - sum(substr(p.dotacaosaldo, 55, 12)::float8) AS saldo_a_liquidar
            FROM
                (SELECT w.o58_coddot,
                        w.o58_codele,
                        w.o58_projativ,
                        w.o58_anousu,
                        w.o58_instit,
                        e.o56_elemento,
                        e.o56_descr,
                        e.o56_orcado,
                        orctiporec.o15_codigo,
                        fc_dotacaosaldo({$ano}, o58_coddot, 2, '{$ano}-01-01', '{$ano}-12-31') AS dotacaosaldo
                FROM orcdotacao w
                INNER JOIN orcelemento e ON w.o58_codele = e.o56_codele AND e.o56_anousu = w.o58_anousu AND e.o56_orcado IS TRUE
                INNER JOIN orcprojativ ope ON w.o58_projativ = ope.o55_projativ AND ope.o55_anousu = w.o58_anousu
                INNER JOIN orctiporec ON orctiporec.o15_codigo = w.o58_codigo
                WHERE w.o58_anousu = {$ano}
                    AND w.o58_instit IN ({$sInstit})
                    and substr(e.o56_elemento, 1, 2) = '33') as p";

    $iSaldoALiquidar = db_utils::fieldsMemory(db_query($sSqlAcumulado), 0)->saldo_a_liquidar;

    $iValorDespesa = $iValorDespesa + $iSaldoALiquidar;
  }

  return $iValorDespesa;
}

$clempresto = new cl_empresto;

$aTabelaDados[1][0]  = "";
$aTabelaDados[2][0]  = "";
$aTabelaDados[3][0]  = "";
$aTabelaDados[4][0]  = "";
$aTabelaDados[5][0]  = "";
$aTabelaDados[6][0]  = "";
$aTabelaDados[7][0]  = "";
$aTabelaDados[8][0]  = "";
$aTabelaDados[9][0]  = "";
$aTabelaDados[10][0] = "";
$aTabelaDados[11][0] = "";
$aTabelaDados[12][0] = "";
$aTabelaDados[13][0] = "TOTAL";
$aTabelaDados[14][0] = "PERCENTUAL APURADO ( B / A * 100)";
$aTabelaDados[15][0] = "LIMITE DE ALERTA - 85%";
$aTabelaDados[16][0] = "LIMITE MÁXIMO - 95%";

$iAnoUsu = db_getsession('DB_anousu');
$iExercicioAnt = $iAnoUsu - 1;
$sInstit = str_replace('-',', ',$instit);
$sDescrInstit = DB::table('db_config')
                ->select(DB::raw('LEFT(STRING_AGG(nomeinstabrev, \', \'), 100) AS instit'))
                ->whereIn('codigo', explode(',', $sInstit))
                ->value('instit');
$aFontesReceita = array('41', '47', '4911', '4921', '4931', '4951', '4961', '4981', '4991', '4917', '4927', '4937', '4957', '4967', '4987', '4997');
$sSelect = "sum(e91_vlremp) - sum(e91_vlranu) - sum(e91_vlrliq) as rp_n_proc, sum(vlranuliqnaoproc) as rp_n_proc_anulado";

Carbon::setLocale('pt_BR');
$data = Carbon::create($iAnoUsu, $iPeriodo, 1);
$sDataPeriodoInicial = Carbon::createFromFormat('Y-m-d', $data->subMonths(12)->format('Y-m-d'));
$sPeriodoInicio = $data->addMonth()->format('d/m/Y');
$sPeriodoFim = $data->addMonths(11)->endOfMonth()->format('d/m/Y');
$rsRestoAPagar = $clempresto->sql_record($clempresto->sql_rp_novo($iAnoUsu, " e60_instit in ({$sInstit}) ", "{$iAnoUsu}-01-01", $data->endOfMonth()->format('Y-m-d'), '', "and e60_anousu = {$iExercicioAnt} and o56_elemento like '33%' ", 'group by empempenho.e60_anousu ', $sSelect));
$oRestoAPagar = db_utils::fieldsMemory($rsRestoAPagar, 0);
for ($i = 1; $i <= 12; $i++) {
  $sData = Carbon::createFromFormat('Y-m-d', $sDataPeriodoInicial->addMonth()->format('Y-m-d'));
  $sDataInicial = $sData->format('Y-m-d');
  $sDataFinal = $sData->endOfMonth()->format('Y-m-d');
  $iAno = $sData->year;
  if ($sData->month == 12) {
    if ($iPeriodo == 12) {
      $aTabelaDados[$i][2] = getDadosDespesa($iAno, $sDataInicial, $sDataFinal, $sInstit, $iPeriodo);
    } else {
      $aTabelaDados[$i][2] = (getDadosDespesa($iAno, $sDataInicial, $sDataFinal, $sInstit) + $oRestoAPagar->rp_n_proc) - $oRestoAPagar->rp_n_proc_anulado;
    }
  } else {
    $aTabelaDados[$i][2] = getDadosDespesa($iAno, $sDataInicial, $sDataFinal, $sInstit);
  }
  $aTabelaDados[$i][1] = getDadosReceita($iAno, $sDataInicial, $sDataFinal, $sInstit, $aFontesReceita);
  $aTabelaDados[$i][0] = mb_convert_encoding(ucfirst($sData->monthName), 'ISO-8859-1', 'UTF-8') . '/' . $iAno;
  $aTabelaDados[13][1] += $aTabelaDados[$i][1];
  $aTabelaDados[13][2] += $aTabelaDados[$i][2];
}

/**
 * Calcula percentuais
 */
if ($aTabelaDados[13][2] > 0) {
  $aTabelaDados[14][1] = ($aTabelaDados[13][2] / $aTabelaDados[13][1]) * 100;
  $aTabelaDados[15][1] = $aTabelaDados[13][1] * 0.85;
  $aTabelaDados[16][1] = $aTabelaDados[13][1] * 0.95;
} else {
  $aTabelaDados[14][1] = 0;
  $aTabelaDados[15][1] = 0;
  $aTabelaDados[16][1] = 0;
}

$head3 = "Relação entre a Despesa Corrente e Receita Corrente";
$head5 = "PERIODO: {$sPeriodoInicio} A {$sPeriodoFim}";
$head6 = "INSTITUIÇÕES: {$sDescrInstit}";
$alt   = 5;
$pdf = new PDF();
$pdf->Open();
$pdf->AliasNbPages();
$pdf->SetAutoPageBreak('on', 0);
$pdf->line(2, 148.5, 208, 148.5);
$pdf->setfillcolor(235);
$pdf->addpage();

$pdf->ln();
$pdf->setfont("arial", "B", 8);
$pdf->setX(35);
$pdf->cell(65, $alt, "MÊS DE REFERÊNCIA", "RTLB", 0, "C", 0);
$pdf->cell(40, $alt, "RECEITAS CORRENTES (A)", "RTLB", 0, "C", 0);
$pdf->cell(40, $alt, "DESPESAS CORRENTES (B)", "RTLB", 0, "C", 0);
$pdf->ln();
$pdf->setX(35);

for ($i = 1; $i <= count($aTabelaDados); $i++) {
  if ($i > count($aTabelaDados) - 4) {
    $pdf->setfont("arial", "B", 8);
  } else {
    $pdf->setfont("arial", "", 8);
  }
  $pdf->cell(65, $alt, $aTabelaDados[$i][0], "RLB", 0, "L", 0);
  if ($i == count($aTabelaDados) - 2) {
    $pdf->cell(80, $alt, db_formatar($aTabelaDados[$i][1], 'f') . "%", "RLB", 0, "R", 0);
  } else if ($i > count($aTabelaDados) - 3){
    $pdf->cell(80, $alt, db_formatar($aTabelaDados[$i][1], 'f') , "RLB", 0, "R", 0);
  } else {
    $pdf->cell(40, $alt, db_formatar($aTabelaDados[$i][1], 'f'), "RLB", 0, "R", 0);
    $pdf->cell(40, $alt, db_formatar($aTabelaDados[$i][2], 'f'), "RLB", 0, "R", 0);
  }
  $pdf->ln();
  $pdf->setX(35);
}
$pdf->setX(98);
$pdf->setfont("arial", "", 8);
$pdf->cell(40, $alt + 5, 'Base legal: Emenda Constitucional 109/2021', "", 0, "R", 0);
$pdf->Output();
