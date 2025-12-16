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

  $oGet        = db_utils::postMemory($_GET);
  $oPPAReceita = new ppa($oGet->ppalei, 1, $oGet->ppaversao);
  $oPPADespesa = new ppa($oGet->ppalei, 2, $oGet->ppaversao);
  $oPPAReceita->setInstituicoes($oGet->instit);
  $oPPADespesa->setInstituicoes($oGet->instit);
  $oPPAVersao  = new ppaVersao($oGet->ppaversao);
  
  try {
    $aDespesas   = $oPPADespesa->getQuadroEstimativas("", 8);
    $aReceitas   = $oPPAReceita->getQuadroEstimativas(null, null, true);
  } catch(\Exception $e) {
    $sErro = $e->getMessage();
    db_redireciona('db_erros.php?fechar=true&db_erro='.$sErro);
  }

  $aMapaRecursos = [
      '15000001' => '15000000',
      '15000002' => '15000000',
      '15400007' => '15400000',
      '15420007' => '15420000',
  ];

  $aReceitasRecurso = [];
  $aDados = [];

  foreach ($aDespesas as $oDespesa) {
    if ($oDespesa->iCodigo != null) {
      $sRecurso     = $oGet->agrupar ? ($aMapaRecursos[$oDespesa->iCodigo] ?? $oDespesa->iCodigo) : $oDespesa->iCodigo;
      $sRecursoDesc = $oDespesa->iEstrutural;
      $iValor       = $oDespesa->aEstimativas[$oGet->ppaano] ?? 0;

      if (!isset($aDados[$sRecurso])) {
        $aDados[$sRecurso] = (object)[
          'sRecurso'     => $sRecurso,
          'sRecursoDesc' => $sRecursoDesc,
          'iReceita'     => 0,
          'iDespesa'     => 0
        ];
      }

      $aDados[$sRecurso]->iDespesa += $iValor;
    }
  }

  foreach ($aReceitas as $oReceita) {
    if (array_sum($oReceita->aEstimativas) == 0) {
      continue;
    }

    if ($oReceita->iRecurso != null) {
      $sRecurso     = $oGet->agrupar ? ($aMapaRecursos[$oReceita->iRecurso] ?? $oReceita->iRecurso) : $oReceita->iRecurso;
      $sRecursoDesc = $oReceita->sDescricaoRecurso;
      $iValor       = $oReceita->aEstimativas[$oGet->ppaano] ?? 0;

      if (!isset($aDados[$sRecurso])) {
        $aDados[$sRecurso] = (object)[
          'sRecurso'     => $sRecurso,
          'sRecursoDesc' => urldecode($sRecursoDesc),
          'iReceita'     => 0,
          'iDespesa'     => 0
        ];
      }
      
      $aDados[$sRecurso]->iReceita += $iValor;
    }
  }

  ksort($aDados);

  $head2 = "Diferenчas dos recursos orчados";
  $head3 = "PPA - {$oGet->ppaano}";
  $head4 = "Lei {$oGet->ppalei} - {$oGet->ppaleidesc}";
  $head5 = "Perspectiva: P".$oPPAVersao->getVersao()." - ".db_formatar($oPPAVersao->getDatainicio(),"d");

  $pdf = new PDF();
  $pdf->Open();
  $pdf->AliasNbPages();
  $pdf->setfillcolor(235);
  $pdf->setfont('arial','b',8);
  $troca = 1;
  $alt = 4;
  $total = 0;
  $tota2 = 0;
  $tota3 = 0;

  $pagina = 1;
  foreach ($aDados as $oDado) {

    db_fieldsmemory($result,$i);

    if($pdf->gety()>$pdf->h-30 || $pagina ==1){
      $pagina = 0;
      $pdf->addpage();
      $pdf->setfont('arial','b',7);

      $pdf->cell(20,$alt,"Recurso",0,0,"L",0);
      $pdf->cell(90,$alt,"Descriчуo",0,0,"L",0);
      $pdf->cell(25,$alt,"Receita",0,0,"R",0);
      $pdf->cell(25,$alt,"Despesa",0,0,"R",0);
      $pdf->cell(25,$alt,"Diferenчa",0,1,"R",0);
      $pdf->cell(0,$alt,'',"T",1,"C",0);
      $pdf->setfont('arial','',7);
    }

    $pdf->cell(20,$alt,db_formatar($oDado->sRecurso,"recurso"),0,0,"L",0);
    $pdf->cell(90,$alt,$oDado->sRecursoDesc,0,0,"L",0);
    $pdf->cell(25,$alt,db_formatar($oDado->iReceita,'f'),0,0,"R",0);
    $pdf->cell(25,$alt,db_formatar($oDado->iDespesa,'f'),0,0,"R",0);
    $pdf->cell(25,$alt,db_formatar(($oDado->iReceita - $oDado->iDespesa),'f'),0,1,"R",0);
    $total += $oDado->iReceita;
    $tota2 += $oDado->iDespesa;
    $tota3 += ($oDado->iReceita - $oDado->iDespesa);
  }
  $pdf->setfont('arial','b',7);
  $pdf->ln(3);
  $pdf->cell(110,$alt,'T O T A L',0,0,"L",0);
  $pdf->cell(25,$alt,db_formatar($total,'f'),0,0,"R",0);
  $pdf->cell(25,$alt,db_formatar($tota2,'f'),0,0,"R",0);
  $pdf->cell(25,$alt,db_formatar($tota3,'f'),0,1,"R",0);

  $pdf->Output();
?>