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
    $db_filtro = ' o70_instit in (' . str_replace('-', ', ', $oGet->instit) . ')';
    $result = db_receitasaldo(11, 1, 3, true, $db_filtro, $ano, "{$ano}-01-01", "{$ano}-12-31");

    while ($ln = pg_fetch_array($result)) {
        if ($ln["o70_codrec"] != 0) {
            // ( - ) Transferências da União relativas ao vencimento dos agentes comunitários de saúde e de combate às endemias (CF, art. 198, §11) (VII)
            if ((substr($ln["o70_codigo"], 0, 4) == 1604) and (substr($ln["o57_fonte"], 0, 4) == 4171 or in_array(substr($ln["o57_fonte"], 0, 6), array(491171, 492171, 493171, 496171, 498171, 499171)))) {
                $transferenciaUniao += $ln["saldo_inicial"];
            }

            // ( - ) Transferências obrigatórias da União relativas às emendas de bancada (art. 166, § 16, da CF) (VI)
            $transferenciaEmendaBancada = 0;

            // Dedução de Receita para Formação do FUNDEB 
            if ((substr($ln["o57_fonte"], 0, 3) == 495 and substr($ln["o70_codigo"], 0, 1) == 1)) {
                $deducaoFundeb += abs($ln["saldo_inicial"]);
            }

            // Rendimentos de Aplicações de Recursos Previdenciários 
            if (substr($ln["o57_fonte"], 0, 7) == 4132104 or in_array(substr($ln["o57_fonte"], 0, 9), array(491132104, 492132104, 493132104, 496132104, 498132104, 499132104))) {
                $rendimentoAplicacaoPrevidenciario += $ln["saldo_inicial"];
            }

            // Compensações Financ. entre Regimes Previdência 
            if ((substr($ln["o57_fonte"], 0, 7) == 4199903 or in_array(substr($ln["o57_fonte"], 0, 9), array(491199903, 492199903, 493199903, 496199903, 498199903, 499199903)))) {
                $compensacaoRegimePrevidencia += $ln["saldo_inicial"];
            }

            // Contrib. do Servidor para o Plano de Previdência 
            if ((substr($ln["o57_fonte"], 0, 5) == 41215 or in_array(substr($ln["o57_fonte"], 0, 7), array(4911215, 4921215, 4931215, 4961215, 4981215, 4991215)))) {
                $contribuicaoServidorPrevidencia += $ln["saldo_inicial"];
            }

            // Outras Receitas Correntes 
            if ((substr($ln["o57_fonte"], 0, 3) == 419 or in_array(substr($ln["o57_fonte"], 0, 5), array(49119, 49219, 49319, 49619, 49819, 49919))) and substr($ln["o70_codigo"], 0, 1) == 1) {
                $outrasReceitasCorrente += $ln["saldo_inicial"];
            }

            // Outras Transferencias Correntes 
            if ((substr($ln["o57_fonte"], 0, 3) == 417 or in_array(substr($ln["o57_fonte"], 0, 5), array(49117, 49217, 49317, 49617, 49817, 49917))) and substr($ln["o70_codigo"], 0, 1) == 1) {
                $outrasTransacoesCorrente += $ln["saldo_inicial"];
            }

            if ((
                substr($ln["o57_fonte"], 0, 5) == 41715
                or
                in_array(substr($ln["o57_fonte"], 0, 9), array(499175150, 498175150, 496175150, 493175150, 492175150, 491175150))
                or
                in_array(substr($ln["o57_fonte"], 0, 7), array(4175150, 4911715, 4921715, 4931715, 4961715, 4981715, 4991715))
            ) and substr($ln["o70_codigo"], 0, 1) == 1) {
                $outrasTransacoesCorrente -= $ln["saldo_inicial"];
                $transferenciaFundeb += $ln["saldo_inicial"];
            }

            // Transferencia LC
            if ((
                in_array(substr($ln["o57_fonte"], 0, 9), array(499172152, 498172152, 496172152, 493172152, 492172152, 491172152))
                or
                in_array(substr($ln["o57_fonte"], 0, 7), array(4172152))
            ) and substr($ln["o70_codigo"], 0, 1) == 1) {
                $outrasTransacoesCorrente -= $ln["saldo_inicial"];
                $tranferenciaLC += $ln["saldo_inicial"];
            }

            // Cota ITR
            if ((
                in_array(substr($ln["o57_fonte"], 0, 9), array(491171152, 492171152, 493171152, 496171152, 498171152, 499171152))
                or
                in_array(substr($ln["o57_fonte"], 0, 7), array(4171152))
            ) and substr($ln["o70_codigo"], 0, 1) == 1) {
                $outrasTransacoesCorrente -= $ln["saldo_inicial"];
                $transfercotaITRenciaEducacao += $ln["saldo_inicial"];
            }

            // Cota IPVA
            if ((
                in_array(substr($ln["o57_fonte"], 0, 9), array(491172151, 492172151, 493172151, 496172151, 498172151, 499172151))
                or
                in_array(substr($ln["o57_fonte"], 0, 7), array(4172151))
            ) and substr($ln["o70_codigo"], 0, 1) == 1) {
                $outrasTransacoesCorrente -= $ln["saldo_inicial"];
                $cotaIPVA += $ln["saldo_inicial"];
            }

            // Cota ICMS
            if ((
                in_array(substr($ln["o57_fonte"], 0, 9), array(491172150, 492172150, 493172150, 496172150, 498172150, 499172150))
                or
                in_array(substr($ln["o57_fonte"], 0, 7), array(4172150))
            ) and substr($ln["o70_codigo"], 0, 1) == 1) {
                $outrasTransacoesCorrente -= $ln["saldo_inicial"];
                $cotaICMS += $ln["saldo_inicial"];
            }

            // Cota FPM
            if ((
                in_array(substr($ln["o57_fonte"], 0, 9), array(491171151, 492171151, 493171151, 496171151, 498171151, 499171151))
                or
                in_array(substr($ln["o57_fonte"], 0, 7), array(4171151))
            ) and substr($ln["o70_codigo"], 0, 1) == 1) {
                $outrasTransacoesCorrente -= $ln["saldo_inicial"];
                $cotaFPM += $ln["saldo_inicial"];
            }

            // Receita de Serviços
            if ((
                in_array(substr($ln["o57_fonte"], 0, 5), array(49116, 49216, 49316, 49616, 49816, 49916))
                or
                in_array(substr($ln["o57_fonte"], 0, 3), array(416))
            ) and substr($ln["o70_codigo"], 0, 1) == 1) {
                $receitaServicos += $ln["saldo_inicial"];
            }

            // Receita de Industrial
            if ((
                in_array(substr($ln["o57_fonte"], 0, 5), array(49115, 49215, 49315, 49615, 49815, 49915))
                or
                in_array(substr($ln["o57_fonte"], 0, 3), array(415))
            ) and substr($ln["o70_codigo"], 0, 1) == 1) {
                $receitaIndustrial += $ln["saldo_inicial"];
            }

            // Receita de Agropecuaria
            if ((
                in_array(substr($ln["o57_fonte"], 0, 5), array(49114, 49214, 49314, 49614, 49814, 49914))
                or
                in_array(substr($ln["o57_fonte"], 0, 3), array(414))
            ) and substr($ln["o70_codigo"], 0, 1) == 1) {
                $receitaAgropecuaria += $ln["saldo_inicial"];
            }

            // Receita de Agropecuaria
            if ((
                in_array(substr($ln["o57_fonte"], 0, 5), array(49113, 49213, 49313, 49613, 49813, 49913))
                or
                in_array(substr($ln["o57_fonte"], 0, 3), array(413))
            ) and substr($ln["o70_codigo"], 0, 1) == 1) {
                $outrasPatrimonial += $ln["saldo_inicial"];
            }

            // Rendimento de Aplicação Financeira
            if ((
                in_array(substr($ln["o57_fonte"], 0, 5), array(41321))
                or
                in_array(substr($ln["o57_fonte"], 0, 7), array(4132999, 4991321, 4981321, 4961321, 4931321, 4921321, 4911321))
                or
                in_array(substr($ln["o57_fonte"], 0, 9), array(499132999, 498132999, 496132999, 493132999, 492132999, 491132999))
            ) and substr($ln["o70_codigo"], 0, 1) == 1) {
                $rendimentos += $ln["saldo_inicial"];
                $outrasPatrimonial -= $ln["saldo_inicial"];
            }

            // Contribuições
            if ((
                in_array(substr($ln["o57_fonte"], 0, 5), array(49112, 49212, 49312, 49612, 49812, 49912))
                or
                in_array(substr($ln["o57_fonte"], 0, 3), array(412))
            ) and substr($ln["o70_codigo"], 0, 1) == 1) {
                $contribuicoes += $ln["saldo_inicial"];
            }

            // Outros Impostos, Taxas e Contribuições de Melhoria
            if ((
                in_array(substr($ln["o57_fonte"], 0, 5), array(49111, 49211, 49311, 49611, 49811, 49911))
                or
                in_array(substr($ln["o57_fonte"], 0, 3), array(411))
            ) and substr($ln["o70_codigo"], 0, 1) == 1) {
                $outrosImpostos += $ln["saldo_inicial"];
            }

            // IRRF
            if ((
                in_array(substr($ln["o57_fonte"], 0, 9), array(491111303, 492111303, 493111303, 496111303, 498111303, 499111303))
                or
                in_array(substr($ln["o57_fonte"], 0, 7), array(4111303))
            ) and substr($ln["o70_codigo"], 0, 1) == 1) {
                $outrosImpostos -= $ln["saldo_inicial"];
                $irrf += $ln["saldo_inicial"];
            }

            // ITBI
            if ((
                in_array(substr($ln["o57_fonte"], 0, 9), array(491111253, 492111253, 493111253, 496111253, 498111253, 499111253))
                or
                in_array(substr($ln["o57_fonte"], 0, 7), array(4111253))
            ) and substr($ln["o70_codigo"], 0, 1) == 1) {
                $outrosImpostos -= $ln["saldo_inicial"];
                $itbi += $ln["saldo_inicial"];
            }

            // ISS
            if ((
                in_array(substr($ln["o57_fonte"], 0, 9), array(491111451, 492111451, 493111451, 496111451, 498111451, 499111451))
                or
                in_array(substr($ln["o57_fonte"], 0, 7), array(4111451))
            ) and substr($ln["o70_codigo"], 0, 1) == 1) {
                $outrosImpostos -= $ln["saldo_inicial"];
                $iss += $ln["saldo_inicial"];
            }

            // IPTU
            if ((
                in_array(substr($ln["o57_fonte"], 0, 9), array(491111250, 492111250, 493111250, 496111250, 498111250, 499111250))
                or
                in_array(substr($ln["o57_fonte"], 0, 7), array(4111250))
            ) and substr($ln["o70_codigo"], 0, 1) == 1) {
                $outrosImpostos -= $ln["saldo_inicial"];
                $iptu += $ln["saldo_inicial"];
            }
        }
    }
} catch (\Exception $e) {
    $sErro = $e->getMessage();
    db_redireciona('db_erros.php?fechar=true&db_erro=' . $sErro);
}

