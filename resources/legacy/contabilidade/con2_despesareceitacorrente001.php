<?php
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

require_once("libs/db_stdlib.php");
require_once("libs/db_conecta.php");
require_once("libs/db_utils.php");
require_once("dbforms/db_funcoes.php");
require_once("libs/db_liborcamento.php");

$cldb_config = new cl_db_config;

?>
<html>

<head>
  <title>DBSeller Inform&aacute;tica Ltda - P&aacute;gina Inicial</title>
  <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
  <meta http-equiv="Expires" CONTENT="0">
  <script language="JavaScript" type="text/javascript" src="scripts/scripts.js"></script>
  <script language="JavaScript" type="text/javascript" src="scripts/strings.js"></script>
  <script language="JavaScript" type="text/javascript" src="scripts/prototype.js"></script>
  <link href="estilos.css" rel="stylesheet" type="text/css">
</head>

<body bgcolor="#CCCCCC" style="margin-top:30px;">
  <center>
    <form name='form1'>
      <br><br>
      <fieldset style="width: 400px">
        <legend><b>Relação entre a Despesa Corrente e Receita Corrente</b></legend>
        <table width="100%">
          <tr >
            <td colspan=2>
              <div style="text-align: center;">
                <?
                  db_selinstit('', 400, 150);
                ?>          
              </div>
            </td>
          </tr>
          <tr>
            <td align = 'center' nowrap="nowrap"><b>Período:</b>
              <?php
              $aMeses = array(
                '01' => 'Janeiro',
                '02' => 'Fevereiro',
                '03' => 'Março',
                '04' => 'Abril',
                '05' => 'Maio',
                '06' => 'Junho',
                '07' => 'Julho',
                '08' => 'Agosto',
                '09' => 'Setembro',
                '10' => 'Outubro',
                '11' => 'Novembro',
                '12' => 'Dezembro'
              );
              db_select('iPeriodo', $aMeses, true, 1);
              ?>
            </td>
          </tr>
        </table>
      </fieldset>
      <input style="margin-top:10px;" type="button" name="btnProcessar" id="btnProcessar" value="Emitir" onclick="js_processar()" />
      <br><br>
    </form>
  </center>
</body>
<?
db_menu(db_getsession("DB_id_usuario"), db_getsession("DB_modulo"), db_getsession("DB_anousu"), db_getsession("DB_instit"));
?>

</html>
<script type="text/javascript">
  function js_processar() {
    const iPeriodo = $('iPeriodo').value;
    let sInstit = document.form1.db_selinstit.value;

    if (sInstit == '') {
      alert("Selecione ao menos uma Instituiçao.");
      return false;
    }

    jan = window.open(
      "con2_despesareceitacorrente002.php?iPeriodo=" + iPeriodo + "&instit=" + sInstit, "", 'width=' + (screen.availWidth - 5) + ',height=' + (screen.availHeight - 40) + ',scrollbars=1,location=0'
    );
    jan.moveTo(0, 0);
  }
</script>