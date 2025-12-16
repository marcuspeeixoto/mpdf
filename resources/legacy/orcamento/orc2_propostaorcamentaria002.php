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
require_once 'model/relatorios/Relatorio.php';
include("classes/db_db_docparag_classe.php");

use App\Services\Financeiro\Orcamento\OrcSuplementacaoParametroService;

require_once("libs/db_utils.php");
require_once("std/db_stdClass.php");
require_once("dbforms/db_funcoes.php");
require_once("libs/db_liborcamento.php");
$oGet = db_utils::postMemory($_GET);
parse_str($HTTP_SERVER_VARS['QUERY_STRING']);
db_postmemory($HTTP_POST_VARS);

try {
    $iAno = db_getsession("DB_anousu");

    $orcSuplementacaoParametroService = new OrcSuplementacaoParametroService();
    $orcSuplementacaoParametro = $orcSuplementacaoParametroService->pegarOrcamento($iAno)[0];
    $percentualLimiteLoa = $orcSuplementacaoParametro->o134_percentuallimiteloa;
    $percentualLimiteExcesso = $orcSuplementacaoParametro->o134_percentuallimiteexcesso ? $orcSuplementacaoParametro->o134_percentuallimiteexcesso : 0;
    $percentualLimiteSuperavit = $orcSuplementacaoParametro->o134_percentuallimitesuperavit ? $orcSuplementacaoParametro->o134_percentuallimitesuperavit : 0;

    $clorcreceita = new cl_orcreceita;
    $db_filtro = ' o70_instit in (' . str_replace('-', ', ', $oGet->instit) . ')';
    $result = db_receitasaldo(11, 1, 3, true, $db_filtro, $iAno, "{$iAno}-01-01", "{$iAno}-12-31");

    while ($ln = pg_fetch_array($result)) {
        if ($ln["o57_fonte"] == "400000000000000") {
            $receita += $ln["saldo_inicial"];
        }

        if ($ln["o70_codrec"] != 0) {
            if (in_array(substr($ln["o57_fonte"], 0, 2), array("41", "47", "49"))) {
                $receitaCorrente += $ln["saldo_inicial"];
                $totalB += $ln["saldo_inicial"];
            }

            if (in_array(substr($ln["o57_fonte"], 0, 3), array("411"))) {
                $receitaTributaria += $ln["saldo_inicial"];
                $totalA += $ln["saldo_inicial"];
            }

            if (in_array(substr($ln["o57_fonte"], 0, 3), array("412"))) {
                $receitaContribuicao += $ln["saldo_inicial"];
                $totalA += $ln["saldo_inicial"];
            }

            if (in_array(substr($ln["o57_fonte"], 0, 3), array("413"))) {
                $receitaPatrimonial += $ln["saldo_inicial"];
                $totalA += $ln["saldo_inicial"];
            }

            if (in_array(substr($ln["o57_fonte"], 0, 3), array("414"))) {
                $receitaAgropecuaria += $ln["saldo_inicial"];
                $totalA += $ln["saldo_inicial"];
            }

            if (in_array(substr($ln["o57_fonte"], 0, 3), array("415"))) {
                $receitaIndustrial += $ln["saldo_inicial"];
                $totalA += $ln["saldo_inicial"];
            }

            if (in_array(substr($ln["o57_fonte"], 0, 3), array("416"))) {
                $receitaServico += $ln["saldo_inicial"];
                $totalA += $ln["saldo_inicial"];
            }

            if (in_array(substr($ln["o57_fonte"], 0, 3), array("417"))) {
                $transferenciaCorrente += $ln["saldo_inicial"];
                $totalA += $ln["saldo_inicial"];
            }

            if (in_array(substr($ln["o57_fonte"], 0, 3), array("419"))) {
                $outraReceita += $ln["saldo_inicial"];
                $totalA += $ln["saldo_inicial"];
            }

            if (in_array(substr($ln["o57_fonte"], 0, 2), array("47"))) {
                $intraOrcamentaria += $ln["saldo_inicial"];
                $totalA += $ln["saldo_inicial"];
            }

            if (in_array(substr($ln["o57_fonte"], 0, 4), array(4911, 4921, 4931, 4941, 4951, 4961, 4971, 4981, 4991, 4917, 4927, 4937, 4947, 4957, 4967, 4977, 4987, 4997))) {
                $deducaoCorrente += $ln["saldo_inicial"];
                $totalA += $ln["saldo_inicial"];
            }

            if (in_array(substr($ln["o57_fonte"], 0, 2), array("42", "48"))) {
                $receitaCapital += $ln["saldo_inicial"];
                $totalB += $ln["saldo_inicial"];
            }

            if (in_array(substr($ln["o57_fonte"], 0, 3), array("421"))) {
                $operacaoCredito += $ln["saldo_inicial"];
                $totalA += $ln["saldo_inicial"];
            }

            if (in_array(substr($ln["o57_fonte"], 0, 3), array("422"))) {
                $alienacaoBens += $ln["saldo_inicial"];
                $totalA += $ln["saldo_inicial"];
            }

            if (in_array(substr($ln["o57_fonte"], 0, 3), array("424"))) {
                $transferenciaCapital += $ln["saldo_inicial"];
                $totalA += $ln["saldo_inicial"];
            }

            if (in_array(substr($ln["o57_fonte"], 0, 3), array("429"))) {
                $outraReceitaCapital += $ln["saldo_inicial"];
                $totalA += $ln["saldo_inicial"];
            }

            if (in_array(substr($ln["o57_fonte"], 0, 2), array("48"))) {
                $intraorcamentariaCapital += $ln["saldo_inicial"];
                $totalA += $ln["saldo_inicial"];
            }

            if (in_array(substr($ln["o57_fonte"], 0, 4), array(4912, 4922, 4932, 4942, 4952, 4962, 4972, 4982, 4992, 4918, 4928, 4938, 4948, 4958, 4968, 4978, 4988, 4998))) {
                $deducaoCapital += $ln["saldo_inicial"];
                $totalA += $ln["saldo_inicial"];
            }
        }
    }

    $sele_work = ' w.o58_instit in (' . str_replace('-', ', ', $oGet->instit) . ')';
    $result = db_dotacaosaldo(8, 2, 2, true, $sele_work, $iAno, "{$iAno}-01-01", "{$iAno}-12-31");

    $varDespesasPorNatureza = [
        '1' => 'pessoalEncargosSociais',
        '2' => 'jurosEncargosDivida',
        '3' => 'outrasDespesasCorrentes',
        '4' => 'investimentos',
        '5' => 'inversoesFinanceiras',
        '6' => 'amortizacaoDivida',
        '9' => 'reservaContingencia'
    ];

    while ($ln = pg_fetch_array($result)) {
        if ($ln["o58_elemento"] != "") {
            $aFuncao[$ln["o58_funcao"]]['descricao'] = ucfirst(mb_strtolower($ln["o52_descr"], 'ISO-8859-1'));
            $aFuncao[$ln["o58_funcao"]]['valor'] += $ln["saldo_anterior"];

            $aOrgao[$ln["o58_orgao"]]['descricao'] = ucfirst(mb_strtolower($ln["o40_descr"], 'ISO-8859-1'));
            $aOrgao[$ln["o58_orgao"]]['valor'] += $ln["saldo_anterior"];
            $aOrgao[$ln["o58_orgao"]]["unidade"][$ln["o58_unidade"]]['descricao'] = ucfirst(mb_strtolower($ln["o41_descr"], 'ISO-8859-1'));
            $aOrgao[$ln["o58_orgao"]]["unidade"][$ln["o58_unidade"]]['valor'] += $ln["saldo_anterior"];

            $digito2 = substr($ln["o58_elemento"], 0, 2);
            $digito3 = substr($ln["o58_elemento"], 0, 3);
            $despesa += $ln["saldo_anterior"];
            // Verificação de Despesas Por Natureza
            if ($digito2 == "33") {
                $despesasCorrentes += $ln["saldo_anterior"];
            }
            if ($digito2 == "34") {
                $despesasCapital += $ln["saldo_anterior"];
            }
            if ($digito2 == "39") {
                $reservaContingenciaTotal += $ln["saldo_anterior"];
            }
            if ($digito3 == "331") {
                $pessoalEncargosSociais += $ln["saldo_anterior"];
            }
            if ($digito3 == "332") {
                $jurosEncargosDivida += $ln["saldo_anterior"];
            }
            if ($digito3 == "333") {
                $outrasDespesasCorrentes += $ln["saldo_anterior"];
            }
            if ($digito3 == "344") {
                $investimentos += $ln["saldo_anterior"];
            }
            if ($digito3 == "345") {
                $inversoesFinanceiras += $ln["saldo_anterior"];
            }
            if ($digito3 == "346") {
                $amortizacaoDivida += $ln["saldo_anterior"];
            }
            if ($digito3 == "399") {
                $reservaContingencia += $ln["saldo_anterior"];
            }
        }
    }
} catch (\Exception $e) {
    $sErro = $e->getMessage();
    db_redireciona('db_erros.php?fechar=true&db_erro=' . $sErro);
}

