<?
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


include("fpdf151/pdf.php");
include("fpdf151/assinatura.php");
include("libs/db_sql.php");
include("libs/db_liborcamento.php");
include("libs/db_libcontabilidade.php");
include("classes/db_orcelemento_classe.php");

function imprime_cabecalho($alt, $pdf)
{
  if ($pdf->gety() > $pdf->h - 40) {
    $pdf->addpage();
    $pdf->setfont('arial', 'b', 7);

    $pdf->ln(2);
    $pdf->cell(40, $alt, "", 0, 0, "C", 0);
    $pdf->cell(30, $alt, "SALDO INICIAL", 0, 0, "R", 0);
    $pdf->cell(30, $alt, "SUPLEMENTAÇÕES", 0, 0, "R", 0);
    $pdf->cell(30, $alt, "REDUÇÕES", 0, 0, "R", 0);
    $pdf->cell(30, $alt, "TOTAL CRÉDITOS", 0, 0, "R", 0);
    $pdf->cell(30, $alt, "SALDO DISPONÍVEL", 0, 1, "R", 0);

    $pdf->cell(40, $alt, "DOTAÇÃO", 0, 0, "L", 0);
    $pdf->cell(30, $alt, "EMPENHADO NO MÊS", 0, 0, "R", 0);
    $pdf->cell(30, $alt, "ANULADO NO MÊS", 0, 0, "R", 0);
    $pdf->cell(30, $alt, "LIQUIDADO NO MÊS", 0, 0, "R", 0);
    $pdf->cell(30, $alt, "PAGO NO MÊS", 0, 0, "R", 0);
    $pdf->cell(30, $alt, "A LIQUIDAR", 0, 1, "R", 0);

    $pdf->cell(40, $alt, "", 0, 0, "L", 0);
    $pdf->cell(30, $alt, "EMPENHADO NO ANO", 0, 0, "R", 0);
    $pdf->cell(30, $alt, "ANULADO NO ANO", 0, 0, "R", 0);
    $pdf->cell(30, $alt, "LIQUIDADO NO ANO", 0, 0, "R", 0);
    $pdf->cell(30, $alt, "PAGO NO ANO", 0, 0, "R", 0);
    $pdf->cell(30, $alt, "A PAGAR LIQUIDADO", 0, 1, "R", 0);
    $pdf->cell(0, $alt, '', "T", 1, "C", 0);

    $pdf->ln(3);
    $pdf->setfont('arial', 'B', 8);
  }
}

$classinatura  = new cl_assinatura;
$clorcelemento = new cl_orcelemento;

parse_str($HTTP_SERVER_VARS['QUERY_STRING']);

//db_postmemory($HTTP_POST_VARS,2); exit;

$anousu = db_getsession("DB_anousu");

$head1 = "BALANCETE DA DESPESA";
$head3 = "EXERCÍCIO: " . db_getsession("DB_anousu");

$dataini = $DBtxt21_ano . '-' . $DBtxt21_mes . '-' . $DBtxt21_dia;
$datafin = $DBtxt22_ano . '-' . $DBtxt22_mes . '-' . $DBtxt22_dia;

$dt1 = $DBtxt21_dia . '/' . $DBtxt21_mes . '/' . $DBtxt21_ano;
$dt2 = $DBtxt22_dia . '/' . $DBtxt22_mes . '/' . $DBtxt22_ano;
$head4 = "Período: $dt1 à $dt2 ";

if (!isset($db_selinstit)) {
  $db_selinstit = db_getsession("DB_instit");
}

$xinstit = explode("-", $db_selinstit);
$resultinst = pg_exec("select codigo,nomeinst,nomeinstabrev from db_config where codigo in (" . str_replace('-', ', ', $db_selinstit) . ") ");
$descr_inst = '';
$xvirg = '';
$flag_abrev = false;
for ($xins = 0; $xins < pg_numrows($resultinst); $xins++) {
  db_fieldsmemory($resultinst, $xins);
  if (strlen(trim($nomeinstabrev)) > 0) {
    $descr_inst .= $xvirg . $nomeinstabrev;
    $flag_abrev  = true;
  } else {
    $descr_inst .= $xvirg . $nomeinst;
  }

  $xvirg = ', ';
}

if ($flag_abrev == false) {
  if (strlen($descr_inst) > 42) {
    $descr_inst = substr($descr_inst, 0, 100);
  }
}

$head5 = "INSTITUIÇÕES : " . $descr_inst;

$clselorcdotacao = new cl_selorcdotacao();
$clselorcdotacao->setDados($filtra_despesa);
// passa os parametros vindos da func_selorcdotacao_abas.php
$sele_work = $clselorcdotacao->getDados();

$clselorcdotacao->instit = "(" . db_getsession("DB_instit") . ")";

$xinstit    = explode("-", $db_selinstit);

$arr_niveis = explode(",", $vernivel);


//$nivela = substr($nivel,0,1);
$sele_work = $sele_work . ' and w.o58_instit in (' . str_replace('-', ', ', $db_selinstit) . ') ';

$dataini = $DBtxt21_ano . '-' . $DBtxt21_mes . '-' . $DBtxt21_dia;
$datafin = $DBtxt22_ano . '-' . $DBtxt22_mes . '-' . $DBtxt22_dia;

$pdf = new PDF();
$pdf->Open();
$pdf->AliasNbPages();
$total = 0;
$pdf->setfillcolor(235);
$pdf->setfont('arial', 'b', 7);
$pagina = 1;
$alt = 4;

// TOTAIS GERAIS
$totgeraldot_ini                   = 0;
$totgeralsuplementado_acumulado    = 0;
$totgeralreduzido_acumulado        = 0;
$totgeralatual                     = 0;
$totgeralempenhado                 = 0;
$totgeralanulado                   = 0;
$totgeralliquidado                 = 0;
$totgeralpago                      = 0;
$totgeralatual_a_pagar             = 0;
$totgeralempenhado_acumulado       = 0;
$totgeralanulado_acumulado         = 0;
$totgeralliquidado_acumulado       = 0;
$totgeralpago_acumulado            = 0;
$totgeralatual_a_pagar_liquidado   = 0;

// TOTAIS DE ORGAO
$totorgao_dot_ini                  = 0;
$totorgao_suplementado_acumulado   = 0;
$totorgao_reduzido_acumulado       = 0;
$totorgao_atual                    = 0;
$totorgao_empenhado                = 0;
$totorgao_anulado                  = 0;
$totorgao_liquidado                = 0;
$totorgao_pago                     = 0;
$totorgao_atual_a_pagar            = 0;
$totorgao_empenhado_acumulado      = 0;
$totorgao_anulado_acumulado        = 0;
$totorgao_liquidado_acumulado      = 0;
$totorgao_pago_acumulado           = 0;
$totorgao_atual_a_pagar_liquidado  = 0;

// TOTAIS DE UNIDADE
$totunidade_dot_ini                 = 0;
$totunidade_suplementado_acumulado  = 0;
$totunidade_reduzido_acumulado      = 0;
$totunidade_atual                   = 0;
$totunidade_empenhado               = 0;
$totunidade_anulado                 = 0;
$totunidade_liquidado               = 0;
$totunidade_pago                    = 0;
$totunidade_atual_a_pagar           = 0;
$totunidade_empenhado_acumulado     = 0;
$totunidade_anulado_acumulado       = 0;
$totunidade_liquidado_acumulado     = 0;
$totunidade_pago_acumulado          = 0;
$totunidade_atual_a_pagar_liquidado = 0;

// TOTAIS DE FUNCAO
$totfuncao_dot_ini                 = 0;
$totfuncao_suplementado_acumulado  = 0;
$totfuncao_reduzido_acumulado      = 0;
$totfuncao_atual                   = 0;
$totfuncao_empenhado               = 0;
$totfuncao_anulado                 = 0;
$totfuncao_liquidado               = 0;
$totfuncao_pago                    = 0;
$totfuncao_atual_a_pagar           = 0;
$totfuncao_empenhado_acumulado     = 0;
$totfuncao_anulado_acumulado       = 0;
$totfuncao_liquidado_acumulado     = 0;
$totfuncao_pago_acumulado          = 0;
$totfuncao_atual_a_pagar_liquidado = 0;

// TOTAIS DE SUBFUNCAO
$totsubfuncao_dot_ini                 = 0;
$totsubfuncao_suplementado_acumulado  = 0;
$totsubfuncao_reduzido_acumulado      = 0;
$totsubfuncao_atual                   = 0;
$totsubfuncao_empenhado               = 0;
$totsubfuncao_anulado                 = 0;
$totsubfuncao_liquidado               = 0;
$totsubfuncao_pago                    = 0;
$totsubfuncao_atual_a_pagar           = 0;
$totsubfuncao_empenhado_acumulado     = 0;
$totsubfuncao_anulado_acumulado       = 0;
$totsubfuncao_liquidado_acumulado     = 0;
$totsubfuncao_pago_acumulado          = 0;
$totsubfuncao_atual_a_pagar_liquidado = 0;

// TOTAIS DE PROGRAMA
$totprograma_dot_ini                 = 0;
$totprograma_suplementado_acumulado  = 0;
$totprograma_reduzido_acumulado      = 0;
$totprograma_atual                   = 0;
$totprograma_empenhado               = 0;
$totprograma_anulado                 = 0;
$totprograma_liquidado               = 0;
$totprograma_pago                    = 0;
$totprograma_atual_a_pagar           = 0;
$totprograma_empenhado_acumulado     = 0;
$totprograma_anulado_acumulado       = 0;
$totprograma_liquidado_acumulado     = 0;
$totprograma_pago_acumulado          = 0;
$totprograma_atual_a_pagar_liquidado = 0;

// TOTAIS DE PROJ./ATIV.
$totprojativ_dot_ini                 = 0;
$totprojativ_suplementado_acumulado  = 0;
$totprojativ_reduzido_acumulado      = 0;
$totprojativ_atual                   = 0;
$totprojativ_empenhado               = 0;
$totprojativ_anulado                 = 0;
$totprojativ_liquidado               = 0;
$totprojativ_pago                    = 0;
$totprojativ_atual_a_pagar           = 0;
$totprojativ_empenhado_acumulado     = 0;
$totprojativ_anulado_acumulado       = 0;
$totprojativ_liquidado_acumulado     = 0;
$totprojativ_pago_acumulado          = 0;
$totprojativ_atual_a_pagar_liquidado = 0;

// TOTAIS DE CATECONOMICA
$totcateconomica_dot_ini                 = 0;
$totcateconomica_suplementado_acumulado  = 0;
$totcateconomica_reduzido_acumulado      = 0;
$totcateconomica_atual                   = 0;
$totcateconomica_empenhado               = 0;
$totcateconomica_anulado                 = 0;
$totcateconomica_liquidado               = 0;
$totcateconomica_pago                    = 0;
$totcateconomica_atual_a_pagar           = 0;
$totcateconomica_empenhado_acumulado     = 0;
$totcateconomica_anulado_acumulado       = 0;
$totcateconomica_liquidado_acumulado     = 0;
$totcateconomica_pago_acumulado          = 0;
$totcateconomica_atual_a_pagar_liquidado = 0;

// TOTAIS DE ELEMENTO
$totelemento_dot_ini                 = 0;
$totelemento_suplementado_acumulado  = 0;
$totelemento_reduzido_acumulado      = 0;
$totelemento_atual                   = 0;
$totelemento_empenhado               = 0;
$totelemento_anulado                 = 0;
$totelemento_liquidado               = 0;
$totelemento_pago                    = 0;
$totelemento_atual_a_pagar           = 0;
$totelemento_empenhado_acumulado     = 0;
$totelemento_anulado_acumulado       = 0;
$totelemento_liquidado_acumulado     = 0;
$totelemento_pago_acumulado          = 0;
$totelemento_atual_a_pagar_liquidado = 0;

// TOTAIS DE RECURSO
$totrecurso_dot_ini                 = 0;
$totrecurso_suplementado_acumulado  = 0;
$totrecurso_reduzido_acumulado      = 0;
$totrecurso_atual                   = 0;
$totrecurso_empenhado               = 0;
$totrecurso_anulado                 = 0;
$totrecurso_liquidado               = 0;
$totrecurso_pago                    = 0;
$totrecurso_atual_a_pagar           = 0;
$totrecurso_empenhado_acumulado     = 0;
$totrecurso_anulado_acumulado       = 0;
$totrecurso_liquidado_acumulado     = 0;
$totrecurso_pago_acumulado          = 0;
$totrecurso_atual_a_pagar_liquidado = 0;

$codele = "";

$ultimo = count($arr_niveis) - 1;
$nivelb = substr($arr_niveis[$ultimo], 0, 2);

$flag_grupo = false;
for ($i = 0; $i < count($arr_niveis); $i++) {
  if (substr($arr_niveis[$i], 0, 2) == "9") {
    $flag_grupo = true;
    break;
  }
}

if ($flag_grupo == false) {
  $nivela = 0;
} else {
  $nivela = 9;
}

$sql_dotacaosaldo = db_dotacaosaldo($nivelb, 2, 2, true, $sele_work, $anousu, $dataini, $datafin, 8, 0, true);

