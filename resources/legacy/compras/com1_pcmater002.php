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

require("libs/db_stdlib.php");
require("libs/db_conecta.php");
include("libs/db_sessoes.php");
include("libs/db_usuariosonline.php");
include("classes/db_pcmater_classe.php");
include("classes/db_pcmaterele_classe.php");
include("classes/db_pcgrupo_classe.php");
include("classes/db_pcsubgrupo_classe.php");
include("classes/db_historicoitem_classe.php");
include("dbforms/db_funcoes.php");
include("classes/db_condataconf_classe.php");
use App\Services\Patrimonial\compras\PcMaterService;

  parse_str($HTTP_SERVER_VARS["QUERY_STRING"]);
  db_postmemory($HTTP_POST_VARS);

  $clpcmater = new cl_pcmater;
  $clpcmaterele = new cl_pcmaterele;
  $clpcgrupo = new cl_pcgrupo;
  $clpcsubgrupo = new cl_pcsubgrupo;
  $clhistoricoitem = new cl_historicoitem;
  $clcondataconf = new cl_condataconf;
  $db_opcao = 22;
  $db_botao = false;

  if(isset($pc01_codmater)){
    db_inicio_transacao();
    $sqlerro = false;
    $erro_justificativa = false;
    $db_opcao = 2;
    
    $pc01_data = implode('-', array_reverse(explode('/', $pc01_data)));

    $clpcmater->pc01_data   = $pc01_data;
    /*OC3770*/
    $clpcmater->pc01_tabela = $pc01_tabela;
    $clpcmater->pc01_taxa   = $pc01_taxa;
    $clpcmater->pc01_regimobiliario   = $pc01_regimobiliario;
    $clpcmater->pc01_unid   = $pc01_unid;

    /*FIM - OC3770*/

    if ($pc01_obras == "0") {
      $erro_msg = "Campo  Material Utilizado em Obras/serviços?  nao informado.";
      $sqlerro  = true;
      db_msgbox($erro_msg);
    }
    $result_pesquisa_material = $clpcmater->sql_record($clpcmater->sql_query(null, "pc01_descrmater as pc01_descrmateranterior, pc01_complmater as pc01_complmateranterior", null, "pc01_codmater = $pc01_codmater"));
    db_fieldsmemory($result_pesquisa_material, 0);
    $resultado_pesquisa_unidade = db_query("select m61_descr from matunid where m61_codmatunid = $pc01_unid");
    db_fieldsmemory($resultado_pesquisa_unidade, 0);

    if ($pc01_complmateranterior != $pc01_complmater && $pc01_justificativa == "") {
      $erro_justificativa = true;
    }

    if ($erro_justificativa == true) {
      $erro_msg = "Campo Justificativa não Atualizado!.";
      $sqlerro  = true;
      db_msgbox($erro_msg);
    }

    if(strlen(trim($pc01_justificativa)) <= 5 && ($pc01_complmateranterior != $pc01_complmater || $pc01_descrmateranterior != $pc01_descrmater)){
      $erro_msg = "Campo Justificativa é necessário possuir no mínimo 5 caracteres.";
      $sqlerro  = true;
      db_msgbox($erro_msg);
    }

    $descricaoAnterior = ['compl' => $pc01_complmateranterior,'descr' => $pc01_descrmateranterior];
    $descricaoNova = ['compl' => $pc01_complmater,'descr' => $pc01_descrmater];
    
    if ($descricaoAnterior !== $descricaoNova && $sqlerro == false) {
      $clhistoricomaterial = new cl_historicomaterial;
      $clhistoricomaterial->db150_tiporegistro           = 10;
      $clhistoricomaterial->db150_coditem                = $pc01_codmater;
      $clhistoricomaterial->db150_pcmater                = $pc01_codmater;
      $clhistoricomaterial->db150_dscitem                = substr($pc01_descrmater.'-'.$pc01_complmater,0,999);
      $clhistoricomaterial->db150_unidademedida          = null;
      $clhistoricomaterial->db150_tipocadastro           = 2;
      $clhistoricomaterial->db150_justificativaalteracao = $pc01_justificativa;
      $clhistoricomaterial->db150_mes                    = date("m", db_getsession("DB_datausu"));
      $clhistoricomaterial->db150_data                   = date("Y-m-d", db_getsession("DB_datausu"));
      $clhistoricomaterial->db150_instit                 = db_getsession('DB_instit');
      $clhistoricomaterial->db150_codunid                = $pc01_unid;
      $clhistoricomaterial->incluir(null);

      if ($clhistoricomaterial->erro_status == 0) {
        $sqlerro = true;
        $erro_msg = $clhistoricomaterial->erro_msg;
      }

      $clhistoricoitem->pc96_codigomaterial = $pc01_codmater;
      $clhistoricoitem->pc96_usuario = db_getsession('DB_id_usuario');
      $clhistoricoitem->pc96_dataalteracao = date("Y-m-d", db_getsession("DB_datausu"));
      $clhistoricoitem->pc96_dataservidor = date("Y-m-d");
      $clhistoricoitem->pc96_horaalteracao = time();
      $clhistoricoitem->pc96_descricaoanterior = substr($pc01_descrmateranterior.'-'.$pc01_complmateranterior,0,999);

      $clhistoricoitem->incluir();

      if ($clhistoricoitem->erro_status == 0) {
        $sqlerro = true;
      }
    }
    
    if (!$sqlerro) {
      $clpcmater->pc01_dataalteracao = date("Y-m-d", db_getsession("DB_datausu"));
      $clpcmater->alterar($pc01_codmater);

    $service = new PcMaterService();
    $service->updateUnuidadesPcmater($pc01_codmater, $pc01_unid,$m61_descr);

      db_query($conn, "UPDATE acordoitem SET ac20_resumo = '$pc01_complmater' WHERE ac20_pcmater = $pc01_codmater");
    }


    if ($clpcmater->erro_status == 0) {
      $sqlerro = true;
    } else {

      $codmater =  $clpcmater->pc01_codmater;
    }

    //rotina que exclui todos os registros do pcmaterele
    if ($sqlerro == false) {
      $clpcmaterele->pc07_codmater = $codmater;
      $clpcmaterele->excluir($codmater);
      if ($clpcmaterele->erro_status == 0) {
        db_msgbox($clpcmaterele->erro_msg);
        $sqlerro = true;
      }
    }
    
    if ($sqlerro == false) {
      $arr =  explode("XX", $codeles);
      for ($i = 0; $i < count($arr); $i++) {
        $elemento = $arr[$i];
        if (trim($elemento) != "") {
          $result_matele = $clpcmaterele->sql_record($clpcmaterele->sql_query_file($codmater, $elemento));
          if ($clpcmaterele->numrows == 0) {
            $clpcmaterele->pc07_codmater = $codmater;
            $clpcmaterele->pc07_codele = $elemento;
            $clpcmaterele->incluir($codmater, $elemento);
            if ($clpcmaterele->erro_status == 0) {
              db_msgbox($clpcmaterele->erro_msg);
              $sqlerro = true;
            }
          }
        }
      }
    }
    db_fim_transacao($sqlerro);
  }

  if (isset($chavepesquisa) || $pc01_codmater) {

    $chavepesquisa = $chavepesquisa ? $chavepesquisa : $pc01_codmater;

    $db_opcao = 2;
    $db_botao = true;

    $result = $clpcmater->sql_record($clpcmater->sql_query_file($chavepesquisa));
    db_fieldsmemory($result, 0);

    $result = $clpcmaterele->sql_record($clpcmaterele->sql_query_file($chavepesquisa));
    $numrows = $clpcmaterele->numrows;
    $coluna =  '';
    $sep = '';
    for ($i = 0; $i < $numrows; $i++) {
      db_fieldsmemory($result, $i);
      $coluna .=  $sep . $pc07_codele;
      $sep     = "XX";
    }
  }
