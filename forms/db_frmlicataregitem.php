<?php
//MODULO: licitacao
$cllicataregitem->rotulo->label();
?>
<style>
  /* Ajustes visuais sem alterar funcionalidade */
  #dadosDaOrdem {
    border-collapse: collapse;
    border-radius: 6px;
    overflow: hidden;
    box-shadow: 0 2px 6px rgba(0,0,0,.08);
    background-color: #ffffff;
  }
  #dadosDaOrdem .table_header {
    background: #f4f6f8;
    color: #333;
    font-weight: 600;
    font-size: 12px;
    letter-spacing: .2px;
  }
  #dadosDaOrdem td {
    border: 1px solid #dfe3e8;
    padding: 8px 10px;
    height: 28px;
  }
  #dadosDaOrdem tbody tr:nth-child(even) td {
    background: #fafbfc;
  }
  #dadosDaOrdem tbody tr:hover td {
    background: #eef5ff;
  }
  #valor_total {
    color: #0b6efd;
  }
</style>
<?php
db_app::load("scripts.js");
db_app::load("prototype.js");
db_app::load("datagrid.widget.js");
db_app::load("strings.js");
db_app::load("grid.style.css");
db_app::load("classes/dbViewAvaliacoes.classe.js");
db_app::load("widgets/windowAux.widget.js");
db_app::load("widgets/dbmessageBoard.widget.js");
db_app::load("dbcomboBox.widget.js");
db_app::load("estilos.bootstrap.css");
db_app::load("sweetalert.js");
db_app::load("just-validate.js");
?>
<form name="form1" method="post" action="">
  <input type="hidden" name="l222_licatareg" id="l222_licatareg" value="<?= isset($l222_licatareg) ? htmlspecialchars($l222_licatareg, ENT_QUOTES, 'UTF-8') : '' ?>">
  <center>
    <table border='0' cellspacing="0" cellpadding="0" width='90%' id="dadosDaOrdem">
      <tr class=''>
        <td class='table_header' align='center' style='border-style: outset;'><b id='mark_all' title='Marcar todos os itens' style='cursor:pointer'>M</b></td>
        <td class='table_header' align='center' style='border-style: outset;'><b>Ordem</b></td>
        <td class='table_header' align='center' style='border-style: outset;'><b>Item</b></td>
        <td class='table_header' align='center' style='border-style: outset;'><b>Descrição Item</b></td>
        <td class='table_header' align='center' style='border-style: outset;'><b>Unidade</b></td>
        <td class='table_header' align='center' style='border-style: outset;'><b>Quantidade</b></td>
        <td class='table_header' align='center' style='border-style: outset;'><b>Vlr Unitario</b></td>
        <td class='table_header' align='center' style='border-style: outset;'><b>Vlr Total</b></td>

      </tr>
      <tbody id='dados' style='height:150px;width:95%;overflow:scroll;overflow-x:hidden;background-color:white'>
        <?php
        $SomaTotal = 0;
        if ((isset($l222_licatareg) && $l222_licatareg != "" && isset($licitacao) && $licitacao != "" && isset($fornecedor) && $fornecedor != "")) {


          $sSQLemp  = "SELECT DISTINCT
                            l21_ordem,
                            pc01_codmater,
                            pc01_descrmater AS descricao,
                            pc01_complmater as complemento,
                            m61_descr,
                            pc23_quant,
                            pc23_vlrun,
                            pc23_percentualdesconto,
                            pc21_numcgm,
                            l21_codigo,
                            licataregitem.l222_liclicitem
                    FROM liclicitem
                    join licatareg on licatareg.l221_licitacao = liclicitem.l21_codliclicita
                    INNER JOIN pcprocitem ON liclicitem.l21_codpcprocitem = pcprocitem.pc81_codprocitem
                    INNER JOIN pcproc ON pcproc.pc80_codproc = pcprocitem.pc81_codproc
                    INNER JOIN solicitem ON solicitem.pc11_codigo = pcprocitem.pc81_solicitem
                    INNER JOIN solicita ON solicita.pc10_numero = solicitem.pc11_numero
                    LEFT JOIN liclicita ON liclicita.l20_codigo = liclicitem.l21_codliclicita
                    LEFT JOIN solicitemunid ON solicitemunid.pc17_codigo = solicitem.pc11_codigo
                    LEFT JOIN matunid ON matunid.m61_codmatunid = solicitemunid.pc17_unid
                    LEFT JOIN pcorcamitemlic ON l21_codigo = pc26_liclicitem
                    LEFT JOIN pcorcamval ON pc26_orcamitem = pc23_orcamitem
                    LEFT JOIN pcorcamjulg ON pcorcamval.pc23_orcamitem = pcorcamjulg.pc24_orcamitem
                    AND pcorcamval.pc23_orcamforne = pcorcamjulg.pc24_orcamforne
                    LEFT JOIN pcorcamforne ON pc21_orcamforne = pc23_orcamforne
                    LEFT JOIN cgm ON pc21_numcgm = z01_numcgm
                    LEFT JOIN solicitempcmater ON solicitempcmater.pc16_solicitem = solicitem.pc11_codigo
                    LEFT JOIN pcmater ON pcmater.pc01_codmater = solicitempcmater.pc16_codmater
                    LEFT JOIN licataregitem ON licataregitem.l222_liclicitem = liclicitem.l21_codigo and licataregitem.l222_licatareg = licatareg.l221_sequencial
                    WHERE l21_codliclicita = $licitacao and pc24_pontuacao=1 and pc21_numcgm = $fornecedor
                    $sqlAtaIclusao
                    ORDER BY l21_ordem";

          if($db_opcao == 33){
              $sSQLemp  = "SELECT DISTINCT
                            l21_ordem,
                            pc01_codmater,
                            pc01_descrmater AS descricao,
                            pc01_complmater as complemento,
                            m61_descr,
                            l222_quantidade as pc23_quant,
                            l222_valorunit as pc23_vlrun,
                            pc23_percentualdesconto,
                            pc21_numcgm,
                            l21_codigo,
                            licataregitem.l222_liclicitem
                    FROM liclicitem
                    join licatareg on licatareg.l221_licitacao = liclicitem.l21_codliclicita
                    INNER JOIN pcprocitem ON liclicitem.l21_codpcprocitem = pcprocitem.pc81_codprocitem
                    INNER JOIN pcproc ON pcproc.pc80_codproc = pcprocitem.pc81_codproc
                    INNER JOIN solicitem ON solicitem.pc11_codigo = pcprocitem.pc81_solicitem
                    INNER JOIN solicita ON solicita.pc10_numero = solicitem.pc11_numero
                    LEFT JOIN liclicita ON liclicita.l20_codigo = liclicitem.l21_codliclicita
                    LEFT JOIN solicitemunid ON solicitemunid.pc17_codigo = solicitem.pc11_codigo
                    LEFT JOIN matunid ON matunid.m61_codmatunid = solicitemunid.pc17_unid
                    LEFT JOIN pcorcamitemlic ON l21_codigo = pc26_liclicitem
                    LEFT JOIN pcorcamval ON pc26_orcamitem = pc23_orcamitem
                    LEFT JOIN pcorcamjulg ON pcorcamval.pc23_orcamitem = pcorcamjulg.pc24_orcamitem
                    AND pcorcamval.pc23_orcamforne = pcorcamjulg.pc24_orcamforne
                    LEFT JOIN pcorcamforne ON pc21_orcamforne = pc23_orcamforne
                    LEFT JOIN cgm ON pc21_numcgm = z01_numcgm
                    LEFT JOIN solicitempcmater ON solicitempcmater.pc16_solicitem = solicitem.pc11_codigo
                    LEFT JOIN pcmater ON pcmater.pc01_codmater = solicitempcmater.pc16_codmater
                    LEFT JOIN licataregitem ON licataregitem.l222_liclicitem = liclicitem.l21_codigo and licataregitem.l222_licatareg = licatareg.l221_sequencial
                    WHERE l21_codliclicita = $licitacao and pc24_pontuacao=1 and pc21_numcgm = $fornecedor
                    $sqlAtaIclusao
                    ORDER BY l21_ordem";
          }

          $result   = db_query($sSQLemp);

          $numrows  = pg_num_rows($result);

          $sClassName = 'normal';
          $sChecked   = '';

          $SomaTotal = 0;
          for ($i = 0; $i < $numrows; $i++) {

            $disabled    = null;
            $iOpcao      = 1;
            $sClassName  = "normal";
            db_fieldsmemory($result, $i);
            $rsQtdAtasItem = db_query("select sum(l222_quantidade) as qtditematas from licataregitem where l222_liclicitem = $l21_codigo");
            db_fieldsmemory($rsQtdAtasItem, 0);

            //remove a quantidade das atas geradas
            if($db_opcao != 33) {
               $pc23_quant = $pc23_quant - $qtditematas;
            }
            // Se a quantidade for zero ou negativa, o checkbox deve vir bloqueado (disabled)
            $isZeroQty = ((float)$pc23_quant <= 0);
            $isChecked = (isset($l222_liclicitem) && $l222_liclicitem !== '' && $l222_liclicitem !== null);
            $isEnabled = ($isChecked && !$isZeroQty);
            $checked = $isEnabled ? " checked" : "";
            $disabledCheckbox = $isZeroQty ? " disabled" : "";

            echo "<tr>";

            // Checkbox selecionar
            echo "  <td class='linhagrid' align='center'><input type='checkbox' name='selected_items[]' value='".$l21_codigo."'".$checked.$disabledCheckbox."></td>";

            // Sequencia
            echo "  <td class='linhagrid' id='sequen{$l21_ordem}' align='center'  style='border-style: outset;height:5px;'>$l21_ordem</td>";

            // Número do empenho
            echo "  <td class='linhagrid' align='center'  style='border-style: outset;height5px;'>$pc01_codmater</td>";

            // Sequência do empenho
            echo "  <td class='linhagrid' align='center' title='".mb_strtoupper($complemento, 'ISO-8859-1')."'  style='border-style: outset;height5px;'>$descricao</td>";

            // Código do item
            echo "  <td class='linhagrid' align='center'  style='border-style: outset;height5px;'>$m61_descr</td>";

            // Quantidade
            $inputDisabledAttr = $isEnabled ? "" : " disabled";
            $displayQty = (float)$pc23_quant;
            if ($displayQty < 0) { $displayQty = 0; }
            echo "  <td class='linhagrid' align='center'  style='border-style: outset;height5px;'>"
                . "<input class='campo-quantidade js-qtd' data-key='$l21_codigo' type='number' min='0' max='" . htmlspecialchars($displayQty, ENT_QUOTES, 'UTF-8') . "' data-max='" . htmlspecialchars($displayQty, ENT_QUOTES, 'UTF-8') . "' name='quantidade[$l21_codigo]' value='" . htmlspecialchars($displayQty, ENT_QUOTES, 'UTF-8') . "' title='Qtd. máxima: " . htmlspecialchars($displayQty, ENT_QUOTES, 'UTF-8') . "'" . $inputDisabledAttr . ">"
                . "</td>";

            // Valor Unitário
            $vlrun_br = str_replace('.', ',', (string)$pc23_vlrun);
            echo "  <td class='linhagrid' align='center'  style='border-style: outset;height5px;'>"
                . "<input class='js-vlr' data-key='$l21_codigo' name='vlrun[$l21_codigo]' value='" . htmlspecialchars($vlrun_br, ENT_QUOTES, 'UTF-8') . "'" . $inputDisabledAttr . ">"
                . "</td>";

            // Total por linha e acumulo do total somente se marcado
            $vlrtotal = (float)$pc23_quant * (float)$pc23_vlrun;
            if ($isChecked) { $SomaTotal += $vlrtotal; }
            echo "  <td class='linhagrid' align='center'  style='border-style: outset;height5px;'><span class='js-total' data-key='$l21_codigo'>" . number_format($vlrtotal, 2, ',', '.') . "</span></td>";
          }
        }

        echo " <tr style='height: 35; background-color:#EEEFF2; border-top:1px solid #444444;'>";

        echo " <td colspan='8' align='right'><b>Total dos Itens: </b><span id='valor_total'><b>" . number_format($SomaTotal, 2, ',', '.') . "</b></span></td>";
        ?>
        </tr>

      </tbody>
    </table>
  </center>
    <?php if ($db_opcao == 1):?>
        <input style="margin: 10px" class="btn btn-success" name="incluir" type="submit" id="db_opcao" value="Salvar" <?= ($db_botao == false ? "disabled" : "") ?>>
    <?php endif;?>

    <?php if ($db_opcao == 2 || $db_opcao == 22 ):?>
        <input  style="margin: 10px" class="btn btn-success" name="alterar" type="submit" id="db_opcao" value="Alterar" <?= ($db_botao == false ? "disabled" : "") ?>>
    <?php endif;?>

    <?php if ($db_opcao == 3 || $db_opcao == 33 ):?>
        <input style="margin: 10px" class="btn btn-danger" name="excluir" type="submit" id="db_opcao" value="Excluir" <?= ($db_botao == false ? "disabled" : "") ?>>
    <?php endif;?>