$selecao = "";
$agrupar = "";
$ordem   = "";
for ($i = 0; $i < count($arr_niveis); $i++) {

  if (strlen($arr_niveis[$i]) > 2) {
    $nivel = substr($arr_niveis[$i], 0, 2);
  } else {
    $nivel = substr($arr_niveis[$i], 0, 1);
  }

  if ($nivel == 1) {
    // Orgao
    if (trim($selecao) != "") {
      $selecao .= ",o58_orgao,o40_descr";
    } else {
      $selecao  = "select o58_orgao,o40_descr";
    }

    if (trim($agrupar) != "") {
      $agrupar .= ",o58_orgao,o40_descr";
    } else {
      $agrupar  = "group by o58_orgao,o40_descr";
    }

    if (trim($ordem) != "") {
      $ordem .= ",o58_orgao,o40_descr";
    } else {
      $ordem  = "order by o58_orgao,o40_descr";
    }
  } else if ($nivel == 2) {
    // Unidade
    if (trim($selecao) != "") {
      $selecao .= ",o58_unidade,o41_descr";
    } else {
      $selecao  = "select o58_unidade,o41_descr";
    }

    if (trim($agrupar) != "") {
      $agrupar .= ",o58_unidade,o41_descr";
    } else {
      $agrupar  = "group by o58_unidade,o41_descr";
    }

    if (trim($ordem) != "") {
      $ordem .= ",o58_unidade,o41_descr";
    } else {
      $ordem  = "order by o58_unidade,o41_descr";
    }
  } else if ($nivel == 3) {
    // Funcao
    if (trim($selecao) != "") {
      $selecao .= ",o58_funcao,o52_descr";
    } else {
      $selecao  = "select o58_funcao,o52_descr";
    }

    if (trim($agrupar) != "") {
      $agrupar .= ",o58_funcao,o52_descr";
    } else {
      $agrupar  = "group by o58_funcao,o52_descr";
    }

    if (trim($ordem) != "") {
      $ordem .= ",o58_funcao,o52_descr";
    } else {
      $ordem  = "order by o58_funcao,o52_descr";
    }
  } else if ($nivel == 4) {
    // SubFuncao
    if (trim($selecao) != "") {
      $selecao .= ",o58_subfuncao,o53_descr";
    } else {
      $selecao  = "select o58_subfuncao,o53_descr";
    }

    if (trim($agrupar) != "") {
      $agrupar .= ",o58_subfuncao,o53_descr";
    } else {
      $agrupar  = "group by o58_subfuncao,o53_descr";
    }

    if (trim($ordem) != "") {
      $ordem .= ",o58_subfuncao,o53_descr";
    } else {
      $ordem  = "order by o58_subfuncao,o53_descr";
    }
  } else if ($nivel == 5) {
    // Programa
    if (trim($selecao) != "") {
      $selecao .= ",o58_programa,o54_descr";
    } else {
      $selecao  = "select o58_programa,o54_descr";
    }

    if (trim($agrupar) != "") {
      $agrupar .= ",o58_programa,o54_descr";
    } else {
      $agrupar  = "group by o58_programa,o54_descr";
    }

    if (trim($ordem) != "") {
      $ordem .= ",o58_programa,o54_descr";
    } else {
      $ordem  = "order by o58_programa,o54_descr";
    }
  } else if ($nivel == 6) {
    // Projeto/Atividade
    if (trim($selecao) != "") {
      $selecao .= ",o58_projativ,o55_descr";
    } else {
      $selecao  = "select o58_projativ,o55_descr";
    }

    if (trim($agrupar) != "") {
      $agrupar .= ",o58_projativ,o55_descr";
    } else {
      $agrupar  = "group by o58_projativ,o55_descr";
    }

    if (trim($ordem) != "") {
      $ordem .= ",o58_projativ,o55_descr";
    } else {
      $ordem  = "order by o58_projativ,o55_descr";
    }
  } else if ($nivel == 7) {
    // Elemento
    if (trim($selecao) != "") {
      $selecao .= ",o58_elemento,o56_descr";
    } else {
      $selecao  = "select o58_elemento,o56_descr";
    }

    if (trim($agrupar) != "") {
      $agrupar .= ",o58_elemento,o56_descr";
    } else {
      $agrupar  = "group by o58_elemento,o56_descr";
    }

    if (trim($ordem) != "") {
      $ordem .= ",o58_elemento,o56_descr";
    } else {
      $ordem  = "order by o58_elemento,o56_descr";
    }
  } else if ($nivel == 8) {
    // Recurso
    if (trim($selecao) != "") {
      $selecao .= ",o58_codigo,o15_descr";
    } else {
      $selecao  = "select o58_codigo,o15_descr";
    }

    if (trim($agrupar) != "") {
      $agrupar .= ",o58_codigo,o15_descr";
    } else {
      $agrupar  = "group by o58_codigo,o15_descr";
    }

    if (trim($ordem) != "") {
      $ordem .= ",o58_codigo,o15_descr";
    } else {
      $ordem  = "order by o58_codigo,o15_descr";
    }
  } else if ($nivel == 9) {
    // cateconomica
    if (trim($selecao) != "") {
      $selecao .= ",substr(o58_elemento,1,2) as elemento";
    } else {
      $selecao  = " select substr(o58_elemento,1,2) as elemento ";
    }

    if (trim($agrupar) != "") {
      $agrupar .= ",elemento";
    } else {
      $agrupar  = " group by elemento ";
    }

    if (trim($ordem) != "") {
      $ordem .= ",elemento ";
    } else {
      $ordem  = " order by elemento ";
    }
  } else if ($nivel == 10) {

    if (trim($selecao) != "") {
      $selecao .= ",o58_elemento,
                      CASE
                        WHEN SUBSTRING(o58_elemento, 3, 1) = '1' THEN '1 - Pessoal e Encargos Sociais'
                        WHEN SUBSTRING(o58_elemento, 3, 1) = '2' THEN '2 - Juros e Encargos da Dívida'
                        WHEN SUBSTRING(o58_elemento, 3, 1) = '3' THEN '3 - Outras Despesas Correntes'
                        WHEN SUBSTRING(o58_elemento, 3, 1) = '4' THEN '4 - Investimentos'
                        WHEN SUBSTRING(o58_elemento, 3, 1) = '5' THEN '5 - Inversões Financeiras'
                        WHEN SUBSTRING(o58_elemento, 3, 1) = '6' THEN '6 - Amortização da Dívida'
                        WHEN SUBSTRING(o58_elemento, 3, 1) = '9' THEN '9 - Reserva de Contingência / Reserva do RPPS'
                        ELSE 'Outros'
                      END AS o56_descr";
    } else {
      $selecao  = "SELECT o58_elemento,
                      CASE
                        WHEN SUBSTRING(o58_elemento, 3, 1) = '1' THEN '1 - Pessoal e Encargos Sociais'
                        WHEN SUBSTRING(o58_elemento, 3, 1) = '2' THEN '2 - Juros e Encargos da Dívida'
                        WHEN SUBSTRING(o58_elemento, 3, 1) = '3' THEN '3 - Outras Despesas Correntes'
                        WHEN SUBSTRING(o58_elemento, 3, 1) = '4' THEN '4 - Investimentos'
                        WHEN SUBSTRING(o58_elemento, 3, 1) = '5' THEN '5 - Inversões Financeiras'
                        WHEN SUBSTRING(o58_elemento, 3, 1) = '6' THEN '6 - Amortização da Dívida'
                        WHEN SUBSTRING(o58_elemento, 3, 1) = '9' THEN '9 - Reserva de Contingência / Reserva do RPPS'
                        ELSE 'Outros'
                      END AS o56_descr";
    }


    if (trim($agrupar) != "") {
      $agrupar .= ",  o58_elemento, 
                      CASE
                        WHEN SUBSTRING(o58_elemento, 3, 1) = '1' THEN '1 - Pessoal e Encargos Sociais'
                        WHEN SUBSTRING(o58_elemento, 3, 1) = '2' THEN '2 - Juros e Encargos da Dívida'
                        WHEN SUBSTRING(o58_elemento, 3, 1) = '3' THEN '3 - Outras Despesas Correntes'
                        WHEN SUBSTRING(o58_elemento, 3, 1) = '4' THEN '4 - Investimentos'
                        WHEN SUBSTRING(o58_elemento, 3, 1) = '5' THEN '5 - Inversões Financeiras'
                        WHEN SUBSTRING(o58_elemento, 3, 1) = '6' THEN '6 - Amortização da Dívida'
                        WHEN SUBSTRING(o58_elemento, 3, 1) = '9' THEN '9 - Reserva de Contingência / Reserva do RPPS'
                        ELSE 'Outros'
                      END "; //AS o56_descr

    } else {
      $agrupar = "GROUP BY
                    o58_elemento, 
                    CASE
                        WHEN SUBSTRING(o58_elemento, 3, 1) = '1' THEN '1 - Pessoal e Encargos Sociais'
                        WHEN SUBSTRING(o58_elemento, 3, 1) = '2' THEN '2 - Juros e Encargos da Dívida'
                        WHEN SUBSTRING(o58_elemento, 3, 1) = '3' THEN '3 - Outras Despesas Correntes'
                        WHEN SUBSTRING(o58_elemento, 3, 1) = '4' THEN '4 - Investimentos'
                        WHEN SUBSTRING(o58_elemento, 3, 1) = '5' THEN '5 - Inversões Financeiras'
                        WHEN SUBSTRING(o58_elemento, 3, 1) = '6' THEN '6 - Amortização da Dívida'
                        WHEN SUBSTRING(o58_elemento, 3, 1) = '9' THEN '9 - Reserva de Contingência / Reserva do RPPS'
                        ELSE 'Outros'
                    END ";
    }

    if (trim($ordem) != "") {
      $ordem .= ",o56_descr";
    } else {
      $ordem  = "order by o56_descr";
    }
  } else if ($nivel == 11) {

    if (trim($selecao) != "") {
      $selecao .= ", o58_elemento, 
                    CASE
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '20' THEN '20 - Transferências à União'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '22' THEN '22 - Execução Orçamentária Delegada à União'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '30' THEN '30 - Transferências a Estados e ao Distrito Federal'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '31' THEN '31 - Transferências a Estados e ao Distrito Federal'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '32' THEN '32 - Execução Orçamentária Delegada a Estados e ao Distrito Federal'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '35' THEN '35 - Transferências Fundo a Fundo aos Estados e ao Distrito Federal à conta de recursos de que tratam os §§ 1º e 2º do art. 24 da Lei Complementar nº 141, de 2012'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '36' THEN '36 - Transferências Fundo a Fundo aos Estados e ao Distrito Federal à conta de recursos de que trata o art. 25 da Lei Complementar nº 141, de 2012'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '40' THEN '40 - Transferências a Municípios'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '41' THEN '41 - Transferências a Municípios - Fundo a Fundo'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '42' THEN '42 - Execução Orçamentária Delegada a Municípios'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '45' THEN '45 - Transferências Fundo a Fundo aos Municípios à conta de recursos de que tratam os §§ 1º e 2º do art. 24 da Lei Complementar nº 141, de 2012'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '46' THEN '46 - Transferências Fundo a Fundo aos Municípios à conta de recursos de que trata o art. 25 da Lei Complementar nº 141, de 2012'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '50' THEN '50 - Transferências a Instituições Privadas sem Fins Lucrativos'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '60' THEN '60 - Transferências a Instituições Privadas com Fins Lucrativos'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '67' THEN '67 - Execução de Contrato de Parceria Público-Privada ? PPP'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '70' THEN '70 - Transferências a Instituições Multigovernamentais'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '71' THEN '71 - Transferências a Consórcios Públicos mediante contrato de rateio'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '72' THEN '72 - Execução Orçamentária Delegada a Consórcios Públicos'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '73' THEN '73 - Transferências a Consórcios Públicos mediante contrato de rateio à conta de recursos de que tratam os §§ 1º e 2º do art. 24 da Lei Complementar nº 141, de 2012'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '74' THEN '74 - Transferências a Consórcios Públicos mediante contrato de rateio à conta de recursos de que trata o art. 25 da Lei Complementar nº 141, de 2012'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '75' THEN '75 - Transferências a Instituições Multigovernamentais à conta de recursos de que tratam os §§ 1º e 2º do art. 24 da Lei Complementar nº 141, de 2012'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '76' THEN '76 - Transferências a Instituições Multigovernamentais à conta de recursos de que trata o art. 25 da Lei Complementar nº 141, de 2012'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '80' THEN '80 - Transferências ao Exterior'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '90' THEN '90 - Aplicações Diretas'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '91' THEN '91 - Aplicação Direta Decorrente de Operação entre Órgãos, Fundos e Entidades Integrantes dos Orçamentos Fiscal e da Seguridade Social'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '92' THEN '92 - Aplicação Direta de Recursos Recebidos de Outros Entes da Federação Decorrentes de Delegação ou Descentralização'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '93' THEN '93 - Aplicação Direta Decorrente de Operação de Órgãos, Fundos e Entidades Integrantes dos Orçamentos Fiscal e da Seguridade Social com Consórcio Público do qual o Ente Participe'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '94' THEN '94 - Aplicação Direta Decorrente de Operação de Órgãos, Fundos e Entidades Integrantes dos Orçamentos Fiscal e da Seguridade Social com Consórcio Público do qual o Ente Não Participe'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '95' THEN '95 - Aplicação Direta à conta de recursos de que tratam os §§ 1º e 2º do art. 24 da Lei Complementar nº 141, de 2012'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '96' THEN '96 - Aplicação Direta à conta de recursos de que trata o art. 25 da Lei Complementar nº 141, de 2012'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '99' THEN '99 - A definir'
                      ELSE 'Outros'
                  END AS o56_descr";
    } else {
      $selecao .= "SELECT o58_elemento, 
                    CASE
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '20' THEN '20 - Transferências à União'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '22' THEN '22 - Execução Orçamentária Delegada à União'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '30' THEN '30 - Transferências a Estados e ao Distrito Federal'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '31' THEN '31 - Transferências a Estados e ao Distrito Federal'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '32' THEN '32 - Execução Orçamentária Delegada a Estados e ao Distrito Federal'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '35' THEN '35 - Transferências Fundo a Fundo aos Estados e ao Distrito Federal à conta de recursos de que tratam os §§ 1º e 2º do art. 24 da Lei Complementar nº 141, de 2012'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '36' THEN '36 - Transferências Fundo a Fundo aos Estados e ao Distrito Federal à conta de recursos de que trata o art. 25 da Lei Complementar nº 141, de 2012'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '40' THEN '40 - Transferências a Municípios'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '41' THEN '41 - Transferências a Municípios - Fundo a Fundo'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '42' THEN '42 - Execução Orçamentária Delegada a Municípios'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '45' THEN '45 - Transferências Fundo a Fundo aos Municípios à conta de recursos de que tratam os §§ 1º e 2º do art. 24 da Lei Complementar nº 141, de 2012'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '46' THEN '46 - Transferências Fundo a Fundo aos Municípios à conta de recursos de que trata o art. 25 da Lei Complementar nº 141, de 2012'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '50' THEN '50 - Transferências a Instituições Privadas sem Fins Lucrativos'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '60' THEN '60 - Transferências a Instituições Privadas com Fins Lucrativos'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '67' THEN '67 - Execução de Contrato de Parceria Público-Privada ? PPP'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '70' THEN '70 - Transferências a Instituições Multigovernamentais'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '71' THEN '71 - Transferências a Consórcios Públicos mediante contrato de rateio'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '72' THEN '72 - Execução Orçamentária Delegada a Consórcios Públicos'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '73' THEN '73 - Transferências a Consórcios Públicos mediante contrato de rateio à conta de recursos de que tratam os §§ 1º e 2º do art. 24 da Lei Complementar nº 141, de 2012'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '74' THEN '74 - Transferências a Consórcios Públicos mediante contrato de rateio à conta de recursos de que trata o art. 25 da Lei Complementar nº 141, de 2012'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '75' THEN '75 - Transferências a Instituições Multigovernamentais à conta de recursos de que tratam os §§ 1º e 2º do art. 24 da Lei Complementar nº 141, de 2012'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '76' THEN '76 - Transferências a Instituições Multigovernamentais à conta de recursos de que trata o art. 25 da Lei Complementar nº 141, de 2012'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '80' THEN '80 - Transferências ao Exterior'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '90' THEN '90 - Aplicações Diretas'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '91' THEN '91 - Aplicação Direta Decorrente de Operação entre Órgãos, Fundos e Entidades Integrantes dos Orçamentos Fiscal e da Seguridade Social'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '92' THEN '92 - Aplicação Direta de Recursos Recebidos de Outros Entes da Federação Decorrentes de Delegação ou Descentralização'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '93' THEN '93 - Aplicação Direta Decorrente de Operação de Órgãos, Fundos e Entidades Integrantes dos Orçamentos Fiscal e da Seguridade Social com Consórcio Público do qual o Ente Participe'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '94' THEN '94 - Aplicação Direta Decorrente de Operação de Órgãos, Fundos e Entidades Integrantes dos Orçamentos Fiscal e da Seguridade Social com Consórcio Público do qual o Ente Não Participe'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '95' THEN '95 - Aplicação Direta à conta de recursos de que tratam os §§ 1º e 2º do art. 24 da Lei Complementar nº 141, de 2012'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '96' THEN '96 - Aplicação Direta à conta de recursos de que trata o art. 25 da Lei Complementar nº 141, de 2012'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '99' THEN '99 - A definir'
                      ELSE 'Outros'
                  END AS o56_descr";
    }

    if (trim($agrupar) != "") {
      $agrupar .= ", o58_elemento,
                    CASE
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '20' THEN '20 - Transferências à União'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '22' THEN '22 - Execução Orçamentária Delegada à União'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '30' THEN '30 - Transferências a Estados e ao Distrito Federal'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '31' THEN '31 - Transferências a Estados e ao Distrito Federal'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '32' THEN '32 - Execução Orçamentária Delegada a Estados e ao Distrito Federal'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '35' THEN '35 - Transferências Fundo a Fundo aos Estados e ao Distrito Federal à conta de recursos de que tratam os §§ 1º e 2º do art. 24 da Lei Complementar nº 141, de 2012'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '36' THEN '36 - Transferências Fundo a Fundo aos Estados e ao Distrito Federal à conta de recursos de que trata o art. 25 da Lei Complementar nº 141, de 2012'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '40' THEN '40 - Transferências a Municípios'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '41' THEN '41 - Transferências a Municípios - Fundo a Fundo'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '42' THEN '42 - Execução Orçamentária Delegada a Municípios'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '45' THEN '45 - Transferências Fundo a Fundo aos Municípios à conta de recursos de que tratam os §§ 1º e 2º do art. 24 da Lei Complementar nº 141, de 2012'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '46' THEN '46 - Transferências Fundo a Fundo aos Municípios à conta de recursos de que trata o art. 25 da Lei Complementar nº 141, de 2012'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '50' THEN '50 - Transferências a Instituições Privadas sem Fins Lucrativos'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '60' THEN '60 - Transferências a Instituições Privadas com Fins Lucrativos'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '67' THEN '67 - Execução de Contrato de Parceria Público-Privada ? PPP'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '70' THEN '70 - Transferências a Instituições Multigovernamentais'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '71' THEN '71 - Transferências a Consórcios Públicos mediante contrato de rateio'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '72' THEN '72 - Execução Orçamentária Delegada a Consórcios Públicos'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '73' THEN '73 - Transferências a Consórcios Públicos mediante contrato de rateio à conta de recursos de que tratam os §§ 1º e 2º do art. 24 da Lei Complementar nº 141, de 2012'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '74' THEN '74 - Transferências a Consórcios Públicos mediante contrato de rateio à conta de recursos de que trata o art. 25 da Lei Complementar nº 141, de 2012'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '75' THEN '75 - Transferências a Instituições Multigovernamentais à conta de recursos de que tratam os §§ 1º e 2º do art. 24 da Lei Complementar nº 141, de 2012'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '76' THEN '76 - Transferências a Instituições Multigovernamentais à conta de recursos de que trata o art. 25 da Lei Complementar nº 141, de 2012'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '80' THEN '80 - Transferências ao Exterior'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '90' THEN '90 - Aplicações Diretas'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '91' THEN '91 - Aplicação Direta Decorrente de Operação entre Órgãos, Fundos e Entidades Integrantes dos Orçamentos Fiscal e da Seguridade Social'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '92' THEN '92 - Aplicação Direta de Recursos Recebidos de Outros Entes da Federação Decorrentes de Delegação ou Descentralização'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '93' THEN '93 - Aplicação Direta Decorrente de Operação de Órgãos, Fundos e Entidades Integrantes dos Orçamentos Fiscal e da Seguridade Social com Consórcio Público do qual o Ente Participe'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '94' THEN '94 - Aplicação Direta Decorrente de Operação de Órgãos, Fundos e Entidades Integrantes dos Orçamentos Fiscal e da Seguridade Social com Consórcio Público do qual o Ente Não Participe'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '95' THEN '95 - Aplicação Direta à conta de recursos de que tratam os §§ 1º e 2º do art. 24 da Lei Complementar nº 141, de 2012'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '96' THEN '96 - Aplicação Direta à conta de recursos de que trata o art. 25 da Lei Complementar nº 141, de 2012'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '99' THEN '99 - A definir'
                      ELSE 'Outros'
                  END ";
    } else {
      $agrupar = "GROUP BY  o58_elemento,
                    CASE
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '20' THEN '20 - Transferências à União'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '22' THEN '22 - Execução Orçamentária Delegada à União'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '30' THEN '30 - Transferências a Estados e ao Distrito Federal'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '31' THEN '31 - Transferências a Estados e ao Distrito Federal'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '32' THEN '32 - Execução Orçamentária Delegada a Estados e ao Distrito Federal'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '35' THEN '35 - Transferências Fundo a Fundo aos Estados e ao Distrito Federal à conta de recursos de que tratam os §§ 1º e 2º do art. 24 da Lei Complementar nº 141, de 2012'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '36' THEN '36 - Transferências Fundo a Fundo aos Estados e ao Distrito Federal à conta de recursos de que trata o art. 25 da Lei Complementar nº 141, de 2012'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '40' THEN '40 - Transferências a Municípios'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '41' THEN '41 - Transferências a Municípios - Fundo a Fundo'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '42' THEN '42 - Execução Orçamentária Delegada a Municípios'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '45' THEN '45 - Transferências Fundo a Fundo aos Municípios à conta de recursos de que tratam os §§ 1º e 2º do art. 24 da Lei Complementar nº 141, de 2012'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '46' THEN '46 - Transferências Fundo a Fundo aos Municípios à conta de recursos de que trata o art. 25 da Lei Complementar nº 141, de 2012'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '50' THEN '50 - Transferências a Instituições Privadas sem Fins Lucrativos'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '60' THEN '60 - Transferências a Instituições Privadas com Fins Lucrativos'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '67' THEN '67 - Execução de Contrato de Parceria Público-Privada ? PPP'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '70' THEN '70 - Transferências a Instituições Multigovernamentais'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '71' THEN '71 - Transferências a Consórcios Públicos mediante contrato de rateio'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '72' THEN '72 - Execução Orçamentária Delegada a Consórcios Públicos'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '73' THEN '73 - Transferências a Consórcios Públicos mediante contrato de rateio à conta de recursos de que tratam os §§ 1º e 2º do art. 24 da Lei Complementar nº 141, de 2012'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '74' THEN '74 - Transferências a Consórcios Públicos mediante contrato de rateio à conta de recursos de que trata o art. 25 da Lei Complementar nº 141, de 2012'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '75' THEN '75 - Transferências a Instituições Multigovernamentais à conta de recursos de que tratam os §§ 1º e 2º do art. 24 da Lei Complementar nº 141, de 2012'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '76' THEN '76 - Transferências a Instituições Multigovernamentais à conta de recursos de que trata o art. 25 da Lei Complementar nº 141, de 2012'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '80' THEN '80 - Transferências ao Exterior'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '90' THEN '90 - Aplicações Diretas'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '91' THEN '91 - Aplicação Direta Decorrente de Operação entre Órgãos, Fundos e Entidades Integrantes dos Orçamentos Fiscal e da Seguridade Social'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '92' THEN '92 - Aplicação Direta de Recursos Recebidos de Outros Entes da Federação Decorrentes de Delegação ou Descentralização'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '93' THEN '93 - Aplicação Direta Decorrente de Operação de Órgãos, Fundos e Entidades Integrantes dos Orçamentos Fiscal e da Seguridade Social com Consórcio Público do qual o Ente Participe'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '94' THEN '94 - Aplicação Direta Decorrente de Operação de Órgãos, Fundos e Entidades Integrantes dos Orçamentos Fiscal e da Seguridade Social com Consórcio Público do qual o Ente Não Participe'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '95' THEN '95 - Aplicação Direta à conta de recursos de que tratam os §§ 1º e 2º do art. 24 da Lei Complementar nº 141, de 2012'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '96' THEN '96 - Aplicação Direta à conta de recursos de que trata o art. 25 da Lei Complementar nº 141, de 2012'
                      WHEN SUBSTRING(o58_elemento, 4, 2) = '99' THEN '99 - A definir'
                      ELSE 'Outros'
                  END ";
    }

    if (trim($ordem) != "") {
      $ordem .= ",o56_descr";
    } else {
      $ordem = "order by o56_descr";
    }
  }
}

