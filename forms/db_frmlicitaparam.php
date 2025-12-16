<?php
/*
 *     E-cidade Software Publico para Gestao Municipal
 *  Copyright (C) 2009  DBselller Servicos de Informatica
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

//MODULO: licitação
$cllicitaparam->rotulo->label();
?>
<form name="form1" method="post" action="">
    <center>
        <table>
            <tr>
                <td>
                    <fieldset>
                        <legend><b>Parâmetros</b></legend>
                        <table border="0">
                            <tr>
                            <tr>
                                <td nowrap title="<?= @$Tl12_escolherprocesso ?>">
                                    <?= @$Ll12_escolherprocesso ?>
                                </td>
                                <td>
                                    <?php
                                    $x = array("f" => "NÃO", "t" => "SIM");
                                    db_select('l12_escolherprocesso', $x, true, $db_opcao, "");
                                    ?>
                                </td>
                            </tr>

                            <tr>
                                <td nowrap title="<?= @$Tl12_escolheprotocolo ?>">
                                    <?= @$Ll12_escolheprotocolo ?>
                                </td>
                                <td>
                                    <?php
                                    $x = array("f" => "NÃO", "t" => "SIM");
                                    db_select('l12_escolheprotocolo', $x, true, $db_opcao, "");
                                    ?>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <strong>Disp. licitação na web até o julgamento:</strong>
                                </td>
                                <td>
                                    <?php
                                    $x = getValoresPadroesCampo("l12_tipoliberacaoweb");
                                    //$x = array("f"=>"NÃO","t"=>"SIM");
                                    db_select('l12_tipoliberacaoweb', $x, true, $db_opcao, "onChange=js_liberacaoWebDias();");
                                    ?>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <strong>Emitir usuário no relatório de adjudicação:</strong>
                                </td>
                                <td>
                                    <?php
                                    $x = array("f" => "NÃO", "t" => "SIM");
                                    db_select('l12_usuarioadjundica', $x, true, $db_opcao, "");
                                    ?>
                                </td>
                            </tr>

                            <?php $sDisplay = $l12_tipoliberacaoweb <> 1 ? '' : 'none'; ?>
                            <tr id="trLiberacaoWebDias" style="display: <?= $sDisplay; ?>;">
                                <td nowrap title="<?= @$Tl12_qtdediasliberacaoweb ?>">
                                    <?= @$Ll12_qtdediasliberacaoweb ?>
                                </td>
                                <td>
                                    <?php
                                    db_input('l12_qtdediasliberacaoweb', 5, 0, true, 'text', $db_opcao);
                                    ?>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <strong>Validação no Cadastro de Fornecedores (Telefone/Email/Conta Bancária)</strong>
                                </td>
                                <td>
                                    <?php
                                    $x = array("f" => "NÃO", "t" => "SIM");
                                    db_select('l12_validacadfornecedor', $x, true, $db_opcao, "");
                                    ?>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <strong>Validação do PNCP</strong>
                                </td>
                                <td>
                                    <?php
                                    $x = array("f" => "NÃO", "t" => "SIM");
                                    db_select('l12_pncp', $x, true, $db_opcao, "");
                                    ?>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <strong>Numeração Manual na Licitação</strong>
                                </td>
                                <td>
                                    <?php
                                    $x = array("f" => "NÃO", "t" => "SIM");
                                    db_select('l12_numeracaomanual', $x, true, $db_opcao, "");
                                    ?>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <strong>Validação no Cadastro de Fornecedores (Telefone/Email)</strong>
                                </td>
                                <td>
                                    <?php
                                    $x = array("f" => "NÃO", "t" => "SIM");
                                    db_select('l12_validafornecedor_emailtel', $x, true, $db_opcao, "");
                                    ?>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <strong>Plataforma eletrônica ativa</strong>
                                </td>
                                <td>
                                    <select name="l12_acessoapipcp" id="l12_acessoapipcp" onchange="js_togglePlataformaEletronica();">
                                        <option value="f" <?= ($l12_acessoapipcp == 'f') ? 'selected' : '' ?>>NÃO</option>
                                        <option value="t" <?= ($l12_acessoapipcp == 't') ? 'selected' : '' ?>>SIM</option>
                                    </select>
                                    <select name="l12_plataformaeletronica" id="l12_plataformaeletronica" style="display:none;">
                                        <option value="0" <?= ($l12_plataformaeletronica == '0') ? 'selected' : '' ?>>Selecione</option>
                                        <option value="1" <?= ($l12_plataformaeletronica == '1') ? 'selected' : '' ?>>Portal de Compras Públicas</option>
                                        <option value="2" value="t" <?= ($l12_plataformaeletronica == '2') ? 'selected' : '' ?>>LicitarDigital</option>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <strong>Adjudicar Processo RP</strong>
                                </td>
                                <td>
                                    <?php
                                    $x = array("f" => "NÃO", "t" => "SIM");
                                    db_select('l12_adjudicarprocesso', $x, true, $db_opcao, "");
                                    ?>
                                </td>
                            </tr>
                        </table>
                    </fieldset>
                <td>
            </tr>
        </table>
    </center>

    <input name="<?= ($db_opcao == 1 ? "incluir" : ($db_opcao == 2 || $db_opcao == 22 ? "alterar" : "excluir")) ?>"
           type="submit"
           id="db_opcao"
           value="<?= ($db_opcao == 1 ? "Incluir" : ($db_opcao == 2 || $db_opcao == 22 ? "Alterar" : "Excluir")) ?>"
        <?= ($db_botao == false ? "disabled" : "") ?>
           onclick="return validarPlataformaEletronica();">

    <input name="pesquisar" type="button" id="pesquisar" value="Pesquisar" onclick="js_pesquisa();">

</form>
<script type="text/javascript">
    function js_pesquisa() {
        js_OpenJanelaIframe('top.corpo',
            'db_iframe_licitaparam',
            'func_licitaparam.php?funcao_js=parent.js_preenchepesquisa|l12_instit',
            'Pesquisa', true);
    }

    function js_preenchepesquisa(chave) {
        db_iframe_licitaparam.hide();
        <?php
        if ($db_opcao != 1) {
            echo " location.href = '" . basename($GLOBALS["HTTP_SERVER_VARS"]["PHP_SELF"]) . "?chavepesquisa='+chave";
        }
        ?>
    }

    function validarPlataformaEletronica() {
        var acessoApi = document.getElementById('l12_acessoapipcp');
        var plataforma = document.getElementById('l12_plataformaeletronica');
        if (acessoApi && plataforma && acessoApi.value === 't' && plataforma.value === '0') {
            alert('Selecione uma Plataforma Eletrônica.');
            plataforma.focus();
            return false;
        }
        return true;
    }

    function js_liberacaoWebDias() {

        if ($F('l12_tipoliberacaoweb') == 2) {
            $('trLiberacaoWebDias').style.display = '';
        } else {
            $('trLiberacaoWebDias').style.display = 'none';
        }
    }

    function js_togglePlataformaEletronica() {
        var acessoApi = document.getElementById('l12_acessoapipcp');
        var plataforma = document.getElementById('l12_plataformaeletronica');
        if (acessoApi.value === 't') {
            plataforma.style.display = '';
        } else {
            plataforma.style.display = 'none';
            plataforma.value = '0'; // Reseta o valor para "Selecione" quando a plataforma eletrônica não estiver ativa
        }
    }

    // Inicializa o estado ao carregar a página
    window.onload = function() {
        js_togglePlataformaEletronica();
    };
</script>