$sTitulo = "DEMONSTRATIVO DA PREVISÃO DA RECEITA CORRENTE LÍQUIDA";
$sSubTitulo = "(LRF, ART. 53, INCISO I)";
$head2 = $sTitulo;
$head3 = "";
// $head4 = "";
$head4 = "LEI ORÇAMENTÁRIA ANUAL DE $ano";

$pdf = new PDF();
$pdf->Open();
$pdf->showPageFooter(false);
$pdf->setfillcolor(235);
$pdf->setfont('arial', 'b', 8);
$troca = 1;
$alt = 4;
$total = 0;
$tota2 = 0;
$tota3 = 0;

$pagina = 1;

if ($pdf->gety() > $pdf->h - 30 || $pagina == 1) {
    $pagina = 0;
    $pdf->addpage();
    $pdf->setfont('arial', 'b', 7);
    $pdf->ln(2);
    //$pdf->cell(190, $alt, $sTitulo, 0, 1, "C", 0);
    $pdf->MultiCell(190, $alt, $sTitulo, 0, "C", 0);
    $pdf->cell(190, $alt, $sSubTitulo, 0, 1, "C", 0);
    $pdf->ln(5);
    $pdf->cell(170, $alt, "DESCRIÇÃO", 0, 0, "L", 0);
    $pdf->cell(20, $alt, "VALOR", 0, 1, "C", 0);
    $pdf->cell(0, $alt, '', "T", 1, "C", 0);
    $pdf->setfont('arial', '', 7);
}