if ($nivel != 9 && $nivela != 9) {
  $sql_result = $selecao . ",
      sum(dot_ini)        as dot_ini,
      sum(saldo_anterior) as saldo_anterior,
      sum(empenhado)      as empenhado,
      sum(anulado)        as anulado,
      sum(liquidado)      as liquidado,
      sum(pago)           as pago,
      sum(suplementado)   as suplementado,
      sum(reduzido)       as reduzido,
      sum(atual)          as atual,
      sum(reservado)      as reservado,
      sum(atual_menos_reservado)   as atual_menos_reservado,
      sum(atual_a_pagar)           as atual_a_pagar,
      sum(atual_a_pagar_liquidado) as atual_a_pagar_liquidado,
      sum(empenhado_acumulado)     as empenhado_acumulado,
      sum(anulado_acumulado)       as anulado_acumulado,
      sum(liquidado_acumulado)     as liquidado_acumulado,
      sum(pago_acumulado)          as pago_acumulado,
      sum(suplementado_acumulado)  as suplementado_acumulado,
      sum(reduzido_acumulado)      as reduzido_acumulado
      from ($sql_dotacaosaldo) as rr 
      ";

  if ($where != "") {
    $sql_result .= $where;
  }

  $sql_result .= $agrupar . " ";
  $sql_result .= $ordem;
}

if ($nivel == 9 && $ultimo > 0) {
  $sql_result = $selecao . ",
    sum(dot_ini)        as dot_ini,
    sum(saldo_anterior) as saldo_anterior,
    sum(empenhado)      as empenhado,
    sum(anulado)        as anulado,
    sum(liquidado)      as liquidado,
    sum(pago)           as pago,
    sum(suplementado)   as suplementado,
    sum(reduzido)       as reduzido,
    sum(atual)          as atual,
    sum(reservado)      as reservado,
    sum(atual_menos_reservado)   as atual_menos_reservado,
    sum(atual_a_pagar)           as atual_a_pagar,
    sum(atual_a_pagar_liquidado) as atual_a_pagar_liquidado,
    sum(empenhado_acumulado)     as empenhado_acumulado,
    sum(anulado_acumulado)       as anulado_acumulado,
    sum(liquidado_acumulado)     as liquidado_acumulado,
    sum(pago_acumulado)          as pago_acumulado,
    sum(suplementado_acumulado)  as suplementado_acumulado,
    sum(reduzido_acumulado)      as reduzido_acumulado
    from ($sql_dotacaosaldo) as rr 
    ";

  if ($where != "") {
    $sql_result .= $where;
  }

  $sql_result .= $agrupar . " ";
  $sql_result .= $ordem;
}

if ($selecao != "") {
  // dd($sql_result);
  $result = pg_exec($sql_result);
}

// db_criatabela($result);
//echo '<pre>';  print_r($sql_result); echo '</pre>'; die();

if ($nivel == 9 && $ultimo == 0) {
  $sql_result = $selecao . ",
    sum(dot_ini)        as dot_ini,
    sum(saldo_anterior) as saldo_anterior,
    sum(empenhado)      as empenhado,
    sum(anulado)        as anulado,
    sum(liquidado)      as liquidado,
    sum(pago)           as pago,
    sum(suplementado)   as suplementado,
    sum(reduzido)       as reduzido,
    sum(atual)          as atual,
    sum(reservado)      as reservado,
    sum(atual_menos_reservado)   as atual_menos_reservado,
    sum(atual_a_pagar)           as atual_a_pagar,
    sum(atual_a_pagar_liquidado) as atual_a_pagar_liquidado,
    sum(empenhado_acumulado)     as empenhado_acumulado,
    sum(anulado_acumulado)       as anulado_acumulado,
    sum(liquidado_acumulado)     as liquidado_acumulado,
    sum(pago_acumulado)          as pago_acumulado,
    sum(suplementado_acumulado)  as suplementado_acumulado,
    sum(reduzido_acumulado)      as reduzido_acumulado
    from ($sql_dotacaosaldo) as rr group by elemento order by elemento";

  $sql_result2 = "select elemento,
    sum(dot_ini)        as dot_ini,
    sum(saldo_anterior) as saldo_anterior,
    sum(empenhado)      as empenhado,
    sum(anulado)        as anulado,
    sum(liquidado)      as liquidado,
    sum(pago)           as pago,
    sum(suplementado)   as suplementado,
    sum(reduzido)       as reduzido,
    sum(atual)          as atual,
    sum(reservado)      as reservado,
    sum(atual_menos_reservado)   as atual_menos_reservado,
    sum(atual_a_pagar)           as atual_a_pagar,
    sum(atual_a_pagar_liquidado) as atual_a_pagar_liquidado,
    sum(empenhado_acumulado)     as empenhado_acumulado,
    sum(anulado_acumulado)       as anulado_acumulado,
    sum(liquidado_acumulado)     as liquidado_acumulado,
    sum(pago_acumulado)          as pago_acumulado,
    sum(suplementado_acumulado)  as suplementado_acumulado,
    sum(reduzido_acumulado)      as reduzido_acumulado
    from ($sql_result) as y group by elemento";

  $sql_result .= $agrupar . " ";
  $sql_result .= $ordem;

  if ($selecao != "") {
    $result = pg_exec($sql_result2);
  }
}

$orgao     = "";
$unidade   = "";
$funcao    = "";
$subfuncao = "";
$programa  = "";
$projativ  = "";
$cateconomica = "";
$elemento  = "";
$codigo    = "";

$aGroupElements = [];

$iTotalRegisters = pg_numrows($result);

