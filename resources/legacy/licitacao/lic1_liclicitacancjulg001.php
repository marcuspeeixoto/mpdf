<?
/*
 *     E-cidade Software Publico para Gestao Municipal
 *  Copyright (C) 2012  DBselller Servicos de Informatica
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

use App\Repositories\Configuracoes\DbhistandamentosolicitacaoRepository;
use App\Repositories\Patrimonial\Compras\SolicitaRepository;

require_once("libs/db_stdlib.php");
require_once("libs/db_utils.php");
require_once("libs/db_conecta.php");
require_once("libs/db_sessoes.php");
require_once("libs/db_usuariosonline.php");
require_once("dbforms/db_funcoes.php");
require_once("classes/db_liclicita_classe.php");
require_once("classes/db_pcorcamjulg_classe.php");
require_once("classes/db_pcorcamtroca_classe.php");
require_once("classes/db_liclicitaata_classe.php");
require_once("classes/db_liclicitasituacao_classe.php");
require_once("model/compilacaoRegistroPreco.model.php");
require_once("model/licitacao.model.php");
require_once("classes/db_registroprecojulgamento_classe.php");
require_once("model/licitacao/PortalCompras/Julgamento/Comandos/VerificaJulgamento.model.php");
require_once("model/licitacao/PortalCompras/Julgamento/Comandos/CancelaJulgamento.model.php");

$clliclicita          = new cl_liclicita;
$clpcorcamjulg        = new cl_pcorcamjulg;
$clpcorcamtroca       = new cl_pcorcamtroca;
$clliclicitaata       = new cl_liclicitaata;
$clliclicitasituacao  = new cl_liclicitasituacao;
$oDaoRegistPrecoJulg  = new cl_registroprecojulgamento;
$clsituacaoitemlic    = new cl_situacaoitemlic;

$clrotulo = new rotulocampo;
$clrotulo->label("l20_codigo");


$oDaoLogJulgamento     = db_utils::getDao('pcorcamjulgamentolog');
$oDaoLogJulgamentoItem = db_utils::getDao('pcorcamjulgamentologitem');

db_postmemory($HTTP_POST_VARS);

$action   = "lic1_liclicitacancjulg001.php";
$erro_msg = "";

if (isset($l20_codigo) && trim($l20_codigo) != "") {
    $importado = (new VerificaJulgamento)->getIdJulgamentoImportado((int)$l20_codigo);
    $oLicitacao = new licitacao($l20_codigo);

    try {

        /**
         * Verificamos se o existem algum contrato ativo para a licitacao.
         * caso exista, no devemos
         */
        $oDaoAcordoliclicitem = db_utils::getDao("acordoliclicitem");
        $sSqlAcordoWhere      = "l21_codliclicita = {$l20_codigo} and (ac16_acordosituacao  not in (2,3))";
        $sSqlDadosAcordo      = $oDaoAcordoliclicitem->sql_query_acordo(null, "ac26_acordo", null, $sSqlAcordoWhere);
        $rsDadosAcordo = $oDaoAcordoliclicitem->sql_record($sSqlDadosAcordo);
        if ($oDaoAcordoliclicitem->numrows > 0) {

            $iNumeroAcordo = db_utils::fieldsMemory($rsDadosAcordo, 0)->ac26_acordo;
            $sqlerro       = true;
            $erro_msg      = "a Licitao est vinculada ao acordo {$iNumeroAcordo}, ";
            $erro_msg     .= "No ser possivel cancelar o julgamento da Solicitao";
        }
        $sql = "select pcorcamjulg.pc24_orcamitem,
                        pcorcamjulg.pc24_orcamforne
                    from pcorcamjulg
                        inner join pcorcamitemlic on pcorcamitemlic.pc26_orcamitem = pcorcamjulg.pc24_orcamitem
                        inner join liclicitem     on liclicitem.l21_codigo         = pcorcamitemlic.pc26_liclicitem
                where liclicitem.l21_codliclicita = " . $l20_codigo;


        $oRegistroPreco = $oLicitacao->getCompilacaoRegistroPreco();
        $lRegistroPreco = true;
    } catch (Exception $eErro) {
        $lRegistroPreco = false;
    }

    if (!$importado['status']) {
        $sqlerro = false;

        db_inicio_transacao();

        /**
         * Verificamos se o existem algum contrato ativo para a licitacao.
         * caso exista, n„o devemos
         */
        $oDaoAcordoliclicitem = db_utils::getDao("acordoliclicitem");
        $sSqlAcordoWhere      = "l21_codliclicita = {$l20_codigo} and (ac16_acordosituacao  not in (2,3))";
        $sSqlDadosAcordo      = $oDaoAcordoliclicitem->sql_query_acordo(null, "ac26_acordo", null, $sSqlAcordoWhere);
        $rsDadosAcordo = $oDaoAcordoliclicitem->sql_record($sSqlDadosAcordo);
        if ($oDaoAcordoliclicitem->numrows > 0) {

            $iNumeroAcordo = db_utils::fieldsMemory($rsDadosAcordo, 0)->ac26_acordo;
            $sqlerro       = true;
            $erro_msg      = "a LicitaÁ„o est· vinculada ao acordo {$iNumeroAcordo}, ";
            $erro_msg     .= "N„o ser· possivel cancelar o julgamento da SolicitaÁ„o";
        }
        $sql = "select pcorcamjulg.pc24_orcamitem,
                       pcorcamjulg.pc24_orcamforne
                  from pcorcamjulg
                       inner join pcorcamitemlic on pcorcamitemlic.pc26_orcamitem = pcorcamjulg.pc24_orcamitem
                       inner join liclicitem     on liclicitem.l21_codigo         = pcorcamitemlic.pc26_liclicitem
                 where liclicitem.l21_codliclicita = " . $l20_codigo;

        $res_pcorcamjulg = $clpcorcamjulg->sql_record($sql);

        if ($lRegistroPreco) {

            $aRegistroPreco = $oRegistroPreco->getRegistrosdePreco();
            if (count($aRegistroPreco) > 0) {

                $sSolicitacaoGeradas = "";
                $sVirgula            = "";
                foreach ($aRegistroPreco as $oDadosRegistroPreco) {

                    $sSolicitacaoGeradas .= $sVirgula . $oDadosRegistroPreco->getCodigo();
                    $sVirgula             = ", ";
                }

                $sqlerro  = true;
                $erro_msg  = "N„o È possÌ≠vel cancelar o julgamento. LicitaÁ„o {$l20_codigo} ";
                $erro_msg .= "possui vinculo com as seguintes solicitaÁıes: {$sSolicitacaoGeradas}.";
            }

            if (!$sqlerro) {

                $aReequilibrios = $oRegistroPreco->getReequilibrios();
                if (count($aReequilibrios) > 0) {

                    $erro_msg = "N„o È possÌ≠vel cancelar o julgamento, LicitaÁ„o {$l20_codigo}, possui reequilÌrios.";
                    $sqlerro  = true;
                }
            }
        }

        /* ValidaÁ„o status sicom e status licitaÁ„o*/
        $rsLicitacao = db_query("select * from liclicita inner join licsituacao on l08_sequencial = l20_licsituacao where l20_codigo = $l20_codigo and l20_statusenviosicom = 3 and l20_licsituacao in (1,10,13)");
        if(pg_num_rows($rsLicitacao) > 0){
            $situacaoLicitacao = db_utils::fieldsMemory($rsLicitacao, 0)->l08_descr;
            $erro_msg = "Usu·rio: licitaÁ„o com envio do sicom com status HomologaÁ„o Pendente e situaÁ„o da LicitaÁ„o $situacaoLicitacao n„o pode ser cancelada";
            $sqlerro  = true;
        }


        if ($sqlerro == false) {

            if ($clpcorcamjulg->numrows > 0) {

                $numrows = $clpcorcamjulg->numrows;
                for ($i = 0; $i < $numrows; $i++) {

                    db_fieldsmemory($res_pcorcamjulg, $i);
                    $clpcorcamjulg->excluir($pc24_orcamitem, $pc24_orcamforne);

                    if ($clpcorcamjulg->erro_status == 0) {
                        $erro_msg = $clpcorcamjulg->erro_msg;
                        $sqlerro  = true;
                        break;
                    }

                    $sWhereLogJulgamento = "pc93_pcorcamitem = {$pc24_orcamitem} and pc93_pcorcamforne = {$pc24_orcamforne}";
                    $sSqlLogJulgamento   = $oDaoLogJulgamentoItem->sql_query_file(
                        null,
                        "pc93_pcorcamjulgamentolog",
                        null,
                        $sWhereLogJulgamento
                    );

                    $rsLogJulgamento     = $oDaoLogJulgamentoItem->sql_record($sSqlLogJulgamento);
                    if ($oDaoLogJulgamentoItem->numrows > 0) {

                        $pc93_pcorcamjulgamentolog = db_utils::fieldsMemory($rsLogJulgamento, 0)->pc93_pcorcamjulgamentolog;

                        $oDaoLogJulgamento->pc92_sequencial = $pc93_pcorcamjulgamentolog;
                        $oDaoLogJulgamento->pc92_ativo      = 'false';
                        $oDaoLogJulgamento->alterar($pc93_pcorcamjulgamentolog);
                        if ($oDaoLogJulgamento->erro_status == 0) {

                            $erro_msg = $oDaoLogJulgamento->erro_msg;
                            $sqlerro  = true;
                            break;
                        }
                    }

                    /**
                     * Verifica se a licitaÁ„o usa Registro de Preco. Caso use, È excluido tambÈm os registros
                     * da tabela registroprecojulgamento.
                     */
                    if ($lRegistroPreco) {

                        $sWhereExcluir = " pc65_orcamitem = {$pc24_orcamitem} and pc65_orcamforne = {$pc24_orcamforne} ";
                        $oDaoRegistPrecoJulg->excluir(null, $sWhereExcluir);
                        if ($oDaoRegistPrecoJulg->erro_status == "0") {

                            $erro_msg = $clpcorcamjulg->erro_msg;
                            $sqlerro  = true;
                            break;
                        }
                    }
                }
            }
        }

        if ($sqlerro == false) {

            $sql = "select pcorcamtroca.pc25_codtroca
                      from pcorcamtroca
                           inner join pcorcamitemlic on pcorcamitemlic.pc26_orcamitem = pcorcamtroca.pc25_orcamitem
                           inner join liclicitem     on liclicitem.l21_codigo         = pcorcamitemlic.pc26_liclicitem
                     where liclicitem.l21_codliclicita = " . $l20_codigo;

            $res_pcorcamtroca = $clpcorcamtroca->sql_record($sql);

            if ($clpcorcamtroca->numrows > 0) {

                $numrows = $clpcorcamtroca->numrows;
                for ($i = 0; $i < $numrows; $i++) {

                    db_fieldsmemory($res_pcorcamtroca, $i);
                    $clpcorcamtroca->excluir($pc25_codtroca);
                    if ($clpcorcamtroca->erro_status == 0) {

                        $erro_msg = $clpcorcamtroca->erro_msg;
                        $sqlerro  = true;
                        break;
                    }
                }
            }
        }

        if ($sqlerro == false) {

            $clliclicita->l20_codigo  = $l20_codigo;
            $clliclicita->l20_licsituacao = '0';
            $clliclicita->alterar_liclicitajulgamento($l20_codigo);

            if ($clliclicita->erro_status == 0) {

                $erro_msg = $clliclicita->erro_msg;
                $sqlerro  = true;
            }
        }

        if ($sqlerro == false) {

            $l11_sequencial = '';
            $clliclicitasituacao->l11_id_usuario  = DB_getSession("DB_id_usuario");
            $clliclicitasituacao->l11_licsituacao = '0';
            $clliclicitasituacao->l11_liclicita   = $clliclicita->l20_codigo;
            $clliclicitasituacao->l11_obs         = "Julgamento da licita√ß√£o cancelado.";
            $clliclicitasituacao->l11_data        = date("Y-m-d", DB_getSession("DB_datausu"));
            $clliclicitasituacao->l11_hora        = DB_hora();
            $clliclicitasituacao->incluir($l11_sequencial);
            if ($clliclicitasituacao->erro_status == 0) {
                $erro_msg = $clliclicitasituacao->erro_msg;
                $sqlerro  = true;
            }
        }

        if ($sqlerro == false) {

            if (isset($_SESSION["modeloataselecionadojulgamento"])) {
                unset($_SESSION["modeloataselecionadojulgamento"]);
            }

            $sWhere = "l39_liclicita = {$l20_codigo} and l39_posicaoinicial is true";
            $clliclicitaata->excluir(null, $sWhere);
            if ($clliclicitaata->erro_status == 0) {

                $erro_msg = $clliclicitaata->erro_msg;
                $sqlerro  = true;
            }
        }


        $sql =  " l219_codigo in (select l218_codigo from situacaoitemcompra where l218_codigolicitacao = " . $l20_codigo . ") and l219_situacao = 4";
        $res_situacaoitemlic = $clsituacaoitemlic->excluir(null, $sql);
        if ($clsituacaoitemlic->erro_status == 0) {
            $sqlerro = true;
            $erro_msg = $clsituacaoitemlic->erro_msg;
        }
        if ($sqlerro == false) {
            $DbhistandamentosolicitacaoRepository = new DbhistandamentosolicitacaoRepository();
            $SolicitaRepository = new SolicitaRepository();
            $oDadosLicitacao = $SolicitaRepository->getSolicitaOnLicitacao($clliclicita->l20_codigo);

            $aAndamentoSolicitacao = [];
            $aAndamentoSolicitacao['db150_documento'] = $clliclicita->l20_codigo;
            $aAndamentoSolicitacao['db150_tipodocumento'] = 4;
            $aAndamentoSolicitacao['db150_descricao'] = 'Julgamento do(a) ' . utf8_decode($oDadosLicitacao->l03_descr) . ' n∞ ' . $oDadosLicitacao->l20_numero . '/' . $oDadosLicitacao->l20_anousu . ' cancelado.';
            $aAndamentoSolicitacao['db150_usuario'] = db_getsession("DB_id_usuario");
            $aAndamentoSolicitacao['db150_data'] = date('Y-m-d');
            $aAndamentoSolicitacao['db150_hora'] = date("H:i:s");
            $aAndamentoSolicitacao['db150_departamento'] = db_getsession("DB_coddepto");
            $aAndamentoSolicitacao['db150_solicitacaoorigem'] = $oDadosLicitacao->pc10_numero;
            $aAndamentoSolicitacao['db150_ultimoandamento'] = ' - ';

            $DbhistandamentosolicitacaoRepository->insert($aAndamentoSolicitacao);
        }

        if ($sqlerro == false) {
            $erro_msg = "Exclusao feita com sucesso.";
        }

        db_fim_transacao($sqlerro);
    } else {
        $result = (new CancelaJulgamento)->execute($importado['id'], (int)$l20_codigo, $lRegistroPreco);
        $erro_msg = $result['message'];
    }
}
?>
<html>