?>

<html>

<head>
  <title>DBSeller Inform&aacute;tica Ltda - P&aacute;gina Inicial</title>
  <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
  <meta http-equiv="Expires" CONTENT="0">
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
        db_app::load("estilos.css", date('YmdHis'));
    ?>
  <style>
    body {
        background-color: #CCCCCC;
        margin: 0;
        padding: 0;
        display: flex;
        justify-content: center;
        align-items: flex-start;
    }
    .container {
        margin-top: 20px; /* Espaï¿½o acima do container */
        background-color: #FFFFFF;
        padding: 20px;
        max-width: 100%; /* Largura mï¿½xima do conteï¿½do */
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); /* Sombra leve */
    }
    table {
        width: 100%;
        border-collapse: collapse;
    }
    .tdleft {
        text-align: left;
    }
    .tdright {
        text-align: right;
    }
    form {
        margin-top: 10px;
    }
    select{
        width: 100%;
    }
    .DBJanelaIframeTitulo{
        text-align: left;
    }
  </style>
</head>

<body class="container">
  <?php include("forms/db_frmpcmater.php"); ?>
  <?php db_menu(
    db_getsession("DB_id_usuario"), 
    db_getsession("DB_modulo"), 
    db_getsession("DB_anousu"), 
    db_getsession("DB_instit")
  ); ?>
</body>

</html>
<?php
  if ((isset($HTTP_POST_VARS["db_opcao"]) && $HTTP_POST_VARS["db_opcao"]) == "Alterar") {
    if($sqlerro){
      echo '
      <script>
      window.addEventListener("DOMContentLoaded", () => {
          const inputs = document.querySelectorAll("input, textarea, select");
          inputs.forEach(input => {
              const saved = localStorage.getItem(input.name);
              if (saved !== null) {
                  input.value = saved;
              }
          });
      });
      </script>
      ';
    }
    if ($clpcmater->erro_status == "0") {
      $clpcmater->erro(true, false);
      $db_botao = true;
      echo "<script> document.form1.db_opcao.disabled=false;</script>  ";
      if ($clpcmater->erro_campo != "") {
        echo "<script> document.form1." . $clpcmater->erro_campo . ".style.backgroundColor='#99A9AE';</script>";
        echo "<script> document.form1." . $clpcmater->erro_campo . ".focus();</script>";
      };
    } else {
      $clpcmater->erro(true, true);
    };
  };
  if ($db_opcao == 22) {
    echo "<script>document.form1.pesquisar.click();</script>";
  }
?>