for ($i = 0; $i < $iTotalRegisters; $i++) {
  if ($selecao == "") {
    break;
  }

  db_fieldsmemory($result, $i);

  $oNext = db_utils::fieldsmemory($result, $i + 1);

  if ($oNext->o56_descr != $o56_descr) {
    $sIsLast = true;
  } else {
    $sIsLast = false;
  }

  $flag_imp   = false;
  $flag_nivel = false;

  $col        = 10;
  $mult_nivel = 1;

  if ($pdf->gety() > $pdf->h - 40 || $pagina == 1) {
    $pagina = 0;

    $pdf->addpage();
    $pdf->setfont('arial', 'b', 7);

    $pdf->ln(2);
    $pdf->cell(40, $alt, "", 0, 0, "C", 0);
    $pdf->cell(30, $alt, "SALDO INICIAL", 0, 0, "R", 0);
    $pdf->cell(30, $alt, "SUPLEMENTAÇÕES", 0, 0, "R", 0);
    $pdf->cell(30, $alt, "REDUÇÕES", 0, 0, "R", 0);
    $pdf->cell(30, $alt, "TOTAL CRÉDITOS", 0, 0, "R", 0);
    $pdf->cell(30, $alt, "SALDO DISPONÍVEL", 0, 1, "R", 0);

    $pdf->cell(40, $alt, "DOTAÇÃO", 0, 0, "L", 0);
    $pdf->cell(30, $alt, "EMPENHADO NO MÊS", 0, 0, "R", 0);
    $pdf->cell(30, $alt, "ANULADO NO MÊS", 0, 0, "R", 0);
    $pdf->cell(30, $alt, "LIQUIDADO NO MÊS", 0, 0, "R", 0);
    $pdf->cell(30, $alt, "PAGO NO MÊS", 0, 0, "R", 0);
    $pdf->cell(30, $alt, "A LIQUIDAR", 0, 1, "R", 0);

    $pdf->cell(40, $alt, "", 0, 0, "L", 0);
    $pdf->cell(30, $alt, "EMPENHADO NO ANO", 0, 0, "R", 0);
    $pdf->cell(30, $alt, "ANULADO NO ANO", 0, 0, "R", 0);
    $pdf->cell(30, $alt, "LIQUIDADO NO ANO", 0, 0, "R", 0);
    $pdf->cell(30, $alt, "PAGO NO ANO", 0, 0, "R", 0);
    $pdf->cell(30, $alt, "A PAGAR LIQUIDADO", 0, 1, "R", 0);
    $pdf->cell(0, $alt, '', "T", 1, "C", 0);
  }

  if ($nivelb == 10 || $nivelb == 11) {
    if ($sIsLast == true) {
      $pdf->ln(3);
    }
  } else {
    $pdf->ln(3);
  }

  $pdf->setfont('arial', 'B', 8);

  //
  // Exemplo: Niveis escolhidos - funcao(3), programa(5) e grupo de natureza(9)
  //
  //   Funcao
  //      Totais Funcao
  //      Programa
  //      Totais Programa
  //         Grupo
  //             Valores
  //
  //

  if (trim(@$o58_orgao) != "") {

    if ($nivelb == 1) {
      // Ultimo nivel que deve ser impresso
      $flag_imp = true;
    }

    if ($codigo != "" && $codigo != $o58_codigo && $nivelb != 8  && $i > 0) {
      // Imprime total do recurso

      $pdf->ln(3);

      $pdf->cell(10, $alt, '', 0, 0, "L", 0);
      $pdf->cell(30, $alt, 'TOTAL DO RECURSO', 0, 0, "L", 0, '.');
      $pdf->cell(30, $alt, db_formatar($totrecurso_dot_ini, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totrecurso_suplementado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totrecurso_reduzido_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar((($totrecurso_dot_ini + $totrecurso_suplementado_acumulado) - $totrecurso_reduzido_acumulado), 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totrecurso_atual, 'f'), 0, 1, "R", 0);

      $pdf->cell(40, $alt, "", 0, 0, "L", 0);
      $pdf->cell(30, $alt, db_formatar($totrecurso_empenhado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totrecurso_anulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totrecurso_liquidado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totrecurso_pago, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar(($totrecurso_empenhado_acumulado - $totrecurso_anulado_acumulado) - $totrecurso_liquidado_acumulado, 'f'), 0, 1, "R", 0);

      $pdf->cell(40, $alt, "", 0, 0, "L", 0);
      $pdf->cell(30, $alt, db_formatar($totrecurso_empenhado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totrecurso_anulado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totrecurso_liquidado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totrecurso_pago_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totrecurso_liquidado_acumulado - $totrecurso_pago_acumulado, 'f'), 0, 1, "R", 0);

      $pdf->ln(3);

      $totrecurso_dot_ini                 = 0;
      $totrecurso_suplementado_acumulado  = 0;
      $totrecurso_reduzido_acumulado      = 0;
      $totrecurso_atual                   = 0;
      $totrecurso_empenhado               = 0;
      $totrecurso_anulado                 = 0;
      $totrecurso_liquidado               = 0;
      $totrecurso_pago                    = 0;
      $totrecurso_atual_a_pagar           = 0;
      $totrecurso_empenhado_acumulado     = 0;
      $totrecurso_anulado_acumulado       = 0;
      $totrecurso_liquidado_acumulado     = 0;
      $totrecurso_pago_acumulado          = 0;
      $totrecurso_atual_a_pagar_liquidado = 0;

      imprime_cabecalho($alt, $pdf);
    }

    if ($elemento != "" && $elemento != $o58_elemento && $nivelb != 7 && $nivela   == 0  && $i > 0) {
      // Imprime total do elemento

      $descr = "ELEMENTO";

      /*
      if ($nivela == 0 && $nivelb == 7) {
        $descr = "ELEMENTO";
      }
      
      if (isset($nivela) && $nivela == 9) {
        $descr = "GRUPO NAT. DESP.";
      }
      
      if ($descr != "ELEMENTO" &&
      $descr != "GRUPO NAT. DESP.") {
        $descr = "ELEMENTO";
      }
      */
      $pdf->ln(3);

      $pdf->cell(10, $alt, '', 0, 0, "L", 0);
      $pdf->cell(30, $alt, 'TOTAL DO ELEMENTO', 0, 0, "L", 0, '.');
      $pdf->cell(30, $alt, db_formatar($totelemento_dot_ini, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totelemento_suplementado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totelemento_reduzido_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar((($totelemento_dot_ini + $totelemento_suplementado_acumulado) - $totelemento_reduzido_acumulado), 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totelemento_atual, 'f'), 0, 1, "R", 0);

      $pdf->cell(40, $alt, "", 0, 0, "L", 0);
      $pdf->cell(30, $alt, db_formatar($totelemento_empenhado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totelemento_anulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totelemento_liquidado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totelemento_pago, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar(($totelemento_empenhado_acumulado - $totelemento_anulado_acumulado) - $totelemento_liquidado_acumulado, 'f'), 0, 1, "R", 0);

      $pdf->cell(40, $alt, "", 0, 0, "L", 0);
      $pdf->cell(30, $alt, db_formatar($totelemento_empenhado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totelemento_anulado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totelemento_liquidado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totelemento_pago_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totelemento_liquidado_acumulado - $totelemento_pago_acumulado, 'f'), 0, 1, "R", 0);

      $pdf->ln(3);

      $totelemento_dot_ini                 = 0;
      $totelemento_suplementado_acumulado  = 0;
      $totelemento_reduzido_acumulado      = 0;
      $totelemento_atual                   = 0;
      $totelemento_empenhado               = 0;
      $totelemento_anulado                 = 0;
      $totelemento_liquidado               = 0;
      $totelemento_pago                    = 0;
      $totelemento_atual_a_pagar           = 0;
      $totelemento_empenhado_acumulado     = 0;
      $totelemento_anulado_acumulado       = 0;
      $totelemento_liquidado_acumulado     = 0;
      $totelemento_pago_acumulado          = 0;
      $totelemento_atual_a_pagar_liquidado = 0;

      imprime_cabecalho($alt, $pdf);
    }

    // Inicio Alteração da Ocorrência 15679 

    if ($cateconomica != "" && $cateconomica != $elemento && $nivelb != 9  && $i > 0) {
      // Imprime total do cateconomica


      $pdf->ln(3);

      $pdf->cell(10, $alt, '', 0, 0, "L", 0);
      $pdf->cell(30, $alt, 'TOTAL CATEGORIA.', 0, 0, "L", 0, '.');
      $pdf->cell(30, $alt, db_formatar($totcateconomica_dot_ini, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totcateconomica_suplementado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totcateconomica_reduzido_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar((($totcateconomica_dot_ini + $totcateconomica_suplementado_acumulado) - $totcateconomica_reduzido_acumulado), 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totcateconomica_atual, 'f'), 0, 1, "R", 0);

      $pdf->cell(40, $alt, "", 0, 0, "L", 0);
      $pdf->cell(30, $alt, db_formatar($totcateconomica_empenhado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totcateconomica_anulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totcateconomica_liquidado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totcateconomica_pago, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar(($totcateconomica_empenhado_acumulado - $totcateconomica_anulado_acumulado) - $totcateconomica_liquidado_acumulado, 'f'), 0, 1, "R", 0);

      $pdf->cell(40, $alt, "", 0, 0, "L", 0);
      $pdf->cell(30, $alt, db_formatar($totcateconomica_empenhado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totcateconomica_anulado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totcateconomica_liquidado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totcateconomica_pago_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totcateconomica_liquidado_acumulado - $totcateconomica_pago_acumulado, 'f'), 0, 1, "R", 0);

      $pdf->ln(3);

      $totcateconomica_dot_ini                 = 0;
      $totcateconomica_suplementado_acumulado  = 0;
      $totcateconomica_reduzido_acumulado      = 0;
      $totcateconomica_atual                   = 0;
      $totcateconomica_empenhado               = 0;
      $totcateconomica_anulado                 = 0;
      $totcateconomica_liquidado               = 0;
      $totcateconomica_pago                    = 0;
      $totcateconomica_atual_a_pagar           = 0;
      $totcateconomica_empenhado_acumulado     = 0;
      $totcateconomica_anulado_acumulado       = 0;
      $totcateconomica_liquidado_acumulado     = 0;
      $totcateconomica_pago_acumulado          = 0;
      $totcateconomica_atual_a_pagar_liquidado = 0;

      imprime_cabecalho($alt, $pdf);
    }
    // Fim Alteração da Ocorrência 15679 

    if ($projativ != "" && $projativ != $o58_projativ && $nivelb != 6  && $i > 0) {
      // Imprime total do projativ

      $pdf->ln(3);

      $pdf->cell(10, $alt, '', 0, 0, "L", 0);
      $pdf->cell(30, $alt, 'TOTAL DO PROJ./ATIV.', 0, 0, "L", 0, '.');
      $pdf->cell(30, $alt, db_formatar($totprojativ_dot_ini, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totprojativ_suplementado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totprojativ_reduzido_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar((($totprojativ_dot_ini + $totprojativ_suplementado_acumulado) - $totprojativ_reduzido_acumulado), 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totprojativ_atual, 'f'), 0, 1, "R", 0);

      $pdf->cell(40, $alt, "", 0, 0, "L", 0);
      $pdf->cell(30, $alt, db_formatar($totprojativ_empenhado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totprojativ_anulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totprojativ_liquidado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totprojativ_pago, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar(($totprojativ_empenhado_acumulado - $totprojativ_anulado_acumulado) - $totprojativ_liquidado_acumulado, 'f'), 0, 1, "R", 0);

      $pdf->cell(40, $alt, "", 0, 0, "L", 0);
      $pdf->cell(30, $alt, db_formatar($totprojativ_empenhado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totprojativ_anulado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totprojativ_liquidado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totprojativ_pago_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totprojativ_liquidado_acumulado - $totprojativ_pago_acumulado, 'f'), 0, 1, "R", 0);

      $pdf->ln(3);

      $totprojativ_dot_ini                 = 0;
      $totprojativ_suplementado_acumulado  = 0;
      $totprojativ_reduzido_acumulado      = 0;
      $totprojativ_atual                   = 0;
      $totprojativ_empenhado               = 0;
      $totprojativ_anulado                 = 0;
      $totprojativ_liquidado               = 0;
      $totprojativ_pago                    = 0;
      $totprojativ_atual_a_pagar           = 0;
      $totprojativ_empenhado_acumulado     = 0;
      $totprojativ_anulado_acumulado       = 0;
      $totprojativ_liquidado_acumulado     = 0;
      $totprojativ_pago_acumulado          = 0;
      $totprojativ_atual_a_pagar_liquidado = 0;

      imprime_cabecalho($alt, $pdf);
    }

    if ($programa != "" && $programa != $o58_programa && $nivelb != 5  && $i > 0) {
      // Imprime total do programa

      $pdf->ln(3);

      $pdf->cell(10, $alt, '', 0, 0, "L", 0);
      $pdf->cell(30, $alt, 'TOTAL DO PROGRAMA', 0, 0, "L", 0, '.');
      $pdf->cell(30, $alt, db_formatar($totprograma_dot_ini, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totprograma_suplementado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totprograma_reduzido_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar((($totprograma_dot_ini + $totprograma_suplementado_acumulado) - $totprograma_reduzido_acumulado), 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totprograma_atual, 'f'), 0, 1, "R", 0);

      $pdf->cell(40, $alt, "", 0, 0, "L", 0);
      $pdf->cell(30, $alt, db_formatar($totprograma_empenhado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totprograma_anulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totprograma_liquidado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totprograma_pago, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar(($totprograma_empenhado_acumulado - $totprograma_anulado_acumulado) - $totprograma_liquidado_acumulado, 'f'), 0, 1, "R", 0);

      $pdf->cell(40, $alt, "", 0, 0, "L", 0);
      $pdf->cell(30, $alt, db_formatar($totprograma_empenhado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totprograma_anulado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totprograma_liquidado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totprograma_pago_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totprograma_liquidado_acumulado - $totprograma_pago_acumulado, 'f'), 0, 1, "R", 0);

      $pdf->ln(3);

      $totprograma_dot_ini                 = 0;
      $totprograma_suplementado_acumulado  = 0;
      $totprograma_reduzido_acumulado      = 0;
      $totprograma_atual                   = 0;
      $totprograma_empenhado               = 0;
      $totprograma_anulado                 = 0;
      $totprograma_liquidado               = 0;
      $totprograma_pago                    = 0;
      $totprograma_atual_a_pagar           = 0;
      $totprograma_empenhado_acumulado     = 0;
      $totprograma_anulado_acumulado       = 0;
      $totprograma_liquidado_acumulado     = 0;
      $totprograma_pago_acumulado          = 0;
      $totprograma_atual_a_pagar_liquidado = 0;

      imprime_cabecalho($alt, $pdf);
    }

    if ($subfuncao != "" && $subfuncao != $o58_subfuncao && $nivelb != 4  && $i > 0) {
      // Imprime total da subfuncao

      $pdf->ln(3);

      $pdf->cell(10, $alt, '', 0, 0, "L", 0);
      $pdf->cell(30, $alt, 'TOTAL DA SUBFUNCAO', 0, 0, "L", 0, '.');
      $pdf->cell(30, $alt, db_formatar($totsubfuncao_dot_ini, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totsubfuncao_suplementado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totsubfuncao_reduzido_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar((($totsubfuncao_dot_ini + $totsubfuncao_suplementado_acumulado) - $totsubfuncao_reduzido_acumulado), 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totsubfuncao_atual, 'f'), 0, 1, "R", 0);

      $pdf->cell(40, $alt, "", 0, 0, "L", 0);
      $pdf->cell(30, $alt, db_formatar($totsubfuncao_empenhado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totsubfuncao_anulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totsubfuncao_liquidado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totsubfuncao_pago, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar(($totsubfuncao_empenhado_acumulado - $totsubfuncao_anulado_acumulado) - $totsubfuncao_liquidado_acumulado, 'f'), 0, 1, "R", 0);

      $pdf->cell(40, $alt, "", 0, 0, "L", 0);
      $pdf->cell(30, $alt, db_formatar($totsubfuncao_empenhado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totsubfuncao_anulado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totsubfuncao_liquidado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totsubfuncao_pago_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totsubfuncao_liquidado_acumulado - $totsubfuncao_pago_acumulado, 'f'), 0, 1, "R", 0);

      $pdf->ln(3);

      $totsubfuncao_dot_ini                 = 0;
      $totsubfuncao_suplementado_acumulado  = 0;
      $totsubfuncao_reduzido_acumulado      = 0;
      $totsubfuncao_atual                   = 0;
      $totsubfuncao_empenhado               = 0;
      $totsubfuncao_anulado                 = 0;
      $totsubfuncao_liquidado               = 0;
      $totsubfuncao_pago                    = 0;
      $totsubfuncao_atual_a_pagar           = 0;
      $totsubfuncao_empenhado_acumulado     = 0;
      $totsubfuncao_anulado_acumulado       = 0;
      $totsubfuncao_liquidado_acumulado     = 0;
      $totsubfuncao_pago_acumulado          = 0;
      $totsubfuncao_atual_a_pagar_liquidado = 0;

      imprime_cabecalho($alt, $pdf);
    }

    if ($funcao != "" && $funcao != $o58_funcao && $nivelb != 3  && $i > 0) {
      // Imprime total da funcao

      $pdf->ln(3);

      $pdf->cell(10, $alt, '', 0, 0, "L", 0);
      $pdf->cell(30, $alt, 'TOTAL DA FUNCAO', 0, 0, "L", 0, '.');
      $pdf->cell(30, $alt, db_formatar($totfuncao_dot_ini, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totfuncao_suplementado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totfuncao_reduzido_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar((($totfuncao_dot_ini + $totfuncao_suplementado_acumulado) - $totfuncao_reduzido_acumulado), 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totfuncao_atual, 'f'), 0, 1, "R", 0);

      $pdf->cell(40, $alt, "", 0, 0, "L", 0);
      $pdf->cell(30, $alt, db_formatar($totfuncao_empenhado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totfuncao_anulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totfuncao_liquidado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totfuncao_pago, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar(($totfuncao_empenhado_acumulado - $totfuncao_anulado_acumulado) - $totfuncao_liquidado_acumulado, 'f'), 0, 1, "R", 0);

      $pdf->cell(40, $alt, "", 0, 0, "L", 0);
      $pdf->cell(30, $alt, db_formatar($totfuncao_empenhado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totfuncao_anulado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totfuncao_liquidado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totfuncao_pago_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totfuncao_liquidado_acumulado - $totfuncao_pago_acumulado, 'f'), 0, 1, "R", 0);
      $pdf->ln(3);

      $totfuncao_dot_ini                 = 0;
      $totfuncao_suplementado_acumulado  = 0;
      $totfuncao_reduzido_acumulado      = 0;
      $totfuncao_atual                   = 0;
      $totfuncao_empenhado               = 0;
      $totfuncao_anulado                 = 0;
      $totfuncao_liquidado               = 0;
      $totfuncao_pago                    = 0;
      $totfuncao_atual_a_pagar           = 0;
      $totfuncao_empenhado_acumulado     = 0;
      $totfuncao_anulado_acumulado       = 0;
      $totfuncao_liquidado_acumulado     = 0;
      $totfuncao_pago_acumulado          = 0;
      $totfuncao_atual_a_pagar_liquidado = 0;

      imprime_cabecalho($alt, $pdf);
    }

    if ($unidade != "" && $orgao != $o58_orgao &&  $nivelb  != 2  && $i > 0) {
      // Imprime total da unidade

      $pdf->ln(3);

      $pdf->cell(10, $alt, '', 0, 0, "L", 0);
      $pdf->cell(30, $alt, 'TOTAL DA UNIDADE', 0, 0, "L", 0, '.');
      $pdf->cell(30, $alt, db_formatar($totunidade_dot_ini, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totunidade_suplementado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totunidade_reduzido_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar((($totunidade_dot_ini + $totunidade_suplementado_acumulado) - $totunidade_reduzido_acumulado), 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totunidade_atual, 'f'), 0, 1, "R", 0);

      $pdf->cell(40, $alt, "", 0, 0, "L", 0);
      $pdf->cell(30, $alt, db_formatar($totunidade_empenhado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totunidade_anulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totunidade_liquidado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totunidade_pago, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar(($totunidade_empenhado_acumulado - $totunidade_anulado_acumulado) - $totunidade_liquidado_acumulado, 'f'), 0, 1, "R", 0);

      $pdf->cell(40, $alt, "", 0, 0, "L", 0);
      $pdf->cell(30, $alt, db_formatar($totunidade_empenhado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totunidade_anulado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totunidade_liquidado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totunidade_pago_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totunidade_liquidado_acumulado - $totunidade_pago_acumulado, 'f'), 0, 1, "R", 0);

      $pdf->ln(3);

      $totunidade_dot_ini                 = 0;
      $totunidade_suplementado_acumulado  = 0;
      $totunidade_reduzido_acumulado      = 0;
      $totunidade_atual                   = 0;
      $totunidade_empenhado               = 0;
      $totunidade_anulado                 = 0;
      $totunidade_liquidado               = 0;
      $totunidade_pago                    = 0;
      $totunidade_atual_a_pagar           = 0;
      $totunidade_empenhado_acumulado     = 0;
      $totunidade_anulado_acumulado       = 0;
      $totunidade_liquidado_acumulado     = 0;
      $totunidade_pago_acumulado          = 0;
      $totunidade_atual_a_pagar_liquidado = 0;

      $flag_imp = true;

      imprime_cabecalho($alt, $pdf);
    }

    if ($orgao != $o58_orgao && $nivelb != 1  && $i > 0) {
      // Trocou de orgao e nao eh nivel de orgao somente - imprime totais

      $pdf->ln(3);

      $pdf->cell(10, $alt, '', 0, 0, "L", 0);
      $pdf->cell(30, $alt, 'TOTAL DO ORGAO', 0, 0, "L", 0, '.');
      $pdf->cell(30, $alt, db_formatar($totorgao_dot_ini, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totorgao_suplementado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totorgao_reduzido_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar((($totorgao_dot_ini + $totorgao_suplementado_acumulado) - $totorgao_reduzido_acumulado), 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totorgao_atual, 'f'), 0, 1, "R", 0);

      $pdf->cell(40, $alt, "", 0, 0, "L", 0);
      $pdf->cell(30, $alt, db_formatar($totorgao_empenhado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totorgao_anulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totorgao_liquidado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totorgao_pago, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar(($totorgao_empenhado_acumulado - $totorgao_anulado_acumulado) - $totorgao_liquidado_acumulado, 'f'), 0, 1, "R", 0);

      $pdf->cell(40, $alt, "", 0, 0, "L", 0);
      $pdf->cell(30, $alt, db_formatar($totorgao_empenhado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totorgao_anulado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totorgao_liquidado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totorgao_pago_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totorgao_liquidado_acumulado - $totorgao_pago_acumulado, 'f'), 0, 1, "R", 0);
      $pdf->ln(3);

      $totorgao_dot_ini                 = 0;
      $totorgao_suplementado_acumulado  = 0;
      $totorgao_reduzido_acumulado      = 0;
      $totorgao_atual                   = 0;
      $totorgao_empenhado               = 0;
      $totorgao_anulado                 = 0;
      $totorgao_liquidado               = 0;
      $totorgao_pago                    = 0;
      $totorgao_atual_a_pagar           = 0;
      $totorgao_empenhado_acumulado     = 0;
      $totorgao_anulado_acumulado       = 0;
      $totorgao_liquidado_acumulado     = 0;
      $totorgao_pago_acumulado          = 0;
      $totorgao_atual_a_pagar_liquidado = 0;

      imprime_cabecalho($alt, $pdf);
    }

    $descricao = "ORGAO: ";
    if ($orgao != $o58_orgao) {
      $pdf->cell(10, $alt, $descricao . db_formatar($o58_orgao, "orgao") . '  -  ' . $o40_descr, 0, 1, "L", 0);
      $pdf->ln(3);
      $orgao = $o58_orgao;
    } else {
      if ($flag_imp == true) {
        $pdf->cell(10, $alt, $descricao . db_formatar($o58_orgao, "orgao") . '  -  ' . $o40_descr, 0, 1, "L", 0);
        $pdf->ln(3);
      }
    }

    $totorgao_dot_ini                 += $dot_ini;
    $totorgao_suplementado_acumulado  += $suplementado_acumulado;
    $totorgao_reduzido_acumulado      += $reduzido_acumulado;
    $totorgao_atual                   += $atual;
    $totorgao_empenhado               += $empenhado;
    $totorgao_anulado                 += $anulado;
    $totorgao_liquidado               += $liquidado;
    $totorgao_pago                    += $pago;
    $totorgao_atual_a_pagar           += $atual_a_pagar;
    $totorgao_empenhado_acumulado     += $empenhado_acumulado;
    $totorgao_anulado_acumulado       += $anulado_acumulado;
    $totorgao_liquidado_acumulado     += $liquidado_acumulado;
    $totorgao_pago_acumulado          += $pago_acumulado;
    $totorgao_atual_a_pagar_liquidado += $liquidado_acumulado - $pago_acumulado;

    $flag_nivel = true;
    $mult_nivel++;
  }

  if (trim(@$o58_unidade) != "") {
    if ($nivelb == 2) {
      $flag_imp = true;
    }

    if (
      $unidade != "" && $unidade != $o58_unidade &&
      $nivelb  != 2  && $i > 0 &&
      ($totunidade_dot_ini                != 0 ||
        $totunidade_suplementado_acumulado != 0 ||
        $totunidade_reduzido_acumulado     != 0 ||
        $totunidade_atual                  != 0 ||
        $totunidade_empenhado              != 0 ||
        $totunidade_anulado                != 0 ||
        $totunidade_liquidado              != 0 ||
        $totunidade_pago                   != 0 ||
        $totunidade_empenhado_acumulado    != 0 ||
        $totunidade_anulado_acumulado      != 0 ||
        $totunidade_liquidado_acumulado    != 0 ||
        $totunidade_pago_acumulado         != 0)
    ) {
      // Imprime total da unidade

      $pdf->ln(3);

      $pdf->cell(10, $alt, '', 0, 0, "L", 0);
      $pdf->cell(30, $alt, 'TOTAL DA UNIDADE', 0, 0, "L", 0, '.');
      $pdf->cell(30, $alt, db_formatar($totunidade_dot_ini, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totunidade_suplementado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totunidade_reduzido_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar((($totunidade_dot_ini + $totunidade_suplementado_acumulado) - $totunidade_reduzido_acumulado), 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totunidade_atual, 'f'), 0, 1, "R", 0);

      $pdf->cell(40, $alt, "", 0, 0, "L", 0);
      $pdf->cell(30, $alt, db_formatar($totunidade_empenhado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totunidade_anulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totunidade_liquidado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totunidade_pago, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar(($totunidade_empenhado_acumulado - $totunidade_anulado_acumulado) - $totunidade_liquidado_acumulado, 'f'), 0, 1, "R", 0);

      $pdf->cell(40, $alt, "", 0, 0, "L", 0);
      $pdf->cell(30, $alt, db_formatar($totunidade_empenhado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totunidade_anulado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totunidade_liquidado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totunidade_pago_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totunidade_liquidado_acumulado - $totunidade_pago_acumulado, 'f'), 0, 1, "R", 0);

      $pdf->ln(3);

      $totunidade_dot_ini                 = 0;
      $totunidade_suplementado_acumulado  = 0;
      $totunidade_reduzido_acumulado      = 0;
      $totunidade_atual                   = 0;
      $totunidade_empenhado               = 0;
      $totunidade_anulado                 = 0;
      $totunidade_liquidado               = 0;
      $totunidade_pago                    = 0;
      $totunidade_atual_a_pagar           = 0;
      $totunidade_empenhado_acumulado     = 0;
      $totunidade_anulado_acumulado       = 0;
      $totunidade_liquidado_acumulado     = 0;
      $totunidade_pago_acumulado          = 0;
      $totunidade_atual_a_pagar_liquidado = 0;

      $flag_imp = true;

      imprime_cabecalho($alt, $pdf);
    }

    $descricao = "UNIDADE: ";
    if ($unidade != $o58_unidade) {
      if ($flag_nivel == true) {
        $pdf->cell(($col * $mult_nivel), $alt, '', 0, 0, "L", 0, '.');
      }

      $pdf->cell(10, $alt, $descricao . db_formatar($o58_unidade, "unidade") . '  -  ' . $o41_descr, 0, 1, "L", 0);
      $pdf->ln(3);
      $unidade = $o58_unidade;
    } else {
      /*
      if (trim(@$o58_orgao) != "") {
        if ($orgao != "") {
          $flag_imp = true;
        }
      }
      */
      if ($flag_imp == true) {
        if ($flag_nivel == true) {
          $pdf->cell(($col * $mult_nivel), $alt, '', 0, 0, "L", 0, '.');
        }
        $pdf->cell(10, $alt, $descricao . db_formatar($o58_unidade, "unidade") . '  -  ' . $o41_descr, 0, 1, "L", 0);
        $pdf->ln(3);
      }
    }

    $totunidade_dot_ini                 += $dot_ini;
    $totunidade_suplementado_acumulado  += $suplementado_acumulado;
    $totunidade_reduzido_acumulado      += $reduzido_acumulado;
    $totunidade_atual                   += $atual;
    $totunidade_empenhado               += $empenhado;
    $totunidade_anulado                 += $anulado;
    $totunidade_liquidado               += $liquidado;
    $totunidade_pago                    += $pago;
    $totunidade_atual_a_pagar           += $atual_a_pagar;
    $totunidade_empenhado_acumulado     += $empenhado_acumulado;
    $totunidade_anulado_acumulado       += $anulado_acumulado;
    $totunidade_liquidado_acumulado     += $liquidado_acumulado;
    $totunidade_pago_acumulado          += $pago_acumulado;
    $totunidade_atual_a_pagar_liquidado += $liquidado_acumulado - $pago_acumulado;

    $flag_nivel = true;
    $mult_nivel++;
  }

  if (trim(@$o58_funcao) != "") {
    if ($nivelb == 3) {
      $flag_imp = true;
    }

    if (
      $subfuncao != "" && $subfuncao != $o58_subfuncao &&
      $nivelb    != 4  && $i > 0                       &&
      ($totsubfuncao_dot_ini                != 0 ||
        $totsubfuncao_suplementado_acumulado != 0 ||
        $totsubfuncao_reduzido_acumulado     != 0 ||
        $totsubfuncao_atual                  != 0 ||
        $totsubfuncao_empenhado              != 0 ||
        $totsubfuncao_anulado                != 0 ||
        $totsubfuncao_liquidado              != 0 ||
        $totsubfuncao_pago                   != 0 ||
        $totsubfuncao_empenhado_acumulado    != 0 ||
        $totsubfuncao_anulado_acumulado      != 0 ||
        $totsubfuncao_liquidado_acumulado    != 0 ||
        $totsubfuncao_pago_acumulado         != 0)
    ) {
      // Imprime total da subfuncao

      $pdf->ln(3);

      $pdf->cell(10, $alt, '', 0, 0, "L", 0);
      $pdf->cell(30, $alt, 'TOTAL DA SUBFUNCAO', 0, 0, "L", 0, '.');
      $pdf->cell(30, $alt, db_formatar($totsubfuncao_dot_ini, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totsubfuncao_suplementado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totsubfuncao_reduzido_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar((($totsubfuncao_dot_ini + $totsubfuncao_suplementado_acumulado) - $totsubfuncao_reduzido_acumulado), 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totsubfuncao_atual, 'f'), 0, 1, "R", 0);

      $pdf->cell(40, $alt, "", 0, 0, "L", 0);
      $pdf->cell(30, $alt, db_formatar($totsubfuncao_empenhado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totsubfuncao_anulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totsubfuncao_liquidado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totsubfuncao_pago, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar(($totsubfuncao_empenhado_acumulado - $totsubfuncao_anulado_acumulado) - $totsubfuncao_liquidado_acumulado, 'f'), 0, 1, "R", 0);

      $pdf->cell(40, $alt, "", 0, 0, "L", 0);
      $pdf->cell(30, $alt, db_formatar($totsubfuncao_empenhado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totsubfuncao_anulado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totsubfuncao_liquidado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totsubfuncao_pago_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totsubfuncao_liquidado_acumulado - $totsubfuncao_pago_acumulado, 'f'), 0, 1, "R", 0);

      $pdf->ln(3);

      $totsubfuncao_dot_ini                 = 0;
      $totsubfuncao_suplementado_acumulado  = 0;
      $totsubfuncao_reduzido_acumulado      = 0;
      $totsubfuncao_atual                   = 0;
      $totsubfuncao_empenhado               = 0;
      $totsubfuncao_anulado                 = 0;
      $totsubfuncao_liquidado               = 0;
      $totsubfuncao_pago                    = 0;
      $totsubfuncao_atual_a_pagar           = 0;
      $totsubfuncao_empenhado_acumulado     = 0;
      $totsubfuncao_anulado_acumulado       = 0;
      $totsubfuncao_liquidado_acumulado     = 0;
      $totsubfuncao_pago_acumulado          = 0;
      $totsubfuncao_atual_a_pagar_liquidado = 0;

      imprime_cabecalho($alt, $pdf);
    }

    if (
      $funcao != ""      && $funcao != $o58_funcao &&
      $flag_imp == false && $i > 0                 &&
      ($totfuncao_dot_ini                != 0 ||
        $totfuncao_suplementado_acumulado != 0 ||
        $totfuncao_reduzido_acumulado     != 0 ||
        $totfuncao_atual                  != 0 ||
        $totfuncao_empenhado              != 0 ||
        $totfuncao_anulado                != 0 ||
        $totfuncao_liquidado              != 0 ||
        $totfuncao_pago                   != 0 ||
        $totfuncao_empenhado_acumulado    != 0 ||
        $totfuncao_anulado_acumulado      != 0 ||
        $totfuncao_liquidado_acumulado    != 0 ||
        $totfuncao_pago_acumulado         != 0)
    ) {
      // Imprime total da funcao

      $pdf->ln(3);

      $pdf->cell(10, $alt, '', 0, 0, "L", 0);
      $pdf->cell(30, $alt, 'TOTAL DA FUNCAO ', 0, 0, "L", 0, '.');
      $pdf->cell(30, $alt, db_formatar($totfuncao_dot_ini, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totfuncao_suplementado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totfuncao_reduzido_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar((($totfuncao_dot_ini + $totfuncao_suplementado_acumulado) - $totfuncao_reduzido_acumulado), 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totfuncao_atual, 'f'), 0, 1, "R", 0);

      $pdf->cell(40, $alt, "", 0, 0, "L", 0);
      $pdf->cell(30, $alt, db_formatar($totfuncao_empenhado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totfuncao_anulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totfuncao_liquidado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totfuncao_pago, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar(($totfuncao_empenhado_acumulado - $totfuncao_anulado_acumulado) - $totfuncao_liquidado_acumulado, 'f'), 0, 1, "R", 0);

      $pdf->cell(40, $alt, "", 0, 0, "L", 0);
      $pdf->cell(30, $alt, db_formatar($totfuncao_empenhado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totfuncao_anulado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totfuncao_liquidado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totfuncao_pago_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totfuncao_liquidado_acumulado - $totfuncao_pago_acumulado, 'f'), 0, 1, "R", 0);

      $pdf->ln(3);

      $totfuncao_dot_ini                 = 0;
      $totfuncao_suplementado_acumulado  = 0;
      $totfuncao_reduzido_acumulado      = 0;
      $totfuncao_atual                   = 0;
      $totfuncao_empenhado               = 0;
      $totfuncao_anulado                 = 0;
      $totfuncao_liquidado               = 0;
      $totfuncao_pago                    = 0;
      $totfuncao_atual_a_pagar           = 0;
      $totfuncao_empenhado_acumulado     = 0;
      $totfuncao_anulado_acumulado       = 0;
      $totfuncao_liquidado_acumulado     = 0;
      $totfuncao_pago_acumulado          = 0;
      $totfuncao_atual_a_pagar_liquidado = 0;

      imprime_cabecalho($alt, $pdf);
    }

    $descricao = "FUNCAO: ";
    if ($funcao != $o58_funcao) {
      if ($flag_nivel == true) {
        $pdf->cell(($col * $mult_nivel), $alt, '', 0, 0, "L", 0, '.');
      }

      $pdf->cell(10, $alt, $descricao . db_formatar($o58_funcao, "funcao") . '  -  ' . $o52_descr, 0, 1, "L", 0);
      $pdf->ln(3);
      $funcao = $o58_funcao;
    } else {
      if ($flag_imp == true) {
        if ($flag_nivel == true) {
          $pdf->cell(($col * $mult_nivel), $alt, '', 0, 0, "L", 0, '.');
        }
        $pdf->cell(10, $alt, $descricao . db_formatar($o58_funcao, "funcao") . '  -  ' . $o52_descr, 0, 1, "L", 0);
        $pdf->ln(3);
      }
    }

    imprime_cabecalho($alt, $pdf);

    $totfuncao_dot_ini                 += $dot_ini;
    $totfuncao_suplementado_acumulado  += $suplementado_acumulado;
    $totfuncao_reduzido_acumulado      += $reduzido_acumulado;
    $totfuncao_atual                   += $atual;
    $totfuncao_empenhado               += $empenhado;
    $totfuncao_anulado                 += $anulado;
    $totfuncao_liquidado               += $liquidado;
    $totfuncao_pago                    += $pago;
    $totfuncao_atual_a_pagar           += $atual_a_pagar;
    $totfuncao_empenhado_acumulado     += $empenhado_acumulado;
    $totfuncao_anulado_acumulado       += $anulado_acumulado;
    $totfuncao_liquidado_acumulado     += $liquidado_acumulado;
    $totfuncao_pago_acumulado          += $pago_acumulado;
    $totfuncao_atual_a_pagar_liquidado += $liquidado_acumulado - $pago_acumulado;

    $flag_nivel = true;
    $mult_nivel++;
  }

  if (trim(@$o58_subfuncao) != "") {
    if ($nivelb == 4) {
      $flag_imp = true;
    }

    if (
      $subfuncao != "" && $subfuncao != $o58_subfuncao &&
      $nivelb    != 4  && $i > 0                       &&
      ($totsubfuncao_dot_ini                != 0 ||
        $totsubfuncao_suplementado_acumulado != 0 ||
        $totsubfuncao_reduzido_acumulado     != 0 ||
        $totsubfuncao_atual                  != 0 ||
        $totsubfuncao_empenhado              != 0 ||
        $totsubfuncao_anulado                != 0 ||
        $totsubfuncao_liquidado              != 0 ||
        $totsubfuncao_pago                   != 0 ||
        $totsubfuncao_empenhado_acumulado    != 0 ||
        $totsubfuncao_anulado_acumulado      != 0 ||
        $totsubfuncao_liquidado_acumulado    != 0 ||
        $totsubfuncao_pago_acumulado         != 0)
    ) {
      // Imprime total da subfuncao
      $pdf->ln(3);

      $pdf->cell(10, $alt, '', 0, 0, "L", 0);
      $pdf->cell(30, $alt, 'TOTAL DA SUBFUNCAO', 0, 0, "L", 0, '.');
      $pdf->cell(30, $alt, db_formatar($totsubfuncao_dot_ini, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totsubfuncao_suplementado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totsubfuncao_reduzido_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar((($totsubfuncao_dot_ini + $totsubfuncao_suplementado_acumulado) - $totsubfuncao_reduzido_acumulado), 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totsubfuncao_atual, 'f'), 0, 1, "R", 0);

      $pdf->cell(40, $alt, "", 0, 0, "L", 0);
      $pdf->cell(30, $alt, db_formatar($totsubfuncao_empenhado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totsubfuncao_anulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totsubfuncao_liquidado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totsubfuncao_pago, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar(($totsubfuncao_empenhado_acumulado - $totsubfuncao_anulado_acumulado) - $totsubfuncao_liquidado_acumulado, 'f'), 0, 1, "R", 0);

      $pdf->cell(40, $alt, "", 0, 0, "L", 0);
      $pdf->cell(30, $alt, db_formatar($totsubfuncao_empenhado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totsubfuncao_anulado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totsubfuncao_liquidado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totsubfuncao_pago_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totsubfuncao_liquidado_acumulado - $totsubfuncao_pago_acumulado, 'f'), 0, 1, "R", 0);

      $pdf->ln(3);

      $totsubfuncao_dot_ini                 = 0;
      $totsubfuncao_suplementado_acumulado  = 0;
      $totsubfuncao_reduzido_acumulado      = 0;
      $totsubfuncao_atual                   = 0;
      $totsubfuncao_empenhado               = 0;
      $totsubfuncao_anulado                 = 0;
      $totsubfuncao_liquidado               = 0;
      $totsubfuncao_pago                    = 0;
      $totsubfuncao_atual_a_pagar           = 0;
      $totsubfuncao_empenhado_acumulado     = 0;
      $totsubfuncao_anulado_acumulado       = 0;
      $totsubfuncao_liquidado_acumulado     = 0;
      $totsubfuncao_pago_acumulado          = 0;
      $totsubfuncao_atual_a_pagar_liquidado = 0;

      imprime_cabecalho($alt, $pdf);
    }

    $descricao = "SUBFUNCAO: ";
    if ($subfuncao != $o58_subfuncao) {
      if ($flag_nivel == true) {
        $pdf->cell(($col * $mult_nivel), $alt, '', 0, 0, "L", 0, '.');
      }
      $pdf->cell(10, $alt, $descricao . db_formatar($o58_subfuncao, "subfuncao") . '  -  ' . $o53_descr, 0, 1, "L", 0);
      $pdf->ln(3);
      $subfuncao = $o58_subfuncao;
    } else {
      if ($flag_imp == true) {
        if ($flag_nivel == true) {
          $pdf->cell(($col * $mult_nivel), $alt, '', 0, 0, "L", 0, '.');
        }
        $pdf->cell(10, $alt, $descricao . db_formatar($o58_subfuncao, "subfuncao") . '  -  ' . $o53_descr, 0, 1, "L", 0);
        $pdf->ln(3);
      }
    }

    $totsubfuncao_dot_ini                 += $dot_ini;
    $totsubfuncao_suplementado_acumulado  += $suplementado_acumulado;
    $totsubfuncao_reduzido_acumulado      += $reduzido_acumulado;
    $totsubfuncao_atual                   += $atual;
    $totsubfuncao_empenhado               += $empenhado;
    $totsubfuncao_anulado                 += $anulado;
    $totsubfuncao_liquidado               += $liquidado;
    $totsubfuncao_pago                    += $pago;
    $totsubfuncao_atual_a_pagar           += $atual_a_pagar;
    $totsubfuncao_empenhado_acumulado     += $empenhado_acumulado;
    $totsubfuncao_anulado_acumulado       += $anulado_acumulado;
    $totsubfuncao_liquidado_acumulado     += $liquidado_acumulado;
    $totsubfuncao_pago_acumulado          += $pago_acumulado;
    $totsubfuncao_atual_a_pagar_liquidado += $liquidado_acumulado - $pago_acumulado;

    $flag_nivel = true;
    $mult_nivel++;
  }

  if (trim(@$o58_programa) != "") {
    if ($nivelb == 5) {
      $flag_imp = true;
    }

    if (
      $programa != "" && $programa != $o58_programa &&
      $nivelb   != 5  && $i > 0                     &&
      ($totprograma_dot_ini                != 0 ||
        $totprograma_suplementado_acumulado != 0 ||
        $totprograma_reduzido_acumulado     != 0 ||
        $totprograma_atual                  != 0 ||
        $totprograma_empenhado              != 0 ||
        $totprograma_anulado                != 0 ||
        $totprograma_liquidado              != 0 ||
        $totprograma_pago                   != 0 ||
        $totprograma_empenhado_acumulado    != 0 ||
        $totprograma_anulado_acumulado      != 0 ||
        $totprograma_liquidado_acumulado    != 0 ||
        $totprograma_pago_acumulado         != 0)
    ) {
      // Imprime total do programa
      $pdf->ln(3);

      $pdf->cell(10, $alt, '', 0, 0, "L", 0);
      $pdf->cell(30, $alt, 'TOTAL DO PROGRAMA', 0, 0, "L", 0, '.');
      $pdf->cell(30, $alt, db_formatar($totprograma_dot_ini, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totprograma_suplementado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totprograma_reduzido_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar((($totprograma_dot_ini + $totprograma_suplementado_acumulado) - $totprograma_reduzido_acumulado), 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totprograma_atual, 'f'), 0, 1, "R", 0);

      $pdf->cell(40, $alt, "", 0, 0, "L", 0);
      $pdf->cell(30, $alt, db_formatar($totprograma_empenhado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totprograma_anulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totprograma_liquidado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totprograma_pago, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar(($totprograma_empenhado_acumulado - $totprograma_anulado_acumulado) - $totprograma_liquidado_acumulado, 'f'), 0, 1, "R", 0);

      $pdf->cell(40, $alt, "", 0, 0, "L", 0);
      $pdf->cell(30, $alt, db_formatar($totprograma_empenhado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totprograma_anulado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totprograma_liquidado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totprograma_pago_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totprograma_liquidado_acumulado - $totprograma_pago_acumulado, 'f'), 0, 1, "R", 0);

      $pdf->ln(3);

      $totprograma_dot_ini                 = 0;
      $totprograma_suplementado_acumulado  = 0;
      $totprograma_reduzido_acumulado      = 0;
      $totprograma_atual                   = 0;
      $totprograma_empenhado               = 0;
      $totprograma_anulado                 = 0;
      $totprograma_liquidado               = 0;
      $totprograma_pago                    = 0;
      $totprograma_atual_a_pagar           = 0;
      $totprograma_empenhado_acumulado     = 0;
      $totprograma_anulado_acumulado       = 0;
      $totprograma_liquidado_acumulado     = 0;
      $totprograma_pago_acumulado          = 0;
      $totprograma_atual_a_pagar_liquidado = 0;

      imprime_cabecalho($alt, $pdf);
    }

    $descricao = "PROGRAMA: ";
    if ($programa != $o58_programa) {
      if ($flag_nivel == true) {
        $pdf->cell(($col * $mult_nivel), $alt, '', 0, 0, "L", 0, '.');
      }
      $pdf->cell(10, $alt, $descricao . db_formatar($o58_programa, "programa") . '  -  ' . $o54_descr, 0, 1, "L", 0);
      $pdf->ln(3);
      $programa = $o58_programa;
    } else {
      if ($flag_imp == true) {
        if ($flag_nivel == true) {
          $pdf->cell(($col * $mult_nivel), $alt, '', 0, 0, "L", 0, '.');
        }
        $pdf->cell(10, $alt, $descricao . db_formatar($o58_programa, "programa") . '  -  ' . $o54_descr, 0, 1, "L", 0);
        $pdf->ln(3);
      }
    }

    $totprograma_dot_ini                 += $dot_ini;
    $totprograma_suplementado_acumulado  += $suplementado_acumulado;
    $totprograma_reduzido_acumulado      += $reduzido_acumulado;
    $totprograma_atual                   += $atual;
    $totprograma_empenhado               += $empenhado;
    $totprograma_anulado                 += $anulado;
    $totprograma_liquidado               += $liquidado;
    $totprograma_pago                    += $pago;
    $totprograma_atual_a_pagar           += $atual_a_pagar;
    $totprograma_empenhado_acumulado     += $empenhado_acumulado;
    $totprograma_anulado_acumulado       += $anulado_acumulado;
    $totprograma_liquidado_acumulado     += $liquidado_acumulado;
    $totprograma_pago_acumulado          += $pago_acumulado;
    $totprograma_atual_a_pagar_liquidado += $liquidado_acumulado - $pago_acumulado;

    $flag_nivel = true;
    $mult_nivel++;
  }

  if (trim(@$o58_projativ) != "") {
    if ($nivelb == 6) {
      $flag_imp = true;
    }

    if (
      $projativ != "" && $projativ != $o58_projativ &&
      $nivelb   != 5  && $i > 0                     &&
      ($totprojativ_dot_ini                != 0 ||
        $totprojativ_suplementado_acumulado != 0 ||
        $totprojativ_reduzido_acumulado     != 0 ||
        $totprojativ_atual                  != 0 ||
        $totprojativ_empenhado              != 0 ||
        $totprojativ_anulado                != 0 ||
        $totprojativ_liquidado              != 0 ||
        $totprojativ_pago                   != 0 ||
        $totprojativ_empenhado_acumulado    != 0 ||
        $totprojativ_anulado_acumulado      != 0 ||
        $totprojativ_liquidado_acumulado    != 0 ||
        $totprojativ_pago_acumulado         != 0)
    ) {
      // Imprime total do projativ
      $pdf->ln(3);

      $pdf->cell(10, $alt, '', 0, 0, "L", 0);
      $pdf->cell(30, $alt, 'TOTAL DO PROJ./ATIV.', 0, 0, "L", 0, '.');
      $pdf->cell(30, $alt, db_formatar($totprojativ_dot_ini, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totprojativ_suplementado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totprojativ_reduzido_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar((($totprojativ_dot_ini + $totprojativ_suplementado_acumulado) - $totprojativ_reduzido_acumulado), 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totprojativ_atual, 'f'), 0, 1, "R", 0);

      $pdf->cell(40, $alt, "", 0, 0, "L", 0);
      $pdf->cell(30, $alt, db_formatar($totprojativ_empenhado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totprojativ_anulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totprojativ_liquidado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totprojativ_pago, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar(($totprojativ_empenhado_acumulado - $totprojativ_anulado_acumulado) - $totprojativ_liquidado_acumulado, 'f'), 0, 1, "R", 0);

      $pdf->cell(40, $alt, "", 0, 0, "L", 0);
      $pdf->cell(30, $alt, db_formatar($totprojativ_empenhado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totprojativ_anulado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totprojativ_liquidado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totprojativ_pago_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totprojativ_liquidado_acumulado - $totprojativ_pago_acumulado, 'f'), 0, 1, "R", 0);

      $pdf->ln(3);

      $totprojativ_dot_ini                 = 0;
      $totprojativ_suplementado_acumulado  = 0;
      $totprojativ_reduzido_acumulado      = 0;
      $totprojativ_atual                   = 0;
      $totprojativ_empenhado               = 0;
      $totprojativ_anulado                 = 0;
      $totprojativ_liquidado               = 0;
      $totprojativ_pago                    = 0;
      $totprojativ_atual_a_pagar           = 0;
      $totprojativ_empenhado_acumulado     = 0;
      $totprojativ_anulado_acumulado       = 0;
      $totprojativ_liquidado_acumulado     = 0;
      $totprojativ_pago_acumulado          = 0;
      $totprojativ_atual_a_pagar_liquidado = 0;

      imprime_cabecalho($alt, $pdf);
    }

    $descricao = "PROJ./ATIV.: ";
    if ($projativ != $o58_projativ) {
      if ($flag_nivel == true) {
        $pdf->cell(($col * $mult_nivel), $alt, '', 0, 0, "L", 0, '.');
      }
      $pdf->cell(10, $alt, $descricao . db_formatar($o58_projativ, "projativ") . '  -  ' . $o55_descr, 0, 1, "L", 0);
      $pdf->ln(3);
      $projativ = $o58_projativ;
    } else {
      if ($flag_imp == true) {
        if ($flag_nivel == true) {
          $pdf->cell(($col * $mult_nivel), $alt, '', 0, 0, "L", 0, '.');
        }
        $pdf->cell(10, $alt, $descricao . db_formatar($o58_projativ, "projativ") . '  -  ' . $o55_descr, 0, 1, "L", 0);
        $pdf->ln(3);
      }
    }

    $totprojativ_dot_ini                 += $dot_ini;
    $totprojativ_suplementado_acumulado  += $suplementado_acumulado;
    $totprojativ_reduzido_acumulado      += $reduzido_acumulado;
    $totprojativ_atual                   += $atual;
    $totprojativ_empenhado               += $empenhado;
    $totprojativ_anulado                 += $anulado;
    $totprojativ_liquidado               += $liquidado;
    $totprojativ_pago                    += $pago;
    $totprojativ_atual_a_pagar           += $atual_a_pagar;
    $totprojativ_empenhado_acumulado     += $empenhado_acumulado;
    $totprojativ_anulado_acumulado       += $anulado_acumulado;
    $totprojativ_liquidado_acumulado     += $liquidado_acumulado;
    $totprojativ_pago_acumulado          += $pago_acumulado;
    $totprojativ_atual_a_pagar_liquidado += $liquidado_acumulado - $pago_acumulado;

    $flag_nivel = true;
    $mult_nivel++;
  }

  // Inicio Alteração da Ocorrência 15679 

  if (trim(@$elemento) != "" && $nivel == 9) {

    if ($nivelb == 9) {
      $flag_imp = true;
    }

    if (
      $cateconomica != "" && $cateconomica != $elemento &&
      $nivelb != 8 && $ultimo > 0  && $i > 0                     &&
      ($totcateconomica_dot_ini                != 0 ||
        $totcateconomica_suplementado_acumulado != 0 ||
        $totcateconomica_reduzido_acumulado     != 0 ||
        $totcateconomica_atual                  != 0 ||
        $totcateconomica_empenhado              != 0 ||
        $totcateconomica_anulado                != 0 ||
        $totcateconomica_liquidado              != 0 ||
        $totcateconomica_pago                   != 0 ||
        $totcateconomica_empenhado_acumulado    != 0 ||
        $totcateconomica_anulado_acumulado      != 0 ||
        $totcateconomica_liquidado_acumulado    != 0 ||
        $totcateconomica_pago_acumulado         != 0)
    ) {
      // Imprime total do cateconomica
      $pdf->ln(3);

      $pdf->cell(10, $alt, '', 0, 0, "L", 0);
      $pdf->cell(30, $alt, 'TOTAL CAT ECONOMICA:', 0, 0, "L", 0, '.');
      $pdf->cell(30, $alt, db_formatar($totcateconomica_dot_ini, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totcateconomica_suplementado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totcateconomica_reduzido_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar((($totcateconomica_dot_ini + $totcateconomica_suplementado_acumulado) - $totcateconomica_reduzido_acumulado), 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totcateconomica_atual, 'f'), 0, 1, "R", 0);

      $pdf->cell(40, $alt, "", 0, 0, "L", 0);
      $pdf->cell(30, $alt, db_formatar($totcateconomica_empenhado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totcateconomica_anulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totcateconomica_liquidado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totcateconomica_pago, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar(($totcateconomica_empenhado_acumulado - $totcateconomica_anulado_acumulado) - $totcateconomica_liquidado_acumulado, 'f'), 0, 1, "R", 0);

      $pdf->cell(40, $alt, "", 0, 0, "L", 0);
      $pdf->cell(30, $alt, db_formatar($totcateconomica_empenhado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totcateconomica_anulado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totcateconomica_liquidado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totcateconomica_pago_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totcateconomica_liquidado_acumulado - $totcateconomica_pago_acumulado, 'f'), 0, 1, "R", 0);

      $pdf->ln(3);

      $totcateconomica_dot_ini                 = 0;
      $totcateconomica_suplementado_acumulado  = 0;
      $totcateconomica_reduzido_acumulado      = 0;
      $totcateconomica_atual                   = 0;
      $totcateconomica_empenhado               = 0;
      $totcateconomica_anulado                 = 0;
      $totcateconomica_liquidado               = 0;
      $totcateconomica_pago                    = 0;
      $totcateconomica_atual_a_pagar           = 0;
      $totcateconomica_empenhado_acumulado     = 0;
      $totcateconomica_anulado_acumulado       = 0;
      $totcateconomica_liquidado_acumulado     = 0;
      $totcateconomica_pago_acumulado          = 0;
      $totcateconomica_atual_a_pagar_liquidado = 0;

      imprime_cabecalho($alt, $pdf);
    }

    if ($elemento == 33)
      $descricao = "DESPESAS CORRENTES: ";
    else if ($elemento == 34)
      $descricao = "DESPESAS CAPITAL: ";
    else if ($elemento == 39)
      $descricao = "RESERVA DE CONTIGÊNCIA: ";

    if ($cateconomica != $elemento) {
      if ($flag_nivel == true) {
        $pdf->cell(($col * $mult_nivel), $alt, '', 0, 0, "L", 0, '.');
      }
      #.db_formatar($o58_projativ,"projativ").'  -  '.$o55_descr,0,1,"L",0);

      $pdf->cell(10, $alt, $descricao, 0, 1, "L", 0);
      $pdf->ln(3);

      $cateconomica = $elemento;
    } else {
      if ($flag_imp == true) {
        if ($flag_nivel == true) {
          $pdf->cell(($col * $mult_nivel), $alt, '', 0, 0, "L", 0, '.');
        }
        $pdf->cell(10, $alt, $descricao, 0, 1, "L", 0);
        $pdf->ln(3);
      }
    }

    $totcateconomica_dot_ini                 += $dot_ini;
    $totcateconomica_suplementado_acumulado  += $suplementado_acumulado;
    $totcateconomica_reduzido_acumulado      += $reduzido_acumulado;
    $totcateconomica_atual                   += $atual;
    $totcateconomica_empenhado               += $empenhado;
    $totcateconomica_anulado                 += $anulado;
    $totcateconomica_liquidado               += $liquidado;
    $totcateconomica_pago                    += $pago;
    $totcateconomica_atual_a_pagar           += $atual_a_pagar;
    $totcateconomica_empenhado_acumulado     += $empenhado_acumulado;
    $totcateconomica_anulado_acumulado       += $anulado_acumulado;
    $totcateconomica_liquidado_acumulado     += $liquidado_acumulado;
    $totcateconomica_pago_acumulado          += $pago_acumulado;
    $totcateconomica_atual_a_pagar_liquidado += $liquidado_acumulado - $pago_acumulado;

    $flag_nivel = true;
    $mult_nivel++;
  }

  // Fim Alteração da Ocorrência 15679 

  if (trim(@$o58_elemento) != "" && ($nivelb != 10 && $nivelb != 11)) {
    if ($nivelb == 7 && $nivela == 0) {
      $flag_imp = true;
    }

    if (
      $elemento != "" && $elemento != $o58_elemento &&  $nivelb != 7  && $nivela  == 0  && $i > 0 &&
      ($totelemento_dot_ini                != 0 ||
        $totelemento_suplementado_acumulado != 0 ||
        $totelemento_reduzido_acumulado     != 0 ||
        $totelemento_atual                  != 0 ||
        $totelemento_empenhado              != 0 ||
        $totelemento_anulado                != 0 ||
        $totelemento_liquidado              != 0 ||
        $totelemento_pago                   != 0 ||
        $totelemento_empenhado_acumulado    != 0 ||
        $totelemento_anulado_acumulado      != 0 ||
        $totelemento_liquidado_acumulado    != 0 ||
        $totelemento_pago_acumulado         != 0)
    ) {
      // Imprime total do elemento
      $pdf->ln(3);

      $pdf->cell(10, $alt, '', 0, 0, "L", 0);

      $pdf->cell(30, $alt, 'TOTAL DO ELEMENTO', 0, 0, "L", 0, '.');

      $pdf->cell(30, $alt, db_formatar($totelemento_dot_ini, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totelemento_suplementado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totelemento_reduzido_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar((($totelemento_dot_ini + $totelemento_suplementado_acumulado) - $totelemento_reduzido_acumulado), 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totelemento_atual, 'f'), 0, 1, "R", 0);

      $pdf->cell(40, $alt, "", 0, 0, "L", 0);
      $pdf->cell(30, $alt, db_formatar($totelemento_empenhado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totelemento_anulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totelemento_liquidado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totelemento_pago, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar(($totelemento_empenhado_acumulado - $totelemento_anulado_acumulado) - $totelemento_liquidado_acumulado, 'f'), 0, 1, "R", 0);

      $pdf->cell(40, $alt, "", 0, 0, "L", 0);
      $pdf->cell(30, $alt, db_formatar($totelemento_empenhado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totelemento_anulado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totelemento_liquidado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totelemento_pago_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totelemento_liquidado_acumulado - $totelemento_pago_acumulado, 'f'), 0, 1, "R", 0);

      $pdf->ln(3);

      $totelemento_dot_ini                 = 0;
      $totelemento_suplementado_acumulado  = 0;
      $totelemento_reduzido_acumulado      = 0;
      $totelemento_atual                   = 0;
      $totelemento_empenhado               = 0;
      $totelemento_anulado                 = 0;
      $totelemento_liquidado               = 0;
      $totelemento_pago                    = 0;
      $totelemento_atual_a_pagar           = 0;
      $totelemento_empenhado_acumulado     = 0;
      $totelemento_anulado_acumulado       = 0;
      $totelemento_liquidado_acumulado     = 0;
      $totelemento_pago_acumulado          = 0;
      $totelemento_atual_a_pagar_liquidado = 0;

      imprime_cabecalho($alt, $pdf);
    }

    $descricao = "ELEMENTO: ";
    if ($elemento != $o58_elemento) {
      if ($flag_nivel == true) {
        $pdf->cell(($col * $mult_nivel), $alt, '', 0, 0, "L", 0, '.');
      }

      $pdf->cell(10, $alt, $descricao . db_formatar($o58_elemento, "elemento") . '  -  ' . $o56_descr, 0, 1, "L", 0);
      $pdf->ln(3);

      $elemento = $o58_elemento;
    } else {
      if ($flag_imp == true) {
        if ($flag_nivel == true) {
          $pdf->cell(($col * $mult_nivel), $alt, '', 0, 0, "L", 0, '.');
        }

        $pdf->cell(10, $alt, $descricao . db_formatar($o58_elemento, "elemento") . '  -  ' . $o56_descr, 0, 1, "L", 0);
        $pdf->ln(3);
      }
    }

    $totelemento_dot_ini                 += $dot_ini;
    $totelemento_suplementado_acumulado  += $suplementado_acumulado;
    $totelemento_reduzido_acumulado      += $reduzido_acumulado;
    $totelemento_atual                   += $atual;
    $totelemento_empenhado               += $empenhado;
    $totelemento_anulado                 += $anulado;
    $totelemento_liquidado               += $liquidado;
    $totelemento_pago                    += $pago;
    $totelemento_atual_a_pagar           += $atual_a_pagar;
    $totelemento_empenhado_acumulado     += $empenhado_acumulado;
    $totelemento_anulado_acumulado       += $anulado_acumulado;
    $totelemento_liquidado_acumulado     += $liquidado_acumulado;
    $totelemento_pago_acumulado          += $pago_acumulado;
    $totelemento_atual_a_pagar_liquidado += $liquidado_acumulado - $pago_acumulado;

    $flag_nivel = true;
    $mult_nivel++;
  }

  if (trim(@$o58_elemento) != "" && ($nivelb == 10 || $nivelb == 11)) {

    if (($nivelb == 10 || $nivelb == 11) && $nivela == 0) {
      $flag_imp = true;
    }

    if ($elemento != "" && $elemento != $o58_elemento &&  $nivelb != 7  && $nivela  == 0  && $i > 0) {
      imprime_cabecalho($alt, $pdf);
    }

    if (!array_key_exists($o56_descr, $aGroupElements)) {
      $aGroupElements[$o56_descr]['dot_ini']                = $dot_ini;
      $aGroupElements[$o56_descr]['suplementado_acumulado'] = $suplementado_acumulado;
      $aGroupElements[$o56_descr]['reduzido_acumulado']     = $reduzido_acumulado;
      $aGroupElements[$o56_descr]['atual']                  = $atual;
      $aGroupElements[$o56_descr]['empenhado']              = $empenhado;
      $aGroupElements[$o56_descr]['anulado']                = $anulado;
      $aGroupElements[$o56_descr]['liquidado']              = $liquidado;
      $aGroupElements[$o56_descr]['pago']                   = $pago;
      $aGroupElements[$o56_descr]['atual_a_pagar']          = $atual_a_pagar;
      $aGroupElements[$o56_descr]['empenhado_acumulado']    = $empenhado_acumulado;
      $aGroupElements[$o56_descr]['anulado_acumulado']      = $anulado_acumulado;
      $aGroupElements[$o56_descr]['liquidado_acumulado']    = $liquidado_acumulado;
      $aGroupElements[$o56_descr]['pago_acumulado']         = $pago_acumulado;
    } else {
      $aGroupElements[$o56_descr]['dot_ini']                += $dot_ini;
      $aGroupElements[$o56_descr]['suplementado_acumulado'] += $suplementado_acumulado;
      $aGroupElements[$o56_descr]['reduzido_acumulado']     += $reduzido_acumulado;
      $aGroupElements[$o56_descr]['atual']                  += $atual;
      $aGroupElements[$o56_descr]['empenhado']              += $empenhado;
      $aGroupElements[$o56_descr]['anulado']                += $anulado;
      $aGroupElements[$o56_descr]['liquidado']              += $liquidado;
      $aGroupElements[$o56_descr]['pago']                   += $pago;
      $aGroupElements[$o56_descr]['atual_a_pagar']          += $atual_a_pagar;
      $aGroupElements[$o56_descr]['empenhado_acumulado']    += $empenhado_acumulado;
      $aGroupElements[$o56_descr]['anulado_acumulado']      += $anulado_acumulado;
      $aGroupElements[$o56_descr]['liquidado_acumulado']    += $liquidado_acumulado;
      $aGroupElements[$o56_descr]['pago_acumulado']         += $pago_acumulado;
    }

    if ($sIsLast == true) {
      $pdf->MultiCell(0, $alt, mb_strtoupper($o56_descr, 'ISO-8859-1'), 0, "L", 0);
      $pdf->ln(1);
    }

    $flag_nivel = true;
    $mult_nivel++;
  }

  if (trim(@$o58_codigo) != "") {

    if ($nivelb == 8) {
      $flag_imp = true;
    }

    if (
      $codigo != "" && $codigo != $o58_codigo && $nivelb != 8  && $nivela   == 0  && $i > 0  &&
      ($totrecurso_dot_ini                != 0 ||
        $totrecurso_suplementado_acumulado != 0 ||
        $totrecurso_reduzido_acumulado     != 0 ||
        $totrecurso_atual                  != 0 ||
        $totrecurso_empenhado              != 0 ||
        $totrecurso_anulado                != 0 ||
        $totrecurso_liquidado              != 0 ||
        $totrecurso_pago                   != 0 ||
        $totrecurso_empenhado_acumulado    != 0 ||
        $totrecurso_anulado_acumulado      != 0 ||
        $totrecurso_liquidado_acumulado    != 0 ||
        $totrecurso_pago_acumulado         != 0)
    ) {
      // Imprime total do recurso

      $pdf->ln(3);

      $pdf->cell(10, $alt, '', 0, 0, "L", 0);
      $pdf->cell(30, $alt, 'TOTAL DO RECURSO', 0, 0, "L", 0, '.');
      $pdf->cell(30, $alt, db_formatar($totrecurso_dot_ini, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totrecurso_suplementado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totrecurso_reduzido_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar((($totrecurso_dot_ini + $totrecurso_suplementado_acumulado) - $totrecurso_reduzido_acumulado), 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totrecurso_atual, 'f'), 0, 1, "R", 0);

      $pdf->cell(40, $alt, "", 0, 0, "L", 0);
      $pdf->cell(30, $alt, db_formatar($totrecurso_empenhado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totrecurso_anulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totrecurso_liquidado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totrecurso_pago, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar(($totrecurso_empenhado_acumulado - $totrecurso_anulado_acumulado) - $totrecurso_liquidado_acumulado, 'f'), 0, 1, "R", 0);

      $pdf->cell(40, $alt, "", 0, 0, "L", 0);
      $pdf->cell(30, $alt, db_formatar($totrecurso_empenhado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totrecurso_anulado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totrecurso_liquidado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totrecurso_pago_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totrecurso_liquidado_acumulado - $totrecurso_pago_acumulado, 'f'), 0, 1, "R", 0);

      $pdf->ln(3);

      $totrecurso_dot_ini                 = 0;
      $totrecurso_suplementado_acumulado  = 0;
      $totrecurso_reduzido_acumulado      = 0;
      $totrecurso_atual                   = 0;
      $totrecurso_empenhado               = 0;
      $totrecurso_anulado                 = 0;
      $totrecurso_liquidado               = 0;
      $totrecurso_pago                    = 0;
      $totrecurso_atual_a_pagar           = 0;
      $totrecurso_empenhado_acumulado     = 0;
      $totrecurso_anulado_acumulado       = 0;
      $totrecurso_liquidado_acumulado     = 0;
      $totrecurso_pago_acumulado          = 0;
      $totrecurso_atual_a_pagar_liquidado = 0;

      imprime_cabecalho($alt, $pdf);
    }

    $descricao = "RECURSO: ";
    if ($codigo != $o58_codigo) {
      if ($flag_nivel == true) {
        $pdf->cell(($col * $mult_nivel), $alt, '', 0, 0, "L", 0, '.');
      }
      $pdf->cell(10, $alt, $descricao . db_formatar($o58_codigo, "recurso") . '  --  ' . $o15_descr, 0, 1, "L", 0);
      $pdf->ln(3);

      $codigo = $o58_codigo;
    } else {
      if ($flag_imp == true) {
        if ($flag_nivel == true) {
          $pdf->cell(($col * $mult_nivel), $alt, '', 0, 0, "L", 0, '.');
        }
        $pdf->cell(10, $alt, $descricao . db_formatar($o58_codigo, "recurso") . '  -  ' . $o15_descr, 0, 1, "L", 0);
        $pdf->ln(3);
      }
    }

    $totrecurso_dot_ini                 += $dot_ini;
    $totrecurso_suplementado_acumulado  += $suplementado_acumulado;
    $totrecurso_reduzido_acumulado      += $reduzido_acumulado;
    $totrecurso_atual                   += $atual;
    $totrecurso_empenhado               += $empenhado;
    $totrecurso_anulado                 += $anulado;
    $totrecurso_liquidado               += $liquidado;
    $totrecurso_pago                    += $pago;
    $totrecurso_atual_a_pagar           += $atual_a_pagar;
    $totrecurso_empenhado_acumulado     += $empenhado_acumulado;
    $totrecurso_anulado_acumulado       += $anulado_acumulado;
    $totrecurso_liquidado_acumulado     += $liquidado_acumulado;
    $totrecurso_pago_acumulado          += $pago_acumulado;
    $totrecurso_atual_a_pagar_liquidado += $liquidado_acumulado - $pago_acumulado;

    $flag_nivel = true;
    $mult_nivel++;
  }

  if ($flag_imp == true) {

    $pdf->setfont('arial', '', 7);

    if (($nivelb == 10 || $nivelb == 11)) {

      if ($sIsLast == true) {

        $xdot_ini                = $aGroupElements[$o56_descr]['dot_ini'];
        $xsuplementado_acumulado = $aGroupElements[$o56_descr]['suplementado_acumulado'];
        $xreduzido_acumulado     = $aGroupElements[$o56_descr]['reduzido_acumulado'];
        $xatual                  = $aGroupElements[$o56_descr]['atual'];

        $xempenhado              = $aGroupElements[$o56_descr]['empenhado'];
        $xanulado                = $aGroupElements[$o56_descr]['anulado'];
        $xliquidado              = $aGroupElements[$o56_descr]['liquidado'];
        $xpago                   = $aGroupElements[$o56_descr]['pago'];

        $xempenhado_acumulado    = $aGroupElements[$o56_descr]['empenhado_acumulado'];
        $xanulado_acumulado      = $aGroupElements[$o56_descr]['anulado_acumulado'];
        $xliquidado_acumulado    = $aGroupElements[$o56_descr]['liquidado_acumulado'];
        $xpago_acumulado         = $aGroupElements[$o56_descr]['pago_acumulado'];

        $pdf->cell(40, $alt, '', 0, 0, "L", 0, 0);

        $pdf->cell(30, $alt, db_formatar($xdot_ini, 'f'), 0, 0, "R", 0);
        $pdf->cell(30, $alt, db_formatar($xsuplementado_acumulado, 'f'), 0, 0, "R", 0);
        $pdf->cell(30, $alt, db_formatar($xreduzido_acumulado, 'f'), 0, 0, "R", 0);
        $pdf->cell(30, $alt, db_formatar((($xdot_ini + $xsuplementado_acumulado) - $xreduzido_acumulado), 'f'), 0, 0, "R", 0);
        $pdf->cell(30, $alt, db_formatar($xatual, 'f'), 0, 1, "R", 0);

        $pdf->cell(40, $alt, "", 0, 0, "L", 0);
        $pdf->cell(30, $alt, db_formatar($xempenhado, 'f'), 0, 0, "R", 0);
        $pdf->cell(30, $alt, db_formatar($xanulado, 'f'), 0, 0, "R", 0);
        $pdf->cell(30, $alt, db_formatar($xliquidado, 'f'), 0, 0, "R", 0);
        $pdf->cell(30, $alt, db_formatar($xpago, 'f'), 0, 0, "R", 0);
        $pdf->cell(30, $alt, db_formatar(($xempenhado_acumulado - $xanulado_acumulado) - $xliquidado_acumulado, 'f'), 0, 1, "R", 0);

        $pdf->cell(40, $alt, "", 0, 0, "L", 0);
        $pdf->cell(30, $alt, db_formatar($xempenhado_acumulado, 'f'), 0, 0, "R", 0);
        $pdf->cell(30, $alt, db_formatar($xanulado_acumulado, 'f'), 0, 0, "R", 0);
        $pdf->cell(30, $alt, db_formatar($xliquidado_acumulado, 'f'), 0, 0, "R", 0);
        $pdf->cell(30, $alt, db_formatar($xpago_acumulado, 'f'), 0, 0, "R", 0);
        $pdf->cell(30, $alt, db_formatar($xliquidado_acumulado - $xpago_acumulado, 'f'), 0, 1, "R", 0);
        $pdf->ln(3);
      }
    } else {

      $pdf->cell(40, $alt, '', 0, 0, "L", 0, 0);
      $pdf->cell(30, $alt, db_formatar($dot_ini, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($suplementado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($reduzido_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar((($dot_ini + $suplementado_acumulado) - $reduzido_acumulado), 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($atual, 'f'), 0, 1, "R", 0);

      $pdf->cell(40, $alt, "", 0, 0, "L", 0);
      $pdf->cell(30, $alt, db_formatar($empenhado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($anulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($liquidado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($pago, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar(($empenhado_acumulado - $anulado_acumulado) - $liquidado_acumulado, 'f'), 0, 1, "R", 0);

      $pdf->cell(40, $alt, "", 0, 0, "L", 0);
      $pdf->cell(30, $alt, db_formatar($empenhado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($anulado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($liquidado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($pago_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($liquidado_acumulado - $pago_acumulado, 'f'), 0, 1, "R", 0);
      $pdf->ln(3);
    }
  }

  // TOTAIS FINAIS
  $totgeraldot_ini                 += $dot_ini;
  $totgeralsuplementado_acumulado  += $suplementado_acumulado;
  $totgeralreduzido_acumulado      += $reduzido_acumulado;
  $totgeralatual                   += $atual;
  $totgeralempenhado               += $empenhado;
  $totgeralanulado                 += $anulado;
  $totgeralliquidado               += $liquidado;
  $totgeralpago                    += $pago;
  $totgeralatual_a_pagar           += $atual_a_pagar;
  $totgeralempenhado_acumulado     += $empenhado_acumulado;
  $totgeralanulado_acumulado       += $anulado_acumulado;
  $totgeralliquidado_acumulado     += $liquidado_acumulado;
  $totgeralpago_acumulado          += $pago_acumulado;
  $totgeralatual_a_pagar_liquidado += $liquidado_acumulado - $pago_acumulado;
}

if ($subfuncao != "" && $nivelb != 4) {
  $pdf->ln(3);
  $pdf->setfont('arial', 'B', 8);

  $pdf->cell(10, $alt, '', 0, 0, "L", 0);
  $pdf->cell(30, $alt, 'TOTAL DA SUBFUNCAO', 0, 0, "L", 0, '.');
  $pdf->cell(30, $alt, db_formatar($totsubfuncao_dot_ini, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totsubfuncao_suplementado_acumulado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totsubfuncao_reduzido_acumulado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar((($totsubfuncao_dot_ini + $totsubfuncao_suplementado_acumulado) - $totsubfuncao_reduzido_acumulado), 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totsubfuncao_atual, 'f'), 0, 1, "R", 0);

  $pdf->cell(40, $alt, "", 0, 0, "L", 0);
  $pdf->cell(30, $alt, db_formatar($totsubfuncao_empenhado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totsubfuncao_anulado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totsubfuncao_liquidado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totsubfuncao_pago, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar(($totsubfuncao_empenhado_acumulado - $totsubfuncao_anulado_acumulado) - $totsubfuncao_liquidado_acumulado, 'f'), 0, 1, "R", 0);

  $pdf->cell(40, $alt, "", 0, 0, "L", 0);
  $pdf->cell(30, $alt, db_formatar($totsubfuncao_empenhado_acumulado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totsubfuncao_anulado_acumulado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totsubfuncao_liquidado_acumulado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totsubfuncao_pago_acumulado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totsubfuncao_liquidado_acumulado - $totsubfuncao_pago_acumulado, 'f'), 0, 1, "R", 0);

  $pdf->ln(3);
}

if ($funcao != "" && $nivelb != 3) {
  $pdf->ln(3);
  $pdf->setfont('arial', 'B', 8);

  $pdf->cell(10, $alt, '', 0, 0, "L", 0);
  $pdf->cell(30, $alt, 'TOTAL DA FUNCAO ', 0, 0, "L", 0, '.');
  $pdf->cell(30, $alt, db_formatar($totfuncao_dot_ini, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totfuncao_suplementado_acumulado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totfuncao_reduzido_acumulado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar((($totfuncao_dot_ini + $totfuncao_suplementado_acumulado) - $totfuncao_reduzido_acumulado), 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totfuncao_atual, 'f'), 0, 1, "R", 0);

  $pdf->cell(40, $alt, "", 0, 0, "L", 0);
  $pdf->cell(30, $alt, db_formatar($totfuncao_empenhado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totfuncao_anulado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totfuncao_liquidado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totfuncao_pago, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar(($totfuncao_empenhado_acumulado - $totfuncao_anulado_acumulado) - $totfuncao_liquidado_acumulado, 'f'), 0, 1, "R", 0);

  $pdf->cell(40, $alt, "", 0, 0, "L", 0);
  $pdf->cell(30, $alt, db_formatar($totfuncao_empenhado_acumulado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totfuncao_anulado_acumulado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totfuncao_liquidado_acumulado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totfuncao_pago_acumulado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totfuncao_liquidado_acumulado - $totfuncao_pago_acumulado, 'f'), 0, 1, "R", 0);

  $pdf->ln(3);
}

if ($unidade != "" && $nivelb != 2) {
  $pdf->ln(3);
  $pdf->setfont('arial', 'B', 8);

  $pdf->cell(10, $alt, '', 0, 0, "L", 0);
  $pdf->cell(30, $alt, 'TOTAL DA UNIDADE', 0, 0, "L", 0, '.');
  $pdf->cell(30, $alt, db_formatar($totunidade_dot_ini, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totunidade_suplementado_acumulado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totunidade_reduzido_acumulado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar((($totunidade_dot_ini + $totunidade_suplementado_acumulado) - $totunidade_reduzido_acumulado), 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totunidade_atual, 'f'), 0, 1, "R", 0);

  $pdf->cell(40, $alt, "", 0, 0, "L", 0);
  $pdf->cell(30, $alt, db_formatar($totunidade_empenhado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totunidade_anulado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totunidade_liquidado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totunidade_pago, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar(($totunidade_empenhado_acumulado - $totunidade_anulado_acumulado) - $totunidade_liquidado_acumulado, 'f'), 0, 1, "R", 0);

  $pdf->cell(40, $alt, "", 0, 0, "L", 0);
  $pdf->cell(30, $alt, db_formatar($totunidade_empenhado_acumulado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totunidade_anulado_acumulado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totunidade_liquidado_acumulado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totunidade_pago_acumulado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totunidade_liquidado_acumulado - $totunidade_pago_acumulado, 'f'), 0, 1, "R", 0);

  $pdf->ln(3);
}

if ($orgao != "" && $nivelb != 1) {
  $pdf->ln(3);
  $pdf->setfont('arial', 'B', 8);

  $pdf->cell(10, $alt, '', 0, 0, "L", 0);
  $pdf->cell(30, $alt, 'TOTAL DO ORGAO', 0, 0, "L", 0, '.');
  $pdf->cell(30, $alt, db_formatar($totorgao_dot_ini, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totorgao_suplementado_acumulado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totorgao_reduzido_acumulado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar((($totorgao_dot_ini + $totorgao_suplementado_acumulado) - $totorgao_reduzido_acumulado), 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totorgao_atual, 'f'), 0, 1, "R", 0);

  $pdf->cell(40, $alt, "", 0, 0, "L", 0);
  $pdf->cell(30, $alt, db_formatar($totorgao_empenhado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totorgao_anulado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totorgao_liquidado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totorgao_pago, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar(($totorgao_empenhado_acumulado - $totorgao_anulado_acumulado) - $totorgao_liquidado_acumulado, 'f'), 0, 1, "R", 0);

  $pdf->cell(40, $alt, "", 0, 0, "L", 0);
  $pdf->cell(30, $alt, db_formatar($totorgao_empenhado_acumulado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totorgao_anulado_acumulado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totorgao_liquidado_acumulado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totorgao_pago_acumulado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totorgao_liquidado_acumulado - $totorgao_pago_acumulado, 'f'), 0, 1, "R", 0);

  $pdf->ln(3);
}

// Inicio Alteração Ocorrência 15679 

if ($cateconomica != "" && $nivelb != 9) {

  $pdf->ln(3);
  $pdf->setfont('arial', 'B', 8);

  $pdf->cell(10, $alt, '', 0, 0, "L", 0);
  $pdf->cell(30, $alt, 'TOTAL DA CATEGORIA', 0, 0, "L", 0, '.');
  $pdf->cell(30, $alt, db_formatar($totcateconomica_dot_ini, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totcateconomica_suplementado_acumulado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totcateconomica_reduzido_acumulado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar((($totcateconomica_dot_ini + $totcateconomica_suplementado_acumulado) - $totcateconomica_reduzido_acumulado), 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totcateconomica_atual, 'f'), 0, 1, "R", 0);

  $pdf->cell(40, $alt, "", 0, 0, "L", 0);
  $pdf->cell(30, $alt, db_formatar($totcateconomica_empenhado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totcateconomica_anulado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totcateconomica_liquidado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totcateconomica_pago, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar(($totcateconomica_empenhado_acumulado - $totcateconomica_anulado_acumulado) - $totcateconomica_liquidado_acumulado, 'f'), 0, 1, "R", 0);

  $pdf->cell(40, $alt, "", 0, 0, "L", 0);
  $pdf->cell(30, $alt, db_formatar($totcateconomica_empenhado_acumulado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totcateconomica_anulado_acumulado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totcateconomica_liquidado_acumulado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totcateconomica_pago_acumulado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totcateconomica_liquidado_acumulado - $totcateconomica_pago_acumulado, 'f'), 0, 1, "R", 0);

  $pdf->ln(3);
}

// Fim Alteração Ocorrência 15679 

$pdf->setfont('arial', 'b', 7);

$pdf->Ln(3);
$pdf->cell(10, $alt, "", 0, 0, "L", 0);
$pdf->cell(30, $alt, 'TOTAL GERAL ', 0, 0, "L", 0, '.');
$pdf->cell(30, $alt, db_formatar($totgeraldot_ini, 'f'), 0, 0, "R", 0);
$pdf->cell(30, $alt, db_formatar($totgeralsuplementado_acumulado, 'f'), 0, 0, "R", 0);
$pdf->cell(30, $alt, db_formatar($totgeralreduzido_acumulado, 'f'), 0, 0, "R", 0);
$pdf->cell(30, $alt, db_formatar($totgeraldot_ini + $totgeralsuplementado_acumulado - $totgeralreduzido_acumulado, 'f'), 0, 0, "R", 0);
$pdf->cell(30, $alt, db_formatar($totgeralatual, 'f'), 0, 1, "R", 0);

$pdf->cell(40, $alt, "", 0, 0, "L", 0);
$pdf->cell(30, $alt, db_formatar($totgeralempenhado, 'f'), 0, 0, "R", 0);
$pdf->cell(30, $alt, db_formatar($totgeralanulado, 'f'), 0, 0, "R", 0);
$pdf->cell(30, $alt, db_formatar($totgeralliquidado, 'f'), 0, 0, "R", 0);
$pdf->cell(30, $alt, db_formatar($totgeralpago, 'f'), 0, 0, "R", 0);
$pdf->cell(30, $alt, db_formatar($totgeralempenhado_acumulado - $totgeralanulado_acumulado - $totgeralliquidado_acumulado, 'f'), 0, 1, "R", 0);

$pdf->cell(40, $alt, "", 0, 0, "L", 0);
$pdf->cell(30, $alt, db_formatar($totgeralempenhado_acumulado, 'f'), 0, 0, "R", 0);
$pdf->cell(30, $alt, db_formatar($totgeralanulado_acumulado, 'f'), 0, 0, "R", 0);
$pdf->cell(30, $alt, db_formatar($totgeralliquidado_acumulado, 'f'), 0, 0, "R", 0);
$pdf->cell(30, $alt, db_formatar($totgeralpago_acumulado, 'f'), 0, 0, "R", 0);
$pdf->cell(30, $alt, db_formatar($totgeralatual_a_pagar_liquidado, 'f'), 0, 1, "R", 0);
$pdf->setfont('arial', '', 7);


if ($nivela > 0 && $nivel != 9) {
  $sql_dotacao = db_dotacaosaldo(7, 2, 2, true, $sele_work, $anousu, $dataini, $datafin, null, null, true);

  $sql = "select o58_elemento,
  sum(dot_ini)        as dot_ini,
  sum(saldo_anterior) as saldo_anterior,
  sum(empenhado)      as empenhado,
  sum(anulado)        as anulado,
  sum(liquidado)      as liquidado,
  sum(pago)           as pago,
  sum(suplementado)   as suplementado,
  sum(reduzido)       as reduzido,
  sum(atual)          as atual,
  sum(reservado)      as reservado,
  sum(atual_menos_reservado)   as atual_menos_reservado,
  sum(atual_a_pagar)           as atual_a_pagar,
  sum(atual_a_pagar_liquidado) as atual_a_pagar_liquidado,
  sum(empenhado_acumulado)     as empenhado_acumulado,
  sum(anulado_acumulado)       as anulado_acumulado,
  sum(liquidado_acumulado)     as liquidado_acumulado,
  sum(pago_acumulado)          as pago_acumulado,
  sum(suplementado_acumulado)  as suplementado_acumulado,
  sum(reduzido_acumulado)      as reduzido_acumulado
  from($sql_dotacao) as xx
      inner join orcelemento on orcelemento.o56_anousu = " . db_getsession("DB_anousu") . "
  where substr(orcelemento.o56_elemento,4,10) = '0000000000' and
        substr(orcelemento.o56_elemento,2,1) != '' and
        substr(orcelemento.o56_elemento,3,1) != '0' 
  group by o58_elemento
  order by o58_elemento";

  //  echo $sql;  exit;
  $result = pg_exec($sql);
  // db_criatabela($result);  exit;

  // TOTAIS GERAIS
  $totgeraldot_ini                   = 0;
  $totgeralsuplementado_acumulado    = 0;
  $totgeralreduzido_acumulado        = 0;
  $totgeralatual                     = 0;
  $totgeralempenhado                 = 0;
  $totgeralanulado                   = 0;
  $totgeralliquidado                 = 0;
  $totgeralpago                      = 0;
  $totgeralatual_a_pagar             = 0;
  $totgeralempenhado_acumulado       = 0;
  $totgeralanulado_acumulado         = 0;
  $totgeralliquidado_acumulado       = 0;
  $totgeralpago_acumulado            = 0;
  $totgeralatual_a_pagar_liquidado   = 0;

  // TOTAIS
  $totaldot_ini                      = 0;
  $totalsuplementado_acumulado       = 0;
  $totalreduzido_acumulado           = 0;
  $totalatual                        = 0;
  $totalempenhado                    = 0;
  $totalanulado                      = 0;
  $totalliquidado                    = 0;
  $totalpago                         = 0;
  $totalatual_a_pagar                = 0;
  $totalempenhado_acumulado          = 0;
  $totalanulado_acumulado            = 0;
  $totalliquidado_acumulado          = 0;
  $totalpago_acumulado               = 0;
  $totalatual_a_pagar_liquidado      = 0;

  if (pg_numrows($result) != 0) {
    db_fieldsmemory($result, 0);
    $pdf->ln(3);
  }

  $retorno = $o58_elemento;
  for ($i = 0; $i < pg_numrows($result); $i++) {
    db_fieldsmemory($result, $i);

    if ($pdf->gety() > $pdf->h - 40 || $pagina == 1) {
      $pagina = 0;

      $pdf->addpage();
      $pdf->setfont('arial', 'b', 7);

      $pdf->ln(2);
      $pdf->cell(40, $alt, "", 0, 0, "C", 0);
      $pdf->cell(30, $alt, "SALDO INICIAL", 0, 0, "R", 0);
      $pdf->cell(30, $alt, "SUPLEMENTAÇÕES", 0, 0, "R", 0);
      $pdf->cell(30, $alt, "REDUÇÕES", 0, 0, "R", 0);
      $pdf->cell(30, $alt, "TOTAL CRÉDITOS", 0, 0, "R", 0);
      $pdf->cell(30, $alt, "SALDO DISPONÍVEL", 0, 1, "R", 0);

      $pdf->cell(40, $alt, "DOTAÇÃO", 0, 0, "L", 0);
      $pdf->cell(30, $alt, "EMPENHADO NO MÊS", 0, 0, "R", 0);
      $pdf->cell(30, $alt, "ANULADO NO MÊS", 0, 0, "R", 0);
      $pdf->cell(30, $alt, "LIQUIDADO NO MÊS", 0, 0, "R", 0);
      $pdf->cell(30, $alt, "PAGO NO MÊS", 0, 0, "R", 0);
      $pdf->cell(30, $alt, "A LIQUIDAR", 0, 1, "R", 0);

      $pdf->cell(40, $alt, "", 0, 0, "L", 0);
      $pdf->cell(30, $alt, "EMPENHADO NO ANO", 0, 0, "R", 0);
      $pdf->cell(30, $alt, "ANULADO NO ANO", 0, 0, "R", 0);
      $pdf->cell(30, $alt, "LIQUIDADO NO ANO", 0, 0, "R", 0);
      $pdf->cell(30, $alt, "PAGO NO ANO", 0, 0, "R", 0);
      $pdf->cell(30, $alt, "A PAGAR LIQUIDADO", 0, 1, "R", 0);
      $pdf->cell(0, $alt, '', "T", 1, "C", 0);
    }

    $pdf->setfont('arial', 'B', 8);

    $totaldot_ini                 += $dot_ini;
    $totalsuplementado_acumulado  += $suplementado_acumulado;
    $totalreduzido_acumulado      += $reduzido_acumulado;
    $totalatual                   += $atual;
    $totalempenhado               += $empenhado;
    $totalanulado                 += $anulado;
    $totalliquidado               += $liquidado;
    $totalpago                    += $pago;
    $totalatual_a_pagar           += $atual_a_pagar;
    $totalempenhado_acumulado     += $empenhado_acumulado;
    $totalanulado_acumulado       += $anulado_acumulado;
    $totalliquidado_acumulado     += $liquidado_acumulado;
    $totalpago_acumulado          += $pago_acumulado;
    $totalatual_a_pagar_liquidado += $liquidado_acumulado - $pago_acumulado;

    if (substr($retorno, 0, 3) != substr($o58_elemento, 0, 3)) {
      $res_elemento = $clorcelemento->sql_record($clorcelemento->sql_query_file(null, null, "o56_elemento,o56_descr", null, "o56_anousu = " . db_getsession("DB_anousu") . " and o56_elemento = '" . substr($retorno, 0, 3) . "0000000000' limit 1"));
      // if ($clorcelemento->numrows > 0){
      db_fieldsmemory($res_elemento, 0);

      $pdf->cell(40, $alt, db_formatar($o56_elemento, "elemento") . '  -  ' . $o56_descr, 0, 1, "L", 0);
      $pdf->ln(3);

      $pdf->cell(40, $alt, '', 0, 0, "L", 0, 0);
      $pdf->cell(30, $alt, db_formatar($totaldot_ini, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totalsuplementado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totalreduzido_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar((($totaldot_ini + $totalsuplementado_acumulado) - $totalreduzido_acumulado), 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totalatual, 'f'), 0, 1, "R", 0);

      $pdf->cell(40, $alt, "", 0, 0, "L", 0);
      $pdf->cell(30, $alt, db_formatar($totalempenhado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totalanulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totalliquidado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totalpago, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar(($totalempenhado_acumulado - $totalanulado_acumulado) - $totalliquidado_acumulado, 'f'), 0, 1, "R", 0);

      $pdf->cell(40, $alt, "", 0, 0, "L", 0);
      $pdf->cell(30, $alt, db_formatar($totalempenhado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totalanulado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totalliquidado_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totalpago_acumulado, 'f'), 0, 0, "R", 0);
      $pdf->cell(30, $alt, db_formatar($totalatual_a_pagar_liquidado, 'f'), 0, 1, "R", 0);
      $pdf->ln(3);

      $totaldot_ini                 = 0;
      $totalsuplementado_acumulado  = 0;
      $totalreduzido_acumulado      = 0;
      $totalatual                   = 0;
      $totalempenhado               = 0;
      $totalanulado                 = 0;
      $totalliquidado               = 0;
      $totalpago                    = 0;
      $totalatual_a_pagar           = 0;
      $totalempenhado_acumulado     = 0;
      $totalanulado_acumulado       = 0;
      $totalliquidado_acumulado     = 0;
      $totalpago_acumulado          = 0;
      $totalatual_a_pagar_liquidado = 0;
      //      }

      $retorno = $o58_elemento;
    }

    $totgeraldot_ini                 += $dot_ini;
    $totgeralsuplementado_acumulado  += $suplementado_acumulado;
    $totgeralreduzido_acumulado      += $reduzido_acumulado;
    $totgeralatual                   += $atual;
    $totgeralempenhado               += $empenhado;
    $totgeralanulado                 += $anulado;
    $totgeralliquidado               += $liquidado;
    $totgeralpago                    += $pago;
    $totgeralatual_a_pagar           += $atual_a_pagar;
    $totgeralempenhado_acumulado     += $empenhado_acumulado;
    $totgeralanulado_acumulado       += $anulado_acumulado;
    $totgeralliquidado_acumulado     += $liquidado_acumulado;
    $totgeralpago_acumulado          += $pago_acumulado;
    $totgeralatual_a_pagar_liquidado += $liquidado_acumulado - $pago_acumulado;
  }

  $pdf->setfont('arial', 'b', 7);

  $pdf->Ln(3);
  $pdf->cell(10, $alt, "", 0, 0, "L", 0);
  $pdf->cell(30, $alt, 'TOTAL GERAL ', 0, 0, "L", 0, '.');
  $pdf->cell(30, $alt, db_formatar($totgeraldot_ini, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totgeralsuplementado_acumulado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totgeralreduzido_acumulado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totgeraldot_ini + $totgeralsuplementado_acumulado - $totgeralreduzido_acumulado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totgeralatual, 'f'), 0, 1, "R", 0);

  $pdf->cell(40, $alt, "", 0, 0, "L", 0);
  $pdf->cell(30, $alt, db_formatar($totgeralempenhado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totgeralanulado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totgeralliquidado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totgeralpago, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totgeralempenhado_acumulado - $totgeralanulado_acumulado - $totgeralliquidado_acumulado, 'f'), 0, 1, "R", 0);

  $pdf->cell(40, $alt, "", 0, 0, "L", 0);
  $pdf->cell(30, $alt, db_formatar($totgeralempenhado_acumulado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totgeralanulado_acumulado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totgeralliquidado_acumulado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totgeralpago_acumulado, 'f'), 0, 0, "R", 0);
  $pdf->cell(30, $alt, db_formatar($totgeralatual_a_pagar_liquidado, 'f'), 0, 1, "R", 0);
  $pdf->setfont('arial', '', 7);
}

$tes =  "______________________________" . "\n" . "Tesoureiro";
$sec =  "______________________________" . "\n" . "Secretaria da Fazenda";
$cont =  "______________________________" . "\n" . "Contador";
$pref =  "______________________________" . "\n" . "Prefeito";
$ass_pref = $classinatura->assinatura(1000, $pref);
$ass_sec  = $classinatura->assinatura(1002, $sec);
$ass_tes  = $classinatura->assinatura(1004, $tes);
$ass_cont = $classinatura->assinatura(1005, $cont);

//echo $ass_pref;
if ($pdf->gety() > ($pdf->h - 30)) {
  $pdf->addpage();
}

$largura = ($pdf->w) / 2;
$pdf->ln(10);
$pos = $pdf->gety();
$pdf->multicell($largura, 2, $ass_pref, 0, "C", 0, 0);
$pdf->setxy($largura, $pos);
$pdf->multicell($largura, 2, $ass_cont, 0, "C", 0, 0);

pg_free_result($result);

//-- imprime parametros
if (isset($imprime_filtro) && ($imprime_filtro == 'sim')) {
  if (($pdf->getY() + 44) > 250) {
    $pdf->AddPage();
  } else {
    $pdf->setY(220);
  }
  $pdf->Ln(10);
  $parametros = $clselorcdotacao->getParametros();
  $pdf->multicell(190, 4, $parametros, 1, 1, "R", '0');
}

$pdf->Output();
