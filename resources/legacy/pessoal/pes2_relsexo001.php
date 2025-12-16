<?

require_once("libs/db_stdlib.php");
require_once("libs/db_conecta.php");
require_once("libs/db_sessoes.php");
require_once("libs/db_usuariosonline.php");
require_once("dbforms/db_funcoes.php");
require_once("libs/db_app.utils.php");

db_postmemory($HTTP_POST_VARS);

$clrotulo = new rotulocampo;
$clrotulo->label('DBtxt23');
$clrotulo->label('DBtxt25');

?>

<html>

<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
    <meta http-equiv="Expires" CONTENT="0">
    <?php
    db_app::load('scripts.js,estilos.css, prototype.js, strings.js');
    ?>
</head>

<body bgcolor="#CCCCCC">
    <center>
        <fieldset style="width: 500px; margin-top: 35px; margin-bottom: 10px;">
            <legend>
                <strong>Relatório Servidores Por Sexo</strong>
            </legend>
            <table>
                <form name="form1" method="post" action="" onsubmit="return js_verifica();">
                    <tr>
                        <td nowrap title="Digite o Ano / Mes de competência">
                            <strong>Ano / Mês: </strong>
                        </td>
                        <td>
                            <?
                            $DBtxt23 = db_anofolha();

                            db_input("DBtxt23", 4, $IDBtxt23, true, 'text', 2, '');

                            echo " / ";

                            $DBtxt25 = db_mesfolha();

                            db_input("DBtxt25", 2, $IDBtxt25, true, 'text', 2, '');
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <td nowrap title="Opcoes de sexo">
                            <strong>Sexo : </strong>
                        </td>
                        <td>
                            <?
                            $aSx = array("t" => "Todos", "m" => "Masculino", "f" => "Feminino", "s" => "Não Informado");
                            db_select('sexo', $aSx, true, 4);
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <td nowrap title="Ordem para a emissão do relatório">
                            <strong>Ordem : </strong>
                        </td>
                        <td>
                            <?
                            $aOrdem = array("n" => "Numérica", "a" => "Alfabética");
                            db_select('ordem', $aOrdem, true, 4, "");
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <strong>Formato Relatório :</strong>
                        </td>
                        <td>
                            <?php
                            $arr_Formatos = array(
                                "pdf" => "PDF",
                                "csv" => "CSV"
                            );

                            db_select("formato", $arr_Formatos, true, 4, "style='width: 60px;'");
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2" align="center">
                            <input name="emite2" id="emite2" type="button" value="Processar" onclick="js_emite();">
                        </td>
                    </tr>

                </form>
            </table>
            <?
            db_menu(db_getsession("DB_id_usuario"), db_getsession("DB_modulo"), db_getsession("DB_anousu"), db_getsession("DB_instit"));
            ?>
</body>

</html>

<script>
    function js_emite() {

        var sQuery = 'sexo=' + document.form1.sexo.value +
            '&ordem=' + document.form1.ordem.value +
            '&ano=' + document.form1.DBtxt23.value +
            '&mes=' + document.form1.DBtxt25.value +
            '&formato=' + document.form1.formato.value;

        oJanela = window.open('pes2_relsexo002.php?' + sQuery,
            '',
            'width=' + (screen.availWidth - 5) +
            ',height=' + (screen.availHeight - 40) +
            ',scrollbars=1,location=0 ');
        oJanela.moveTo(0, 0);
    }


    function js_detectaarquivo(sNomeArquivo) {

        oJanela.close();
        sLista = sNomeArquivo + "#Download arquivo";
        js_montarlista(sLista, "form1");
    }
</script>