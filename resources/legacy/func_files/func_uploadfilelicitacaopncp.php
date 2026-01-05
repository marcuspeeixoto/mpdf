<?php
require("libs/db_stdlib.php");
require("libs/db_conecta.php");
include("libs/db_sessoes.php");
include("libs/db_usuariosonline.php");
include("dbforms/db_funcoes.php");

/**
 * ?? Mantido por compatibilidade com legado
 * NÃO usar isso para upload
 */
db_postmemory($HTTP_POST_VARS);
parse_str($HTTP_SERVER_VARS["QUERY_STRING"], $result);

$clrotulo = new rotulocampo;
$lFail    = false;
$href     = null;
$arquivoDocument = null;

/**
 * ? VERIFICAÇÃO CORRETA DE UPLOAD
 */
if (
    isset($_FILES['uploadfile']) &&
    is_array($_FILES['uploadfile']) &&
    $_FILES['uploadfile']['error'] === UPLOAD_ERR_OK
) {

    $nomeOriginal = $_FILES['uploadfile']['name'];
    $tmpName      = $_FILES['uploadfile']['tmp_name'];
    $size         = $_FILES['uploadfile']['size'];

    /**
     * Limite PNCP: 30MB
     */
    if ($size > 31457280) {
        db_msgbox("Arquivo inválido! Tamanho máximo permitido pelo PNCP é 30MB.");
        $lFail = true;
    } else {

        /**
         * Extensão segura
         */
        $extensao = strtolower(pathinfo($nomeOriginal, PATHINFO_EXTENSION));

        if ($extensao !== 'pdf') {
            db_msgbox("Arquivo inválido! Apenas PDF é permitido.");
            $lFail = true;
        } else {

            /**
             * Diretório destino
             */
            $destinoDir = "model/licitacao/PNCP/anexoslicitacao";

            if (!is_dir($destinoDir)) {
                mkdir($destinoDir, 0775, true);
            }

            /**
             * Nome final do arquivo
             */
            $novoNome = md5(uniqid('', true)) . '.' . $extensao;

            $arquivoDocument = db_removeAcentuacao(
                $destinoDir . '/' . $novoNome
            );

            /**
             * ? UPLOAD CORRETO
             */
            if (is_uploaded_file($tmpName)) {

                if (move_uploaded_file($tmpName, $arquivoDocument)) {
                    $href = $arquivoDocument;
                } else {
                    db_msgbox("Erro ao salvar o arquivo enviado.");
                    $lFail = true;
                }

            } else {
                db_msgbox("Arquivo temporário inválido.");
                $lFail = true;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
    <link href="estilos.css" rel="stylesheet" type="text/css">
    <script src="scripts/scripts.js"></script>
    <script src="scripts/prototype.js"></script>

    <script>
        function js_enviar() {
            parent.document.form1.localrecebefoto.value = "<?= @$arquivoDocument ?>";
            parent.document.getElementById("fotofunc").innerHTML = "<?= @$href ?>";
            parent.db_iframe_localfoto.hide();
        }

        function js_testacampo() {
            if (document.form1.arquivofoto.value !== "") {
                document.form1.submit();
            } else {
                alert("Informe o arquivo.");
            }
        }
    </script>
</head>

<body bgcolor="#CCCCCC" leftmargin="0" topmargin="0" marginwidth="0" marginheight="0">
<center id="teste">
    <table border="0" align="center" cellspacing="0" bgcolor="#CCCCCC">
        <?= $href ? htmlspecialchars($href) : '' ?>
    </table>
</center>
</body>
</html>

<script>
    <?php
    if (isset($_GET["clone"]) && !$href) {
    echo "var cloneFormulario = '{$_GET["clone"]}';\n";
    ?>
    if (parent.$(cloneFormulario)) {
        var formteste = parent.$(cloneFormulario).cloneNode(true);
        $('teste').appendChild(formteste);
        formteste.submit();
    }
    <?php
    }

    if ($href) {
        if (!$lFail) {
            echo "parent.$('namefile').value = \"{$href}\";\n";
        }
        echo "parent.endLoading();";
        echo "parent.$('teste').removeChild(parent.$('uploadIframe'));";
    } else {
        echo "parent.endLoading();";
    }
    ?>
</script>
