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

    require_once("fpdf151/pdf.php");
    require_once("libs/db_utils.php");
    require_once("std/db_stdClass.php");
    require_once("dbforms/db_funcoes.php");
    require_once("libs/db_liborcamento.php");
    $oGet = db_utils::postMemory($_GET);

  try {
    $ano = db_getsession("DB_anousu");
    $clorcreceita = new cl_orcreceita;
    $db_filtro = ' o70_instit in (' . str_replace('-',', ', $oGet->instit) . ')';
    $result = db_receitasaldo(11, 1, 3, true, $db_filtro, $ano, "{$ano}-01-01", "{$ano}-12-31");

    $receitaIPTU = 0;
    $receitaITBI = 0;
    $receitaISS = 0;
    $receitaIRRF = 0;
    $receitaITR = 0;
    $receitaTransferencias = 0;
    $impostos = 0;
    $auxilio = 0;
    $receitaFundeb = 0;
    while($ln = pg_fetch_array($result)) {
        if ((substr($ln["o57_fonte"], 0, 7) == 4111250 OR in_array(substr($ln["o57_fonte"], 0, 9), array(491111250, 492111250, 493111250, 496111250, 498111250, 499111250)))AND substr($ln["o70_codigo"], 0, 1) == 1) {
            $receitaIPTU += $ln["saldo_inicial"];
        }

        if ((substr($ln["o57_fonte"], 0, 7) == 4111253 OR in_array(substr($ln["o57_fonte"], 0, 9), array(491111253, 492111253, 493111253, 496111253, 498111253, 499111253)))AND substr($ln["o70_codigo"], 0, 1) == 1) {
            $receitaITBI += $ln["saldo_inicial"];
        }

        if ((substr($ln["o57_fonte"], 0, 7) == 4111451 OR in_array(substr($ln["o57_fonte"], 0, 9), array(491111451, 492111451, 493111451, 496111451, 498111451, 499111451)))AND substr($ln["o70_codigo"], 0, 1) == 1) {
            $receitaISS += $ln["saldo_inicial"];
        }

        if ((substr($ln["o57_fonte"], 0, 7) == 4111303 OR in_array(substr($ln["o57_fonte"], 0, 9), array(491111303, 492111303, 493111303, 496111303, 498111303, 499111303)))AND substr($ln["o70_codigo"], 0, 1) == 1) {
            $receitaIRRF += $ln["saldo_inicial"];
        }

        if ((substr($ln["o57_fonte"], 0, 7) == 4111201 OR in_array(substr($ln["o57_fonte"], 0, 9), array(491111201, 492111201, 493111201, 496111201, 498111201, 499111201)))AND substr($ln["o70_codigo"], 0, 1) == 1) {
            $receitaITR += $ln["saldo_inicial"];
        }

        if ((in_array(substr($ln["o57_fonte"], 0, 9), array(417115111, 417115121, 417115131, 417115201, 417115501, 417195101, 417196101, 417215001, 417215101, 417215201)))AND substr($ln["o70_codigo"], 0, 1) == 1) {
            $receitaTransferencias += $ln["saldo_inicial"];
        }

        if ((in_array(substr($ln["o57_fonte"], 0, 3), array(495)))AND substr($ln["o70_codigo"], 0, 1) == 1) {
            $receitaFundeb += $ln["saldo_inicial"] * -1;
        }
    }

    $receitaImpostos = $receitaIPTU + $receitaITBI + $receitaISS + $receitaIRRF + $receitaITR;

    $sele_work = ' w.o58_instit in (' . str_replace('-',', ', $oGet->instit) . ')';
    $result = db_dotacaosaldo(8, 1, 4, true, $sele_work, $ano, "{$ano}-01-01", "{$ano}-12-31");

    while($ln = pg_fetch_array($result)) {
        if ($ln["o58_funcao"] == 12 AND $ln["o58_codigo"] == 15000001) {
            $impostos += $ln["saldo_anterior"];
        }
        
        if ($ln["o58_funcao"] == 12 AND $ln["o58_codigo"] == 17180000) {
            $auxilio += $ln["saldo_anterior"];
        }
    }

  } catch(\Exception $e) {
    $sErro = $e->getMessage();
    db_redireciona('db_erros.php?fechar=true&db_erro='.$sErro);
  }

  $sTitulo = "DEMONSTRATIVO DA PREVISÃO DAS RECEITAS E DESPESAS COM MANUTENÇÃO E DESENVOLVIMENTO DO ENSINO";
  $sSubTitulo = "(ART.212 DA C.F; EMENDA CONSTITUCIONAL Nº 53/06, LEIS Nº 9.394/96 E 11.494/07)";

  $head2 = $sTitulo;
  $head3 = "";
  $head4 = "";
  $head5 = "LEI ORÇAMENTÁRIA ANUAL DE $ano";

  $pdf = new PDF();
  $pdf->Open();
  $pdf->showPageFooter(false);
  $pdf->setfillcolor(235);
  $pdf->setfont('arial','b',8);
  $troca = 1;
  $alt = 4;
  $total = 0;
  $tota2 = 0;
  $tota3 = 0;

  $pagina = 1;
    if($pdf->gety()>$pdf->h-30 || $pagina == 1){
        $pagina = 0;
        $pdf->addpage();
        $pdf->setfont('arial','b',7);
        $pdf->ln(2);
        $pdf->cell(190, $alt, $sTitulo, 0, 1, "C", 0);
        $pdf->cell(190, $alt, $sSubTitulo, 0, 1, "C", 0);
        $pdf->ln(5);

        $pdf->cell(170,$alt,"DESCRIÇÃO",0,0,"L",0);
        $pdf->cell(20,$alt,"VALOR",0,1,"C",0);
        $pdf->cell(0,$alt,'',"T",1,"C",0);
        $pdf->setfont('arial','',7);
    }

    $pdf->cell(160,$alt,"1 - RECEITA DE IMPOSTOS",0,0,"L",0);
    $pdf->cell(30,$alt,db_formatar(($receitaImpostos),'f'),0,1,"R",0);
    $pdf->ln(1);
    
    $pdf->cell(160,$alt,"   1.1 - RECEITA RESULTANTE DO IMPOSTO SOBRE A PROPRIEDADE PREDIAL E TERRITORIAL URBANA (IPTU)",0,0,"L",0);
    $pdf->cell(30,$alt,db_formatar(($receitaIPTU),'f'),0,1,"R",0);
    $pdf->ln(1);
    
    $pdf->cell(160,$alt,"   1.2 - RECEITA RESULTANTE DO IMPOSTO SOBRE TRANSMISSÃO INTER VIVOS (ITBI)",0,0,"L",0);
    $pdf->cell(30,$alt,db_formatar(($receitaITBI),'f'),0,1,"R",0);
    $pdf->ln(1);
    
    $pdf->cell(160,$alt,"   1.3 - RECEITA RESULTANTE DO IMPOSTO SOBRE SERVIÇOS DE QUALQUER NATUREZA (ISS)",0,0,"L",0);
    $pdf->cell(30,$alt,db_formatar(($receitaISS),'f'),0,1,"R",0);
    $pdf->ln(1);
    
    $pdf->cell(160,$alt,"   1.4 - RECEITA RESULTANTE DO IMPOSTO DE RENDA RETIDO NA FONTE (IRRF)",0,0,"L",0);
    $pdf->cell(30,$alt,db_formatar(($receitaIRRF),'f'),0,1,"R",0);
    $pdf->ln(1);
    
    $pdf->cell(160,$alt,"   1.5 - RECEITA RESULTANTE DO IMPOSTO TERRITORIAL RURAL (ITR) (CF, ART. 153, §4º, INCISO III)",0,0,"L",0);
    $pdf->cell(30,$alt,db_formatar(($receitaITR),'f'),0,1,"R",0);    
    $pdf->ln(1);

    $pdf->cell(160,$alt,"2 - RECEITA DE TRANSFERÊNCIAS CONSTITUCIONAIS E LEGAIS",0,0,"L",0);
    $pdf->cell(30,$alt,db_formatar(($receitaTransferencias),'f'),0,1,"R",0); 

    $pdf->cell(0,$alt,'',"T",1,"C",0);
    $pdf->cell(160,$alt,"A- TOTAL DAS RECEITAS (1 + 2)",0,0,"L",0);
    $pdf->cell(30,$alt,db_formatar(($receitaImpostos + $receitaTransferencias),'f'),0,1,"R",0);

    $pdf->cell(0,$alt,'',"T",1,"C",0);
    $pdf->cell(160,$alt,"B - APLICAÇÃO DEVIDA (ART. 212 DA CF/88) - 25,00%",0,0,"L",0);
    $pdf->cell(30,$alt,db_formatar(($receitaImpostos + $receitaTransferencias) * 0.25,'f'),0,1,"R",0);

    $pdf->cell(0,$alt,'',"T",1,"C",0);
    $percentual =number_format((($impostos + $auxilio + $receitaFundeb) / ($receitaImpostos + $receitaTransferencias)) * 100, 2, ",", "");
    $pdf->setfont('arial','b',7);
    $pdf->cell(160,$alt,"C - VALOR DA APLICAÇÃO - {$percentual}%",0,0,"L",0);
    $pdf->cell(30,$alt,db_formatar(($impostos + $auxilio + $receitaFundeb),'f'), 0,1,"R",0);
    $pdf->setfont('arial','',7);
    
    $pdf->cell(0,$alt,'',"T",1,"C",0);
    $pdf->cell(160,$alt,"D - DIFERENÇA ENTRE O VALOR APLICADO E O LIMITE CONSTITUCIONAL ( D = C - B)",0,0,"L",0);
    $pdf->cell(30,$alt,db_formatar(($impostos + $auxilio + $receitaFundeb) - (($receitaImpostos + $receitaTransferencias) * 0.25),'f'),0,1,"R",0);

    $pdf->cell(0,$alt,'',"T",1,"C",0);
      $pdf->ln(15);
      $pdf->setfont('arial','b',7);

      $pdf->cell(170,$alt,"DESCRICÃO",0,0,"L",0);
      $pdf->cell(20,$alt,"VALOR",0,1,"C",0);
      $pdf->cell(0,$alt,'',"T",1,"C",0);
      $pdf->setfont('arial','',7);

    $pdf->cell(160,$alt,"1 - IMPOSTOS E TRANSFERÊNCIAS DE IMPOSTOS",0,0,"L",0);
    $pdf->cell(30,$alt,db_formatar(($impostos),'f'),0,1,"R",0);
    $pdf->ln(1);
    
    $pdf->cell(160,$alt,"2 - AUXÍLIO FINANCEIRO - OUTORGA CRÉDITO TRIBUTÁRIO ICMS - ART. 5º, INCISO V, EC Nº 123/2022",0,0,"L",0);
    $pdf->cell(30,$alt,db_formatar(($auxilio),'f'),0,1,"R",0);
    $pdf->ln(1);
    
    $pdf->cell(160,$alt,"3 - TOTAL DAS RECEITAS TRANSFERIDAS AO FUNDEB",0,0,"L",0);
    $pdf->cell(30,$alt,db_formatar(($receitaFundeb),'f'),0,1,"R",0);
    $pdf->ln(1);

    
    $pdf->cell(0,$alt,'',"T",1,"C",0);
    $pdf->cell(160,$alt,"4 - TOTAL DE APLICAÇÃO (1 + 2 + 3)",0,0,"L",0);
    $pdf->cell(30,$alt,db_formatar(($impostos + $auxilio + $receitaFundeb),'f'),0,1,"R",0);
    $pdf->cell(0,$alt,'',"T",1,"C",0);

    $pdf->Output();
?>