<?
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

//MODULO: orcamento

?>
<style>

  table {
    width: 100%;
    border-collapse: collapse;
  }

  form {
    margin-top: 10px;
  }

  select {
    width: 100%;
  }

  .DBJanelaIframeTitulo {
    text-align: left;
  }

  label {
    font-weight: bold;
    white-space: nowrap;
  }

  fieldset {
    padding: 10px;
  }

  .required-field::after {
    content: " *";
    color: red;
  }

  .campo-nome-grande {
    width: 100% !important;
    max-width: 100%;
  }

  .select-container {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    height: 47px;
  }

  .select-container select {
    flex: 1;
  }

  .mt-2-5 {
    margin-top: 0.9rem;
  }        

</style>
<fieldset class="mt-2">
  <legend><b>Cenário Macroeconômico</b></legend>
  <div class="row">
    <div class="col-2 form-group mb-2">
      <label for="o03_sequencial"><b>Código Sequencial:</b></label>
      <?= db_input('o03_sequencial', 10, 1, true, 'text', 3, "", "", "", "", null, 'form-control') ?>
    </div>
  </div>
  <div class="row">
    <div class="col-2 form-group mb-2">
      <label for="o03_orccenarioeconomico" class="required-field">
        <? db_ancora('Indicador Macroeconômico', 'js_pesquisao03_orccenarioeconomico(true);', $iProcesso); ?>
      </label>
      <?= db_input('o03_orccenarioeconomico', 10, 1, true, 'text', $iProcesso, "onchange='js_pesquisao03_orccenarioeconomico(false);'", "", "", "", null, 'form-control') ?>
    </div>
    <div class="col-10 mt-2-5 form-group">
      <?= db_input('o02_descricao', 40, 3, true, 'text', 3, "", "", "", "", null, 'form-control campo-nome-grande') ?>
    </div>
  </div>
  <div class="row">
    <div class="col-3 form-group mb-2">
      <label for="o03_anoorcamento"><b>Ano do Orçamento</b></label>
      <?php
        if (!isset($o03_anoorcamento)) {
          $o03_anoorcamento = db_getsession("DB_anousu") + 1;
        }
      ?>
      <?= db_input('o03_anoorcamento', 4, 1, true, 'text', 3, "", "", "", "", null, 'form-control') ?>
    </div>
    <div class="col-3 form-group mb-2">
      <label for="o03_anoreferencia" class="required-field">
        <?php
          echo ($iProcesso == 1) ? "<b>Ano Final:</b>" : "<b>Ano de Referencia:</b>";
        ?>
      </label>
      <?= db_input('o03_anoreferencia', 4, 1, true, 'text', $iProcesso, "onchange='js_handleAnoReferencia(this.value)'", "", "", "", null, 'form-control') ?>
      <?php if ($iProcesso == 1) echo "<small><b>*</b> Será incluído até o ano final informado</small>"; ?>
    </div>
    <?if ($iProcesso != 3) {?>
    <div class="col-6 form-group mb-2 select-container">
      <label for="o03_tipovalor" class="required-field"><b>Tipo do Valor:</b></label>
      <?php
        $x = array('1' => 'Percentual', '2' => 'Quantidade');
        db_select('o03_tipovalor', $x, true, $iProcesso);         
      ?>
    </div>
    <?}?>
  </div>
  <div class="row" id="rowAnoRef">
    <?if($iProcesso != 1){?>
      <div class="col-6 form-group mb-2">
        <label for="o03_valorparam"><b>Valor</b></label>
        <?db_input('o03_valorparam', 40, 4, true, 'text', $iProcesso, "", "", "", "", null, 'form-control')?>
    </div>
    <?}?>
  </div>
  <div class="row">
    <div class="col-12 form-group mb-2">
      <label for="o03_descricao"><b>Descrição:</b></label>
      <?= db_input('o03_descricao', 40, 3, true, 'text', $iProcesso, "", "", "", "", null, 'form-control') ?>
    </div>
  </div>
  <div class="row">
    <div class="col-3 form-group mb-2">
      <label for="o03_fonte"><b>Fonte de Informações:</b></label>
      <?
        db_textarea('o03_fonte', 5, 106, 3,true,'text',$iProcesso,"")
      ?>
    </div>
  </div>
  <div class="d-flex justify-content-center align-items-center">
      <button 
        name="<?= ($iProcesso == 1 ? 'incluir' : ($iProcesso == 2 || $iProcesso == 22 ? 'alterar' : 'excluir')) ?>" 
        type="button"
        id="processar" 
        value="<?= ($iProcesso == 1 ? 'Incluir' : ($iProcesso == 2 || $iProcesso == 22 ? 'Alterar' : 'Excluir')) ?>" 
        class="btn btn-success" 
        <?= ($iProcesso != 1 ? 'disabled' : '') ?> 
        style="margin: 0 2px;"
        onclick="js_processa();" 
      >
        <?= ($iProcesso == 1 ? 'Incluir' : ($iProcesso == 2 || $iProcesso == 22 ? 'Alterar' : 'Excluir')) ?>
      </button>
      <?if ($iProcesso != 1) {?>
        <button 
          type="button"
          style="margin: 0 2px;"
          name="pesquisar" 
          id="pesquisar"         
          class="btn btn-primary" 
          onclick="js_pesquisa();" 
        >
          Pesquisar
        </button>
      <?}?>
  </div>
