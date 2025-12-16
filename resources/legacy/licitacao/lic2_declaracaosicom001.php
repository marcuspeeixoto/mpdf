<?php
require("libs/db_stdlib.php");
require("libs/db_conecta.php");
include("libs/db_sessoes.php");
include("libs/db_usuariosonline.php");
include("dbforms/db_funcoes.php");
require_once 'libs/renderComponents/index.php';

db_postmemory($HTTP_POST_VARS);
db_app::load("estilos.bootstrap.css");
db_app::load("just-validate.js");
?>

<html>

<head>
  <title>DBSeller Inform&aacute;tica Ltda - P&aacute;gina Inicial</title>
  <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
  <meta http-equiv="Expires" CONTENT="0">
  <script language="JavaScript" type="text/javascript" src="scripts/scripts.js"></script>
  <link href="FrontController.php" rel="stylesheet" type="text/css">
</head>

<body bgcolor=#f5fffb leftmargin="0" topmargin="0" marginwidth="0" marginheight="0" onLoad="a=1" bgcolor="#cccccc">

  <div style="width: 100%; display: flex; justify-content: center; align-items: center; height: 100vh;">

    <!-- Start Card Component -->
    <?php $component->render('cards/simple/start', ['title' => 'Declaração de Envio (SICOM)'], true) ?>

    <!-- Dates -->
    <div style="display: flex; justify-content: space-around; align-items: center; align-content: center; gap: 5px;">

      <!-- Date Component -->
      <?php $component->render('inputs/date/simple', [
        'id' => 'data_inicial',
        'placeholder' => 'Escolha uma data inicial',
        'name' => 'data_inicial',
        'required' => true,
        'label' => 'Data Inicial:'
      ]) ?>

      <!-- Date Component -->
      <?php $component->render('inputs/date/simple', [
        'id' => 'data_final',
        'placeholder' => 'Escolha uma data final',
        'name' => 'data_final',
        'label' => 'Data Final:'
      ]) ?>

    </div>

    <hr style="margin: 0px 0px 10px 0px;">

    <div style="display: flex; justify-content: center; align-items: center; align-content: center; gap: 5px;">
      <!-- Button Solid Component -->
      <?php $component->render('buttons/solid', [
        'designButton' => 'success',
        'size' => 'md',
        'onclick' => 'gerarRelatorio();',
        'message' => 'Gerar Relatório'
      ]); ?>
    </div>

    <!-- End Card Component -->
    <?php $component->render('cards/simple/end', [], true) ?>

  </div>

  <? db_menu(db_getsession("DB_id_usuario"), db_getsession("DB_modulo"), db_getsession("DB_anousu"), db_getsession("DB_instit")); ?>

  <script>

    function gerarRelatorio(){

      let dataInicial = document.getElementById('data_inicial').value;
      let dataFinal = document.getElementById('data_final').value;

      if (!dataInicial) {
          alert("Campo Data Inicial é Obrigatório!");
      }

      janela = window.open('lic1_relatoriosicomprocessos.php?&tipoRelatorio=' + "remessas"+"&dataInicial="+dataInicial+"&dataFinal="+dataFinal,
      'width=' + (screen.availWidth - 5) + ', height=' + (screen.availHeight - 40) + ', scrollbars=1, location=0');

    }
    
  </script>
</body>

</html>
