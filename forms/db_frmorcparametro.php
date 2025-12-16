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
<form name="form1" id="form1" method="post">
  <fieldset>
    <legend><b>Parâmetros - Orçamento</b></legend>

    <div class="row">
      <div class="col-3 form-group">
        <label for="o50_anousu"><b>Exercício:</b></label>
        <?php
          $o50_anousu = db_getsession('DB_anousu');
          db_input('o50_anousu', 6, 1, true, 'text', 2, "", "", "", "", null, 'form-control');
        ?>
      </div>

      <div class="col-3 form-group">
        <label for="o50_coddot"><b>Último Código:</b></label>
        <?php db_input('o50_coddot', 6, 1, true, 'text', 2, "", "", "", "", null, 'form-control'); ?>
      </div>

      <div class="col-3 form-group">
        <label for="o50_subelem"><b>Usa Sub-Elemento:</b></label>
        <?php
          $x = array("f" => "NAO", "t" => "SIM");
          db_select('o50_subelem', $x, true, 2, "class='form-control'");
        ?>
      </div>

      <div class="col-3 form-group">
        <label for="o50_programa"><b>Ultimo código de programas:</b></label>
        <?php db_input('o50_programa', 6, 1, true, 'text', 2, "", "", "", "", null, 'form-control'); ?>
      </div>

      <div class="col-6 form-group">
        <label for="o50_estrutdespesa"><b>Estrutural Despesa:</b></label>
        <?php db_input('o50_estrutdespesa', 50, 3, true, 'text', 2, "", "", "", "", null, 'form-control'); ?>
      </div>

      <div class="col-6 form-group">
        <label for="o50_estrutreceita"><b>Estrutural Receita:</b></label>
        <?php db_input('o50_estrutreceita', 50, 3, true, 'text', 2, "", "", "", "", null, 'form-control'); ?>
      </div>

      <div class="col-6 form-group">
        <label for="o50_estrutelemento"><b>Estrutural Elemento:</b></label>
        <?php db_input('o50_estrutelemento', 50, 3, true, 'text', 2, "", "", "", "", null, 'form-control'); ?>
      </div>

      <div class="col-6 form-group">
        <label for="o50_tipoproj"><b>Modelo Prj/Decreto:</b></label>
        <?php
          $x = array(
            "1" => "1-Com Timbre",
            "2" => "2-Dotação Sintética",
            "3" => "3-Com Dot",
            "4" => "4-Sem Timbre"
          );
          db_select('o50_tipoproj', $x, true, 2, "class='form-control'");
        ?>
      </div>

      <div class="col-6 form-group">
        <label for="o50_utilizapacto"><b>Utiliza Pactos:</b></label>
        <?php
          $x = array("t" => "Sim", "f" => "Não");
          db_select('o50_utilizapacto', $x, true, 2, "class='form-control'");
        ?>
      </div>

      <div class="col-6 form-group">
        <label for="o50_liberadecimalppa"><b>Utiliza centavos no PPA/Orçamento:</b></label>
        <?php
          $x = array("t" => "Sim", "f" => "Não");
          db_select('o50_liberadecimalppa', $x, true, 2, "class='form-control'");
        ?>
      </div>

      <div class="col-6 form-group">
        <label for="o50_motivosuplementacao"><b>Motivo Suplementacao:</b></label>
        <?php
          $x = array("t" => "Sim", "f" => "Não");
          db_select('o50_motivosuplementacao', $x, true, 2, "class='form-control'");
        ?>
      </div>

      <div class="col-6 form-group">
        <label for="o50_controlafote1017"><b>Controla fonte de recursos (1017)</b></label>
        <?php
          $x = array("t" => "Sim", "f" => "Não");
          db_select('o50_controlafote1017', $x, true, 2, "class='form-control'");
        ?>
      </div>

      <div class="col-6 form-group">
        <label for="o50_controlafote10011006"><b>Controla fonte (1001 e 1006)</b></label>
        <?php
          $x = array("t" => "Sim", "f" => "Não");
          db_select('o50_controlafote10011006', $x, true, 2, "class='form-control'");
        ?>
      </div>

      <div class="col-6 form-group">
        <label for="o50_controlaexcessoarrecadacao"><b>Controla excesso de arrecadação</b></label>
        <?php
          $x = array("t" => "Sim", "f" => "Não");
          db_select('o50_controlaexcessoarrecadacao', $x, true, 2, "class='form-control'");
        ?>
      </div>

      <div class="col-6 form-group">
        <label for="o50_arredondavaloresppa"><b>Arredondar valores PPA</b></label>
        <?php
          $x = array("t" => "Sim", "f" => "Não");
          db_select('o50_arredondavaloresppa', $x, true, 2, "class='form-control'");
        ?>
      </div>
    </div>

    <fieldset class="mt-4">
      <legend><b>C. Peculiar / C. Aplicação</b></legend>
      <div class="row">
        <div class="col-2 form-group mb-2">
            <label><?php db_ancora("Código Estrutura:", 'js_pesquisaEstruturaCP(true)', 2); ?></label>
            <?
              db_input("o50_estruturacp", 10, 1, true, "text", 2, "onchange='js_pesquisaEstruturaCP(false);'", "", "", "", null, 'form-control');
            ?>
        </div>
        <div class="col-10 mt-2-5 form-group">
          <? db_input("db77_descr_1", 40, "", true, "text", 3, "", "", "", "", null, 'form-control campo-nome-grande');?>
        </div>
        </div>
      </div>
    </fieldset>

    <fieldset class="mt-4">
      <legend><b>Recurso</b></legend>
      <div class="row">
        <div class="col-2 form-group mb-2">
            <label><?php db_ancora("Código Estrutura:", 'js_pesquisaEstruturaRecurso(true)', 2); ?></label>
            <?
              db_input("o50_estruturarecurso", 10, 1, true, "text", 2, "onchange='js_pesquisaEstruturaRecurso(false);'", "", "", "", null, 'form-control');
            ?>
        </div>
        <div class="col-10 mt-2-5 form-group">
          <? db_input("db77_descr_2", 40, "", true, "text", 3, "", "", "", "", null, 'form-control campo-nome-grande');?>
        </div>
        </div>
      </div>
    </fieldset>

    <div class="d-flex justify-content-center align-items-center">
        <button 
        type="button"
        name="alterar" 
        id="alterar" 
        class="btn btn-success"
        onclick="js_processa()">
            Alterar
        </button>
    </div>

  </fieldset>