<head>
    <title>DBSeller Inform&aacute;tica Ltda - P&aacute;gina Inicial</title>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
    <meta http-equiv="Expires" CONTENT="0">
    <script language="JavaScript" type="text/javascript" src="scripts/scripts.js"></script>

    <script>
        function js_confirmar() {
            if (document.form1.l20_codigo.value == "") {
                document.form1.l20_codigo.focus();
                alert("Informe o c√≥digo da Licita√ß√£o");
            } else {
                if (confirm("Todos os itens julgados e trocados serao excluidos. Tem certeza?")) {
                    document.form1.submit();
                }
            }
        }
    </script>
    <link href="estilos.css" rel="stylesheet" type="text/css">
</head>

<body bgcolor=#CCCCCC leftmargin="0" topmargin="0" marginwidth="0" marginheight="0" onLoad="document.form1.l20_codigo.focus();" bgcolor="#cccccc">
    <table width="790" border="0" cellpadding="0" cellspacing="0" bgcolor="#5786B2">
        <tr>
            <td width="360" height="18">&nbsp;</td>
            <td width="263">&nbsp;</td>
            <td width="25">&nbsp;</td>
            <td width="140">&nbsp;</td>
        </tr>
    </table>
    <center>
        <form name="form1" method="post" action="<?= ($action) ?>">
            <table border='0'>
                <tr height="20px">
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td align="left" nowrap title="<?= $Tl20_codigo ?>">
                        <b>
                            <? db_ancora('LicitaÁ„o', "js_pesquisa_liclicita(true);", 1); ?>&nbsp;:
                        </b>
                    </td>
                    <td align="left" nowrap>
                        <?
                        db_input("l20_codigo", 6, $Il20_codigo, true, "text", 3, "onchange='js_pesquisa_liclicita(false);'");
                        ?>
                    </td>
                </tr>
                <tr height="20px">
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td colspan="2" align="center">
                        <input name="confirmar" type="button" onclick="js_confirmar();" value="Confirmar">
                    </td>
                </tr>
            </table>
        </form>
    </center>
    <?
    db_menu(db_getsession("DB_id_usuario"), db_getsession("DB_modulo"), db_getsession("DB_anousu"), db_getsession("DB_instit"));

    if (strlen($erro_msg) > 0) {
        db_msgbox($erro_msg);
    }
    ?>
    <script>
        function js_pesquisa_liclicita(mostra) {
            if (mostra == true) {
                js_OpenJanelaIframe('CurrentWindow.corpo', 'db_iframe_liclicita', 'func_liclicitacancjulg.php?funcao_js=parent.js_mostraliclicita1|l20_codigo', 'Pesquisa', true);
            } else {
                if (document.form1.l20_codigo.value != '') {
                    js_OpenJanelaIframe('CurrentWindow.corpo', 'db_iframe_liclicita', 'func_liclicitacancjulg.php?pesquisa_chave=' + document.form1.l20_codigo.value + '&funcao_js=parent.js_mostraliclicita', 'Pesquisa', false);
                } else {
                    document.form1.l20_codigo.value = '';
                }
            }
        }

        function js_mostraliclicita(chave, erro) {
            if (erro == true) {
                alert("Licitacao ja julgada,revogada ou com autorizacao ativa.");
                document.form1.l20_codigo.value = '';
                document.form1.l20_codigo.focus();
            } else {
                document.form1.l20_codigo.value = chave;
            }
        }

        function js_mostraliclicita1(chave1) {
            document.form1.l20_codigo.value = chave1;
            db_iframe_liclicita.hide();
            js_confirmar();
        }

        js_pesquisa_liclicita(true);
    </script>
</body>

</html>
