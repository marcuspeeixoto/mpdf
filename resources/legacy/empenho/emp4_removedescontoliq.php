<?
require("libs/db_stdlib.php");
require("libs/db_conecta.php");
include("libs/db_sessoes.php");
include("libs/db_usuariosonline.php");
include("dbforms/db_funcoes.php");

include("classes/db_empage_classe.php");
include("classes/db_empagetipo_classe.php");
include("classes/db_empagemov_classe.php");
include("classes/db_empagemovconta_classe.php");
include("classes/db_empord_classe.php");
include("classes/db_empagepag_classe.php");
include("classes/db_empageslip_classe.php");
include("classes/db_empagemovforma_classe.php");
include("classes/db_empagegera_classe.php");
include("classes/db_empageconf_classe.php");
include("classes/db_empageconfgera_classe.php");
include("classes/db_conplanoconta_classe.php");
include("classes/db_empagemod_classe.php");

include("classes/db_pagordem_classe.php");
include("classes/db_pagordemconta_classe.php");
include("classes/db_pcfornecon_classe.php");
include("classes/db_empageforma_classe.php");

require_once(modification("std/db_stdClass.php"));

$empagetipo = new cl_empagetipo;
$clpagordem = new cl_pagordem;
$clpagordemconta = new cl_pagordemconta;
$clempord = new cl_empord;
$clempagemov = new cl_empagemov;
$clempagemovconta = new cl_empagemovconta;
$clempagepag = new cl_empagepag;
$clpcfornecon = new cl_pcfornecon;
$clempageforma = new cl_empageforma;
$clempagemovforma = new cl_empagemovforma;
$clempage = new cl_empage;
$clempagetipo = new cl_empagetipo;
$clempageslip = new cl_empageslip;
$clempagemovforma = new cl_empagemovforma;
$clempagegera = new cl_empagegera;
$clempageconf = new cl_empageconf;
$clempageconfgera = new cl_empageconfgera;
$clempagemod = new cl_empagemod;

parse_str($HTTP_SERVER_VARS["QUERY_STRING"]);
db_postmemory($HTTP_POST_VARS);

$db_opcao = 1;
$db_botao = false;

if (isset($e80_data_ano)) {
    $data = "$e80_data_ano-$e80_data_mes-$e80_data_dia";
}

