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

    $receitaIPTU = 0;
    $receitaITBI = 0;
    $receitaISS = 0;
    $receitaIRRF = 0;
    $receitaITR = 0;
    $receitaTransferencias = 0;
    $valorAplicacao = 0;
    $auxilio = 0;
    $receitaFundeb = 0;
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
                in_array(substr($ln["o57_fonte"], 0, 3), array(4132999, 4991321, 4981321, 4961321, 4931321, 4921321, 4911321))
                or
                in_array(substr($ln["o57_fonte"], 0, 9), array(499132999, 498132999, 496132999, 493132999, 492132999, 491132999))
            ) and substr($ln["o70_codigo"], 0, 1) == 1) {
                $rendimentosRCL += $ln["saldo_inicial"];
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


        if ((substr($ln["o57_fonte"], 0, 7) == 4175150 or in_array(substr($ln["o57_fonte"], 0, 9), array(491175150, 492175150, 493175150, 496175150, 498175150, 499175150))) and substr($ln["o70_codigo"], 0, 1) == 1) {
            $transferenciaEducacao += $ln["saldo_inicial"];
        }

        if ((substr($ln["o57_fonte"], 0, 5) == 41321 or in_array(substr($ln["o57_fonte"], 0, 7), array(4911321, 4921321, 4931321, 4961321, 4981321, 4991321))) and substr($ln["o70_codigo"], 0, 4) == 1540) {
            $rendimentos += $ln["saldo_inicial"];
        }

        if ((substr($ln["o57_fonte"], 0, 7) == 4192251 or in_array(substr($ln["o57_fonte"], 0, 9), array(491192251, 492192251, 493192251, 496192251, 498192251, 499192251))) and substr($ln["o70_codigo"], 0, 4) == 1540) {
            $ressarcimento += $ln["saldo_inicial"];
        }

        if ((substr($ln["o57_fonte"], 0, 7) == 4171551 or in_array(substr($ln["o57_fonte"], 0, 9), array(491171551, 492171551, 493171551, 496171551, 498171551, 499171551))) and substr($ln["o70_codigo"], 0, 1) == 1) {
            $transferenciaVaaf += $ln["saldo_inicial"];
        }

        if ((substr($ln["o57_fonte"], 0, 5) == 41321 or in_array(substr($ln["o57_fonte"], 0, 7), array(4911321, 4921321, 4931321, 4961321, 4981321, 4991321))) and substr($ln["o70_codigo"], 0, 4) == 1541) {
            $rendimentoVaaf += $ln["saldo_inicial"];
        }

        if ((substr($ln["o57_fonte"], 0, 7) == 4192251 or in_array(substr($ln["o57_fonte"], 0, 9), array(491192251, 492192251, 493192251, 496192251, 498192251, 499192251))) and substr($ln["o70_codigo"], 0, 4) == 1541) {
            $ressarcimentoVaaf += $ln["saldo_inicial"];
        }

        if ((substr($ln["o57_fonte"], 0, 7) == 4171550 or in_array(substr($ln["o57_fonte"], 0, 9), array(491171550, 492171550, 493171550, 496171550, 498171550, 499171550))) and substr($ln["o70_codigo"], 0, 1) == 1) {
            $transferenciaVaat += $ln["saldo_inicial"];
        }

        if ((substr($ln["o57_fonte"], 0, 5) == 41321 or in_array(substr($ln["o57_fonte"], 0, 7), array(4911321, 4921321, 4931321, 4961321, 4981321, 4991321))) and substr($ln["o70_codigo"], 0, 4) == 1542) {
            $rendimentoVaat += $ln["saldo_inicial"];
        }

        if ((substr($ln["o57_fonte"], 0, 7) == 4192251 or in_array(substr($ln["o57_fonte"], 0, 9), array(491192251, 492192251, 493192251, 496192251, 498192251, 499192251))) and substr($ln["o70_codigo"], 0, 4) == 1542) {
            $ressarcimentoVaat += $ln["saldo_inicial"];
        }

        if ((substr($ln["o57_fonte"], 0, 7) == 4171552 or in_array(substr($ln["o57_fonte"], 0, 9), array(491171552, 492171552, 493171552, 496171552, 498171552, 499171552))) and substr($ln["o70_codigo"], 0, 1) == 1) {
            $transferenciaVaar += $ln["saldo_inicial"];
        }

        if ((substr($ln["o57_fonte"], 0, 5) == 41321 or in_array(substr($ln["o57_fonte"], 0, 7), array(4911321, 4921321, 4931321, 4961321, 4981321, 4991321))) and substr($ln["o70_codigo"], 0, 4) == 1543) {
            $rendimentoVaar += $ln["saldo_inicial"];
        }

        if ((substr($ln["o57_fonte"], 0, 7) == 4192251 or in_array(substr($ln["o57_fonte"], 0, 9), array(491192251, 492192251, 493192251, 496192251, 498192251, 499192251))) and substr($ln["o70_codigo"], 0, 4) == 1543) {
            $ressarcimentoVaar += $ln["saldo_inicial"];
        }
    }

    $sele_work = ' w.o58_instit in (' . str_replace('-', ', ', $oGet->instit) . ')';
    $result = db_dotacaosaldo(8, 1, 4, true, $sele_work, $ano, "{$ano}-01-01", "{$ano}-12-31");

    while ($ln = pg_fetch_array($result)) {
        if (substr($ln["o58_elemento"], 0, 3) == 331 and substr($ln["o58_codigo"], 0, 1) == 1) {
            if ($ln["o58_orgao"] == 1) {
                $vencimentosLeg += $ln["saldo_anterior"];
            } else {
                $vencimentosExe += $ln["saldo_anterior"];
            }
        }

        if (substr($ln["o58_codigo"], 0, 1) == 1 and in_array(substr($ln["o58_elemento"], 0, 7), array(3319013, 3319113, 3319513, 3319613, 3319007, 3319107, 3319507, 3319607))) {
            if ($ln["o58_orgao"] == 1) {
                $obrigacoesLeg += $ln["saldo_anterior"];
            } else {
                $obrigacoesExe += $ln["saldo_anterior"];
            }
        }

        if (substr($ln["o58_codigo"], 0, 1) == 1 and in_array(substr($ln["o58_elemento"], 0, 7), array(3319001))) {
            $aposentadoriaExe += $ln["saldo_anterior"];
            if ($ln["o58_orgao"] == 1) {
                $aposentadoriaLeg += $ln["saldo_anterior"];
            }
        }

        if (substr($ln["o58_codigo"], 0, 1) == 1 and in_array(substr($ln["o58_elemento"], 0, 7), array(3319003))) {
            $pensoesExe += $ln["saldo_anterior"];
            if ($ln["o58_orgao"] == 1) {
                $pensoesLeg += $ln["saldo_anterior"];
            }
        }

        if (substr($ln["o58_codigo"], 0, 1) == 1 and in_array(substr($ln["o58_elemento"], 0, 7), array(3339034, 3339134, 3339534, 3339634, 3339334))) {
            $outrasDespesasExe += $ln["saldo_anterior"];
            if ($ln["o58_orgao"] == 1) {
                $outrasDespesasLeg += $ln["saldo_anterior"];
            }
        }

        if (substr($ln["o58_codigo"], 0, 1) == 1 and in_array(substr($ln["o58_elemento"], 0, 7), array(3319094, 3319194, 3319594, 3319694, 3319394))) {
            $indenizacaoExe += $ln["saldo_anterior"];
            if ($ln["o58_orgao"] == 1) {
                $indenizacaoLeg += $ln["saldo_anterior"];
            }
        }
        /*
=SOMASES('Base Despesa'!I:I;'Base Despesa'!H:H;"'1*";'Base Despesa'!G:G;"'3319091*")
+SOMASES('Base Despesa'!I:I;'Base Despesa'!H:H;"'1*";'Base Despesa'!G:G;"'3319191*")
+SOMASES('Base Despesa'!I:I;'Base Despesa'!H:H;"'1*";'Base Despesa'!G:G;"'3319391*")
+SOMASES('Base Despesa'!I:I;'Base Despesa'!H:H;"'1*";'Base Despesa'!G:G;"'3319591*")
+SOMASES('Base Despesa'!I:I;'Base Despesa'!H:H;"'1*";'Base Despesa'!G:G;"'3319691*")

+SOMASES('Base Despesa'!I:I;'Base Despesa'!H:H;"'1800*";'Base Despesa'!G:G;"'3319091*")
+SOMASES('Base Despesa'!I:I;'Base Despesa'!H:H;"'1801*";'Base Despesa'!G:G;"'3319091*")
+SOMASES('Base Despesa'!I:I;'Base Despesa'!H:H;"'1802*";'Base Despesa'!G:G;"'3319091*")
+SOMASES('Base Despesa'!I:I;'Base Despesa'!H:H;"'1803*";'Base Despesa'!G:G;"'3319091*"))-F25
*/
        if (
            (substr($ln["o58_codigo"], 0, 1) == 1 and in_array(substr($ln["o58_elemento"], 0, 7), array(3319091, 3319191, 3319391, 3319591, 3319691)))
        ) {
            if ($ln["o58_orgao"] == 1) {
                $decisaoJudicialLeg += $ln["saldo_anterior"];
            } else {
                $decisaoJudicialExe += $ln["saldo_anterior"];
            }
        }

        if ((substr($ln["o58_codigo"], 0, 4) == 1604 and in_array(substr($ln["o58_elemento"], 0, 7), array(3319091, 3319191, 3319391, 3319591, 3319691)))
            or
            (in_array(substr($ln["o58_codigo"], 0, 4), array(1800, 1801, 1802, 1803)) and in_array(substr($ln["o58_elemento"], 0, 7), array("3319091")))
        ) {
            if ($ln["o58_orgao"] == 1) {
                $decisaoJudicialLeg -= $ln["saldo_anterior"];
            } else {
                $decisaoJudicialExe -= $ln["saldo_anterior"];
            }
        }

        if (
            (substr($ln["o58_codigo"], 0, 1) == 1 and in_array(substr($ln["o58_elemento"], 0, 7), array(3319092, 3319192, 3319392, 3319592, 3319692)))
            or
            (substr($ln["o58_codigo"], 0, 4) == 1604 and in_array(substr($ln["o58_elemento"], 0, 7), array(3319092, 3319192, 3319392, 3319592, 3319692)))
            or
            (in_array(substr($ln["o58_codigo"], 0, 4), array(1800, 1801, 1802, 1803)) and in_array(substr($ln["o58_elemento"], 0, 7), array(3319092)))
        ) {
            if ((substr($ln["o58_codigo"], 0, 4) == 1604 and in_array(substr($ln["o58_elemento"], 0, 7), array(3319092, 3319192, 3319392, 3319592, 3319692)))) {
                if ($ln["o58_orgao"] == 1) {
                    $despesaExericioAnteriosLeg -= $ln["saldo_anterior"];
                } else {
                    $despesaExericioAnteriosExe -= $ln["saldo_anterior"];
                }
            } else {
                if ($ln["o58_orgao"] == 1) {
                    $despesaExericioAnteriosLeg += $ln["saldo_anterior"];
                } else {
                    $despesaExericioAnteriosExe += $ln["saldo_anterior"];
                }
            }
        }

        if (
            (substr($ln["o58_codigo"], 0, 4) == 1605 and in_array(substr($ln["o58_elemento"], 0, 7), array(3339034, 3339134, 3339534, 3339634, 3339334, 3319094, 3319194, 3319594, 3319694, 3319394)))
            or
            (substr($ln["o58_codigo"], 0, 4) == 1605 and in_array(substr($ln["o58_elemento"], 0, 3), array(331)))
        ) {
            if (substr($ln["o58_codigo"], 0, 4) == 1605 and in_array(substr($ln["o58_elemento"], 0, 7), array(3319094))) {
                $parcelaDedutivelExe -= $ln["saldo_anterior"];
                if ($ln["o58_orgao"] == 1) {
                    $parcelaDedutivelLeg -= $ln["saldo_anterior"];
                }
            } else {
                $parcelaDedutivelExe += $ln["saldo_anterior"];
                if ($ln["o58_orgao"] == 1) {
                    $parcelaDedutivelLeg += $ln["saldo_anterior"];
                }
            }
        }

        if (
            (substr($ln["o58_codigo"], 0, 4) == 1604 and in_array(substr($ln["o58_elemento"], 0, 7), array(3339034, 3339134, 3339534, 3339634, 3339334, 3319094, 3319194, 3319594, 3319694, 3319394)))
            or
            (substr($ln["o58_codigo"], 0, 4) == 1604 and in_array(substr($ln["o58_elemento"], 0, 3), array(331)))
        ) {
            if (substr($ln["o58_codigo"], 0, 4) == 1604 and in_array(substr($ln["o58_elemento"], 0, 7), array(3319094))) {

                if ($ln["o58_orgao"] == 1) {
                    $agenteRecursosLeg -= $ln["saldo_anterior"];
                } else {
                    $agenteRecursosExe -= $ln["saldo_anterior"];
                }
            } else {

                if ($ln["o58_orgao"] == 1) {
                    $agenteRecursosLeg += $ln["saldo_anterior"];
                } else {
                    $agenteRecursosExe += $ln["saldo_anterior"];
                }
            }
        }

        if (
            in_array(substr($ln["o58_codigo"], 0, 4), array(1800, 1801, 1802, 1803)) and in_array(substr($ln["o58_elemento"], 0, 7), array(3319092, 3319091, 3319003, 3319001))
        ) {
            if ($ln["o58_orgao"] == 1) {
                $inativoLeg += $ln["saldo_anterior"];
            } else {
                $inativoExe += $ln["saldo_anterior"];
            }
        }
    }
} catch (\Exception $e) {
    $sErro = $e->getMessage();
    db_redireciona('db_erros.php?fechar=true&db_erro=' . $sErro);
}



