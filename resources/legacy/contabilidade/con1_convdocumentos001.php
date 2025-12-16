<?php
require_once("libs/db_stdlib.php");
require_once("libs/db_utils.php");
require_once("std/db_stdClass.php");
require_once("libs/db_libdicionario.php");
require_once("libs/db_app.utils.php");
require_once("libs/db_conecta.php");
require_once("libs/db_sessoes.php");
require_once("libs/db_usuariosonline.php");
require_once("dbforms/db_funcoes.php");

$oGet              = db_utils::postMemory($_GET);
$db_opcao          = 22;
$db_botao          = false;
$clRotulo          = new rotulocampo;
$c209_convenio     = $oGet->c209_sequencial;
$db_opcaoal        = $oGet->db_opcaoal;

?>
<html>
  <head>
    <title>DBSeller Inform&aacute;tica Ltda - P&aacute;gina Inicial</title>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
    <meta http-equiv="Expires" CONTENT="0">
    <?php
      db_app::load("scripts.js, prototype.js, widgets/windowAux.widget.js,strings.js");
      db_app::load("widgets/dbtextField.widget.js, dbViewCadEndereco.classe.js");
      db_app::load("dbmessageBoard.widget.js, dbautocomplete.widget.js,dbcomboBox.widget.js, datagrid.widget.js");
      db_app::load("estilos.css,grid.style.css");
    ?>
  </head>
  <body bgcolor=#CCCCCC leftmargin="0" topmargin="0" marginwidth="0" marginheight="0">
  
    <div style="margin-top: 10px;"></div>
    <form name="form1" id='form1' method="post" action="" enctype="multipart/form-data">
      <center>
        <div style="width: 600px;">
          <fieldset>
            <legend><b>Adicionar Documento:</b></legend>
            <table>
              <tr>
                <td valign="top">
                  <b>Documento: </b>
                </td>
                <td valign='top' style="height: 25px;">
                  <?php
                    db_input("uploadfile",30,0,true,"file",1);
                    db_input("namefile",30,0,true,"hidden",1);
                  ?>
                </td>
              </tr>
              <tr>
                <td>
                  <b>Descrição: </b>
                </td>
                <td>
                  <?php
                    db_input("c209_descricao", 60, 0, true, 'text', 1);
                    db_input("c209_convenio", 30, 0, true, 'hidden', 3);
                  ?>
                </td>
              </tr>
            </table>
          </fieldset>
        </div>
        <?php 
          if ($db_opcaoal != 33 && $c209_convenio) {
        ?>
            <input type="button" id="btnSalvar" value="Salvar" />
        <?php 
          }
        ?>
        <div style="width: 600px;">
          <fieldset>
            <legend><b>Documentos Cadastrados</b></legend>
            <div id='ctnDbGridDocumentos'>
            </div>
          </fieldset>
        </div>
      </center>
    </form>
  </body>
  <div id='teste' style='display:none'></div>
</html>