if (isset($atualizar)) {
    $sqlerro = false;
    db_inicio_transacao();
    $arr_valores = explode("XX", $ords);
    $movimentoss = "";
    $virgulamovi = "";
    for ($i = 0; $i < sizeof($arr_valores); $i++) {
        $arr_dados = explode("-", $arr_valores[$i]);
        $agenda = $arr_dados[0];
        $aordem = $arr_dados[1];
        $numemp = $arr_dados[2];
        $avalor = $arr_dados[3];
        $agtipo = $arr_dados[4];
        $aforma = $arr_dados[5];
        $aconta = $arr_dados[6];


        $result_movimentos = $clempagemov->sql_record($clempagemov->sql_query_ord(null, "distinct e81_codmov", "", " e81_codage=$agenda and e82_codord=$aordem "));
        $numrows_movimentos = $clempagemov->numrows;
        if ($numrows_movimentos > 0) {
            db_fieldsmemory($result_movimentos, 0);
            if ($sqlerro == false) {
                $clempagemov->e81_codmov = $e81_codmov;
                $clempagemov->e81_valor = $avalor;
                $clempagemov->alterar($e81_codmov);
                if ($clempagemov->erro_status == 0) {
                    $erro_msg = $clempagemov->erro_msg;
                    $sqlerro = true;
                }
            }

            if ($sqlerro == false) {
                $clempagepag->excluir($e81_codmov);
                if ($clempagepag->erro_status == 0) {
                    $erro_msg = $clempagepag->erro_msg;
                    $sqlerro = true;
                }
            }

            if ($agtipo != 0) {
                if ($sqlerro == false) {
                    $clempagepag->incluir($e81_codmov, $agtipo);
                    if ($clempagepag->erro_status == 0) {
                        $erro_msg = $clempagepag->erro_msg;
                        $sqlerro = true;
                    }
                }
            }

            if ($sqlerro == false) {
                $clempagemovforma->excluir($e81_codmov);
                if ($clempagemovforma->erro_status == 0) {
                    $erro_msg = $clempagemovforma->erro_msg;
                    $sqlerro = true;
                }
            }
            if ($aforma != 0) {
                if ($sqlerro == false) {
                    $clempagemovforma->e97_codmov = $e81_codmov;
                    $clempagemovforma->e97_codforma = $aforma;
                    $clempagemovforma->incluir($e81_codmov);
                    if ($clempagemovforma->erro_status == 0) {
                        $erro_msg = $clempagemovforma->erro_msg;
                        $sqlerro = true;
                    }
                }
            }

            if ($sqlerro == false) {
                $clempagemovconta->excluir($e81_codmov);
                if ($clempagemovconta->erro_status == 0) {
                    $erro_msg = $clempagemovconta->erro_msg;
                    $sqlerro = true;
                }
            }

            if ($aconta != 0 && $aconta != "n") {
                if ($sqlerro == false) {
                    $clempagemovconta->e98_contabanco = $aconta;
                    $clempagemovconta->incluir($e81_codmov);
                    if ($clempagemovconta->erro_status == 0) {
                        $erro_msg = $clempagemovconta->erro_msg;
                        $sqlerro = true;
                    }
                }
            }
            if ($aforma == 3 && $agtipo != 0 && $aconta != 0 && $aconta != "n") {
//	db_msgbox($aforma.' ---- '.$agtipo.' ---- '.$aconta);
                $result = $clempagetipo->sql_record($clempagetipo->sql_query_file($agtipo, 'e83_sequencia as tipsequencia'));
                if ($clempagetipo->numrows > 0) {
                    db_fieldsmemory($result, 0);
                    if ($sqlerro == false) {
                        $clempageconf->e86_codmov = $e81_codmov;
                        $clempageconf->e86_data = date("Y-m-d", db_getsession("DB_datausu"));
                        $clempageconf->e86_cheque = $tipsequencia;
                        $clempageconf->incluir($e81_codmov);
                        if ($clempageconf->erro_status == 0) {
                            $erro_msg = $clempageconf->erro_msg;
                            $sqlerro = true;
                        }
                    }
                }
            }
        }
    }

    if (isset($geraragenda) && 1 == 2) {
        if ($sqlerro == false) {
            $result_facilita = $clempagemod->sql_record($clempagemod->sql_query_modforma(null, "distinct e81_codmov as codmovimento,e83_sequencia as tipsequencia,e83_conta,e83_codmod,e83_codtipo,c63_banco ", "c63_banco", "e84_codmod <> 1 and e97_codforma=3 and e86_codmov is null "));
            $numrows_facilita = $clempagemod->numrows;
            $passargera = true;
            $antigobanco = "";
            for ($i = 0; $i < $numrows_facilita; $i++) {
                db_fieldsmemory($result_facilita, $i);
            }
        }
    }
    //$sqlerro = true;
    db_fim_transacao($sqlerro);
}

//quando entra pela primeira vez
if (empty($e80_data_ano)) {
    $e80_data_ano = date("Y", db_getsession("DB_datausu"));
    $e80_data_mes = date("m", db_getsession("DB_datausu"));
    $e80_data_dia = date("d", db_getsession("DB_datausu"));
    $data = "$e80_data_ano-$e80_data_mes-$e80_data_dia";
}

if (isset($data)) {
    $result01 = $clempage->sql_record($clempage->sql_query_file(null, 'e80_codage', '', "e80_data='$data'"));
    $numrows01 = $clempage->numrows;
}

db_app::load("scripts.js, prototype.js, datagrid.widget.js, messageboard.widget.js, dbtextField.widget.js");

$clrotulo = new rotulocampo;
$clrotulo->label("e80_data");
$clrotulo->label("e83_codtipo");
$clrotulo->label("e80_codage");
$clrotulo->label("e50_codord");
$clrotulo->label("e50_numemp");
$clrotulo->label("e60_numemp");
$clrotulo->label("e60_codemp");
$clrotulo->label("z01_numcgm");
$clrotulo->label("z01_nome");
$clrotulo->label("e60_emiss");
$clrotulo->label("e82_codord");
$clrotulo->label("e87_descgera");
$clrotulo->label('r44_selec');


$dados = "ordem";

?>

<html>
<head>
    <title>Contass Contabilidade e Consultoria Ltda - Página Inicial</title>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
    <meta http-equiv="Expires" CONTENT="0">
    <script language="JavaScript" type="text/javascript" src="scripts/scripts.js"></script>
    <link href="estilos.css" rel="stylesheet" type="text/css">
</head>

<style>
    .center-button {
        display: flex;
        justify-content: center;
        align-items: center;
    }