$impostos = $iptu + $iss + $itbi + $irrf + $outrosImpostos;
$transferenciaCorrente = $cotaFPM + $cotaICMS + $cotaIPVA + $transfercotaITRenciaEducacao + $tranferenciaLC + $transferenciaFundeb + $outrasTransacoesCorrente;
$receitaPatrimonial = $rendimentos + $outrasPatrimonial;
$receitaCorrenteLiquida = $transferenciaCorrente + $outrasReceitasCorrente + $receitaPatrimonial + $contribuicoes + $impostos + $receitaServicos + $receitaIndustrial + $receitaAgropecuaria;

$pdf->cell(160, $alt, "RECEITAS CORRENTES (I) ", 0, 0, "L", 0);
$pdf->cell(30, $alt, db_formatar(($receitaCorrenteLiquida), 'f'), 0, 1, "R", 0);
$pdf->cell(0, $alt, '', "T", 1, "C", 0);

$pdf->cell(160, $alt, "IMPOSTOS, TAXAS E CONTRIBUIÇÕES DE MELHORIA", 0, 0, "L", 0);
$pdf->cell(30, $alt, db_formatar(($impostos), 'f'), 0, 1, "R", 0);

$pdf->cell(160, $alt, "   IPTU", 0, 0, "L", 0);
$pdf->cell(30, $alt, db_formatar($iptu, 'f'), 0, 1, "R", 0);