<script type="text/javascript">

 var iConvenios = '<?php echo $c209_convenio;?>';
 var sUrlRpc = "pes4_processaconvenios.RPC.php";

 oGridDocumento     = new DBGrid('gridDocumento');
 oGridDocumento.nameInstance = "oGridDocumento";
 oGridDocumento.setHeight(200);
 oGridDocumento.setCellAlign(new Array("right","right","left","center", "center"));
 //oGridDocumento.setCellWidth("20%", "20%", "20%", "20%","20%");
 oGridDocumento.setHeader(new Array("Codigo","Convenios","Descricao","Download", "Ação"));
 oGridDocumento.show($('ctnDbGridDocumentos'));
 
 
 /**
  * Cria um listener para subir a imagem, e criar um preview da mesma
  */
 $("uploadfile").observe('change', function() {
    
   startLoading();  
   var iFrame = document.createElement("iframe");
   iFrame.src = 'func_uploadfiledocumento.php?clone=form1';
   iFrame.id  = 'uploadIframe';
   $('teste').appendChild(iFrame);
   
 });
 
 function startLoading() {
   js_divCarregando('Aguarde... Carregando Documento','msgbox');
 }
 
 function endLoading() {
   js_removeObj('msgbox');
 }

 function js_salvarDocumento() {
 
   if ($F('namefile') == '') {
   
      alert('Escolha um Documento!');
      return false;
   }

   if ($F('c209_descricao') == '') {
     
     alert('Informe uma descrição para o documento!');
     return false;
   }
   
   var oParam       = new Object();
   oParam.exec      = 'adicionarDocumento';
   oParam.convenios    = $F('c209_convenio');
   oParam.descricao = encodeURIComponent($F('c209_descricao').replace(/\\/g,  "<contrabarra>"));
   oParam.arquivo   = $F('namefile');
   js_divCarregando('Aguarde... Salvando Documento','msgbox');
   var oAjax        = new Ajax.Request(
                               sUrlRpc,
                              { parameters: 'json='+Object.toJSON(oParam),
                                method: 'post',
                                asynchronous:false,
                                onComplete : js_retornoSalvarFoto
                              });    
 }
  
 function js_retornoSalvarFoto(oAjax) {
   
   js_removeObj("msgbox");
   var oRetorno = eval('('+oAjax.responseText+")");
   if (oRetorno.status == 1) {
      
      $('uploadfile').value     = '';
      $("c209_descricao").value = "";
      js_getDocumento();
   } else {
     alert(oRetorno.message.urlDecode());
   }
 }
 
 function js_getDocumento() {
 
   var oParam       = new Object();
   oParam.exec      = 'getDocumento';
   oParam.convenios   = iConvenios;
   var oAjax        = new Ajax.Request(
                               sUrlRpc,
                              { parameters: 'json='+Object.toJSON(oParam),
                                asynchronous:false,
                                method: 'post',
                                onComplete : js_retornoGetDocumento
                              });   
 }
 
 function js_retornoGetDocumento(oAjax) {
 
   var oRetorno = eval('('+oAjax.responseText+")");
   oGridDocumento.clearAll(true);

   if (oRetorno.dados.length == 0) {
     return false;
   }

   oRetorno.dados.each(function (oDocumento, iSeq) {
     
     var aLinha = new Array();
     aLinha[0]  = oDocumento.iCodigo;
     aLinha[1]  = oDocumento.iConvenios;
     aLinha[2]  = decodeURIComponent(oDocumento.sDescricao.replace(/\+/g,  " "));
     aLinha[3]  = '<input type="button" value="Dowload" onclick="js_documentoDownload('+oDocumento.iCodigo+')">';
     aLinha[4]  = '<input type="button" value="E" onclick="js_excluirDocumento('+oDocumento.iCodigo+')">';
     oGridDocumento.addRow(aLinha);  
   });
   
   oGridDocumento.renderRows();
   
 }
 js_getDocumento(); 
 $('btnSalvar').observe("click",js_salvarDocumento);
 
 function js_excluirDocumento(iCodigoDocumento) {
 
   if (!confirm('Confirma a Exclusão do Documento?')) {
     return false;
   }  
   var oParam             = new Object();
   oParam.exec            = 'excluirDocumento';
   oParam.convenios          = iConvenios;
   oParam.codigoDocumento = iCodigoDocumento;
   js_divCarregando('Aguarde... excluindo documento','msgbox');
   var oAjax        = new Ajax.Request(
                               sUrlRpc,
                              { asynchronous:false,
                                parameters: 'json='+Object.toJSON(oParam),
                                method: 'post',
                                onComplete : js_retornoExcluiDocumento
                              });   
    
 }

 function js_retornoExcluiDocumento(oAjax) {

   js_removeObj("msgbox");
   var oRetorno = eval('('+oAjax.responseText+")");
   if (oRetorno.status == 2) {
     
      alert("Não foi possivel excluir o documento:\n "+ oRetorno.message);
   }

   js_getDocumento();
   
 }

 function js_documentoDownload(iCodigoDocumento) {

   if (!confirm('Deseja realizar o Download do Documento?')) {
     return false;
   }  
   var oParam             = new Object();
   oParam.exec            = 'downloadDocumento';
   oParam.convenios          = iConvenios;
   oParam.iCodigoDocumento = iCodigoDocumento;
   js_divCarregando('Aguarde... realizando Download do documento','msgbox');
   var oAjax        = new Ajax.Request(
                               sUrlRpc,
                              { asynchronous:false,
                                parameters: 'json='+Object.toJSON(oParam),
                                method: 'post',
                                onComplete : js_downloadDocumento
                              });   
 } 

 function js_downloadDocumento(oAjax) {

   js_removeObj("msgbox");
   var oRetorno = eval('('+oAjax.responseText+")");
   if (oRetorno.status == 2) {
      alert("Não foi possivel carregar o documento:\n "+ oRetorno.message);
   }
   window.open("db_download.php?arquivo="+oRetorno.nomearquivo);
 } 
 
</script>