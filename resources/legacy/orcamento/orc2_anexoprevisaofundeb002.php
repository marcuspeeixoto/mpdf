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
    $valorAplicacao = 0;
    $auxilio = 0;
    $receitaFundeb = 0;
    while($ln = pg_fetch_array($result)) {
        if ((substr($ln["o57_fonte"], 0, 7) == 4175150 OR in_array(substr($ln["o57_fonte"], 0, 9), array(491175150, 492175150, 493175150, 496175150, 498175150, 499175150)))AND substr($ln["o70_codigo"], 0, 1) == 1) {
            $transferenciaEducacao += $ln["saldo_inicial"];
        }

        if ((substr($ln["o57_fonte"], 0, 5) == 41321 OR in_array(substr($ln["o57_fonte"], 0, 7), array(4911321, 4921321, 4931321, 4961321, 4981321, 4991321))) AND substr($ln["o70_codigo"], 0, 4) == 1540) {
            $rendimentos += $ln["saldo_inicial"];
        }

        if ((substr($ln["o57_fonte"], 0, 7) == 4192251 OR in_array(substr($ln["o57_fonte"], 0, 9), array(491192251, 492192251, 493192251, 496192251, 498192251, 499192251)))AND substr($ln["o70_codigo"], 0, 4) == 1540) {
            $ressarcimento += $ln["saldo_inicial"];
        }

        if ((substr($ln["o57_fonte"], 0, 7) == 4171551 OR in_array(substr($ln["o57_fonte"], 0, 9), array(491171551, 492171551, 493171551, 496171551, 498171551, 499171551)))AND substr($ln["o70_codigo"], 0, 1) == 1) {
            $transferenciaVaaf += $ln["saldo_inicial"];
        }

        if ((substr($ln["o57_fonte"], 0, 5) == 41321 OR in_array(substr($ln["o57_fonte"], 0, 7), array(4911321, 4921321, 4931321, 4961321, 4981321, 4991321)))AND substr($ln["o70_codigo"], 0, 4) == 1541) {
            $rendimentoVaaf += $ln["saldo_inicial"];
        }

        if ((substr($ln["o57_fonte"], 0, 7) == 4192251 OR in_array(substr($ln["o57_fonte"], 0, 9), array(491192251, 492192251, 493192251, 496192251, 498192251, 499192251)))AND substr($ln["o70_codigo"], 0, 4) == 1541) {
            $ressarcimentoVaaf += $ln["saldo_inicial"];
        }

        if ((substr($ln["o57_fonte"], 0, 7) == 4171550 OR in_array(substr($ln["o57_fonte"], 0, 9), array(491171550, 492171550, 493171550, 496171550, 498171550, 499171550)))AND substr($ln["o70_codigo"], 0, 1) == 1) {
            $transferenciaVaat += $ln["saldo_inicial"];
        }

        if ((substr($ln["o57_fonte"], 0, 5) == 41321 OR in_array(substr($ln["o57_fonte"], 0, 7), array(4911321, 4921321, 4931321, 4961321, 4981321, 4991321)))AND substr($ln["o70_codigo"], 0, 4) == 1542) {
            $rendimentoVaat += $ln["saldo_inicial"];
        }

        if ((substr($ln["o57_fonte"], 0, 7) == 4192251 OR in_array(substr($ln["o57_fonte"], 0, 9), array(491192251, 492192251, 493192251, 496192251, 498192251, 499192251)))AND substr($ln["o70_codigo"], 0, 4) == 1542) {
            $ressarcimentoVaat += $ln["saldo_inicial"];
        }

        if ((substr($ln["o57_fonte"], 0, 7) == 4171552 OR in_array(substr($ln["o57_fonte"], 0, 9), array(491171552, 492171552, 493171552, 496171552, 498171552, 499171552)))AND substr($ln["o70_codigo"], 0, 1) == 1) {
            $transferenciaVaar += $ln["saldo_inicial"];
        }

        if ((substr($ln["o57_fonte"], 0, 5) == 41321 OR in_array(substr($ln["o57_fonte"], 0, 7), array(4911321, 4921321, 4931321, 4961321, 4981321, 4991321)))AND substr($ln["o70_codigo"], 0, 4) == 1543) {
            $rendimentoVaar += $ln["saldo_inicial"];
        }

        if ((substr($ln["o57_fonte"], 0, 7) == 4192251 OR in_array(substr($ln["o57_fonte"], 0, 9), array(491192251, 492192251, 493192251, 496192251, 498192251, 499192251)))AND substr($ln["o70_codigo"], 0, 4) == 1543) {
            $ressarcimentoVaar += $ln["saldo_inicial"];
        }
    }

    $sele_work = ' w.o58_instit in (' . str_replace('-',', ', $oGet->instit) . ')';
    $result = db_dotacaosaldo(8, 1, 4, true, $sele_work, $ano, "{$ano}-01-01", "{$ano}-12-31");

    while($ln = pg_fetch_array($result)) {
        if (substr($ln["o58_codigo"], 0, 7) == 1540000) {
            $impostosEducacaoBasica += $ln["saldo_anterior"];
        }
        
        if ($ln["o58_funcao"] == 12 AND in_array($ln["o58_codigo"], array(15400007, 15420007))) {
            $valorAplicado70 += $ln["saldo_anterior"];
        }    

        if ($ln["o58_subfuncao"] == 365 AND substr($ln["o58_codigo"], 0, 4) == 1542) {
            $valorAplicado50 += $ln["saldo_anterior"];
        }
        
        if ($ln["o58_funcao"] == 12 AND substr($ln["o58_codigo"], 0, 4) == 1542 AND substr($ln["o58_elemento"], 0, 2) == 34) {
            $valorAplicado15 += $ln["saldo_anterior"];
        }
    }

  } catch(\Exception $e) {
    $sErro = $e->getMessage();
    db_redireciona('db_erros.php?fechar=true&db_erro='.$sErro);
  }


  $sTitulo = "DEMONSTRATIVO DA PREVISÃO DAS RECEITAS E DESPESAS COM FUNDO MANUTENÇÃO E DESENVOLVIMENTO DA EDUCAÇÃO BÁSICA E DE VALORIZAÇÃO DOS PROFISSIONAIS DA EDUCAÇÃO - FUNDEB";
  $sSubTitulo = "(ART. 212 - A DA CR/88, LEIS 9.394/96, 14.113/2020 E IN 05/2012)";

  $head2 = $sTitulo;
  $head3 = "";  

  // $head4 = "";
  $head4 = "LEI ORÇAMENTÁRIA ANUAL DE $ano";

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
        //$pdf->cell(190, $alt, $sTitulo, 0, 1, "C", 0);
       $pdf->MultiCell(190,$alt,$sTitulo,0,"C",0);
        $pdf->cell(190, $alt, $sSubTitulo, 0, 1, "C", 0);
        $pdf->ln(5);
      $pdf->cell(170,$alt,"RECURSOS DO FUNDEB",0,0,"L",0);
      $pdf->cell(20,$alt,"VALOR",0,1,"C",0);
      $pdf->cell(0,$alt,'',"T",1,"C",0);
      $pdf->setfont('arial','',7);
    }

    $fundeb = $transferenciaEducacao + $rendimentos + $ressarcimento;

    $pdf->cell(160,$alt,"FUNDEB - IMPOSTOS E TRANSFERÊNCIAS DE IMPOSTOS",0,0,"L",0);
    $pdf->cell(30,$alt,db_formatar(($fundeb),'f'),0,1,"R",0);
    $pdf->cell(0,$alt,'',"T",1,"C",0);
    
    $pdf->cell(160,$alt,"TRANSFERÊNCIAS DE RECURSOS DO FUNDO DE MANUTENÇÃO E DESENVOLVIMENTO DA EDUCAÇÃO BÁSICA E DE VALORIZAÇÃO DOS",0,0,"L",0);
    $pdf->cell(30,$alt,db_formatar(($transferenciaEducacao),'f'),0,1,"R",0);
    
    $pdf->cell(160,$alt,"PROFISSIONAIS DA EDUCAÇÃO",0,0,"L",0);
    $pdf->cell(30,$alt, "",0,1,"R",0);
    
    $pdf->cell(160,$alt,"RENDIMENTOS DE APLICAÇÃO FINANCEIRA",0,0,"L",0);
    $pdf->cell(30,$alt,db_formatar(($rendimentos),'f'),0,1,"R",0);
    
    $pdf->cell(160,$alt,"RESSARCIMENTO DE RECURSOS DO FUNDEB",0,0,"L",0);
    $pdf->cell(30,$alt,db_formatar(($ressarcimento),'f'),0,1,"R",0);
    $pdf->cell(0,$alt,'',"T",1,"C",0);
    
    $vaaf = $transferenciaVaaf + $rendimentoVaaf + $ressarcimentoVaaf;

    $pdf->cell(160,$alt,"FUNDEB - COMPLEMENTAÇÃO DA UNIÃO - VAAF",0,0,"L",0);
    $pdf->cell(30,$alt,db_formatar(($vaaf),'f'),0,1,"R",0);
    $pdf->cell(0,$alt,'',"T",1,"C",0);
    
    $pdf->cell(160,$alt,"TRANSFERÊNCIAS DE RECURSOS DA COMPLEMENTAÇÃO DA UNIÃO (VAAF)",0,0,"L",0);
    $pdf->cell(30,$alt,db_formatar(($transferenciaVaaf),'f'),0,1,"R",0);    

    $pdf->cell(160,$alt,"RENDIMENTOS DE APLICAÇÃO FINANCEIRA",0,0,"L",0);
    $pdf->cell(30,$alt,db_formatar(($rendimentoVaaf),'f'),0,1,"R",0); 

    $pdf->cell(160,$alt,"RESSARCIMENTO DE RECURSOS DO FUNDEB",0,0,"L",0);
    $pdf->cell(30,$alt,db_formatar(($ressarcimentoVaaf),'f'),0,1,"R",0);

    $vaat = $transferenciaVaat + $rendimentoVaat + $ressarcimentoVaat;

    $pdf->cell(0,$alt,'',"T",1,"C",0);
    $pdf->cell(160,$alt,"FUNDEB - COMPLEMENTAÇÃO DA UNIÃO - VAAT",0,0,"L",0);
    $pdf->cell(30,$alt,db_formatar(($vaat),'f'),0,1,"R",0);
    $pdf->cell(0,$alt,'',"T",1,"C",0);
    
    $pdf->cell(160,$alt,"TRANSFERÊNCIAS DE RECURSOS DA COMPLEMENTAÇÃO DA UNIÃO (VAAT)",0,0,"L",0);
    $pdf->cell(30,$alt,db_formatar(($transferenciaVaat),'f'),0,1,"R",0);    

    $pdf->cell(160,$alt,"RENDIMENTOS DE APLICAÇÃO FINANCEIRA",0,0,"L",0);
    $pdf->cell(30,$alt,db_formatar(($rendimentoVaat),'f'),0,1,"R",0); 

    $pdf->cell(160,$alt,"RESSARCIMENTO DE RECURSOS DO FUNDEB",0,0,"L",0);
    $pdf->cell(30,$alt,db_formatar(($ressarcimentoVaat),'f'),0,1,"R",0);

    $vaar = $transferenciaVaar + $rendimentoVaar + $ressarcimentoVaar;

    $pdf->cell(0,$alt,'',"T",1,"C",0);
    $pdf->cell(160,$alt,"FUNDEB - COMPLEMENTAÇÃO DA UNIÃO - VAAR",0,0,"L",0);
    $pdf->cell(30,$alt,db_formatar(($vaar),'f'),0,1,"R",0);
    $pdf->cell(0,$alt,'',"T",1,"C",0);
    
    $pdf->cell(160,$alt,"TRANSFERÊNCIAS DE RECURSOS DA COMPLEMENTAÇÃO DA UNIÃO (VAAR)",0,0,"L",0);
    $pdf->cell(30,$alt,db_formatar(($transferenciaVaar),'f'),0,1,"R",0);    

    $pdf->cell(160,$alt,"RENDIMENTOS DE APLICAÇÃO FINANCEIRA",0,0,"L",0);
    $pdf->cell(30,$alt,db_formatar(($rendimentoVaar),'f'),0,1,"R",0); 

    $pdf->cell(160,$alt,"RESSARCIMENTO DE RECURSOS DO FUNDEB",0,0,"L",0);
    $pdf->cell(30,$alt,db_formatar(($ressarcimentoVaar),'f'),0,1,"R",0);

    $totalFundeb = $fundeb + $vaaf + $vaat + $vaar;
    $pdf->cell(0,$alt,'',"T",1,"C",0);
    $pdf->cell(160,$alt,"RECEITA TOTAL DO FUNDEB",0,0,"L",0);
    $pdf->cell(30,$alt,db_formatar(($totalFundeb),'f'),0,1,"R",0);
    $pdf->cell(0,$alt,'',"T",1,"C",0);
    $pdf->ln(10);

    $pdf->cell(0,$alt,'',"T",1,"C",0);
            $pdf->setfont('arial','b',7);
    $pdf->cell(56,$alt + 3,"APLICAÇÃO DA EDUCAÇÃO BÁSICA",0,0,"L",0);
            $pdf->setfont('arial','',7);
    $pdf->cell(75,$alt,"IMPOSTOS E TRANSFERÊNCIAS DE IMPOSTOS",0,0,"L",0);
    $pdf->cell(25,$alt,"VAAF",0,0,"L",0);
    $pdf->cell(25,$alt,"VAAT",0,0,"L",0);
    $pdf->cell(25,$alt,"VAAR",0,1,"L",0);
    $pdf->cell(45,$alt,"",0,0,"R",0);
    $pdf->cell(70,$alt,db_formatar(($impostosEducacaoBasica),'f'),0,0,"R",0);
    $pdf->cell(25,$alt,db_formatar(($vaaf),'f'),0,0,"R",0);
    $pdf->cell(25,$alt,db_formatar(($vaat),'f'),0,0,"R",0);
    $pdf->cell(25,$alt,db_formatar(($vaar),'f'),0,1,"R",0);
    $pdf->cell(0,$alt,'',"T",1,"C",0);
    $pdf->ln(10);

    $pdf->cell(0,$alt,'',"T",1,"C",0);
    $pdf->setfont('arial','b',7);
    $pdf->cell(120,$alt,"INDICADORES",0,0,"L",0);
    $pdf->cell(25,$alt,"VALOR EXIGIDO",0,0,"C",0);
    $pdf->cell(25,$alt,"VALOR APLICADO",0,0,"C",0);
    $pdf->cell(25,$alt,"% APLICADO",0,1,"C",0);
    $pdf->cell(0,$alt,'',"T",1,"C",0);
    $pdf->setfont('arial','',7);

    $valorExigido70 = ($fundeb + $vaat) * 0.7;
    $percentualAplicado70 = ($valorAplicado70 / (($fundeb + $vaat)) * 100);

    $pdf->cell(115,$alt,"MÍNIMO DE 70% DO FUNDEB NA REMUNERAÇÃO DOS PROFISSIONAIS DA EDUCAÇÃO BÁSICA",0,0,"L",0);
    $pdf->cell(25,$alt,db_formatar(($valorExigido70),'f'),0,0,"R",0);
    $pdf->cell(25,$alt,db_formatar(($valorAplicado70),'f'),0,0,"R",0);
    $pdf->cell(25,$alt,db_formatar(($percentualAplicado70),'f')  . "%",0,1,"R",0);

    $valorExigido50 = ($vaat) * 0.5;
    $percentualAplicado50 = ($valorAplicado50 / $vaat) * 100;

    $pdf->cell(115,$alt,"MÍNIMO DE 50% DA COMPLEMENTAÇÃO DA UNIÃO AO FUNDEB - VAAT NA EDUCAÇÃO INFANTIL ",0,0,"L",0);
    $pdf->cell(25,$alt,db_formatar(($valorExigido50),'f'),0,0,"R",0);
    $pdf->cell(25,$alt,db_formatar(($valorAplicado50),'f'),0,0,"R",0);
    $pdf->cell(25,$alt,db_formatar(($percentualAplicado50),'f') . "%",0,1,"R",0);

    $valorExigido15 = ($vaat) * 0.15;
    $percentualAplicado15 = ($valorAplicado15 / $vaat) * 100;

    $pdf->cell(115,$alt,"MÍNIMO DE 15% DA COMPLEMENTAÇÃO DA UNIÃO AO FUNDEB - VAAT EM DESPESAS DE CAPITAL ",0,0,"L",0);
    $pdf->cell(25,$alt,db_formatar(($valorExigido15),'f'),0,0,"R",0);
    $pdf->cell(25,$alt,db_formatar(($valorAplicado15),'f'),0,0,"R",0);
    $pdf->cell(25,$alt,db_formatar(($percentualAplicado15),'f') . "%",0,1,"R",0);
    $pdf->cell(0,$alt,'',"T",1,"C",0);
    $pdf->Output();
?>