$sTitulo = "DEMONSTRATIVO DA PREVISÃO DOS GASTOS COM PESSOAL";
$sSubTitulo = "(LEI COMPLEMENTAR Nº101, DE 04/05/2000)";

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
    $pdf->cell(125, $alt, "DESCRIÇÃO", 0, 0, "L", 0);
    $pdf->cell(20, $alt, "EXECUTIVO", 0, 0, "L", 0);
    $pdf->cell(20, $alt, "LEGISLATIVO", 0, 0, "L", 0);
    $pdf->cell(20, $alt, "TOTAL", 0, 1, "C", 0);
    $pdf->cell(0, $alt, '', "T", 1, "C", 0);
    $pdf->setfont('arial', '', 7);
}


$impostos = $iptu + $iss + $itbi + $irrf + $outrosImpostos;
$transferenciaCorrente = $cotaFPM + $cotaICMS + $cotaIPVA + $transfercotaITRenciaEducacao + $tranferenciaLC + $transferenciaFundeb + $outrasTransacoesCorrente;
$receitaPatrimonial = $rendimentosRCL + $outrasPatrimonial;
$receitaCorrenteLiquida = $transferenciaCorrente + $outrasReceitasCorrente + $receitaPatrimonial + $contribuicoes + $impostos + $receitaServicos + $receitaIndustrial + $receitaAgropecuaria;