$pdf->cell(160, $alt, "   ISS", 0, 0, "L", 0);
$pdf->cell(30, $alt, db_formatar(($iss), 'f'), 0, 1, "R", 0);

$pdf->cell(160, $alt, "   ITBI", 0, 0, "L", 0);
$pdf->cell(30, $alt, db_formatar(($itbi), 'f'), 0, 1, "R", 0);

$pdf->cell(160, $alt, "   IRRF", 0, 0, "L", 0);
$pdf->cell(30, $alt, db_formatar(($irrf), 'f'), 0, 1, "R", 0);

$pdf->cell(160, $alt, "   OUTROS IMPOSTOS, TAXAS E CONTRIBUICOES DE MELHORIA", 0, 0, "L", 0);
$pdf->cell(30, $alt, db_formatar(($outrosImpostos), 'f'), 0, 1, "R", 0);

$pdf->cell(160, $alt, "CONTRIBUIÇÕES", 0, 0, "L", 0);
$pdf->cell(30, $alt, db_formatar(($contribuicoes), 'f'), 0, 1, "R", 0);

$pdf->cell(160, $alt, "RECEITA PATRIMONIAL", 0, 0, "L", 0);
$pdf->cell(30, $alt, db_formatar(($receitaPatrimonial), 'f'), 0, 1, "R", 0);

$pdf->cell(160, $alt, "   RENDIMENTOS DE APLICAÇÃO FINANCEIRA", 0, 0, "L", 0);
$pdf->cell(30, $alt, db_formatar(($rendimentos), 'f'), 0, 1, "R", 0);

$pdf->cell(160, $alt, "   OUTRAS RECEITAS PATRIMONAIS", 0, 0, "L", 0);
$pdf->cell(30, $alt, db_formatar(($outrasPatrimonial), 'f'), 0, 1, "R", 0);

$pdf->cell(160, $alt, "RECEITA AGROPECUÁRIA", 0, 0, "L", 0);
$pdf->cell(30, $alt, db_formatar(($receitaAgropecuaria), 'f'), 0, 1, "R", 0);

