<?
require("libs/db_stdlib.php");
require("libs/db_conecta.php");
include("libs/db_sessoes.php");
include("libs/db_usuariosonline.php");
include("dbforms/db_funcoes.php");
include("classes/db_empagetipo_classe.php");
db_postmemory($HTTP_POST_VARS);
parse_str($HTTP_SERVER_VARS["QUERY_STRING"]);
$clempagetipo = new cl_empagetipo;
$clempagetipo->rotulo->label("e83_codtipo");
$clempagetipo->rotulo->label("e83_conta");
$clempagetipo->rotulo->label("e83_descr");
?>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="estilos.css" rel="stylesheet" type="text/css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script language="JavaScript" type="text/javascript" src="scripts/scripts.js"></script>
<script>
    function js_limpa() {
      document.querySelectorAll('#form2 input[type="text"]').forEach(el => el.value = "");
    }

    function js_hide() {
      if (parent.db_iframe_compra) parent.db_iframe_compra.hide();
    }
</script> 
<style>
        .form-container {
            max-width: 800px;
            margin: 0 auto;
        }
        .form-fieldset {
            border: 2px solid #dee2e6;
            border-radius: 5px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }
        .form-legend {
            font-size: 1.2rem;
            font-weight: bold;
            width: auto;
            padding: 0 1rem;
        }
    </style>   
</head>
<body class="bg-light">
<div class="container py-2">
    <form id="form2" name="form2" method="post" class="bg-white p-4 rounded shadow-sm" style="max-width: 750px; margin: 0 auto;">
        <fieldset class="form-fieldset">
            <legend style="font-size: 1.2rem; font-weight: bold; text-align: center; width: 100%; margin-bottom: 1.5rem;">
                Pesquisa Conta Pagadora
            </legend>
            <div class="col-md-6">
            <div class="form-group row align-items-center">
                <label for="chave_e83_codtipo" class="col-sm-3 col-form-label text-end"><?=$Le83_codtipo?></label>
                <div class="col-sm-9">
                    <?php db_input("e83_codtipo", 10, $Ie83_codtipo, true, "text", 4, "class='form-control form-control-sm'", "chave_e83_codtipo"); ?>
                </div>
            </div>
            </div>
            <div class="col-md-6">
              <div class="form-group row align-items-center">
                  <label for="chave_e83_conta" class="col-sm-3 col-form-label text-end"><?=$Le83_conta?></label>
                  <div class="col-sm-9">
                      <?php db_input("e83_conta", 10, $Ie83_conta, true, "text", 4, "class='form-control form-control-sm'", "chave_e83_conta"); ?>
                  </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group row align-items-center">
                  <label for="chave_e83_descr" class="col-sm-3 col-form-label text-end"><?=$Le83_descr?></label>
                  <div class="col-sm-9">
                      <?php db_input("e83_descr", 30, $Ie83_descr, true, "text", 4, "class='form-control form-control-sm'", "chave_e83_descr"); ?>
                  </div>
              </div>
            </div>
        </fieldset>
            <div class="d-flex justify-content-center gap-2 mt-4">
                <button name="pesquisar" type="submit" id="pesquisar2" class="btn btn-primary">Pesquisar</button>
                <button name="limpar" type="button" id="limpar" class="btn btn-secondary" onclick="js_limpa()">Limpar</button>
                <button name="Fechar" type="button" id="Fechar" class="btn btn-danger" onclick="js_hide()">Fechar</button>
            </div>
       
    </form>
</div>
<table height="100%" border="0"  align="center" cellspacing="0" bgcolor="#CCCCCC">
    <td align="center" valign="top" colspan='2'> 
      <?
      if(!isset($pesquisa_chave)){
        if(isset($campos)==false){
           if(file_exists("funcoes/db_func_empagetipo.php")==true){
             include("funcoes/db_func_empagetipo.php");
           }else{
           $campos = "empagetipo.*";
           }
        }
        if(isset($chave_e83_codtipo) && (trim($chave_e83_codtipo)!="") ){
	         $sql = $clempagetipo->sql_query($chave_e83_codtipo,$campos,"e83_codtipo");
        }else if(isset($chave_e83_conta) && (trim($chave_e83_conta)!="") ){
	         $sql = $clempagetipo->sql_query("",$campos,"e83_conta"," e83_conta = $chave_e83_conta ");
        }else if(isset($chave_e83_descr) && (trim($chave_e83_descr)!="") ){
	         $sql = $clempagetipo->sql_query("",$campos,"e83_descr"," e83_descr like '$chave_e83_descr%' ");
        }else if(isset($chave_e83_codtipo) && (trim($chave_e83_codtipo)!="") ){
	         $sql = $clempagetipo->sql_query("",$campos,"e83_codtipo"," e83_codtipo like '$chave_e83_codtipo%' ");
        }else{
             $sql = $clempagetipo->sql_query("",$campos,"e83_codtipo","");    
        }
	if(isset($sql) && $sql != ''){
           db_lovrot($sql,15,"()","",$funcao_js);
	}
      }else{
        if($pesquisa_chave!=null && $pesquisa_chave!=""){
          $result = $clempagetipo->sql_record($clempagetipo->sql_query(null,"*",null,"e83_conta=$pesquisa_chave"));
          if($clempagetipo->numrows!=0){
            db_fieldsmemory($result,0);
            echo "<script>".$funcao_js."('$e83_descr',false,'$e83_codtipo');</script>";
          }else{
	         echo "<script>".$funcao_js."('Chave(".$pesquisa_chave.") não Encontrado',true);</script>";
          }
        }else{
	       echo "<script>".$funcao_js."('',false);</script>";
        }
      }
      ?>
     </td>
   </tr>

  </table>
</body>
</html>
<?
if(!isset($pesquisa_chave)){
  ?>
  <script>
  </script>
  <?
}
?>