</style>
<form name="form1" method="post" action="">
    <center>
        <table>
            <tr>
                <td>
                    <fieldset>
                        <table border="0" align="center">
                            <tr>
                                <td nowrap title="<?= @$Te82_codord ?>" align='right'>
                                    <? db_ancora(@$Le82_codord, "js_pesquisae82_codord(true);", $db_opcao); ?>
                                </td>
                                <td nowrap>
                                    <? db_input('e82_codord', 10, $Ie82_codord, true, 'text', $db_opcao, " onchange='js_pesquisae82_codord(false);'") ?>
                                </td>
                                <td>
                                    <? db_ancora("<b>até:</b>", "js_pesquisae82_codord02(true);", $db_opcao); ?>
                                </td>
                                <td nowrap>
                                    <? db_input('e82_codord2', 10, $Ie82_codord, true, 'text', $db_opcao, " onchange='js_pesquisae82_codord02(false);'", "e82_codord02") ?>
                                </td>
                            </tr>
                            <tr>
                                <td nowrap title="<?= $Te60_numemp ?>" align="right">
                                    <? db_ancora(@$Le60_codemp, "js_pesquisae60_codemp(true);", $db_opcao); ?>
                                </td>
                                <td nowrap="">
                                    <input name="e60_codemp" id='e60_codemp' title='<?= $Te60_codemp ?>' size="10"
                                           type='text' onKeyPress="return js_mascara(event);">
                                </td>
                            </tr>
                            <tr>
                                <td style='text-align:right'>
                                    <b>Data Inicial</b>
                                </td>
                                <td nowrap>
                                    <?
                                    db_inputdata("dataordeminicial", null, null, null, true, "text", 1);
                                    ?>
                                </td>
                                <td>
                                    <b>Data Final:</b>
                                </td>
                                <td nowrap>
                                    <?
                                    db_inputdata("dataordemfinal", null, null, null, true, "text", 1);
                                    ?>
                                </td>
                            </tr>
                            <tr>
                                <td nowrap title="<?= @$Tz01_numcgm ?>" align='right'>
                                    <?
                                    db_ancora("<b>Credor:</b>", "js_pesquisaz01_numcgm(true);", $db_opcao);
                                    ?>
                                </td>
                                <td colspan='4'>
                                    <?
                                    db_input('z01_numcgm', 10, $Iz01_numcgm, true, 'text', $db_opcao, " onchange='js_pesquisaz01_numcgm(false);'");
                                    db_input('z01_nome', 40, $Iz01_nome, true, 'text', 3, '')
                                    ?>
                                </td>
                            </tr>
                            <tr>
                                <td nowrap align="right">
                                    <?php db_ancora('Recurso: ', 'js_pesquisarRecurso(true)', 1); ?>
                                </td>
                                <td colspan="4">
                                    <?php db_input('o15_codigo', 10, $Ir44_selec, true, 'text', $db_opcao, 'onchange="js_pesquisarRecurso(false)"'); ?>
                                    <?php db_input('o15_descr', 40, $Ir44_descr, true, 'text', 3, ''); ?>
                                </td>
                            </tr>


                            <?= db_input('ords', 100, '', true, 'hidden', 1); ?>
                            <?= db_input('tords', 40, '', true, 'hidden', 1); ?>
                            <?= db_input('dados', 10, '', true, 'hidden', 1); ?>
                            <?= db_input('agens', 40, '', true, 'hidden', 1); ?>


                        </table>
                        <legend><b>Filtros</b></legend>
                    </fieldset>
                </td>
            </tr>
            <tr>
                <td class='center-button'>
                    <input name="pesquisar" type="button" value="Pesquisar" onclick='js_init2();' style="margin-right: 20px">
                    <input name="limpa" type="button" value="Limpar Campos" onclick='js_limpa();'>
                </td>
            </tr>
            <table>
                <tr>
                    <td colspan="2">
                        <div id='cntgrideventos' style="margin-top: 10px; width: 900px; align-content: center"></div>
                    </td>
                </tr>
            </table>
        </table>

        <table>

        </table>

        <?
        db_menu(db_getsession("DB_id_usuario"), db_getsession("DB_modulo"), db_getsession("DB_anousu"), db_getsession("DB_instit"));
        ?>
