<?
//MODULO: acordos
$clacordoleis->rotulo->label();

$rsTipos = db_query("SELECT ac55_sequencial, ac55_descricao FROM acordoleistipo ORDER BY ac55_sequencial");
$aTipos = array();
if ($rsTipos && pg_num_rows($rsTipos) > 0) {
  for ($i = 0; $i < pg_num_rows($rsTipos); $i++) {
    $dados = db_utils::fieldsMemory($rsTipos, $i);
    $aTipos[$dados->ac55_sequencial] = $dados->ac55_descricao;
  }
}
?>
<form name="form1" method="post" action="">
    <center>
        <table align=center style="margin-top:25px;">
            <tr>
                <td align=center>

                    <fieldset>
                        <legend><b>Leis de Contratos</b></legend>
                        <table border="0">
                            <tr>
                                <td nowrap title="<?= @$Tac54_sequencial ?>">
                                    <input name="oid" type="hidden" value="<?= @$ac54_sequencial ?>">
                                    <?= @$Lac54_sequencial ?>
                                </td>
                                <td>
                                    <?
                                    db_input('ac54_sequencial', 10, $Iac54_sequencial, true, 'text', 3, "")
                                    ?>
                                </td>
                            </tr>
                            <tr>
                                <td nowrap title="<?= @$Tac54_descricao ?>">
                                    <?= @$Lac54_descricao ?>
                                </td>
                                <td>
                                    <?
                                    db_textarea('ac54_descricao', 3, 48, $Iac54_descricao, true, 'text', $db_opcao, "", "", "", "100");
                                    ?>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Tipo:</strong></td>
                                <td>
                                    <?
                                    db_select('ac54_tipo', $aTipos, true, $db_opcao);
                                    ?>
                                </td>
                            </tr>
                            <tr>
                                
                                <td><strong>Ativo:</strong></td>
                                <td>
                                    <?
                                    $opcoes_ativa = array('t' => 'Sim','f' => 'Não');
                                    db_select('ac54_ativa',$opcoes_ativa, true, $db_opcao);
                                    ?>
                                </td>
                            </tr>
                        </table>
                    </fieldset>

                </td>
            </tr>
        </table>
    </center>
    <input name="<?= ($db_opcao == 1 ? "incluir" : ($db_opcao == 2 || $db_opcao == 22 ? "alterar" : "excluir")) ?>"
           type="submit" id="db_opcao"
           value="<?= ($db_opcao == 1 ? "Incluir" : ($db_opcao == 2 || $db_opcao == 22 ? "Alterar" : "Excluir")) ?>" <?= ($db_botao == false ? "disabled" : "") ?> >
    <input name="pesquisar" type="button" id="pesquisar" value="Pesquisar" onclick="js_pesquisa();">
</form>
<script>
    function js_pesquisa() {
        js_OpenJanelaIframe('CurrentWindow.corpo', 'db_iframe_acordoleis', 'func_acordoleis.php?funcao_js=parent.js_preenchepesquisa|0', 'Pesquisa', true);
    }
    function js_preenchepesquisa(chave) {
        db_iframe_acordoleis.hide();
        <?
        if($db_opcao!=1){
          echo " location.href = '".basename($GLOBALS["HTTP_SERVER_VARS"]["PHP_SELF"])."?chavepesquisa='+chave";
        }
        ?>
    }
</script>