$deducoesII = $contribuicaoServidorPrevidencia + $compensacaoRegimePrevidencia + $rendimentoAplicacaoPrevidenciario + $deducaoFundeb;
$receitaIII = $receitaCorrenteLiquida - $deducoesII;
$outrasDeducoesVIII = 0;
$receitaV = $receitaIII - $transferenciaEmendaIndividual;
$receitaCorrenteLiquidaIX = $receitaV - $transferenciaEmendaBancada - $transferenciaUniao - $outrasDeducoesVIII;;

$fundeb = $transferenciaEducacao + $rendimentos + $ressarcimento;

$aposentadoriaExe = $aposentadoriaExe - $aposentadoriaLeg;
$pensoesExe = $pensoesExe - $pensoesLeg;

$pessoalInativoExe = $aposentadoriaExe + $pensoesExe;
$pessoalInativoLeg = $aposentadoriaLeg + $pensoesLeg;
$vencimentosLeg = $vencimentosLeg - $obrigacoesLeg - $aposentadoriaLeg - $pensoesLeg;
$vencimentosExe = $vencimentosExe - $pessoalInativoExe - $pessoalInativoLeg - $obrigacoesExe;
$vencimentosLeg = $vencimentosLeg - $pessoalInativoLeg;
$pessoalAtivoExe = $vencimentosExe + $obrigacoesExe;
$pessoalAtivoLeg = $vencimentosLeg + $obrigacoesLeg;