$sql = "
SELECT z01_nome prefeito, z01_sexo genero FROM identificacaoresponsaveis JOIN cgm ON si166_numcgm = z01_numcgm WHERE si166_tiporesponsavel = 1 AND si166_instit = " . db_getsession("DB_instit") . " ORDER BY si166_dataini DESC LIMIT 1";
$result = db_query($sql);
db_fieldsmemory($result, 0);

$sql = "select nomeinst,
 bairro,
 cgc,
 trim(ender)||','||trim(cast(numero as text)) as ender,
 upper(munic) as munic,
 uf,
 telef,
 email,
 url,
 logo, 
 db12_extenso
 from db_config 
 inner join db_uf on db12_uf = uf
 where codigo = " . db_getsession("DB_instit");
$result = db_query($sql);
db_fieldsmemory($result, 0);

$sTitulo = "PROJETO DE LEI _____/" . ($iAno - 1);

$head2 = $sTitulo;
$head3 = "";
$head4 = "ESTIMA A RECEITA E FIXA A DESPESA PARA O EXERCÍCIO {$iAno} E DÁ OUTRAS PROVIDÊNCIAS";

$sMunicipio = mb_strtolower(InstituicaoRepository::getInstituicaoByCodigo(1)->getMunicipio(), 'ISO-8859-1');
$sUf = InstituicaoRepository::getInstituicaoByCodigo(1)->getUf();
$sReceitaExtenso = ucfirst(mb_strtolower((convert_number_to_words($receita)), 'ISO-8859-1'));
$sDespesaExtenso = ucfirst(mb_strtolower((convert_number_to_words($despesa)), 'ISO-8859-1'));
$percentualLimiteLoaExtenso = ucfirst(mb_strtolower((convert_number_to_words($percentualLimiteLoa)), 'ISO-8859-1'));
$percentualLimiteExcessoExtenso = ucfirst(mb_strtolower((convert_number_to_words($percentualLimiteExcesso)), 'ISO-8859-1'));
$percentualLimiteSuperavitExtenso = ucfirst(mb_strtolower((convert_number_to_words($percentualLimiteSuperavit)), 'ISO-8859-1'));
$genero = $genero == "F" ? "A" : "O";
?>

