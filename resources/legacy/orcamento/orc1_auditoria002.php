<?php

use App\Services\Financeiro\Orcamento\OrcprogramaService;
use App\Services\Financeiro\Orcamento\OrcprojativService;
use App\Services\Financeiro\Orcamento\PpadotacaoService;

include ("fpdf151/pdf.php");
include ("libs/db_liborcamento.php");
require ("libs/db_utils.php");
require ("model/ppaVersao.model.php");
require_once('libs/JSON.php');

$oDaoPPALei      = db_utils::getDao("ppalei");
$oJson = new services_json();
$oParam = $oJson->decode(str_replace("\\","",$_GET["params"]));

$orcprogramaService = new OrcprogramaService;
$orcprojativService = new OrcprojativService;
$ppadotacaoService  = new PpadotacaoService;

$oPPAVersao     = new ppaVersao($oParam->ppaVersao);

switch ($oParam->auditoria) {
    case 'ppa' : 

        $aAuditorias = explode(',', $oParam->tipo);

        $head2 = "Auditoria do PPA";
        $head3 = "Ano: {$oParam->ppaAno}";
        $head4 = "Lei: {$oParam->ppaLei}";
        $head5 = "Perspectiva: ".$oPPAVersao->getVersao()." (".db_formatar($oPPAVersao->getDatainicio(),"d").")";
        $pdf = new PDF("L");
        $pdf->Open();
        $pdf->AliasNbPages();
        $pdf->SetAutoPageBreak(false,1);
        $pdf->setfillcolor(235);
        $alt = 4;
        
        if (in_array(1, $aAuditorias)) {

            $aAuditoriaPrograma = $orcprogramaService->auditoriaPpa($oParam->ppaLei, $oParam->ppaAno, $oParam->ppaVersao);

            if ($aAuditoriaPrograma['status']) {

                $lCabecalho = true;

                $aTipoPrograma = array(
                    1 => "Progr Finalэsticos", 
                    2 => "Progr de Apoio as Polэticas",
                    3 => "Progr Temсticos", 
                    4 => "Progr de Gestуo", 
                    5 => "Progr de Apoio Administrativo"
                );

                foreach ($aAuditoriaPrograma['dados'] as $oPrograma) {
                    if($pdf->gety()>$pdf->h-30 || $lCabecalho){

                        $pdf->addpage();
                        
                        if ($lCabecalho) {
                            $pdf->setfont('arial','b',10);
                            $pdf->cell(50, 6, "Auditoria de PPA: Programas com cadastro incompleto");
                            $pdf->ln();
                        }

                        $pdf->setfont('arial','b',7);
                        
                        $pdf->cell(13,$alt,"Programa","TBL",0,"C",0);
                        $pdf->cell(75,$alt,"Finalidade","TBL",0,"C",0);
                        $pdf->cell(75,$alt,"Jutificativa","TBL",0,"C",0);
                        $pdf->cell(35,$alt,"Publico Alvo","TBL",0,"C",0);
                        $pdf->cell(35,$alt,"Tipo de Programa","TBL",0,"C",0);
                        $pdf->cell(25,$alt,"Data de Inicio","TBL",0,"C",0);
                        $pdf->cell(25,$alt,"Data de Tщrmino","TBLR",0,"C",0);
                        $pdf->ln();
                        $pdf->setfont('arial','',7);
                        $lCabecalho = false;
                    }

                    $pdf->cell(13,$alt,(string)$oPrograma->programa,"TBL",0,"C",0);
                    $pdf->cell(75,$alt,substr(mb_convert_encoding($oPrograma->finalidade, 'ISO-8859-1', 'UTF-8'), 0, 45),"TBL",0,"L",0);
                    $pdf->cell(75,$alt,substr(mb_convert_encoding($oPrograma->justificativa, 'ISO-8859-1', 'UTF-8'), 0, 45),"TBL",0,"L",0);
                    $pdf->cell(35,$alt,substr($oPrograma->publicoAlvo, 0, 27),"TBL",0,"C",0);
                    $pdf->cell(35,$alt,$aTipoPrograma[$oPrograma->tipoPrograma],"TBL",0,"L",0);
                    $pdf->cell(25,$alt,db_formatar($oPrograma->dataInicio, 'd'),"TBL",0,"C",0);
                    $pdf->cell(25,$alt,db_formatar($oPrograma->dataFim, 'd'),"TBLR",1,"C",0);
                }
            }
        }            

        if (in_array(2, $aAuditorias)) {

            $aAuditoriaProjativ = $orcprojativService->auditoriaPpa($oParam->ppaLei, $oParam->ppaAno, $oParam->ppaVersao);

            if ($aAuditoriaProjativ['status']) {

                $aTipoAcao = array(
                    '1' => 'Orчamentсria',
                    '2' => 'Nуo-Orчamentсria'
                );

                $aFormaImplementacao = array(
                    '1' => 'Direta',
                    '2' => 'Descentralizada',
                    '3' => 'Transferъncia Obrigatѓria',
                    '4' => 'Transferъncia Voluntсria',
                    '5' => 'Transferъncia em Linha de Crщdito'
                );

                $lCabecalho = true;
                foreach ($aAuditoriaProjativ['dados'] as $oProjativ) {
                    if($pdf->gety()>$pdf->h-30 || $lCabecalho){

                        $pdf->addpage();
                        
                        if ($lCabecalho) {
                            $pdf->setfont('arial','b',10);
                            $pdf->cell(50, 6, "Auditoria de PPA: Projetos/Atividades com cadastro incompleto");
                            $pdf->ln();
                        }

                        $pdf->setfont('arial','b',7);
                        
                        $pdf->cell(20,$alt,"ProjAtiv","TBL",0,"C",0);
                        $pdf->cell(100,$alt,"Descriчуo","TBL",0,"C",0);
                        $pdf->cell(100,$alt,"Finalidade","TBL",0,"C",0);
                        $pdf->cell(60,$alt,"Unidade Responsavel","TBLR",1,"C",0);
                        $pdf->cell(30,$alt,"Unidade de Medida","TBL",0,"C",0);
                        $pdf->cell(30,$alt,"Unid. de Medida(valor)","TBL",0,"C",0);
                        $pdf->cell(40,$alt,"Produto","TBL",0,"C",0);
                        $pdf->cell(79,$alt,"Especificaчуo de Produto","TBL",0,"C",0);
                        $pdf->cell(23,$alt,"Tipo de Aчуo","TBL",0,"C",0);
                        $pdf->cell(40,$alt,"Forma de Implementaчуo","TBL",0,"C",0);
                        $pdf->cell(38,$alt,"Meta Fэsica","TBLR",1,"C",0);
                        $pdf->ln();
                        $pdf->setfont('arial','',7);
                        $lCabecalho = false;
                    }

                    $pdf->cell(20,$alt,$oProjativ->projativ,"TBL",0,"C",0);
                    $pdf->cell(100,$alt,substr(mb_convert_encoding($oProjativ->descricao, 'ISO-8859-1', 'UTF-8'), 0, 63),"TBL",0,"L",0);
                    $pdf->cell(100,$alt,substr(mb_convert_encoding($oProjativ->finalidade, 'ISO-8859-1', 'UTF-8'), 0, 63),"TBL",0,"L",0);
                    $pdf->cell(60,$alt,$oProjativ->unidade,"TBLR",1,"C",0);
                    $pdf->cell(30,$alt,$oProjativ->descrunidade,"TBL",0,"C",0);
                    $pdf->cell(30,$alt,$oProjativ->valorunidade,"TBL",0,"C",0);
                    $pdf->cell(40,$alt,substr(mb_convert_encoding($oProjativ->produto, 'ISO-8859-1', 'UTF-8'), 0, 22),"TBL",0,"C",0);
                    $pdf->cell(79,$alt,substr(mb_convert_encoding($oProjativ->especproduto, 'ISO-8859-1', 'UTF-8'), 0, 50),"TBL",0,"L",0);
                    $pdf->cell(23,$alt,$aTipoAcao[$oProjativ->tipoacao],"TBL",0,"C",0);
                    $pdf->cell(40,$alt,$aFormaImplementacao[$oProjativ->formaimplementacao],"TBL",0,"C",0);
                    $pdf->cell(38,$alt,db_formatar($oProjativ->metafisica, 'f'),"TBLR",1,"C",0);
                    $pdf->ln();
                }
            }
        }

        if (in_array(3, $aAuditorias)) {

            if ($oParam->valorminimo === '') {
                $pdf->addpage();
                $pdf->setfont('arial','b',10);
                $pdf->cell(50, 6, "Auditoria de PPA: Dotaчѕes Inferiores a valor");
                $pdf->ln();
                $pdf->cell(50, 6, "Nenhum valor inserido");
            } else {
                
                $aAuditoriaDotacao = $ppadotacaoService->auditoriaPpa($oParam->ppaLei, $oParam->ppaAno, $oParam->ppaVersao, false, $oParam->valorminimo);

                if ($aAuditoriaDotacao['status']) {

                    $lCabecalho = true;

                    foreach ($aAuditoriaDotacao['dados'] as $oDotacao) {
                        if($pdf->gety()>$pdf->h-30 || $lCabecalho){

                            $pdf->addpage();
                            
                            if ($lCabecalho) {
                                $pdf->setfont('arial','b',10);
                                $pdf->cell(50, 6, "Auditoria de PPA: Dotaчѕes Inferiores a R$".db_formatar($oParam->valorminimo, 'f'));
                                $pdf->ln();
                            }

                            $pdf->setfont('arial','b',7);
                            
                            $pdf->cell(28,$alt,"Dotaчуo","TBL",0,"C",0);
                            $pdf->cell(28,$alt,"Orgуo","TBL",0,"C",0);
                            $pdf->cell(28,$alt,"Unidade","TBL",0,"C",0);
                            $pdf->cell(28,$alt,"Funчуo","TBL",0,"C",0);
                            $pdf->cell(28,$alt,"Subfunчуo","TBL",0,"C",0);
                            $pdf->cell(28,$alt,"Programa","TBL",0,"C",0);
                            $pdf->cell(28,$alt,"Proj/Ativ","TBL",0,"C",0);
                            $pdf->cell(28,$alt,"Elemento","TBL",0,"C",0);
                            $pdf->cell(28,$alt,"Recurso","TBL",0,"C",0);
                            $pdf->cell(28,$alt,"Valor","TBLR",0,"C",0);
                            $pdf->ln();
                            $pdf->setfont('arial','',7);
                            $lCabecalho = false;
                        }

                        $pdf->cell(28,$alt,$oDotacao->dotacao,"TBL",0,"C",0);
                        $pdf->cell(28,$alt,$oDotacao->orgao,"TBL",0,"C",0);
                        $pdf->cell(28,$alt,$oDotacao->unidade,"TBL",0,"C",0);
                        $pdf->cell(28,$alt,$oDotacao->funcao,"TBL",0,"C",0);
                        $pdf->cell(28,$alt,$oDotacao->subfuncao,"TBL",0,"C",0);
                        $pdf->cell(28,$alt,$oDotacao->programa,"TBL",0,"C",0);
                        $pdf->cell(28,$alt,$oDotacao->projativ,"TBL",0,"C",0);
                        $pdf->cell(28,$alt,$oDotacao->elemento,"TBL",0,"C",0);
                        $pdf->cell(28,$alt,$oDotacao->recurso,"TBL",0,"C",0);
                        $pdf->cell(28,$alt,db_formatar($oDotacao->valor, 'f'),"TBLR",1,"C",0);
                    }
                }
            }
        }

        if (in_array(4, $aAuditorias)) {
            
            $aAuditoriaDotacao = $ppadotacaoService->auditoriaPpa($oParam->ppaLei, $oParam->ppaAno, $oParam->ppaVersao, true);
            
            if ($aAuditoriaDotacao['status']) {

                $lCabecalho = true;

                foreach ($aAuditoriaDotacao['dados'] as $oDotacao) {
                    if($pdf->gety()>$pdf->h-30 || $lCabecalho){

                        $pdf->addpage();
                        
                        if ($lCabecalho) {
                            $pdf->setfont('arial','b',10);
                            $pdf->cell(50, 6, "Auditoria de PPA: Dotaчѕes com fonte de Superсvit");
                            $pdf->ln();
                        }

                        $pdf->setfont('arial','b',7);
                        
                        $pdf->cell(28,$alt,"Dotaчуo","TBL",0,"C",0);
                        $pdf->cell(28,$alt,"Orgуo","TBL",0,"C",0);
                        $pdf->cell(28,$alt,"Unidade","TBL",0,"C",0);
                        $pdf->cell(28,$alt,"Funчуo","TBL",0,"C",0);
                        $pdf->cell(28,$alt,"Subfunчуo","TBL",0,"C",0);
                        $pdf->cell(28,$alt,"Programa","TBL",0,"C",0);
                        $pdf->cell(28,$alt,"Proj/Ativ","TBL",0,"C",0);
                        $pdf->cell(28,$alt,"Elemento","TBL",0,"C",0);
                        $pdf->cell(28,$alt,"Recurso","TBL",0,"C",0);
                        $pdf->cell(28,$alt,"Valor","TBLR",0,"C",0);
                        $pdf->ln();
                        $pdf->setfont('arial','',7);
                        $lCabecalho = false;
                    }

                    $pdf->cell(28,$alt,$oDotacao->dotacao,"TBL",0,"C",0);
                    $pdf->cell(28,$alt,$oDotacao->orgao,"TBL",0,"C",0);
                    $pdf->cell(28,$alt,$oDotacao->unidade,"TBL",0,"C",0);
                    $pdf->cell(28,$alt,$oDotacao->funcao,"TBL",0,"C",0);
                    $pdf->cell(28,$alt,$oDotacao->subfuncao,"TBL",0,"C",0);
                    $pdf->cell(28,$alt,$oDotacao->programa,"TBL",0,"C",0);
                    $pdf->cell(28,$alt,$oDotacao->projativ,"TBL",0,"C",0);
                    $pdf->cell(28,$alt,$oDotacao->elemento,"TBL",0,"C",0);
                    $pdf->cell(28,$alt,$oDotacao->recurso,"TBL",0,"C",0);
                    $pdf->cell(28,$alt,db_formatar($oDotacao->valor, 'f'),"TBLR",1,"C",0);
                }
            }
        }

        $pdf->Output();
    break;
}

?>