$outrasDespesasExe = $outrasDespesasExe - $outrasDespesasLeg;

$despesaBrutaPessoalExe = $pessoalAtivoExe + $pessoalInativoExe + $outrasDespesasExe;
$despesaBrutaPessoalLeg = $pessoalAtivoLeg + $pessoalInativoLeg + $outrasDespesasLeg;

$pdf->cell(125, $alt, "DESPESA BRUTA COM PESSOAL (I)", 0, 0, "L", 0);
$pdf->cell(20, $alt, db_formatar(($despesaBrutaPessoalExe), 'f'), 0, 0, "R", 0);
$pdf->cell(20, $alt, db_formatar(($despesaBrutaPessoalLeg), 'f'), 0, 0, "R", 0);
$pdf->cell(20, $alt, db_formatar(($despesaBrutaPessoalExe + $despesaBrutaPessoalLeg), 'f'), 0, 1, "R", 0);
$pdf->cell(0, $alt, '', "T", 1, "C", 0);

$pdf->cell(125, $alt, "PESSOAL ATIVO", 0, 0, "L", 0);
$pdf->cell(20, $alt, db_formatar(($pessoalAtivoExe), 'f'), 0, 0, "R", 0);
$pdf->cell(20, $alt, db_formatar(($pessoalAtivoLeg), 'f'), 0, 0, "R", 0);
$pdf->cell(20, $alt, db_formatar(($pessoalAtivoExe + $pessoalAtivoLeg), 'f'), 0, 1, "R", 0);