<?php
header("Content-type: application/vnd.ms-word; charset=UTF-8");
header("Content-Disposition: attachment; Filename=proposta_orcamentaria.doc");
?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/html">

<head>
    <title>Relatório</title>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<style>
    div {
        font-size: 14px;
        text-align: center;
        border: 1px solid black;
    }

    table {
        font-size: 12px;
        border: 1px solid black;
    }

    .headerpref {
        margin-top: 10px;
        font-size: 11px;
    }

    .headertitulo {
        border: 1px solid black;
        border-collapse: collapse;
        background-color: #DCDCDC;
        margin-top: 10px;
        text-align: center;
        font-size: 11px;
    }

    .headertr {
        margin-top: 10px;
        font-size: 11px;
        width: auto;
    }
</style>

<body>
    <div class="headertitulo" style="text-align: center"> <?= $sTitulo ?></div>
    <table style="width: 100%">
        <tr>
            <td style=" width: 50%; ">
            </td>
            <td style="width: 50%;  text-align:justify">ESTIMA A RECEITA E FIXA A DESPESA PARA O EXERCÍCIO <?= $iAno ?> E DÁ OUTRAS PROVIDÊNCIAS.</td>
        </tr>
    </table>
    <div>
        <p style=" text-align: justify">
            A Câmara Municipal de <?= ucwords($sMunicipio) ?> - <?= $sUf ?> aprova e eu, Prefeit<?= strtolower($genero) ?> Municipal, sanciono a seguinte Lei:
        </p>
        <p style="text-align: justify">
            Art. 1º - A Receita do Município de <?= ucwords($sMunicipio) ?> para o exercício de <?= $iAno ?> é estimada em R$ <?= db_formatar($receita, "f") ?> (<?= $sReceitaExtenso ?> reais), cuja previsão é conforme a especificação no quadro abaixo e nos anexos da presente Lei:
        </p>
    </div>
    <div>
        <table style="border: 1px solid #000000; width: 100%">
            <tr>
                <th colspan="3" style="text-align: center">RECEITAS ORÇAMENTÁRIAS</th>
            </tr>
            <tr>
                <th border: 1px solid #000000;></th>
                <th border: 1px solid #000000;></th>
                <th border: 1px solid #000000;></th>
            </tr>
            <tr>
                <td><b>RECEITAS CORRENTES</b></td>
                <td></td>
                <td style="text-align: right"><?= db_formatar($receitaCorrente, "f") ?></td>
            </tr>
            <tr>
                <td>Impostos, Taxas e Contribuições de Melhoria</td>
                <td style="text-align: right"><?= db_formatar($receitaTributaria, "f") ?></td>
                <td></td>
            </tr>
            <tr>
                <td>Contribuições</td>
                <td style="text-align: right"><?= db_formatar($receitaContribuicao, "f") ?></td>
                <td></td>
            </tr>
            <tr>
                <td>Receita Patrimonial</td>
                <td style="text-align: right"><?= db_formatar($receitaPatrimonial, "f") ?></td>
                <td></td>
            </tr>
            <tr>
                <td>Receita Agropecuária</td>
                <td style="text-align: right"><?= db_formatar($receitaAgropecuaria, "f") ?></td>
                <td></td>
            </tr>
            <tr>
                <td>Receita Industrial</td>
                <td style="text-align: right"><?= db_formatar($receitaIndustrial, "f") ?></td>
                <td></td>
            </tr>
            <tr>
                <td>Receita de Serviços</td>
                <td style="text-align: right"><?= db_formatar($receitaServico, "f") ?></td>
                <td></td>
            </tr>
            <tr>
                <td>Transferências Correntes</td>
                <td style="text-align: right"><?= db_formatar($transferenciaCorrente, "f") ?></td>
                <td></td>
            </tr>
            <tr>
                <td>Outras Receitas Correntes</td>
                <td style="text-align: right"><?= db_formatar($outraReceita, "f") ?></td>
                <td></td>
            </tr>
            <tr>
                <td>Intraorçamentárias</td>
                <td style="text-align: right"><?= db_formatar($intraOrcamentaria, "f") ?></td>
                <td></td>
            </tr>
            <tr>
                <td>(-) Dedução da Receita Corrente</td>
                <td style="text-align: right"><?= db_formatar($deducaoCorrente, "f") ?></td>
                <td></td>
            </tr>
            <tr>
                <td><b>RECEITAS DE CAPITAL</b></td>
                <td></td>
                <td style="text-align: right"><?= db_formatar($receitaCapital, "f") ?></td>
            </tr>
            <tr>
                <td>Operação de Crédito</td>
                <td style="text-align: right"><?= db_formatar($operacaoCredito, "f") ?></td>
                <td></td>
            </tr>
            <tr>
                <td>Alienação de Bens</td>
                <td style="text-align: right"><?= db_formatar($alienacaoBens, "f") ?></td>
                <td></td>
            </tr>
            <tr>
                <td>Transferência de Capital</td>
                <td style="text-align: right"><?= db_formatar($transferenciaCapital, "f") ?></td>
                <td></td>
            </tr>
            <tr>
                <td>Outras Receitas de Capital</td>
                <td style="text-align: right"><?= db_formatar($outraReceitaCapital, "f") ?></td>
                <td></td>
            </tr>
            <tr>
                <td>Intraorçamentárias</td>
                <td style="text-align: right"><?= db_formatar($intraorcamentariaCapital, "f") ?></td>
                <td></td>
            </tr>
            <tr>
                <td>(-) Dedução da Receita de Capital</td>
                <td style="text-align: right"><?= db_formatar($deducaoCapital, "f") ?></td>
                <td></td>
            </tr>
            <tr style="border: 1px solid #000000">
                <td style="text-align: left"><b>TOTAL:</b></td>
                <td style="text-align: right"></td>
                <td style="text-align: right"><b><?= db_formatar($totalB, "f") ?></b>
                </td>
            </tr>
        </table>
    </div>
    <br>
    <div style="text-align: justify;">
        Art. 2º - A despesa do Município de <?= ucwords($sMunicipio) ?> para o exercício financeiro de <?= $iAno ?> é fixada em R$ <?= db_formatar($despesa, "f") ?> (<?= $sDespesaExtenso ?> reais) que será realizada conforme as especificações nos quadros a seguir e nos anexos da presente Lei:
    </div>
    <br>
    <div>
        <table style="border: 1px solid #000000; width: 100%">
            <tr>
                <td colspan="2" style="text-align: center" ;>
                    <b>DESPESAS POR FUNÇOES DE GOVERNO</b>
                </td>
            </tr>
            <tr>
                <th border: 1px solid #000000;></th>
                <th border: 1px solid #000000;></th>
            </tr>
            <?php
            ksort($aFuncao);
            foreach ($aFuncao as $codFuncao => $funcao) {
                $totalFuncao += $funcao["valor"];
            ?>
                <tr>
                    <td><?= STR_PAD($codFuncao, 2, "0", STR_PAD_LEFT) . " " . $funcao['descricao'] ?></td>
                    <td style="text-align: right"><?= db_formatar($funcao["valor"], "f") ?></td>
                </tr>
            <?php
            }
            ?>
            <tr>
                <td><b>TOTAL:</b></td>
                <td style="text-align: right"><b><?= db_formatar($totalFuncao, "f") ?></b></td>
            </tr>
        </table>
    </div>
    <br />
    <div>
        <table style="border: 1px solid #000000; width: 100%">
            <tr>
                <td colspan="3" style="text-align:center"><b>DESPESAS POR ÓRGÃOS E UNIDADES ORÇAMENTÁRIAS</b></td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <?php
            foreach ($aOrgao as $codOrgao => $orgao) {
                $totalOrgao += $orgao["valor"];
            ?>
                <tr>
                    <td><b><?= STR_PAD($codOrgao, 2, "0", STR_PAD_LEFT) ?> <?= ucfirst($orgao['descricao']) ?></b></td>
                    <td></td>
                    <td style="text-align: right"><b><?= db_formatar($orgao["valor"], "f") ?></b></td>
                </tr>
                <?php foreach ($orgao["unidade"] as $codUnidade => $unidade) { ?>
                    <tr>
                        <td><?= STR_PAD($codOrgao, 2, "0", STR_PAD_LEFT) . "." . STR_PAD($codUnidade, 3, "0", STR_PAD_LEFT) ?> <?= ucfirst($unidade["descricao"]) ?></td>
                        <td style="text-align: right"><?= db_formatar($unidade["valor"], "f") ?></td>
                        <td></td>
                    </tr>
            <?php
                }
            }
            ?>

            <tr>
                <td><b>TOTAL:</b></td>
                <td style="text-align: right"></td>
                <td style="text-align: right"><b><?= db_formatar($totalOrgao, "f") ?></b></td>
            </tr>
        </table>
    </div>
    <br />
    <div>
        <table style="border: 1px solid #000000; width: 100%">
            <tr>
                <td colspan="2"><b>DESPESAS POR CATEGORIA ECONÔMICA / NATUREZAS</b></td>
            </tr>
            <tr>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td><b>Despesas Correntes</b></td>
                <td style="text-align: right"><b><?= db_formatar($despesasCorrentes, "f") ?></b></td>
            </tr>
            <tr>
                <td>Pessoal e Encargos Sociais</td>
                <td style="text-align: right"><?= db_formatar($pessoalEncargosSociais, "f") ?></td>
            </tr>
            <tr>
                <td>Juros e Encargos da Dívida</td>
                <td style="text-align: right"><?= db_formatar($jurosEncargosDivida, "f") ?></td>
            </tr>
            <tr>
                <td>Outras Despesas Correntes</td>
                <td style="text-align: right"><?= db_formatar($outrasDespesasCorrentes, "f") ?></td>
            </tr>
            <tr>
                <td><b>Despesas de Capital</b></td>
                <td style="text-align: right"><b><?= db_formatar($despesasCapital, "f") ?></b></td>
            </tr>
            <tr>
                <td>Investimentos</td>
                <td style="text-align: right"><?= db_formatar($investimentos, "f") ?></td>
            </tr>
            <tr>
                <td>Inversões Financeiras</td>
                <td style="text-align: right"><?= db_formatar($inversoesFinanceiras, "f") ?></td>
            </tr>
            <tr>
                <td>Amortização da Dívida</td>
                <td style="text-align: right"><?= db_formatar($amortizacaoDivida, "f") ?></td>
            </tr>
            <tr>
                <td><b>Reserva de Contingência</b></td>
                <td style="text-align: right"><b><?= db_formatar($reservaContingenciaTotal, "f") ?></b></td>
            </tr>
            <tr>
                <td>Reserva de Contingência</td>
                <td style="text-align: right"><?= db_formatar($reservaContingencia, "f") ?></td>
            </tr>
            <tr>
                <td border: 1px solid #000000;><b>TOTAL:</b></td>
                <td style="text-align: right"><b><?= db_formatar(($despesasCorrentes + $despesasCapital + $reservaContingenciaTotal), "f") ?></b></td>
            </tr>
        </table>
    </div>
    <br>
    <div style="text-align: justify">
        Art. 3º - Fica o Executivo Municipal durante a execução orçamentária do exercício de <?= $iAno ?> autorizado a:
    </div>
    <br />
    <div style="text-align: justify">
        I - Realizar operações de crédito dentro das normas estabelecidas pelas instituições financeiras nacionais, observados os limites de capacidade de endividamento do município, em conformidade com as normas editadas pelo Banco Central do Brasil e pela legislação em vigor.
    </div>
    <br />
    <div style="text-align: justify">
        II - Abrir créditos adicionais suplementares às dotações que se fizerem insuficientes, até o limite de <?= db_formatar($percentualLimiteLoa, "f") ?>% (<?= $percentualLimiteLoaExtenso ?> por cento) da receita orçamentária prevista, utilizando como fonte de recursos a anulação parcial e/ou total de dotações, conforme dispõe o artigo 43, inciso III da Lei Federal nº 4320/64.
    </div>
    <br />
    <div style="text-align: justify">
        III - Abrir créditos adicionais suplementares utilizando o excesso de arrecadação efetivamente realizado na forma do art. 43, inciso II e § 3º da Lei Federal nº 4320 de 1964, até o limite <?= db_formatar($percentualLimiteExcesso, "f") ?>% (<?= $percentualLimiteExcessoExtenso ?> por cento) da receita orçamentária prevista.
    </div>
    <br />
    <div style="text-align: justify">
        IV - Abrir créditos adicionais suplementares utilizado o superávit financeiro apurado por fontes de recursos no Balanço Patrimonial do exercício anterior e em conformidade com o quadro "Disponibilidade por Destinação de Recursos - DDR" do exercício de <?= ($iAno - 1) ?>, conforme dispõe o artigo 43, inciso I da Lei Federal nº 4320/64, até o limite <?= db_formatar($percentualLimiteSuperavit, "f") ?>% (<?= $percentualLimiteSuperavitExtenso ?> por cento) da receita orçamentária prevista.
    </div>
    <br />
    <div style="text-align: justify">
        Art. 4º - Revogam-se as disposições em contrário, entrando esta lei em vigor a partir de 1º (primeiro) de Janeiro de <?= $iAno ?>.
    </div>
    <br>
    <br>
    <div style="text-align: center;">
        <?php
        $data = db_getsession('DB_datausu') - 1;
        $sDataExtenso     = db_dataextenso($data);
        echo "<p>" . $munic . ", __ DE __________ DE " . ($iAno - 1) . " </p>";
        ?>
    </div>
    <br>

    <br>
    <div style="text-align: center;">
        _______________________________________________<br />
        <?= $prefeito ?>
    </div>
    <div style="text-align: center;">
        PREFEIT<?= $genero ?> MUNICIPAL
    </div>
    <br>