</form>



<script>
    const iAno = <?echo $iAnoUso;?>;
    const sUrl = 'orc1_orcparametro.RPC.php';
    /**
     *  Declara as variáveis e recebem o elemento HTML com o respectivo id.
     */
    var sEstruturaCP      = $('o50_estruturacp');
    var sDescrCP          = $('db77_descr_1');
    var sEstruturaRecurso = $('o50_estruturarecurso');
    var sDescrRecurso     = $('db77_descr_2');

    /**
     * Observa as alterações no campo sEstruturaCP e verifica se não é o mesmo no campo sEstruturaRecurso
     */
    sEstruturaCP.observe('change', function() {

        if ( sEstruturaCP.value == sEstruturaRecurso.value && sEstruturaCP.value != "" ) {

            alert("As estruturas não podem ser iguais.");
            sEstruturaCP.value = "";
            sDescrCP.value     = "";
        } else if ( sEstruturaCP.value == "" ) {
            sDescrCP.value     = "";
        }
    });

    /**
     * Observa as alterações no campo sEstruturaRecurso e verifica se não é o mesmo no campo sEstruturaCP
     */
    sEstruturaRecurso.observe('change', function() {

        if ( sEstruturaRecurso.value == sEstruturaCP.value && sEstruturaRecurso.value != "" ) {

            alert("As estruturas não podem ser iguais.");
            sEstruturaRecurso.value = "";
            sDescrRecurso.value     = "";
        } else if ( sEstruturaRecurso.value == "" ) {
            sDescrRecurso.value     = "";
        }
    });

    /**
     *  Função de Pesquisa Ancora o50_db_estruturacp
     */
    function js_pesquisaEstruturaCP( lMostra ) {

        if ( lMostra ) {
            js_OpenJanelaIframe('CurrentWindow.corpo','db_iframe_db_estrutura','func_db_estrutura.php?funcao_js=parent.js_preencheEstruturaCP|db77_codestrut|db77_descr','Pesquisa',true);
        } else {
            js_OpenJanelaIframe('CurrentWindow.corpo','db_iframe_db_estrutura','func_db_estrutura.php?pesquisa_chave='+sEstruturaCP.value+'&funcao_js=parent.js_preencheEstruturaCP1','Pesquisa',false);
        }
    }

    function js_preencheEstruturaCP( sEstrutura, sDescEstrutura ) {

        sEstruturaCP.value = sEstrutura;
        sDescrCP.value     = sDescEstrutura;
        db_iframe_db_estrutura.hide();
    }
    function js_preencheEstruturaCP1( sDescricao, lErro ) {

        if ( !lErro ) {
            sDescrCP.value = sDescricao;
        } else {
            sEstruturaCP.value = "";
            sDescrCP.value     = sDescricao;
        }
    }

    /**
     * Funções de Pesquisa Ancora o50_estruturarecurso
     */
    function js_pesquisaEstruturaRecurso( lMostra ) {

        if ( lMostra ) {
            js_OpenJanelaIframe('CurrentWindow.corpo','db_iframe_db_estruturaRec','func_db_estrutura.php?funcao_js=parent.js_preencheEstruturaRecurso|db77_codestrut|db77_descr','Pesquisa',true);
        } else {
            js_OpenJanelaIframe('CurrentWindow.corpo','db_iframe_db_estruturaRec','func_db_estrutura.php?pesquisa_chave='+sEstruturaRecurso.value+'&funcao_js=parent.js_preencheEstruturaRecurso1','Pesquisa',false);
        }
    }

    function js_preencheEstruturaRecurso( sEstrutura, sDescEstrutura ) {

        sEstruturaRecurso.value = sEstrutura;
        sDescrRecurso.value     = sDescEstrutura;
        db_iframe_db_estruturaRec.hide();
    }
    function js_preencheEstruturaRecurso1( sDescricao, lErro ) {

        if ( !lErro ) {
            sDescrRecurso.value = sDescricao;
        } else {
            sEstruturaRecurso.value = "";
            sDescrRecurso.value     = sDescricao;
        }
    }

    function js_init()
    {
      let oParam    = new Object();
      oParam.exec  = 'getDados';
      oParam.dados = {
        iAno : iAno
      }
      new Ajax.Request(
        sUrl, {
          method: 'post',
          parameters: 'json=' + Object.toJSON(oParam),
          onComplete: preencheCampos,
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

    function preencheCampos(oAjax)
    {
      const oRetorno = JSON.parse(oAjax.responseText);

      const campos = {
        o50_anousu                     : oRetorno.dados[0].o50_anousu,
        o50_coddot                     : oRetorno.dados[0].o50_coddot,
        o50_subelem                    : oRetorno.dados[0].o50_subelem ? 't' : 'f',
        o50_programa                   : oRetorno.dados[0].o50_programa,
        o50_estrutdespesa              : oRetorno.dados[0].o50_estrutdespesa,
        o50_estrutreceita              : oRetorno.dados[0].o50_estrutreceita,
        o50_estrutelemento             : oRetorno.dados[0].o50_estrutelemento,
        o50_tipoproj                   : oRetorno.dados[0].o50_tipoproj,
        o50_utilizapacto               : oRetorno.dados[0].o50_utilizapacto ? 't' : 'f',
        o50_liberadecimalppa           : oRetorno.dados[0].o50_liberadecimalppa ? 't' : 'f',
        o50_motivosuplementacao        : oRetorno.dados[0].o50_motivosuplementacao,
        o50_controlafote1017           : oRetorno.dados[0].o50_controlafote1017 ? 't' : 'f',
        o50_controlafote10011006       : oRetorno.dados[0].o50_controlafote10011006 ? 't' : 'f',
        o50_controlaexcessoarrecadacao : oRetorno.dados[0].o50_controlaexcessoarrecadacao ? 't' : 'f',
        o50_arredondavaloresppa        : oRetorno.dados[0].o50_arredondavaloresppa ? 't' : 'f',
        o50_estruturacp                : oRetorno.dados[0].o50_estruturacp,
        o50_estruturarecurso           : oRetorno.dados[0].o50_estruturarecurso,
      };

      for (id in campos) {
        if ($(id)) {
          $(id).value = campos[id];
        };
      };

    /**
     * Executa as funções de busca de código estrutural depois do programa preencher com os
     * valores de descrição correspondentes os campos
     */
      js_pesquisaEstruturaCP(false);
      js_pesquisaEstruturaRecurso(false);
    }

    async function js_processa()
    {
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

      let oParam = new Object();
      oParam.exec  = 'alterarDados';
      oParam.iAno  = $('o50_anousu').value,
      oParam.dados = {
        o50_coddot                     : $('o50_coddot').value,
        o50_subelem                    : $('o50_subelem').value,
        o50_programa                   : $('o50_programa').value,
        o50_estrutdespesa              : $('o50_estrutdespesa').value,
        o50_estrutreceita              : $('o50_estrutreceita').value,
        o50_estrutelemento             : $('o50_estrutelemento').value,
        o50_tipoproj                   : $('o50_tipoproj').value,
        o50_utilizapacto               : $('o50_utilizapacto').value,
        o50_liberadecimalppa           : $('o50_liberadecimalppa').value,
        o50_motivosuplementacao        : $('o50_motivosuplementacao').value,
        o50_controlafote1017           : $('o50_controlafote1017').value,
        o50_controlafote10011006       : $('o50_controlafote10011006').value,
        o50_controlaexcessoarrecadacao : $('o50_controlaexcessoarrecadacao').value,
        o50_arredondavaloresppa        : $('o50_arredondavaloresppa').value,
        o50_estruturacp                : $('o50_estruturacp').value,
        o50_estruturarecurso           : $('o50_estruturarecurso').value,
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