$pdf->ln(1);

$pdf->cell(125, $alt, "   VENCIMENTOS, VANTAGENS E OUTRAS DESPESAS VARIAVEIS", 0, 0, "L", 0);
$pdf->cell(20, $alt, db_formatar(($vencimentosExe), 'f'), 0, 0, "R", 0);
$pdf->cell(20, $alt, db_formatar(($vencimentosLeg), 'f'), 0, 0, "R", 0);
$pdf->cell(20, $alt, db_formatar(($vencimentosExe + $vencimentosLeg), 'f'), 0, 1, "R", 0);
$pdf->ln(1);
$pdf->cell(125, $alt, "   OBRIGAÇÕES PATRONAIS", 0, 0, "L", 0);
$pdf->cell(20, $alt, db_formatar(($obrigacoesExe), 'f'), 0, 0, "R", 0);
$pdf->cell(20, $alt, db_formatar(($obrigacoesLeg), 'f'), 0, 0, "R", 0);
$pdf->cell(20, $alt, db_formatar(($obrigacoesExe + $obrigacoesLeg), 'f'), 0, 1, "R", 0);
$pdf->ln(1);
$pdf->cell(125, $alt, "PESSOAL INATIVO E PENSIONISTAS", 0, 0, "L", 0);
$pdf->cell(20, $alt, db_formatar(($pessoalInativoExe), 'f'), 0, 0, "R", 0);
$pdf->cell(20, $alt, db_formatar(($pessoalInativoLeg), 'f'), 0, 0, "R", 0);
$pdf->cell(20, $alt, db_formatar(($pessoalInativoExe + $pessoalInativoLeg), 'f'), 0, 1, "R", 0);
$pdf->ln(1);
$pdf->cell(125, $alt, "   APOSENTADORIAS, RESERVA E REFORMAS", 0, 0, "L", 0);
$pdf->cell(20, $alt, db_formatar(($aposentadoriaExe), 'f'), 0, 0, "R", 0);
$pdf->cell(20, $alt, db_formatar(($aposentadoriaLeg), 'f'), 0, 0, "R", 0);
$pdf->cell(20, $alt, db_formatar(($aposentadoriaExe + $aposentadoriaLeg), 'f'), 0, 1, "R", 0);
$pdf->ln(1);
$pdf->cell(125, $alt, "   PENSÕES", 0, 0, "L", 0);
$pdf->cell(20, $alt, db_formatar(($pensoesExe), 'f'), 0, 0, "R", 0);
$pdf->cell(20, $alt, db_formatar(($pensoesLeg), 'f'), 0, 0, "R", 0);
$pdf->cell(20, $alt, db_formatar(($pensoesExe + $pensoesLeg), 'f'), 0, 1, "R", 0);
$pdf->ln(1);
$pdf->cell(125, $alt, "OUTRAS DESPESAS DE PESSOAL DECORRENTES DE CONTRATOS DE TERCEIRIZAÇÃO OU DE", 0, 0, "L", 0);
$pdf->cell(20, $alt, db_formatar(($outrasDespesasExe), 'f'), 0, 0, "R", 0);
$pdf->cell(20, $alt, db_formatar(($outrasDespesasLeg), 'f'), 0, 0, "R", 0);
$pdf->cell(20, $alt, db_formatar(($outrasDespesasExe + $outrasDespesasLeg), 'f'), 0, 1, "R", 0);
$pdf->ln(1);
$pdf->cell(125, $alt, "CONTRATAÇÃO DE FORMA INDIRETA (§ 1º DO ART. 18 DA LRF) ", 0, 0, "L", 0);
$pdf->cell(20, $alt, "", 0, 0, "R", 0);
$pdf->cell(20, $alt, "", 0, 0, "R", 0);
$pdf->cell(20, $alt, "", 0, 1, "R", 0);
$pdf->ln(1);
$pdf->cell(125, $alt, "DESPESA COM PESSOAL NÃO EXECUTADA ORÇAMENTARIAMENTE", 0, 0, "L", 0);
$pdf->cell(20, $alt, db_formatar(($despesaPessoalExe), 'f'), 0, 0, "R", 0);
$pdf->cell(20, $alt, db_formatar(($despesaPessoalLeg), 'f'), 0, 0, "R", 0);
$pdf->cell(20, $alt, db_formatar(($despesaPessoalExe + $despesaPessoalLeg), 'f'), 0, 1, "R", 0);