$pdf->cell(160, $alt, "RECEITA INDUSTRIAL", 0, 0, "L", 0);
$pdf->cell(30, $alt, db_formatar(($receitaIndustrial), 'f'), 0, 1, "R", 0);

$pdf->cell(160, $alt, "RECEITA DE SERVIÇOS", 0, 0, "L", 0);
$pdf->cell(30, $alt, db_formatar(($receitaServicos), 'f'), 0, 1, "R", 0);

$pdf->cell(160, $alt, "TRANSFERÊNCIAS CORRENTES", 0, 0, "L", 0);
$pdf->cell(30, $alt, db_formatar(($transferenciaCorrente), 'f'), 0, 1, "R", 0);

$pdf->cell(160, $alt, "   COTA-PARTE DO FPM", 0, 0, "L", 0);
$pdf->cell(30, $alt, db_formatar(($cotaFPM), 'f'), 0, 1, "R", 0);

$pdf->cell(160, $alt, "   COTA-PARTE DO ICMS", 0, 0, "L", 0);
$pdf->cell(30, $alt, db_formatar(($cotaICMS), 'f'), 0, 1, "R", 0);

$pdf->cell(160, $alt, "   COTA-PARTE DO IPVA", 0, 0, "L", 0);
$pdf->cell(30, $alt, db_formatar(($cotaIPVA), 'f'), 0, 1, "R", 0);

$pdf->cell(160, $alt, "   COTA-PARTE DO ITR", 0, 0, "L", 0);
$pdf->cell(30, $alt, db_formatar(($transfercotaITRenciaEducacao), 'f'), 0, 1, "R", 0);

$pdf->cell(160, $alt, "   TRANSFERÊNCIAS DA LC Nº 61/1989", 0, 0, "L", 0);
$pdf->cell(30, $alt, db_formatar(($tranferenciaLC), 'f'), 0, 1, "R", 0);

$pdf->cell(160, $alt, "   TRANSFERÊNCIAS DO FUNDEB", 0, 0, "L", 0);
$pdf->cell(30, $alt, db_formatar(($transferenciaFundeb), 'f'), 0, 1, "R", 0);

$pdf->cell(160, $alt, "   OUTRAS TRANSFERÊNCIAS CORRENTES", 0, 0, "L", 0);
$pdf->cell(30, $alt, db_formatar(($outrasTransacoesCorrente), 'f'), 0, 1, "R", 0);

$pdf->cell(160, $alt, "OUTRAS RECEITAS CORRENTES", 0, 0, "L", 0);
$pdf->cell(30, $alt, db_formatar(($outrasReceitasCorrente), 'f'), 0, 1, "R", 0);

$pdf->cell(0, $alt, '', "T", 1, "C", 0);

$deducoesII = $contribuicaoServidorPrevidencia + $compensacaoRegimePrevidencia + $rendimentoAplicacaoPrevidenciario + $deducaoFundeb;
$pdf->cell(160, $alt, "DEDUÇÕES (II)", 0, 0, "L", 0);
$pdf->cell(30, $alt, db_formatar(($deducoesII), 'f'), 0, 1, "R", 0);

$pdf->cell(0, $alt, '', "T", 1, "C", 0);

$pdf->cell(160, $alt, "CONTRIB. DO SERVIDOR PARA O PLANO DE PREVIDÊNCIA", 0, 0, "L", 0);
$pdf->cell(30, $alt, db_formatar(($contribuicaoServidorPrevidencia), 'f'), 0, 1, "R", 0);

$pdf->cell(160, $alt, "COMPENSAÇÕES FINANC. ENTRE REGIMES PREVIDÊNCIA", 0, 0, "L", 0);
$pdf->cell(30, $alt, db_formatar(($compensacaoRegimePrevidencia), 'f'), 0, 1, "R", 0);

$pdf->cell(160, $alt, "RENDIMENTOS DE APLICAÇÕES DE RECURSOS PREVIDENCIÁRIOS ", 0, 0, "L", 0);
$pdf->cell(30, $alt, db_formatar(($rendimentoAplicacaoPrevidenciario), 'f'), 0, 1, "R", 0);

