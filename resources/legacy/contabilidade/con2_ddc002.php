<?
use App\Repositories\Financeiro\Contabilidade\MovimentacaodeDividaRepository;
use Carbon\Carbon;
/*
 *     E-cidade Software Publico para Gestao Municipal
 *  Copyright (C) 2014  DBSeller Servicos de Informatica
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
require_once("dbforms/db_funcoes.php");
require_once "libs/db_stdlib.php";
require_once "libs/db_conecta.php";
include_once "libs/db_sessoes.php";
include_once "libs/db_usuariosonline.php";
include("libs/db_liborcamento.php");
include("libs/db_libcontabilidade.php");
include("libs/db_sql.php");
db_postmemory($HTTP_POST_VARS);

$dtini = implode("-", array_reverse(explode("/", $DBtxt21)));
$dtfim = implode("-", array_reverse(explode("/", $DBtxt22)));

$instits = str_replace('-', ', ', $db_selinstit);
$aInstits = explode(",",$instits);
foreach($aInstits as $iInstit){
  $oInstit = new Instituicao($iInstit);
  if($oInstit->getTipoInstit() == Instituicao::TIPO_INSTIT_PREFEITURA){
    break;
  }
}
db_inicio_transacao();

$sWhereDespesa      = " o58_instit in({$instits})";
$rsBalanceteDespesa = db_dotacaosaldo( 8,2,2, true, $sWhereDespesa,
   $anousu,
   $dtini,
   $datafin);
if (pg_num_rows($rsBalanceteDespesa) == 0) {
 db_redireciona('db_erros.php?fechar=true&db_erro=Nenhum registro encontrado, verifique as datas e tente novamente');
}

$sWhereReceita      = "o70_instit in ({$instits})";
$rsBalanceteReceita = db_receitasaldo( 3, 1, 3, true,
   $sWhereReceita, $anousu,
   $dtini,
   $datafin );

/**
 * mPDF
 * @param string $mode              | padrão: BLANK
 * @param mixed $format             | padrão: A4
 * @param float $default_font_size  | padrão: 0
 * @param string $default_font      | padrão: ''
 * @param float $margin_left        | padrão: 15
 * @param float $margin_right       | padrão: 15
 * @param float $margin_top         | padrão: 16
 * @param float $margin_bottom      | padrão: 16
 * @param float $margin_header      | padrão: 9
 * @param float $margin_footer      | padrão: 9
 *
 * Nenhum dos parâmetros é obrigatório
 */

$mPDF = new \Mpdf\Mpdf([
    'mode' => '',
    'format' => 'A4-L',
    'orientation' => 'L',
    'margin_left' => 5,
    'margin_right' => 5,
    'margin_top' => 20,
    'margin_bottom' => 10,
    'margin_header' => 5,
    'margin_footer' => 8,
]);

$header = " <header>
                <div style=\" height: 120px; font-family:Arial\">
                    <div style=\"width:33%; float:left; padding:5px; font-size:10px;\">
                        <b><i>{$oInstit->getDescricao()}</i></b><br/>
                        <i>{$oInstit->getLogradouro()}, {$oInstit->getNumero()}</i><br/>
                        <i>{$oInstit->getMunicipio()} - {$oInstit->getUf()}</i><br/>
                        <i>{$oInstit->getTelefone()} - CNPJ: " . db_formatar($oInstit->getCNPJ(), "cnpj") . "</i><br/>
                        <i>{$oInstit->getSite()}</i>
                    </div>
                    <div style=\"width:25%; float:right\" class=\"box\">
                        <b>ANEXO 16 - DEMONSTRATIVO DA DÍVIDA FUNDADA</b><br/>
                        <b>INSTITUIÇÕES:</b> ";
                        foreach ($aInstits as $iInstit) {
                            $oInstituicao = new Instituicao($iInstit);
                            $header .= "(" . trim($oInstituicao->getCodigo()) . ") " . $oInstituicao->getDescricao() . " ";
                        }
                        $header .= "<br/> <b>PERÍODO:</b> {$DBtxt21} A {$DBtxt22} <br/>
                    </div>
                </div>
            </header>";

$footer = "<footer>
                <div style='border-top:1px solid #000;width:100%;font-family:sans-serif;font-size:10px;height:10px;'>
                    <div style='text-align:left;font-style:italic;width:90%;float:left;'>                    
                      Financeiro > Contabilidade > Relatórios > Relatórios de Acompanhamento > DEMONST DÍVIDAS FUNDADAS
                      Emissor: " . db_getsession("DB_login") . " Exerc: " . db_getsession("DB_anousu") . " Data:" . date("d/m/Y H:i:s", db_getsession("DB_datausu"))  . "
                    <div style='text-align:right;float:right;width:10%;'>
                        {PAGENO}
                    </div>
                </div>
          </footer>";