$pdf->cell(0, $alt, '', "T", 1, "C", 0);

if ($ano < 2034) {
    $anoInicialDeducao = 2024;
    $deducao = (10 - (((int) $ano) - $anoInicialDeducao + 1));
    $parcelaDedutivelExe = ($parcelaDedutivelExe / 10) * $deducao;
    $parcelaDedutivelLeg = ($parcelaDedutivelLeg / 10) * $deducao;
}

$despesasNaoComputadasExe = $indenizacaoExe + $decisaoJudicialExe + $despesaExericioAnteriosExe + $agenteRecursosExe + $parcelaDedutivelExe + $inativoExe + $outrasDeducoesExe;
$despesasNaoComputadasLeg = $indenizacaoLeg + $decisaoJudicialLeg + $despesaExericioAnteriosLeg + $agenteRecursosLeg + $parcelaDedutivelLeg + $inativoLeg + $outrasDeducoesLeg;

$pdf->cell(125, $alt, "DESPESAS NÃO COMPUTADAS (§ 1º do art. 19 da LRF) (II) ", 0, 0, "L", 0);
$pdf->cell(20, $alt, db_formatar(($despesasNaoComputadasExe), 'f'), 0, 0, "R", 0);
$pdf->cell(20, $alt, db_formatar(($despesasNaoComputadasLeg), 'f'), 0, 0, "R", 0);
$pdf->cell(20, $alt, db_formatar(($despesasNaoComputadasExe + $despesasNaoComputadasLeg), 'f'), 0, 1, "R", 0);

$pdf->cell(0, $alt, '', "T", 1, "C", 0);