$pdf->cell(160, $alt, "DEDUÇÃO DE RECEITA PARA FORMAÇÃO DO FUNDEB ", 0, 0, "L", 0);
$pdf->cell(30, $alt, db_formatar(($deducaoFundeb), 'f'), 0, 1, "R", 0);

$pdf->cell(0, $alt, '', "T", 1, "C", 0);

$receitaIII = $receitaCorrenteLiquida - $deducoesII;

$pdf->cell(160, $alt, "RECEITA CORRENTE LÍQUIDA (III) = (I - II) ", 0, 0, "L", 0);
$pdf->cell(30, $alt, db_formatar(($receitaIII), 'f'), 0, 1, "R", 0);

$pdf->cell(0, $alt, '', "T", 1, "C", 0);

$transferenciaEmendaIndividual = 0;

$pdf->cell(160, $alt, "( - ) TRANSFERÊNCIAS OBRIGATÓRIAS DA UNIÃO RELATIVAS ÀS EMENDAS INDIVIDUAIS (ART. 166-A, § 1º, DA CF) (IV)", 0, 0, "L", 0);
$pdf->cell(30, $alt, db_formatar(($transferenciaEmendaIndividual), 'f'), 0, 1, "R", 0);

$pdf->cell(0, $alt, '', "T", 1, "C", 0);

$receitaV = $receitaIII - $transferenciaEmendaIndividual;
$pdf->setfont('arial', 'b', 7);
$pdf->cell(160, $alt, "RECEITA CORRENTE LÍQUIDA AJUSTADA PARA CÁLCULO DOS LIMITES DE ENDIVIDAMENTO (V) = (III - IV)", 0, 0, "L", 0);
$pdf->cell(30, $alt, db_formatar(($receitaV), 'f'), 0, 1, "R", 0);
$pdf->setfont('arial', '', 7);
$pdf->cell(0, $alt, '', "T", 1, "C", 0);

$pdf->cell(160, $alt, "( - ) TRANSFERÊNCIAS OBRIGATÓRIAS DA UNIÃO RELATIVAS ÀS EMENDAS DE BANCADA (ART. 166, § 16, DA CF) (VI)", 0, 0, "L", 0);
$pdf->cell(30, $alt, db_formatar(($transferenciaEmendaBancada), 'f'), 0, 1, "R", 0);

$pdf->cell(0, $alt, '', "T", 1, "C", 0);

$pdf->cell(160, $alt, "( - ) TRANSFERÊNCIAS DA UNIÃO RELATIVAS AO VENCIMENTO DOS AGENTES COMUNITÁRIOS DE SAÚDE E DE COMBATE ÀS ", 0, 0, "L", 0);
$pdf->cell(30, $alt, db_formatar(($transferenciaUniao), 'f'), 0, 1, "R", 0);
$pdf->cell(160, $alt, "ENDEMIAS (CF, ART. 198, §11) (VII) ", 0, 0, "L", 0);
$pdf->cell(30, $alt, "", 0, 1, "R", 0);

$pdf->cell(0, $alt, '', "T", 1, "C", 0);

$outrasDeducoesVIII = 0;
$pdf->cell(160, $alt, "( - ) OUTRAS DEDUÇÕES CONSTITUCIONAIS OU LEGAIS (VIII)", 0, 0, "L", 0);
$pdf->cell(30, $alt, db_formatar(($outrasDeducoesVIII), 'f'), 0, 1, "R", 0);

$pdf->cell(0, $alt, '', "T", 1, "C", 0);

$receitaCorrenteLiquidaIX = $receitaV - $transferenciaEmendaBancada - $transferenciaUniao - $outrasDeducoesVIII;

$pdf->cell(160, $alt, "RECEITA CORRENTE LÍQUIDA AJUSTADA PARA CÁLCULO DOS LIMITES DA DESPESA COM PESSOAL (IX) = (V - VI - VII - VIII)", 0, 0, "L", 0);
$pdf->cell(30, $alt, db_formatar(($receitaCorrenteLiquidaIX), 'f'), 0, 1, "R", 0);
$pdf->cell(0, $alt, '', "T", 1, "C", 0);
$pdf->Output();