</form>
<script>
  // Validação e recálculo automático dos totais
  (function(){
    function parseNum(v){
      if (v == null) return 0;
      if (typeof v !== 'string') return Number(v) || 0;
      // aceita vírgula decimal e ignora separador de milhar
      var s = v.replace(/\s+/g,'').replace(/\./g,'').replace(',', '.');
      var n = Number(s);
      return isNaN(n) ? 0 : n;
    }
    function formatBR(n){
      if (!isFinite(n)) n = 0;
      return n.toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    }
    function validateField(input){
      if (!input) return true;
      var maxAttr = input.getAttribute('data-max');
      if (maxAttr == null) return true;
      var max = parseNum(maxAttr);
      var val = parseNum(input.value);
      if (val > max){
        if (window.swal) {
          swal('Quantidade inválida', 'A quantidade informada ('+ formatBR(val) +') não pode ser maior que a quantidade do item ('+ formatBR(max) +').', 'warning');
        } else {
          alert('A quantidade informada não pode ser maior que a quantidade do item ('+ formatBR(max) +').');
        }
        input.value = String(max);
        input.focus();
        return false;
      }
      return true;
    }
    function recalcRowTotal(key){
      var qtdEl = document.querySelector("input.js-qtd[data-key='"+key+"']");
      var vlrEl = document.querySelector("input.js-vlr[data-key='"+key+"']");
      var totalEl = document.querySelector(".js-total[data-key='"+key+"']");
      if (!qtdEl || !vlrEl || !totalEl) return 0;
      var q = parseNum(qtdEl.value);
      var u = parseNum(vlrEl.value);
      var tot = q * u;
      totalEl.textContent = formatBR(tot);
      return tot;
    }
    function isChecked(key){
      var cb = document.querySelector("input[type='checkbox'][name='selected_items[]'][value='"+key+"']");
      return !!(cb && cb.checked);
    }
    function setRowEnabled(key, enabled){
      var qtdEl = document.querySelector("input.js-qtd[data-key='"+key+"']");
      var vlrEl = document.querySelector("input.js-vlr[data-key='"+key+"']");
      if (qtdEl) qtdEl.disabled = !enabled;
      if (vlrEl) vlrEl.disabled = !enabled;
    }
    function recalcGrandTotal(){
      var total = 0;
      var totals = document.querySelectorAll('.js-total[data-key]');
      totals.forEach(function(span){
        var key = span.getAttribute('data-key');
        if (isChecked(key)){
          // garantir consistência por linha usando os valores atuais dos inputs
          total += recalcRowTotal(key);
        }
      });
      var grand = document.getElementById('valor_total');
      if (grand) grand.innerHTML = '<b>'+ formatBR(total) +'</b>';
    }
    function onInputChange(ev){
      var key = ev.target.getAttribute('data-key');
      if (!key) return;
      if (ev.target.classList.contains('js-qtd')){
        // valida quantidade antes do recálculo
        if (!validateField(ev.target)) {
          // se ajustou, segue com valor ajustado
        }
      }
      recalcRowTotal(key);
      recalcGrandTotal();
    }
    function attach(){
      var qtds = document.querySelectorAll('input.js-qtd[data-key]');
      var vlrs = document.querySelectorAll('input.js-vlr[data-key]');
      var cbs  = document.querySelectorAll("input[type='checkbox'][name='selected_items[]'][value]");
      qtds.forEach(function(c){
        ['input','change','blur'].forEach(function(ev){ c.addEventListener(ev, onInputChange); });
      });
      vlrs.forEach(function(c){
        ['input','change','blur'].forEach(function(ev){ c.addEventListener(ev, onInputChange); });
      });
      cbs.forEach(function(cb){
        cb.addEventListener('change', function(){
          var key = cb.value;
          setRowEnabled(key, cb.checked);
          recalcGrandTotal();
        });
        // Aplicar estado inicial
        setRowEnabled(cb.value, cb.checked);
      });
      // Botão 'M' para marcar/desmarcar todos os itens (toggle)
      var markAllBtn = document.getElementById('mark_all');
      if (markAllBtn){
        markAllBtn.addEventListener('click', function(){
          var allCbs = Array.prototype.slice.call(cbs);
          // considerar apenas checkboxes habilitados para o toggle
          var enabledCbs = allCbs.filter(function(cb){ return !cb.disabled; });
          var hasUnchecked = enabledCbs.some(function(cb){ return !cb.checked; });
          if (hasUnchecked){
            // Marcar todos (apenas habilitados)
            enabledCbs.forEach(function(cb){
              if (!cb.checked){
                cb.checked = true;
                setRowEnabled(cb.value, true);
              }
            });
            markAllBtn.title = 'Desmarcar todos os itens';
          } else {
            // Desmarcar todos (apenas habilitados)
            enabledCbs.forEach(function(cb){
              if (cb.checked){
                cb.checked = false;
                setRowEnabled(cb.value, false);
              }
            });
            markAllBtn.title = 'Marcar todos os itens';
          }
          recalcGrandTotal();
        });
      }
      // calcular total inicial considerando apenas marcados
      recalcGrandTotal();
      var form = document.forms['form1'];
      if (form){
        form.addEventListener('submit', function(ev){
          var ok = true;
          qtds.forEach(function(c){ if (!c.disabled && !validateField(c)) { ok = false; } });
          if (!ok){ ev.preventDefault(); ev.stopPropagation(); }
          // desabilitar campos de não marcados garante envio somente dos marcados
        });
      }
    }
    if (document.readyState === 'loading'){
      document.addEventListener('DOMContentLoaded', attach);
    } else { attach(); }
  })();
  function js_pesquisa() {
    js_OpenJanelaIframe('top.corpo', 'db_iframe_licataregitem', 'func_licataregitem.php?funcao_js=parent.js_preenchepesquisa|0', 'Pesquisa', true);
  }

  function js_preenchepesquisa(chave) {
    db_iframe_licataregitem.hide();
    <?php
    if ($db_opcao != 1) {
      echo " location.href = '" . basename($GLOBALS["HTTP_SERVER_VARS"]["PHP_SELF"]) . "?chavepesquisa='+chave";
    }
    ?>
  }
</script>