$pdf->cell(125, $alt, "INDENIZAÇÕES POR DEMISSÃO E INCENTIVOS À DEMISSÃO VOLUNTÁRIA", 0, 0, "L", 0);
$pdf->cell(20, $alt, db_formatar(($indenizacaoExe), 'f'), 0, 0, "R", 0);
$pdf->cell(20, $alt, db_formatar(($indenizacaoLeg), 'f'), 0, 0, "R", 0);
$pdf->cell(20, $alt, db_formatar(($indenizacaoExe + $indenizacaoLeg), 'f'), 0, 1, "R", 0);
$pdf->ln(1);
$pdf->cell(125, $alt, "DECORRENTES DE DECISÃO JUDICIAL DE PERÍODO ANTERIOR AO DA APURAÇÃO", 0, 0, "L", 0);
$pdf->cell(20, $alt, db_formatar(($decisaoJudicialExe), 'f'), 0, 0, "R", 0);
$pdf->cell(20, $alt, db_formatar(($decisaoJudicialLeg), 'f'), 0, 0, "R", 0);
$pdf->cell(20, $alt, db_formatar(($decisaoJudicialExe + $decisaoJudicialLeg), 'f'), 0, 1, "R", 0);
$pdf->ln(1);
$pdf->cell(125, $alt, "DESPESAS DE EXERCÍCIOS ANTERIORES DE PERÍODO ANTERIOR AO DA APURAÇÃO ", 0, 0, "L", 0);
$pdf->cell(20, $alt, db_formatar(($despesaExericioAnteriosExe), 'f'), 0, 0, "R", 0);
$pdf->cell(20, $alt, db_formatar(($despesaExericioAnteriosLeg), 'f'), 0, 0, "R", 0);
$pdf->cell(20, $alt, db_formatar(($despesaExericioAnteriosExe + $despesaExericioAnteriosLeg), 'f'), 0, 1, "R", 0);
$pdf->ln(1);
$pdf->cell(125, $alt, "AGENTES COMUNITÁRIOS DE SAÚDE E DE COMBATE ÀS ENDEMIAS COM RECURSOS VINCULADOS", 0, 0, "L", 0);
$pdf->cell(20, $alt, db_formatar(($agenteRecursosExe), 'f'), 0, 0, "R", 0);
$pdf->cell(20, $alt, db_formatar(($agenteRecursosLeg), 'f'), 0, 0, "R", 0);
$pdf->cell(20, $alt, db_formatar(($agenteRecursosExe + $agenteRecursosLeg), 'f'), 0, 1, "R", 0);
$pdf->ln(1);
$pdf->cell(125, $alt, "PARCELA DEDUTÍVEL REFERENTE AO PISO SALARIAL DO ENFERMEIRO, TÉCNICO DE ENFERMAGEM", 0, 0, "L", 0);
$pdf->cell(20, $alt, db_formatar(($parcelaDedutivelExe), 'f'), 0, 0, "R", 0);
$pdf->cell(20, $alt, db_formatar(($parcelaDedutivelLeg), 'f'), 0, 0, "R", 0);
$pdf->cell(20, $alt, db_formatar(($parcelaDedutivelExe + $parcelaDedutivelLeg), 'f'), 0, 1, "R", 0);
$pdf->ln(1);
$pdf->cell(125, $alt, "AUXILIAR DE ENFERMAGEM E PARTEIRA", 0, 0, "L", 0);
$pdf->cell(20, $alt, "", 0, 0, "R", 0);
$pdf->cell(20, $alt, "", 0, 0, "R", 0);
$pdf->cell(20, $alt, "", 0, 1, "R", 0);
$pdf->ln(1);
$pdf->cell(125, $alt, "INATIVOS E PENSIONISTAS COM RECURSOS VINCULADOS ", 0, 0, "L", 0);
$pdf->cell(20, $alt, db_formatar(($inativoExe), 'f'), 0, 0, "R", 0);
$pdf->cell(20, $alt, db_formatar(($inativoLeg), 'f'), 0, 0, "R", 0);
$pdf->cell(20, $alt, db_formatar(($inativoExe + $inativoLeg), 'f'), 0, 1, "R", 0);
$pdf->ln(1);
$pdf->cell(125, $alt, "OUTRAS DEDUÇÕES CONSTITUCIONAIS OU LEGAIS", 0, 0, "L", 0);
$pdf->cell(20, $alt, db_formatar(($outrasDeducoesExe), 'f'), 0, 0, "R", 0);
$pdf->cell(20, $alt, db_formatar(($outrasDeducoesLeg), 'f'), 0, 0, "R", 0);
$pdf->cell(20, $alt, db_formatar(($outrasDeducoesExe + $outrasDeducoesLeg), 'f'), 0, 1, "R", 0);