</body>

</html>

<?php

function convert_number_to_words($number)
{

    $hyphen = '-';
    $conjunction = ' e ';
    $separator = ', ';
    $negative = 'menos ';
    $decimal = ' ponto ';
    $dictionary = array(
        0 => 'zero',
        1 => 'um',
        2 => 'dois',
        3 => 'três',
        4 => 'quatro',
        5 => 'cinco',
        6 => 'seis',
        7 => 'sete',
        8 => 'oito',
        9 => 'nove',
        10 => 'dez',
        11 => 'onze',
        12 => 'doze',
        13 => 'treze',
        14 => 'quatorze',
        15 => 'quinze',
        16 => 'dezesseis',
        17 => 'dezessete',
        18 => 'dezoito',
        19 => 'dezenove',
        20 => 'vinte',
        30 => 'trinta',
        40 => 'quarenta',
        50 => 'cinquenta',
        60 => 'sessenta',
        70 => 'setenta',
        80 => 'oitenta',
        90 => 'noventa',
        100 => 'cento',
        200 => 'duzentos',
        300 => 'trezentos',
        400 => 'quatrocentos',
        500 => 'quinhentos',
        600 => 'seiscentos',
        700 => 'setecentos',
        800 => 'oitocentos',
        900 => 'novecentos',
        1000 => 'mil',
        1000000 => array('milhão', 'milhões'),
        1000000000 => array('bilhão', 'bilhões'),
        1000000000000 => array('trilhão', 'trilhões'),
        1000000000000000 => array('quatrilhão', 'quatrilhões'),
        1000000000000000000 => array('quinquilhão', 'quinquilhões')
    );

    if (!is_numeric($number)) {
        return false;
    }

    if (($number >= 0 && (int) $number < 0) || (int) $number < 0 - PHP_INT_MAX) {
        // overflow
        trigger_error(
            'convert_number_to_words só aceita números entre ' . PHP_INT_MAX . ' à ' . PHP_INT_MAX,
            E_USER_WARNING
        );
        return false;
    }

    if ($number < 0) {
        return $negative . convert_number_to_words(abs($number));
    }

    $string = $fraction = null;

    if (strpos($number, '.') !== false) {
        list($number, $fraction) = explode('.', $number);
    }

    switch (true) {
        case $number < 21:
            $string = $dictionary[$number];
            break;
        case $number < 100:
            $tens = ((int) ($number / 10)) * 10;
            $units = $number % 10;
            $string = $dictionary[$tens];
            if ($units) {
                $string .= $conjunction . $dictionary[$units];
            }
            break;
        case $number < 1000:
            $hundreds = floor($number / 100) * 100;
            $remainder = $number % 100;
            $string = $dictionary[$hundreds];
            if ($remainder) {
                $string .= $conjunction . convert_number_to_words($remainder);
            }
            break;
        default:
            $baseUnit = pow(1000, floor(log($number, 1000)));
            $numBaseUnits = (int) ($number / $baseUnit);
            $remainder = $number % $baseUnit;
            if ($baseUnit == 1000) {
                $string = convert_number_to_words($numBaseUnits) . ' ' . $dictionary[1000];
            } elseif ($numBaseUnits == 1) {
                $string = convert_number_to_words($numBaseUnits) . ' ' . $dictionary[$baseUnit][0];
            } else {
                $string = convert_number_to_words($numBaseUnits) . ' ' . $dictionary[$baseUnit][1];
            }
            if ($remainder) {
                $string .= $remainder < 100 ? $conjunction : $separator;
                $string .= convert_number_to_words($remainder);
            }
            break;
    }

    if (null !== $fraction && is_numeric($fraction)) {
        $string .= $decimal;
        $words = array();
        foreach (str_split((string) $fraction) as $number) {
            $words[] = $dictionary[$number];
        }
        $string .= implode(' ', $words);
    }

    return $string;
}
