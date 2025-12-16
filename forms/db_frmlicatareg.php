<?php
//MODULO: licitacao

use ECidade\V3\Extension\Document;

db_postmemory($HTTP_POST_VARS);
$cllicatareg->rotulo->label();
$cllicatareg = new cl_licatareg;
?>
<form name="form1" method="post" action="">
  <center>
    <table align=center style="margin-top:25px;">

      <tr>
        <td>
          <fieldset style="margin-top: 30px;">
            <legend>Ata de Registro de Preço</legend>
            <table border="0">
              <tr>
                <td nowrap title="<?= @$Tl221_sequencial ?>">
                  <input name="oid" type="hidden" value="<?= @$oid ?>">
                  <?= @$Ll221_sequencial ?>
                </td>
                <td>
                  <?php
                  db_input('l221_sequencial', 10, $Il221_sequencial, true, 'text', 3, "")
                  ?>
                </td>
              </tr>
              <tr>
                <td nowrap title="<?= @$Tl221_licitacao ?>">
                  <?php
                  if (isset($l221_sequencial) && $l221_sequencial != "" && $l221_sequencial != null) {
                    echo "<b>Licitação:</b>";
                  } else {
                    db_ancora("Licitação: ", "js_pesquisarLicitacao(true);", $iOpcaoLicitacao);
                  }
                  ?>
                </td>
                <td>
                  <?php
                  if (isset($l221_sequencial) && $l221_sequencial != "" && $l221_sequencial != null) {
                    db_input('l221_licitacao', 10, $Il221_licitacao, true, 'text', 3, " onChange='js_pesquisarLicitacao(false);'");
                  } else {
                    db_input('l221_licitacao', 10, $Il221_licitacao, true, 'text', $iOpcaoLicitacao, " onChange='js_pesquisarLicitacao(false);'");
                  }
                  ?>
                </td>
              </tr>
              <tr>
                <td nowrap title="<?= @$Tl221_numata ?>">
                  <?php echo "<b>Número da Ata:</b>" ?>
                </td>
                <td>
                  <?php
                  db_input('l221_numata', 10, $Il221_numata, true, 'text', $db_opcao, "")
                  ?>
                </td>
              </tr>
              <tr>
                <td nowrap title="<?= @$Tl221_exercicio ?>">
                  <?php echo "<b>Exercí­cio da Ata:</b>" ?>
                </td>
                <td>
                  <?php
                  db_input('l221_exercicio', 4, $Il221_exercicio, true, 'text', ($db_opcao == 3 ? 3 : ""), "")
                  ?>
                </td>
              </tr>
              <tr>
                <td nowrap title="<?= @$Tl221_fornecedor ?>">
                  <?= @$Ll221_fornecedor ?>
                </td>
                <td>
                  <?php

                  if (isset($l221_sequencial) && $l221_sequencial != "" && $l221_sequencial != null) {


                    $result_forn = $cllicatareg->sql_record("select z01_numcgm, z01_nome
                                        from  licatareg
                                        inner join cgm on
                                        cgm.z01_numcgm = licatareg.l221_fornecedor
                                        where
                                        l221_sequencial =" . $l221_sequencial);
                    $oForn = db_utils::fieldsMemory($result_forn, $iIndiceTipo);
                    $tipo[$oForn->z01_numcgm] = $oForn->z01_nome;
                    db_select("l221_fornecedor", $tipo, true, $db_opcao, "style='width: 100%;'");
                  } else {
                    $tipo = array();
                    $tipo[0] = "Selecione";
                    $result_forn = $cllicatareg->sql_record(" 	SELECT DISTINCT z01_numcgm,z01_nome
                                            FROM liclicitem
                                            INNER JOIN pcprocitem ON liclicitem.l21_codpcprocitem = pcprocitem.pc81_codprocitem
                                            LEFT JOIN pcorcamitemproc ON pc31_pcprocitem = pc81_codprocitem
                                            INNER JOIN pcproc ON pcproc.pc80_codproc = pcprocitem.pc81_codproc
                                            LEFT JOIN itemprecoreferencia ON si02_itemproccompra = pcorcamitemproc.pc31_orcamitem
                                            INNER JOIN solicitem ON solicitem.pc11_codigo = pcprocitem.pc81_solicitem
                                            INNER JOIN solicita ON solicita.pc10_numero = solicitem.pc11_numero
                                            INNER JOIN db_depart ON db_depart.coddepto = solicita.pc10_depto
                                            LEFT JOIN liclicita ON liclicita.l20_codigo = liclicitem.l21_codliclicita
                                            LEFT JOIN licsituacao ON l08_sequencial = l20_licsituacao
                                            LEFT JOIN cflicita ON cflicita.l03_codigo = liclicita.l20_codtipocom
                                            LEFT JOIN pctipocompra ON pctipocompra.pc50_codcom = cflicita.l03_codcom
                                            LEFT JOIN solicitemunid ON solicitemunid.pc17_codigo = solicitem.pc11_codigo
                                            LEFT JOIN matunid ON matunid.m61_codmatunid = solicitemunid.pc17_unid
                                            LEFT JOIN pcorcamitemlic ON l21_codigo = pc26_liclicitem
                                            LEFT JOIN pcorcamval ON pc26_orcamitem = pc23_orcamitem
                                            LEFT JOIN pcorcamjulg ON pcorcamval.pc23_orcamitem = pcorcamjulg.pc24_orcamitem
                                            AND pcorcamval.pc23_orcamforne = pcorcamjulg.pc24_orcamforne
                                            LEFT JOIN pcorcamforne ON pc21_orcamforne = pc23_orcamforne
                                            LEFT JOIN cgm ON pc21_numcgm = z01_numcgm
                                            LEFT JOIN db_usuarios ON pcproc.pc80_usuario = db_usuarios.id_usuario
                                            LEFT JOIN solicitempcmater ON solicitempcmater.pc16_solicitem = solicitem.pc11_codigo
                                            LEFT JOIN pcmater ON pcmater.pc01_codmater = solicitempcmater.pc16_codmater
                                            LEFT JOIN pcsubgrupo ON pcsubgrupo.pc04_codsubgrupo = pcmater.pc01_codsubgrupo
                                            LEFT JOIN pctipo ON pctipo.pc05_codtipo = pcsubgrupo.pc04_codtipo
                                            LEFT JOIN solicitemele ON solicitemele.pc18_solicitem = solicitem.pc11_codigo
                                            LEFT JOIN orcelemento ON orcelemento.o56_codele = solicitemele.pc18_codele
                                            AND orcelemento.o56_anousu = " . db_getsession("DB_anousu") . "
                                            LEFT JOIN empautitempcprocitem ON empautitempcprocitem.e73_pcprocitem = pcprocitem.pc81_codprocitem
                                            LEFT JOIN empautitem ON empautitem.e55_autori = empautitempcprocitem.e73_autori
                                            AND empautitem.e55_sequen = empautitempcprocitem.e73_sequen
                                            LEFT JOIN empautoriza ON empautoriza.e54_autori = empautitem.e55_autori
                                            LEFT JOIN empempaut ON empempaut.e61_autori = empautitem.e55_autori
                                            LEFT JOIN empempenho ON empempenho.e60_numemp = empempaut.e61_numemp
                                            LEFT JOIN pcdotac ON solicitem.pc11_codigo = pcdotac.pc13_codigo
                                            WHERE l21_codliclicita = " . $l221_licitacao . "
                                            ORDER BY z01_nome ");


                    for ($iIndiceTipo = 0; $iIndiceTipo < $cllicatareg->numrows; $iIndiceTipo++) {

                      $oForn = db_utils::fieldsMemory($result_forn, $iIndiceTipo);
                      if ($oForn->z01_numcgm != null && $oForn->z01_nome != null) {
                        $tipo[$oForn->z01_numcgm] = $oForn->z01_nome;
                      }
                    }


                    db_select("l221_fornecedor", $tipo, true, $db_opcao, "style='width: 100%;'");
                  }

                  ?>
                </td>
              </tr>
              <tr>
                <td nowrap title="<?= @$Tl221_dataini ?>">
                  <?php echo "<b>Vigência:</b>" ?>
                </td>
                <td>
                  <?php
                  db_inputdata('l221_dataini', @$l221_dataini_dia, @$l221_dataini_mes, @$l221_dataini_ano, true, 'text', $db_opcao, "");
                  echo "<b>Á</b>";
                  db_inputdata('l221_datafinal', @$l221_datafinal_dia, @$l221_datafinal_mes, @$l221_datafinal_ano, true, 'text', $db_opcao, "");
                  ?>
                </td>
              </tr>

              <tr>
                <td nowrap title="<?= @$Tl221_datapublica ?>">
                  <?php echo "<b>Data de Publicação:</b>" ?>
                </td>
                <td>
                  <?php
                  db_inputdata('l221_datapublica', @$l221_datapublica_dia, @$l221_datapublica_mes, @$l221_datapublica_ano, true, 'text', $db_opcao, "")
                  ?>
                </td>
              </tr>
              <tr>
                <td nowrap title="<?= @$Tl221_veiculopublica ?>">
                  <?php echo "<b>Veí­culo de Publicação:</b>" ?>
                </td>
                <td>
                  <?php
                  db_input('l221_veiculopublica', 82, 3, true, 'text', $db_opcao, "")
                  ?>
                </td>
              </tr>
            </table>
            <fieldset>
              <legend>Objeto</legend>
              <table>
                <tr>

                  <td>
                    <?php

                    db_textarea('l20_objeto', 0, 100, $Il20_objeto, true, 'text',3, "onkeyup='limitaTextareaobj(this);' onkeypress='doNothing()';");

                    ?>
                  </td>
                </tr>
              </table>
            </fieldset>

          </fieldset>

        </td>
      </tr>
    </table>
  </center>
  <input name="<?= ($db_opcao == 1 ? "incluir" : ($db_opcao == 2 || $db_opcao == 22 ? "alterar" : "excluir")) ?>" type="submit" id="db_opcao" value="<?= ($db_opcao == 1 ? "Incluir" : ($db_opcao == 2 || $db_opcao == 22 ? "Alterar" : "Excluir")) ?>" <?= ($db_botao == false ? "disabled" : "") ?>>
  <input name="pesquisar" type="button" id="pesquisar" value="Pesquisar" onclick="js_pesquisa();">
</form>
<script>
   <?php if ($db_opcao == 1): ?>
    document.form1.l221_exercicio.value = '<?= db_getsession("DB_anousu") ?>';
  <?php else: ?>
    document.form1.l221_exercicio.value = document.getElementById('l221_exercicio').value;
  <?php endif; ?>

  function js_pesquisa() {
    js_OpenJanelaIframe('', 'db_iframe_licatareg', 'func_licatareg.php?funcao_js=parent.js_preenchepesquisa|0', 'Pesquisa', true);
  }

  function js_preenchepesquisa(chave) {
    db_iframe_licatareg.hide();
    <?php
    if ($db_opcao != 1) {
      echo " location.href = '" . basename($GLOBALS["HTTP_SERVER_VARS"]["PHP_SELF"]) . "?chavepesquisa='+chave";
    }
    ?>
  }

  function js_pesquisarLicitacao(lMostra) {

    var sArquivo = 'func_liclicita.php?situacao=10&tiponatu=2&funcao_js=parent.';

    if (lMostra == true) {
      sArquivo += 'js_mostraLicitacao|l20_codigo|l20_objeto';
    } else {

      var iNumeroLicitacao = document.getElementById('l221_licitacao').value;



      sArquivo += 'js_mostraLicitacaoHidden&pesquisa_chave=' + iNumeroLicitacao + '&sCampoRetorno=l20_codigo';

    }

    js_OpenJanelaIframe('', 'db_iframe_proc', sArquivo, 'Pesquisa de Licitação', lMostra);
  }

  function js_mostraLicitacao(iCodigoLicitacao, descricao) {

    location.href = 'lic1_licatareg001.php?l221_licitacao=' + iCodigoLicitacao + '&l20_objeto=' + descricao;

    /*document.form1.l20_codigo.value = iCodigoLicitacao;
    document.form1.l20_objeto.value = descricao;
    document.form1.l221_exercicio.value = <?= db_getsession('DB_anousu') ?>*/

    db_iframe_proc.hide();


  }

  function js_mostraLicitacaoHidden(descricao, lErro) {

    /**
     * Nao encontrou Licitacao
     */
    if (!lErro) {
      location.href = 'lic1_licatareg001.php?l221_licitacao=' + document.getElementById('l221_licitacao').value + '&l20_objeto=' + descricao;
    } else {
      alert("Licitação não permitida!");
      location.href = 'lic1_licatareg001.php';
    }

  }
</script>