$pdf->cell(0, $alt, '', "T", 1, "C", 0);

$despesaLiquidaExe = $despesaBrutaPessoalExe - $despesasNaoComputadasExe;
$despesaLiquidaLeg = $despesaBrutaPessoalLeg - $despesasNaoComputadasLeg;

$pdf->cell(125, $alt, "DESPESA LÍQUIDA COM PESSOAL (III) = (I - II)", 0, 0, "L", 0);
$pdf->cell(20, $alt, db_formatar(($despesaLiquidaExe), 'f'), 0, 0, "R", 0);
$pdf->cell(20, $alt, db_formatar(($despesaLiquidaLeg), 'f'), 0, 0, "R", 0);
$pdf->cell(20, $alt, db_formatar(($despesaLiquidaExe + $despesaLiquidaLeg), 'f'), 0, 1, "R", 0);

$pdf->cell(0, $alt, '', "T", 1, "C", 0);

$receitaRCLExe = $receitaCorrenteLiquidaIX;

$pdf->cell(165, $alt, "RECEITA CORRENTE LÍQUIDA AJUSTADA PARA CÁLCULO DOS LIMITES DA DESPESA COM PESSOAL", 0, 0, "L", 0);
$pdf->cell(20, $alt, db_formatar(($receitaRCLExe), 'f'), 0, 1, "R", 0);

$pdf->cell(0, $alt, '', "T", 1, "C", 0);

$pdf->setfont('arial', 'b', 7);
$pdf->cell(110, $alt, "CÁLCULO DO PERCENTUAL APLICADO POR PODER", 0, 0, "L", 0);
$pdf->cell(25, $alt, "EXECUTIVO (54%)", 0, 0, "L", 0);
$pdf->cell(25, $alt, "LEGISLATIVO (6%)", 0, 0, "L", 0);
$pdf->cell(25, $alt, "TOTAL (60%)", 0, 1, "C", 0);
$pdf->setfont('arial', '', 7);

$pdf->cell(0, $alt, '', "T", 1, "C", 0);

$pdf->cell(110, $alt, "PERMITIDO PELA LEI COMPLEMENTAR 101/2000", 0, 0, "L", 0);
$pdf->cell(25, $alt, db_formatar(($receitaRCLExe * 0.54), 'f'), 0, 0, "R", 0);
$pdf->cell(25, $alt, db_formatar(($receitaRCLExe * 0.06), 'f'), 0, 0, "R", 0);
$pdf->cell(25, $alt, db_formatar(($receitaRCLExe * 0.54) + ($receitaRCLExe * 0.06), 'f'), 0, 1, "R", 0);

$pdf->cell(110, $alt, "TOTAL DA DESPESA COM PESSOAL", 0, 0, "L", 0);
$pdf->cell(25, $alt, db_formatar(($despesaLiquidaExe), 'f'), 0, 0, "R", 0);
$pdf->cell(25, $alt, db_formatar(($despesaLiquidaLeg), 'f'), 0, 0, "R", 0);
$pdf->cell(25, $alt, db_formatar(($despesaLiquidaExe + $despesaLiquidaLeg), 'f'), 0, 1, "R", 0);

$pdf->cell(0, $alt, '', "T", 1, "C", 0);
$pdf->setfont('arial', 'b', 7);
$pdf->cell(110, $alt, "PERCENTUAL APLICADO", 0, 0, "L", 0);
$pdf->cell(25, $alt, db_formatar(($despesaLiquidaExe / $receitaRCLExe * 100), 'f') . "%", 0, 0, "R", 0);
$pdf->cell(25, $alt, db_formatar(($despesaLiquidaLeg / $receitaRCLExe * 100), 'f') . "%", 0, 0, "R", 0);
$pdf->cell(25, $alt, db_formatar(($despesaLiquidaExe / $receitaRCLExe * 100) + ($despesaLiquidaLeg / $receitaRCLExe * 100), 'f') . "%", 0, 1, "R", 0);

$pdf->cell(0, $alt, '', "T", 1, "C", 0);

$pdf->Output();