</fieldset>
<script>
  const iProcesso = <?echo $iProcesso;?>;
  const sUrl = 'orc1_orccenarioeconomico.RPC.php';

  function js_init()
  {
    if (iProcesso == 2 || iProcesso == 3) js_pesquisa();
  }

  function js_pesquisao03_orccenarioeconomico(mostra)
  {
    if(mostra==true){
      js_OpenJanelaIframe('CurrentWindow.corpo','db_iframe_orccenarioeconomico','func_orccenarioeconomico.php?funcao_js=parent.js_mostraorccenarioeconomico1|o02_sequencial|o02_descricao','Pesquisa',true);
    }else{
      if(document.form1.o03_orccenarioeconomico.value != ''){
        js_OpenJanelaIframe('CurrentWindow.corpo','db_iframe_orccenarioeconomico','func_orccenarioeconomico.php?pesquisa_chave='+document.form1.o03_orccenarioeconomico.value+'&funcao_js=parent.js_mostraorccenarioeconomico','Pesquisa',false);
      }else{
        document.form1.o02_descricao.value = '';
      }
    }
  }

  function js_mostraorccenarioeconomico(chave,erro)
  {
    document.form1.o02_descricao.value = chave;
    if(erro==true){
      document.form1.o03_orccenarioeconomico.focus();
      document.form1.o03_orccenarioeconomico.value = '';
    }
  }

  function js_mostraorccenarioeconomico1(chave1,chave2)
  {
    document.form1.o03_orccenarioeconomico.value = chave1;
    document.form1.o02_descricao.value = chave2;
    db_iframe_orccenarioeconomico.hide();
  }

  function js_pesquisa()
  {
    sCampos = 'o03_sequencial, o02_descricao, o03_orccenarioeconomico as db_o03_orccenarioeconomico, o03_anoorcamento, o03_anoreferencia, o03_descricao, o03_tipovalor as db_o03_tipovalor, o03_valorparam, o03_fonte as db_o03_fonte';
    js_OpenJanelaIframe('CurrentWindow.corpo',
    'db_iframe_orccenarioeconomicoparam',
    'func_orccenarioeconomicoparam.php?campos='+sCampos+'&funcao_js=parent.js_preenchepesquisa|o03_sequencial|o02_descricao|o03_orccenarioeconomico|o03_anoorcamento|o03_anoreferencia|o03_descricao|o03_tipovalor|o03_valorparam|o03_fonte',
    'Pesquisa',
    true);
  }

  function js_preenchepesquisa(o03_sequencial, o02_descricao, o03_orccenarioeconomico, o03_anoorcamento, o03_anoreferencia, o03_descricao, o03_tipovalor, o03_valorparam, o03_fonte)
  {
    const campos = {
      o03_sequencial,
      o03_orccenarioeconomico,
      o02_descricao,
      o03_anoorcamento,
      o03_anoreferencia,
      o03_descricao,
      o03_fonte,
    };

    for (const id in campos) {
      if ($(id)) {
        $(id).value = campos[id];
      }
    }

    if (iProcesso != 3 && $('o03_tipovalor')) {
      $('o03_tipovalor').value = o03_tipovalor;
    }

    if (iProcesso != 1 && $('o03_valorparam')) {
      $('o03_valorparam').value = o03_valorparam;
    }

    $('processar').disabled = false;
    
    db_iframe_orccenarioeconomicoparam.hide();
  }

  function js_handleAnoReferencia(anoRef)
  {
    const iAnoOrc = Number($F('o03_anoorcamento'));
    const iAnoRef = Number(anoRef);

    if (iAnoRef < iAnoOrc) {
      Swal.fire({
        icon: 'warning',
        title: 'Atenção',
        html: 'Ano Final não pode ser menor que Ano do Orçamento.'
      });
      $('o03_anoreferencia').value = '';
      return false;
    }

    if (iProcesso != 1) return false;

    const divAnoRef = $('rowAnoRef');    
    const inputAnoRef = divAnoRef.querySelectorAll('.ano-referencia');

    inputAnoRef.forEach(input => {
      if (input) input.remove();
    });

    if ((iAnoRef - iAnoOrc) > 3) {
      Swal.fire({
        icon: 'warning',
        title: 'Atenção',
        html: 'A diferença entre Ano do Orçamento e Ano Final deve ser de no máximo 3 anos.'
      });
      $('o03_anoreferencia').value = '';
      return false;
    }

    for (let i = 0; i <= (iAnoRef - iAnoOrc); i++){
      if (i > 4) {
        break;
      }
      
      const divCol = document.createElement('div');
      divCol.className = 'col-3 form-group mb-2 ano-referencia';

      const label = document.createElement('label');
      label.setAttribute('for', `anoreferencia_${i}`);
      label.className = 'required-field';
      label.innerHTML = `Valor Ano ${(iAnoOrc + i)}`;

      const input = document.createElement('input');
      input.type = 'text';
      input.name = `anoreferencia_${i}`;
      input.id = `anoreferencia_${(iAnoOrc + i)}`;
      input.className = 'form-control ano-referencia-valor';

      input.setAttribute('onblur', "js_ValidaMaiusculo(this,'',event);");
      input.setAttribute('oninput', "js_ValidaCampos(this,4,'','','',event);");
      input.setAttribute('onkeydown', "return js_controla_tecla_enter(this,event);");

      divCol.appendChild(label);
      divCol.appendChild(input);

      divAnoRef.appendChild(divCol);
    }
  }

  async function js_processa()
  {
    const anoOrc = Number($F('o03_anoorcamento'));

    const camposObrigatorios = {
      o03_orccenarioeconomico         : 'Indicador Macroeconômico',
      o02_descricao                   : 'Indicador Macroeconômico',
      o03_anoreferencia               : 'Ano Final',
      o03_valorparam                  : 'Valor',
      ['anoreferencia_'+anoOrc]       : `Valor Ano ${anoOrc}`,
      ['anoreferencia_'+(anoOrc + 1)] : `Valor Ano ${(anoOrc + 1)}`,
      ['anoreferencia_'+(anoOrc + 2)] : `Valor Ano ${(anoOrc + 2)}`,
      ['anoreferencia_'+(anoOrc + 3)] : `Valor Ano ${(anoOrc + 3)}`,
    };
    
    for (campo in camposObrigatorios) {
      if ($(campo)) {
        if ($F(campo) == '') {
          Swal.fire({
            icon: 'warning',
            title: 'Atenção!',
            text: `Campo ${camposObrigatorios[campo]} é obrigatorio.`,
          });
          return false;
        };
      };
    };

    const resultado = await Swal.fire({
      icon: 'question',
      title: 'Confirmação',
      html: 'Deseja continuar com a operação?',
      showCancelButton: true,
      confirmButtonText: 'Sim',
      cancelButtonText: 'Não'
    });

    if (!resultado.isConfirmed) {
      return false;
    }

    Swal.fire({
      title: 'Processando...',
      html: 'Aguarde, editando programas...',
      allowOutsideClick: false,
      allowEscapeKey: false,
      didOpen: () => {
        Swal.showLoading();
      }
    });

    let oParam    = new Object();

    if (iProcesso == 1) {

      const inputAnoRef = document.querySelectorAll('.ano-referencia-valor');
      let aValoresAno = [];

      inputAnoRef.forEach(input => {
        aValoresAno.push({
          iAno : input.id.replace('anoreferencia_', ''),
          iValor : input.value,
        });
      });
    
      oParam.exec   = 'incluirDados';
      oParam.dados  = {
        sCenarioEconomico : $('o03_orccenarioeconomico').value,
        iAnoOrcamento : $('o03_anoorcamento').value,
        iTipoValor : $('o03_tipovalor').value,
        sDescricao : $('o03_descricao').value,
        sFonte : $('o03_fonte').value,
        aValores : aValoresAno
      }

    } else if (iProcesso == 2) {
      oParam.exec   = 'alterarDados';
      oParam.dados  = {
        iSequencial : $('o03_sequencial').value,
        sCenarioEconomico : $('o03_orccenarioeconomico').value,
        iAnoOrcamento : $('o03_anoorcamento').value,
        iTipoValor : $('o03_tipovalor').value,
        sDescricao : $('o03_descricao').value,
        sFonte : $('o03_fonte').value,
        iAnoRef : $('o03_anoreferencia').value,
        iValor : $('o03_valorparam').value,
      }

    } else if (iProcesso == 3) {
      oParam.exec   = 'excluirDados';
      oParam.dados  = {
        iSequencial : $('o03_sequencial').value
      }

    } else {
      return false;
    }

    new Ajax.Request(
        sUrl, {
            method: 'post',
            parameters: 'json=' + Object.toJSON(oParam),
            onComplete: function(oAjax) {
                let oRetorno = JSON.parse(oAjax.responseText);
                if (oRetorno.status == 200) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Sucesso!',
                        text: oRetorno.message,
                    }).then(() => {
                      location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Atenção!',
                        text: oRetorno.message,
                    });
                }
            },
            onException: function() {
                Swal.close();
                Swal.fire({
                    icon: 'error',
                    title: 'Erro!',
                    text: 'Ocorreu um erro inesperado durante o processamento.',
                });
            }
        }
    );
  }

  js_init();
  
</script>