</html>
<script>
    function js_reload() {
        document.form1.submit();
    }

    //---ordem 01 --------------------------------------------------------------------------------------
    function js_pesquisae82_codord(mostra) {
        if (mostra == true) {
            js_OpenJanelaIframe('CurrentWindow.corpo', 'db_iframe_pagordem', 'func_pagordem.php?funcao_js=parent.js_mostrapagordem1|e50_codord', 'Pesquisa', true);
        } else {
            ord01 = Number(document.form1.e82_codord.value);
            ord02 = Number(document.form1.e82_codord02.value);
            if (ord01 > ord02 && ord01 != "" && ord02 != "") {
                alert("Selecione uma ordem menor que a segunda!");
                document.form1.e82_codord.focus();
                document.form1.e82_codord.value = '';
            }
        }
    }

    function js_mostrapagordem1(chave1) {
        document.form1.e82_codord.value = chave1;
        db_iframe_pagordem.hide();
    }

    //---fim ordem 01 --------------------------------------------------------------------------------------


    //---ordem 02 --------------------------------------------------------------------------------------
    function js_pesquisae82_codord02(mostra) {
        if (mostra == true) {
            js_OpenJanelaIframe('CurrentWindow.corpo', 'db_iframe_pagordem', 'func_pagordem.php?funcao_js=parent.js_mostrapagordem102|e50_codord', 'Pesquisa', true);
        } else {
            ord01 = Number(document.form1.e82_codord.value);
            ord02 = Number(document.form1.e82_codord02.value);
            if (ord01 > ord02 && ord02 != "" && ord01 != "") {
                alert("Selecione uma ordem maior que a primeira");
                document.form1.e82_codord02.focus();
                document.form1.e82_codord02.value = '';
            }
        }
    }

    function js_mostrapagordem102(chave1, chave2) {
        document.form1.e82_codord02.value = chave1;
        db_iframe_pagordem.hide();
    }

    //---fim ordem 02 --------------------------------------------------------------------------------------

    function js_pesquisae60_codemp(mostra) {
        if (mostra == true) {
            js_OpenJanelaIframe('CurrentWindow.corpo', 'db_iframe_empempenho', 'func_empempenho.php?funcao_js=parent.js_mostraempempenho2|e60_codemp|e60_anousu', 'Pesquisa', true);
        }
    }

    function js_mostraempempenho2(chave1, chave2) {
        document.form1.e60_codemp.value = chave1 + '/' + chave2;
        db_iframe_empempenho.hide();
    }

    function js_pesquisaz01_numcgm(mostra) {
        if (mostra == true) {
            js_OpenJanelaIframe('', 'func_nome', 'func_nome.php?funcao_js=parent.js_mostracgm1|z01_numcgm|z01_nome', 'Pesquisa', true);
        } else {
            if (document.form1.z01_numcgm.value != '') {
                js_OpenJanelaIframe('', 'func_nome', 'func_nome.php?pesquisa_chave=' + document.form1.z01_numcgm.value + '&funcao_js=parent.js_mostracgm', 'Pesquisa', false);
            } else {
                document.form1.z01_nome.value = '';
            }
        }
    }

    function js_mostracgm(erro, chave) {
        document.form1.z01_nome.value = chave;
        if (erro == true) {
            document.form1.z01_numcgm.focus();
            document.form1.z01_numcgm.value = '';
        }
    }

    function js_mostracgm1(chave1, chave2) {
        document.form1.z01_numcgm.value = chave1;
        document.form1.z01_nome.value = chave2;
        func_nome.hide();
    }

    function js_pesquisarRecurso(mostra) {
        if (mostra == true) {
            js_OpenJanelaIframe('CurrentWindow.corpo', 'db_iframe_orctiporec', 'func_orctiporec.php?funcao_js=parent.js_mostraRecurso1|o15_codigo|o15_descr', 'Pesquisa', true);
        } else {
            if (document.form1.o15_codigo.value != '') {
                js_OpenJanelaIframe('CurrentWindow.corpo', 'db_iframe_orctiporec', 'func_orctiporec.php?pesquisa_chave=' + document.form1.o15_codigo.value + '&funcao_js=parent.js_mostraRecurso', 'Pesquisa', false);
            } else {
                document.form1.o15_descr.value = '';
            }
        }
    }

    function js_mostraRecurso(chave, erro) {
        document.form1.o15_descr.value = chave;
        if (erro == true) {
            document.form1.o15_codigo.value = '';
            document.form1.o15_codigo.focus();
        }
    }

    function js_mostraRecurso1(chave1, chave2) {
        document.form1.o15_codigo.value = chave1;
        document.form1.o15_descr.value = chave2;
        db_iframe_orctiporec.hide();
    }

    function js_init2() {

        const e82_codord = document.form1.e82_codord.value || null;
        const e82_codord2 = document.form1.e82_codord02.value || null;
        const e60_codemp = document.form1.e60_codemp.value || null;
        const dataordeminicial = document.form1.dataordeminicial.value || null;
        const dataordemfinal = document.form1.dataordemfinal.value || null;
        const z01_numcgm = document.form1.z01_numcgm.value || null;
        const o15_codigo = document.form1.o15_codigo.value || null;

        oGridOrdens = new DBGrid('gridOrdens');
        oGridOrdens.nameInstance = 'oGridOrdens';
        oGridOrdens.setCellWidth(["9%", "10%", "9%", "9%", "30%", "10%", "11%", "10%"]);
        oGridOrdens.setCellAlign(["left", "center", "center", "center", "left", "right", "right", "center"]);
        oGridOrdens.setHeader(["Empenho", "Lançamento", "Recurso", "OP", "Nome", "Valor OP", "Valor Desconto", "Ação"]);

        oGridOrdens.show($('cntgrideventos'));

        const oParam = {
            exec: "getDadosOpComDesc",
            e82_codord: e82_codord,
            e82_codord2: e82_codord2,
            e60_codemp: e60_codemp,
            dataordeminicial: dataordeminicial,
            dataordemfinal: dataordemfinal,
            z01_numcgm: z01_numcgm,
            o15_codigo: o15_codigo
        };

        js_divCarregando('Aguarde, Consultando Ordens', 'msgBox');
        let url = 'emp4_removedescontoliq.RPC.php';
        const oAjax = new Ajax.Request(
            url, {
                method: 'post',
                parameters: 'json=' + Object.toJSON(oParam),
                onComplete: js_retornogetEventos
            }
        );
    }

    function js_retornogetEventos(oAjax) {
        js_removeObj('msgBox');

        oGridOrdens.clearAll(true);

        try {
            const oRetornoEventos = JSON.parse(oAjax.responseText);

            oRetornoEventos.getDadosOpComDesc.each(function (oLinha, iLinha) {

                oLinha.codemp = "<a onclick='js_JanelaAutomatica(\"empempenho\"," + oLinha.e60_numemp + ");return false;' href='#'>";
                oLinha.codemp += oLinha.e60_codemp + "</a>";
                oLinha.e60_codemp = oLinha.codemp;
                oLinha.acao = "<input id='retencao" + oLinha.e50_valor_desc + "' type='button' value='Excluir' onclick='js_confirmaRemoverDesc(" + oLinha.e82_codord + "," + oLinha.c75_codlan + ","+ oLinha.lancamento_estorno + "," + oLinha.e94_codanu + ");return false;'>"

                const aLinha = [
                    oLinha.e60_codemp,
                    oLinha.c75_codlan,
                    oLinha.o15_codigo,
                    oLinha.e82_codord,
                    oLinha.z01_numcgm,
                    oLinha.e50_valor,
                    oLinha.e50_valor_desc,
                    oLinha.acao
                ];

                oGridOrdens.addRow(aLinha);
            });

            oGridOrdens.renderRows();
        } catch (e) {
            console.error('Error parsing JSON:', e);
        }
    }

    function js_confirmaRemoverDesc(iCodOrdem, iCodLanc, iCodLancEstorno, iCodAnu) {

        js_removeObj('msgBox');

        oGridOrdens.clearAll(true);

        const oParam = {
            exec: "removerDesconto",
            e82_codord: iCodOrdem,
            c75_codlan: iCodLanc,
            e94_codanu: iCodAnu
        };

        let sMsg = "Deseja remover o desconto da Ordem de Pagamento " + iCodOrdem + " (Lançamentos " + iCodLanc + " e " + iCodLancEstorno + ")?";

        if (confirm(sMsg)) {
            js_divCarregando('Aguarde, Removendo Desconto', 'msgBox');
            let url = 'emp4_removedescontoliq.RPC.php';
            const oAjax = new Ajax.Request(
                url, {
                    method: 'post',
                    parameters: 'json=' + Object.toJSON(oParam),
                    onComplete: js_retornoRemoveDesconto
                });
        } else {
            js_init2();
        }
        return false;
    }

    function js_retornoRemoveDesconto(oAjax) {
        js_removeObj('msgBox');
        let oRetornoExclusao = JSON.parse(oAjax.responseText);

        alert(oRetornoExclusao.msgStatus);

        js_init2();
    }

    function js_limpa() {
        location.href = 'emp4_removedescontoliq.php';
    }


</script>
<?
if (isset($atualizar) && $sqlerro == true) {
    db_msgbox($erro_msg);
}

?>

