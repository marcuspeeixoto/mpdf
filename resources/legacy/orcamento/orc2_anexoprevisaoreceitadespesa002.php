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
        if ((in_array(substr($ln["o57_fonte"], 0, 2), array(41, 47)) OR in_array(substr($ln["o57_fonte"], 0, 4), array(4911, 4921, 4931, 4951, 4961, 4981,4991, 4917, 4927, 4937, 4957, 4967, 4987, 4997))) AND substr($ln["o70_codigo"], 0, 1) == 1) {
            $receita += $ln["saldo_inicial"];
        }
    }

    $sele_work = ' w.o58_instit in (' . str_replace('-',', ', $oGet->instit) . ')';
    $result = db_dotacaosaldo(8, 1, 4, true, $sele_work, $ano, "{$ano}-01-01", "{$ano}-12-31");

    while($ln = pg_fetch_array($result)) {
        if (substr($ln["o58_elemento"], 0, 2) == 33 and substr($ln["o58_codigo"], 0, 1) == 1) {
            $despesa += $ln["saldo_anterior"];
        }
    }

  } catch(\Exception $e) {
    $sErro = $e->getMessage();
    db_redireciona('db_erros.php?fechar=true&db_erro='.$sErro);
  }

    $sTitulo = "DEMONSTRATIVO DA PREVISÃO DA RELAÇÃO ENTRE A DESPESA CORRENTE E RECEITA CORRENTE";
  $sSubTitulo = "(ART. 167-A DA CF)";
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
      $pdf->cell(125,$alt,"MUNICÍPIO",0,0,"L",0);
      $pdf->cell(20,$alt,"RECEITA",0,0,"C",0);
      $pdf->cell(20,$alt,"DESPESA",0,0,"C",0);
      $pdf->cell(20,$alt,"PERCENTUAL",0,1,"C",0);
      $pdf->cell(0,$alt,'',"T",1,"C",0);
      $pdf->setfont('arial','',7);
    }

    $pdf->cell(125,$alt,InstituicaoRepository::getInstituicaoByCodigo(1)->getMunicipio(),0,0,"L",0);
    $pdf->cell(20,$alt,db_formatar(($receita),'f'),0,0,"R",0);
    $pdf->cell(20,$alt,db_formatar(($despesa),'f'),0,0,"R",0);
    $pdf->cell(20,$alt,db_formatar(($despesa / $receita * 100),'f') . "%",0,1,"R",0);
    $pdf->cell(0,$alt,'',"T",1,"C",0);

    $pdf->Output();
?>