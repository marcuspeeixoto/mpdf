<?php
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

require_once ("libs/db_stdlib.php");
require_once ("libs/db_utils.php");
require_once ("libs/db_app.utils.php");
require_once ("std/db_stdClass.php");
require_once ("libs/db_conecta.php");
require_once ("libs/db_sessoes.php");
require_once ("libs/db_usuariosonline.php");
require_once ("libs/db_liborcamento.php");
require_once ("dbforms/db_funcoes.php");
require_once("classes/db_db_usuarios_classe.php");
$clrotulo = new rotulocampo;
$db_opcao = 3;
$clrotulo->label("pc10_numero");
$clrotulo->label("pc67_motivo");

$lControlaValor = (!empty($formacontrole) && $formacontrole == aberturaRegistroPreco::CONTROLA_VALOR);

$cldbusuarios = new cl_db_usuarios();
?>
<html>
<head>
<title>DBSeller Inform&aacute;tica Ltda - P&aacute;gina Inicial</title>
<?
db_app::load("scripts.js, strings.js, prototype.js,datagrid.widget.js, widgets/dbautocomplete.widget.js");
db_app::load("widgets/windowAux.widget.js");
?>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta http-equiv="Expires" CONTENT="0">
<link href="estilos.css" rel="stylesheet" type="text/css">
<link href="estilos/grid.style.css" rel="stylesheet" type="text/css">
<style>

 .fora {background-color: #d1f07c;}
</style>
</head>
<body style="background-color: #CCCCCC; margin-top:30px;">
  <div class="container">
    <table style="margin-top: 20px;">
      <tr>
        <td>
          <fieldset>
            <legend>
              <b>Anulação de <?php echo $lControlaValor ? "Manifestação de Interesse" : "Estimativa"; ?> de Registro de Preço</b>
            </legend>
            <table>
            <tr>
              <td nowrap title="Abertura" width="1%">
                <label class="bold" for="pc10_numero">
                  <?php db_ancora(($lControlaValor ? "Manifestação de Interesse:" : "Estimativa:"), "js_pesquisar();", 1); ?>
                </label>
              </td>
              <td>
                <?
                db_input('pc10_numero',10,$Ipc10_numero,true,'text',3)
                ?>
              </td>
            </tr>
            <tr>
              <td colspan="2">
              <fieldset>
                <legend><b>Motivo</b></legend>
                <?
                $pc67_motivo = "";
                db_textarea("pc67_motivo",10,50,"",true,"text",1,"","","","");
                ?>
              </fieldset>
              </td>
            </tr>
          </table>
          </fieldset>
        </td>
      </tr>
      <tr>
        <td style="text-align: center;">
          <input type='button' value='Confirmar' onclick="js_confirma();">
        </td>
      </tr>
    </table>
  </div>
</body>
</html>
<?
db_menu(db_getsession("DB_id_usuario"),db_getsession("DB_modulo"),db_getsession("DB_anousu"),db_getsession("DB_instit"));
?>
<script>

  var sUrlRC = 'com4_solicitacaoComprasRegistroPreco.RPC.php',
      oGet   = js_urlToObject();

  function js_pesquisar() {

    js_OpenJanelaIframe( '',
                         'db_iframe_solicita',
                         'func_solicitaestimativa.php?funcao_js=parent.js_mostraPesquisa|pc10_numero&departamento=true'+
                         '&comcompilacao=1&anuladas=1&formacontrole=' + (!empty(oGet.formacontrole) ? oGet.formacontrole : '1'),
                         'Pesquisa de Estimativa de Registro de Preço',
                         true );
  }


  function js_mostraPesquisa(chave1,chave2){

     $('pc10_numero').value = chave1;
     db_iframe_solicita.hide();
  }

  function js_confirma() {

    var sMensagemNumero = 'Selecione uma estimativa para anulação.';
    if (oGet.formacontrole == 2) {
      sMensagemNumero = 'Selecione uma manifestação de interesse para anulação.';
    }

     if ($F('pc10_numero').trim() == "") {
        alert(sMensagemNumero);
        return false;
     }

     if ($F('pc67_motivo').trim() == "") {
       $('pc67_motivo').focus();
       alert("Campo Motivo é de preenchimento obrigatório.");
       return false;
     }

     <?php if(empty($cldbusuarios->vefica_user_contas(db_getsession('DB_id_usuario')))): ?>
      validateStatusSolicitacao($F('pc10_numero'), anular)
     <?php else: ?>
      anular();
     <?php endif; ?>
  }

  function anular(){
    var msgDiv = "Aguarde anulando abertura RP ...";
    js_divCarregando(msgDiv,'msgBox');

    var oParam                = {};
    oParam.exec               = "anularEstimativaRegistroPreco";
    oParam.iCodigoSolicitacao = $F('pc10_numero');
    oParam.sMotivo            = tagString($F('pc67_motivo'));

    var oAjax = new Ajax.Request(
      sUrlRC,
      {
        method: "post",
        parameters:'json='+Object.toJSON(oParam),
        onComplete: js_retornoAnula
      }
    );
  }

  function js_retornoAnula(oAjax) {

    js_removeObj("msgBox");

    var oRetorno = eval("("+oAjax.responseText+")");
    var sExpReg  = new RegExp('\\\\n','g');

    if (oRetorno.status != 2) {
      js_limpar();
    } 
    
    alert(oRetorno.message.urlDecode().replace(sExpReg,'\n'));
  }

  function js_limpar() {

    $('pc10_numero').value = '';
    $('pc67_motivo').value = '';

  }

  function validateStatusSolicitacao(iSolicitacao, callback) { 
    let oParam = {
      'exec' : 'statusSolicitacao',
      'iCodigoSolicitacao' : iSolicitacao
    };
    
    new Ajax.Request(
      sUrlRC,
      {
        method: "post",
        parameters:'json='+Object.toJSON(oParam),
        onComplete: function(oAjax){
          
          let oRetorno = JSON.parse(oAjax.responseText)

          if(["3","4","8"].includes(oRetorno.solicitacao.pc10_solicitacaostatus.toString())){
            alert(convertToUtf8("A solicitação de compras " + oRetorno.solicitacao.pc10_numero + " está " + oRetorno.solicitacao.pc98_desc + ", portanto não pode ser anulada."))
            return false;
          }

          if(["2"].includes(oRetorno.solicitacao.pc10_solicitacaostatus.toString())){
            if(!confirm(convertToUtf8("A solicitação de compras " + oRetorno.solicitacao.pc10_numero + " está " + oRetorno.solicitacao.pc98_desc + ". Anular pode interromper uma análise já iniciada pelo gestor"))){
              return false;
            }
          }

          callback();
        }
      }
    );
  }

  function convertToUtf8(data, encodingFrom = 'iso-8859-1') {
    if (Array.isArray(data)) {
        return data.map(item => convertToUtf8(item, encodingFrom));
    } else if (data !== null && typeof data === 'object') {
        let newObj = {};
        for (let key in data) {
            if (Object.prototype.hasOwnProperty.call(data, key)) {
                newObj[key] = convertToUtf8(data[key], encodingFrom);
            }
        }
        return newObj;
    } else if (typeof data === 'string') {
        try {
            // Transformar a string em bytes (ISO-8859-1 ? Uint8Array)
            let bytes = new Uint8Array([...data].map(ch => ch.charCodeAt(0)));

            // Decodificar para UTF-8
            let decoder = new TextDecoder(encodingFrom);
            return decoder.decode(bytes);
        } catch (e) {
            return data; // se falhar, devolve original
        }
    }
    return data;
  }

  js_pesquisar();
</script>