$mPDF->WriteHTML(file_get_contents('estilos/tab_relatorio.css'), 1);
$mPDF->setHTMLHeader(utf8_encode($header), 'O', true);
$mPDF->setHTMLFooter(utf8_encode($footer), 'O', true);

ob_start();

?>

  <html>
  <head>

    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <style type="text/css">
      .ritz .waffle a { color : inherit; }
      .ritz .waffle .s9 { background-color : #bfbfbf; border-bottom : 0; border-right : 1px SOLID #000000; color : #000000; direction : ltr; font-family : 'Calibri',Arial; font-size : 10pt; font-weight : bold; padding : 2px 3px 2px 3px; text-align : center; vertical-align : bottom; white-space : nowrap; }
      .ritz .waffle .s12 { background-color : #bfbfbf; border-right : 1px solid #000; color : #000000; direction : ltr; font-family : 'Calibri',Arial; font-size : 9pt; font-weight : bold; padding : 2px 3px 2px 3px; text-align : center; vertical-align : bottom; white-space : nowrap; }
      .ritz .waffle .s5 { background-color : #bfbfbf; border-bottom : 1px SOLID #000000; border-right : 1px SOLID #000000; color : #000000; direction : ltr; font-family : 'Calibri',Arial; font-size : 10pt; font-weight : bold; padding : 2px 3px 2px 3px; text-align : center; vertical-align : bottom; white-space : nowrap; }
      .ritz .waffle .s10 { background-color : #bfbfbf; border-right : 1px solid #000; color : #000000; direction : ltr; font-family : 'Calibri',Arial; font-size : 9pt; font-weight : bold; padding : 2px 3px 2px 3px; text-align : center; vertical-align : bottom; white-space : nowrap; }
      .ritz .waffle .s15 { background-color : #ffffff; border-bottom : 1px SOLID #000000; border-right : 1px SOLID #000000; color : #000000; direction : ltr; font-family : 'Calibri',Arial; font-size : 10pt; padding : 2px 3px 2px 3px; text-align : left; vertical-align : bottom; white-space : nowrap; }
      .ritz .waffle .s7 { background-color : #bfbfbf; border-bottom : 1px SOLID #000000; border-right : 1px SOLID #000000; color : #000000; direction : ltr; font-family : 'Calibri',Arial; font-size : 9pt; font-weight : bold; padding : 2px 3px 2px 3px; text-align : center; vertical-align : bottom; white-space : nowrap; }
      .ritz .waffle .s18 { background-color : #bfbfbf; border-bottom : 1px SOLID #000000; border-right : 1px SOLID #000000; color : #000000; direction : ltr; font-family : 'Calibri',Arial; font-size : 11pt; font-weight : bold; padding : 2px 3px 2px 3px; text-align : right; vertical-align : bottom; white-space : nowrap; }
      .ritz .waffle .s0 { background-color : #ffffff; color : #000000; direction : ltr; font-family : 'Calibri',Arial; font-size : 11pt; font-weight : bold; padding : 2px 3px 2px 3px; text-align : center; vertical-align : bottom; white-space : nowrap; }
      .ritz .waffle .s3 { background-color : #ffffff; border-bottom : 1px SOLID #000000; color : #000000; direction : ltr; font-family : 'Calibri',Arial; font-size : 10pt; padding : 2px 3px 2px 3px; text-align : left; vertical-align : bottom; white-space : nowrap; }
      .ritz .waffle .s19 { background-color : #ffffff; border-bottom : 1px SOLID #000000; border-right : 1px SOLID #000000; color : #000000; direction : ltr; font-family : 'Calibri',Arial; font-size : 11pt; font-weight : bold; padding : 2px 3px 2px 3px; text-align : right; vertical-align : bottom; white-space : nowrap; }
      .ritz .waffle .s11 { background-color : #bfbfbf; border-right : 1px solid #000; color : #000000; direction : ltr; font-family : 'Calibri',Arial; font-size : 9pt; font-weight : bold; padding : 2px 3px 2px 3px; text-align : center; vertical-align : bottom; white-space : nowrap; }
      .ritz .waffle .s8 { background-color : #bfbfbf; border-bottom : 0; border-right : 1px SOLID #000000; color : #000000; direction : ltr; font-family : 'Calibri',Arial; font-size : 9pt; font-weight : bold; padding : 2px 3px 2px 3px; text-align : center; vertical-align : bottom; white-space : nowrap; }
      .ritz .waffle .s16 { background-color : #ffffff; border-bottom : 1px SOLID #000000; border-right : 1px SOLID #000000; color : #000000; direction : ltr; font-family : 'Calibri',Arial; font-size : 10pt; padding : 2px 3px 2px 3px; text-align : right; vertical-align : bottom; white-space : nowrap; }
      .ritz .waffle .s17 { background-color : #ffffff; border-bottom : 1px SOLID #000000; border-right : 1px SOLID #000000; color : #000000; direction : ltr; font-family : 'Calibri',Arial; font-size : 11pt; padding : 2px 3px 2px 3px; text-align : center; vertical-align : bottom; white-space : nowrap; }
      .ritz .waffle .s1 { background-color : #ffffff; color : #000000; direction : ltr; font-family : 'Calibri',Arial; font-size : 11pt; padding : 2px 3px 2px 3px; text-align : center; vertical-align : bottom; white-space : nowrap; }
      .ritz .waffle .s2 { background-color : #ffffff; color : #000000; direction : ltr; font-family : 'Calibri',Arial; font-size : 11pt; padding : 2px 3px 2px 3px; text-align : left; vertical-align : bottom; white-space : nowrap; }
      .ritz .waffle .s4 { background-color : #bfbfbf; border-bottom : 0; border-right : 1px SOLID #000000; color : #000000; direction : ltr; font-family : 'Calibri',Arial; font-size : 10pt; padding : 2px 3px 2px 3px; text-align : left; vertical-align : bottom; white-space : nowrap; }
      .ritz .waffle .s6 { background-color : #bfbfbf; border-bottom : 0; border-right : 1px SOLID #000000; color : #000000; direction : ltr; font-family : 'Calibri',Arial; font-size : 9pt; font-weight : bold; padding : 2px 3px 2px 3px; text-align : center; vertical-align : bottom; white-space : nowrap; }
      .ritz .waffle .s13 { background-color : #bfbfbf; border-bottom : 1px SOLID #000000; border-right : 1px SOLID #000000; color : #000000; direction : ltr; font-family : 'Calibri',Arial; font-size : 10pt; padding : 2px 3px 2px 3px; text-align : left; vertical-align : bottom; white-space : nowrap; }
      .ritz .waffle .s14 { background-color : #ffffff; border-bottom : 1px SOLID #000000; border-right : 1px SOLID #000000; color : #000000; direction : ltr; font-family : 'Calibri',Arial; font-size : 10pt; padding : 2px 3px 2px 3px; text-align : center; vertical-align : bottom; white-space : nowrap; }
      .ritz .waffle .s20 { background-color : #ffffff; border-bottom : 0 SOLID #000000; border-right : 0 SOLID #000000; color : #000000; direction : ltr; font-family : 'Calibri',Arial; font-size : 10pt; padding : 2px 3px 2px 3px; text-align : left; vertical-align : bottom; white-space : nowrap; }

    </style>
  </head>
  <body>

  <div class="ritz grid-container" dir="ltr" style="padding-top:2%;">
    <table class="waffle" cellspacing="0" cellpadding="0">
      <thead>
      <tr>
        <th id="0C0" style="width:100px" class="column-headers-background">&nbsp;</th>
        <th id="0C1" style="width:120px" class="column-headers-background">&nbsp;</th>
        <th id="0C2" style="width:120px" class="column-headers-background">&nbsp;</th>
        <th id="0C3" style="width:120px" class="column-headers-background">&nbsp;</th>
        <th id="0C4" style="width:400px" class="column-headers-background">&nbsp;</th>
        <th id="0C5" style="width:150px" class="column-headers-background">&nbsp;</th>
        <th id="0C6" style="width:150px" class="column-headers-background">&nbsp;</th>
        <th id="0C7" style="width:150px" class="column-headers-background">&nbsp;</th>
        <th id="0C8" style="width:150px" class="column-headers-background">&nbsp;</th>
        <th id="0C9" style="width:150px" class="column-headers-background">&nbsp;</th>
      <tbody>
      <tr style='height:40px;'>
        <td class="s0" colspan="14">ANEXO 16 - DEMONSTRATIVO DA DÍVIDA FUNDADA</td>
      </tr>
      <tr style='height:40px;'>
        <td class="s3">&nbsp;</td>
        <td class="s3"></td>
        <td class="s3"></td>
        <td class="s3"></td>
        <td class="s3"></td>
        <td class="s3"></td>
        <td class="s3"></td>
        <td class="s3"></td>
        <td class="s3"></td>
        <td class="s3"></td>
      </tr>
      <tr style='height:20px;'>
        <td class="s5 bdleft" colspan="6">Autorizações</td>
        <td class="s5" colspan="4">Movimentação</td>
      </tr>
      <tr style='height:40px;'>
          <td class="s9 bdleft">Lei</td>
          <td class="s9">Data Lei</td>
          <td class="s9">Contrato</td>
          <td class="s9">Data Contrato</td>
          <td class="s9">Credor</td>
          <td class="s9">Valor Contratado</td>
          <td class="s9">Saldo Anterior</td>
          <td class="s9">Emissão</td>
          <td class="s9">Resgate</td>
          <td class="s9">Saldo</td>
      </tr>
      <tr style='height:40px;'>
        <td class="s13 bdleft"></td>
        <td class="s13"></td>
        <td class="s13"></td>
        <td class="s13"></td>
        <td class="s13"></td>
        <td class="s13"></td>
        <td class="s10 bdbottom"></td>
        <td class="s11 bdbottom"></td>
        <td class="s7"></td>
        <td class="s7"></td>  
      </tr>
      <?php
      $contador = 1;
      $totalValorContratado = 0;
      $totalSaldoAnterior = 0;
      $totalEmissao = 0;
      $totalResgate = 0;
      $totalSaldoAtual = 0;

      $instituicao = db_getsession('DB_instit');
      $anousu = db_getsession('DB_anousu');

      $dividaMovimentacoesAnterior = (new MovimentacaodeDividaRepository())->getBuscarDividas($dtini, null, $instituicao);
      $dividaMovimentacoesEmissao  = (new MovimentacaodeDividaRepository())->getBuscarDividas($dtini, $dtfim,$instituicao);
      $resultadosAgrupadosAnterior = (new MovimentacaodeDividaRepository())->getAgruparDividas($dividaMovimentacoesAnterior,'saldoanterior');
      $resultadosAgrupadosEmissao  = (new MovimentacaodeDividaRepository())->getAgruparDividas($dividaMovimentacoesEmissao,'saldoemissao');
      $resultadosAgrupadosResgate  = (new MovimentacaodeDividaRepository())->getAgruparDividas($dividaMovimentacoesEmissao,'saldoresgate');
      $resultados                  = (new MovimentacaodeDividaRepository())->getAgrupar($resultadosAgrupadosAnterior,$resultadosAgrupadosEmissao,$resultadosAgrupadosResgate);
 
      foreach ($resultados as $dados) {
            
        echo "<tr style='height:20px;'>";
        echo "<td class='s14 bdleft'>" . $dados['op01_numeroleiautorizacao'] .  "</td>";
        echo "<td class='s14'>" . Carbon::createFromFormat('Y-m-d', $dados['op01_dataleiautorizacao'])->format('d/m/Y') . "</td>";
        echo "<td class='s14'>" . $dados['op01_numerocontratoopc'] . "</td>";
        echo "<td class='s14'>" . Carbon::createFromFormat('Y-m-d', $dados['op01_dataassinaturacop'])->format('d/m/Y') . "</td>";
        echo "<td class='s15'>" . $dados['z01_nome']. "</td>";
        echo "<td class='s16'>" . number_format($dados['op01_valorcontratacao'], 2, ',', '.') . "</td>";
        echo "<td class='s16'>" . number_format($dados['saldoanterior'], 2, ',', '.') . "</td>";
        echo "<td class='s16'>" . number_format($dados['saldoemissao'], 2, ',', '.') . "</td>";
        echo "<td class='s16'>" . number_format($dados['saldoresgate'], 2, ',', '.') . "</td>";
        echo "<td class='s16'>" . number_format($dados['saldoanterior'] + $dados['saldoemissao'] - $dados['saldoresgate'], 2, ',', '.') . "</td>";
        echo "</tr>";
      
        $totalValorContratado += $dados['op01_valorcontratacao'];
        $totalSaldoAnterior += $dados['saldoanterior'];
        $totalEmissao += $dados['saldoemissao'];
        $totalResgate += $dados['saldoresgate'];
        $totalSaldoAtual += $dados['saldoanterior'] + $dados['saldoemissao'] - $dados['saldoresgate'];
      }
      ?>
      <tr style='height:20px;'>
        <td class="s18 bdleft" colspan="5">TOTAIS</td>
        <td class="s18"><?php echo number_format($totalValorContratado, 2, ',', '.'); ?> </td>
        <td class="s18"><?php echo number_format($totalSaldoAnterior, 2, ',', '.'); ?> </td>
        <td class="s18"><?php echo number_format($totalEmissao, 2, ',', '.'); ?> </td>
        <td class="s18"><?php echo number_format($totalResgate, 2, ',', '.'); ?> </td>
        <td class="s18"><?php echo number_format($totalSaldoAtual, 2, ',', '.'); ?> </td>
      </tr>
      </tbody>
    </table>
    <table class="waffle" cellspacing="0" cellpadding="0">
      <tr style='height:40px;'>
        <td class="s20" colspan="14">Lei 4.320/64, Art. 101 e 105, inc. IV, §4º, Portaria STN Nº 437/2012</td>
      </tr>
      </table>
  </div>

  </body>
  </html>

<?php

$html = ob_get_contents();
ob_end_clean();

$mPDF->WriteHTML(utf8_encode($html));
$mPDF->Output();

?>
