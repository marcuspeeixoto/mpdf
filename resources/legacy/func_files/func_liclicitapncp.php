<?php
require_once("libs/db_stdlib.php");
require_once("libs/db_conecta.php");
require_once("libs/db_sessoes.php");
require_once("libs/db_usuariosonline.php");
require_once("dbforms/db_funcoes.php");
require_once("classes/db_liclicita_classe.php");
require_once("classes/db_liclicitem_classe.php");

db_postmemory($_GET);
db_postmemory($_POST);
$oGet = db_utils::postMemory($_GET);

parse_str($_SERVER["QUERY_STRING"]);

$clliclicitem = new cl_liclicitem;
$clliclicita  = new cl_liclicita;

$clliclicita->rotulo->label("l20_codigo");
$clliclicita->rotulo->label("l20_numero");
$clliclicita->rotulo->label("l20_edital");

$iAnoSessao = db_getsession("DB_anousu");
?>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
    <link href="estilos.css" rel="stylesheet" type="text/css">
    <script language="JavaScript" type="text/javascript" src="scripts/scripts.js"></script>
</head>

<body bgcolor=#CCCCCC leftmargin="0" topmargin="0" marginwidth="0" marginheight="0">
<table height="100%" border="0" align="center" cellspacing="0" bgcolor="#CCCCCC">
    <tr>
        <td height="63" align="center" valign="top">
            <table width="35%" border="0" align="center" cellspacing="0">
                <form name="form2" method="post" action="">
                    <tr>
                        <td width="4%" align="right" nowrap title="<?= $Tl20_codigo ?>">
                            <?= $Ll20_codigo ?>
                        </td>
                        <td width="96%" align="left" nowrap>
                            <?php
                            db_input("l20_codigo", 10, $Il20_codigo, true, "text", 4, "", "chave_l20_codigo");
                            ?>
                        </td>
                    </tr>

                    <tr>
                        <td width="4%" align="right" nowrap title="<?= $Tl20_edital ?>">
                            <?= $Ll20_edital ?>
                        </td>
                        <td width="96%" align="left" nowrap>
                            <?php
                            db_input("l20_edital", 10, $Il20_edital, true, "text", 4, "", "chave_l20_edital");
                            ?>
                        </td>
                    </tr>

                    <tr>
                        <td width="4%" align="right" nowrap title="<?= $Tl20_numero ?>">
                            <?= $Ll20_numero ?>
                        </td>
                        <td width="96%" align="left" nowrap>
                            <?php
                            db_input("l20_numero", 10, $Il20_numero, true, "text", 4, "", "chave_l20_numero");
                            ?>
                        </td>
                    </tr>
                    <tr>

                    <tr>
                        <td width="4%" align="right" nowrap title="<?= $Tl03_descr ?>">
                            <?= $Ll03_descr ?>
                        </td>
                        <td width="96%" align="left" nowrap>
                            <?php
                            db_input("l03_descr", 60, $Il03_descr, true, "text", 4, "", "chave_l03_descr");
                            db_input("param", 10, "", false, "hidden", 3);
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="right">
                            <b>Ano:</b>
                        </td>
                        <td>
                            <?php
                            db_input("l20_anousu", 10, "int", true, "text", 1, null, null, null, null, 4);
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2" align="center">
                            <input name="pesquisar" type="submit" id="pesquisar2" value="Pesquisar">
                            <input name="limpar" type="button" id="limpar" value="Limpar" onClick="js_limparCampos();">
                            <input name="Fechar" type="button" id="fechar" value="Fechar" onClick="parent.db_iframe_liclicita.hide();">
                        </td>
                    </tr>
                </form>
            </table>
        </td>
    </tr>
    <tr>
        <td align="center" valign="top">
            <?php
            $campos = "liclicita.l20_codigo,
                liclicita.l20_edital||'/'||liclicita.l20_anousu as dl_Processo,
                cflicita.l03_descr||'-'||liclicita.l20_numero AS dl_Modalidade,
                liclicita.l20_objeto,
                liccontrolepncp.l213_numerocontrolepncp AS dl_Contracao_PNCP";

            if (!isset($pesquisa_chave)) {

                $sql = "SELECT DISTINCT $campos
            FROM liclicita
            INNER JOIN db_config ON db_config.codigo = liclicita.l20_instit
            INNER JOIN db_usuarios ON db_usuarios.id_usuario = liclicita.l20_id_usucria
            INNER JOIN cflicita ON cflicita.l03_codigo = liclicita.l20_codtipocom
            INNER JOIN liclocal ON liclocal.l26_codigo = liclicita.l20_liclocal
            INNER JOIN liccomissao ON liccomissao.l30_codigo = liclicita.l20_liccomissao
            INNER JOIN licsituacao ON licsituacao.l08_sequencial = liclicita.l20_licsituacao
            INNER JOIN cgm ON cgm.z01_numcgm = db_config.numcgm
            INNER JOIN db_config AS dbconfig ON dbconfig.codigo = cflicita.l03_instit
            INNER JOIN pctipocompra ON pctipocompra.pc50_codcom = cflicita.l03_codcom
            INNER JOIN bairro ON bairro.j13_codi = liclocal.l26_bairro
            INNER JOIN ruas ON ruas.j14_codigo = liclocal.l26_lograd
            LEFT JOIN liclicitaproc ON liclicitaproc.l34_liclicita = liclicita.l20_codigo
            LEFT JOIN protprocesso ON protprocesso.p58_codproc = liclicitaproc.l34_protprocesso
            LEFT JOIN liclicitem ON liclicita.l20_codigo = l21_codliclicita
            LEFT JOIN acordoliclicitem ON liclicitem.l21_codigo = acordoliclicitem.ac24_liclicitem
            LEFT JOIN liclancedital ON liclancedital.l47_liclicita = liclicita.l20_codigo
            LEFT JOIN liccontrolepncp ON l213_licitacao = liclicita.l20_codigo
            WHERE l20_leidalicitacao = 1
                AND l20_instit = ".db_getsession('DB_instit')."
            ORDER BY l20_codigo";
                db_lovrot($sql . ' desc ', 15, "()", "", $funcao_js, null, 'NoMe', $aRepassa, false);
            } else {

                if ($pesquisa_chave != null && $pesquisa_chave != "") {

                    if (isset($param) && trim($param) != "") {

                        $result = $clliclicitem->sql_record($clliclicitem->sql_query_inf($pesquisa_chave));

                        if ($clliclicitem->numrows != 0) {

                            db_fieldsmemory($result, 0);
                            echo "<script>" . $funcao_js . "('$l20_objeto',false);</script>";
                        } else {
                            echo "<script>" . $funcao_js . "('','Chave(" . $pesquisa_chave . ") no Encontrado',true);</script>";
                        }
                    } else if (isset($criterioadjudicacao) && $criterioadjudicacao == true) {
                        $sql = "
                                SELECT DISTINCT liclicita.l20_codigo,
                                liclicita.l20_edital,
                                l20_anousu,
                                pctipocompra.pc50_codcom,
                                cflicita.l03_descr as dl_modalidade,
                                cflicita.l03_tipo
                                    FROM liclicita
                                    INNER JOIN db_config             ON db_config.codigo            = liclicita.l20_instit
                                    INNER JOIN db_usuarios           ON db_usuarios.id_usuario      = liclicita.l20_id_usucria
                                    INNER JOIN cflicita              ON cflicita.l03_codigo         = liclicita.l20_codtipocom
                                    INNER JOIN liclocal              ON liclocal.l26_codigo         = liclicita.l20_liclocal
                                    INNER JOIN liccomissao           ON liccomissao.l30_codigo      = liclicita.l20_liccomissao
                                    INNER JOIN licsituacao           ON licsituacao.l08_sequencial  = liclicita.l20_licsituacao
                                    INNER JOIN cgm                   ON cgm.z01_numcgm              = db_config.numcgm
                                    INNER JOIN db_config AS dbconfig ON dbconfig.codigo             = cflicita.l03_instit
                                    INNER JOIN pctipocompra          ON pctipocompra.pc50_codcom    = cflicita.l03_codcom
                                    INNER JOIN bairro                ON bairro.j13_codi             = liclocal.l26_bairro
                                    INNER JOIN ruas                  ON ruas.j14_codigo             = liclocal.l26_lograd
                                    LEFT JOIN liclicitaproc          ON liclicitaproc.l34_liclicita = liclicita.l20_codigo
                                    LEFT JOIN protprocesso           ON protprocesso.p58_codproc    = liclicitaproc.l34_protprocesso
                                    LEFT JOIN liclicitem             ON liclicita.l20_codigo        = l21_codliclicita
                                    LEFT JOIN acordoliclicitem       ON liclicitem.l21_codigo       = acordoliclicitem.ac24_liclicitem
                                    LEFT JOIN pcprocitem             ON pcprocitem.pc81_codprocitem = liclicitem.l21_codpcprocitem
                                    LEFT JOIN pcproc                 ON pcproc.pc80_codproc         = pcprocitem.pc81_codproc
                                        WHERE l20_instit = " . db_getsession("DB_instit") . "
                                        AND pc80_criterioadjudicacao = 1
                                        AND liclicita.l20_codigo = {$pesquisa_chave}
                                            ORDER BY l20_codigo ";

                        $result = $clliclicita->sql_record($sql);
                        if ($clliclicita->numrows != 0) {

                            db_fieldsmemory($result, 0);
                            echo "<script>" . $funcao_js . "('$l20_edital','$l20_anousu','$l03_codcom',false);</script>";
                        }
                    } else if ($autoriza == true) {

                        $where;
                        if(isset($codigotipocompratribunal)){
                            $where .= " and l03_codcom = $codigotipocompratribunal ";
                        }

                        $sql = "
                                SELECT DISTINCT liclicita.l20_numero,
                                liclicita.l20_edital,
                                liclicita.l20_objeto,
                                liclicita.l20_anousu,
                                cflicita.l03_codcom,
                                cflicita.l03_tipo,
                                cflicita.l03_descr as dl_modalidade,
                                cflicita.l03_pctipocompratribunal
                                    FROM liclicita
                                    INNER JOIN db_config             ON db_config.codigo            = liclicita.l20_instit
                                    INNER JOIN db_usuarios           ON db_usuarios.id_usuario      = liclicita.l20_id_usucria
                                    INNER JOIN cflicita              ON cflicita.l03_codigo         = liclicita.l20_codtipocom
                                    INNER JOIN liclocal              ON liclocal.l26_codigo         = liclicita.l20_liclocal
                                    INNER JOIN liccomissao           ON liccomissao.l30_codigo      = liclicita.l20_liccomissao
                                    INNER JOIN licsituacao           ON licsituacao.l08_sequencial  = liclicita.l20_licsituacao
                                    INNER JOIN cgm                   ON cgm.z01_numcgm              = db_config.numcgm
                                    INNER JOIN db_config AS dbconfig ON dbconfig.codigo             = cflicita.l03_instit
                                    INNER JOIN pctipocompra          ON pctipocompra.pc50_codcom    = cflicita.l03_codcom
                                    INNER JOIN bairro                ON bairro.j13_codi             = liclocal.l26_bairro
                                    INNER JOIN ruas                  ON ruas.j14_codigo             = liclocal.l26_lograd
                                    LEFT JOIN liclicitaproc          ON liclicitaproc.l34_liclicita = liclicita.l20_codigo
                                    LEFT JOIN protprocesso           ON protprocesso.p58_codproc    = liclicitaproc.l34_protprocesso
                                    LEFT JOIN liclicitem             ON liclicita.l20_codigo        = l21_codliclicita
                                    LEFT JOIN acordoliclicitem       ON liclicitem.l21_codigo       = acordoliclicitem.ac24_liclicitem
                                    LEFT JOIN pcprocitem             ON pcprocitem.pc81_codprocitem = liclicitem.l21_codpcprocitem
                                    LEFT JOIN pcproc                 ON pcproc.pc80_codproc         = pcprocitem.pc81_codproc
                                        WHERE l20_instit = " . db_getsession("DB_instit") . "
                                        AND liclicita.l20_codigo = {$pesquisa_chave} $where";

                        $result = $clliclicita->sql_record($sql);

                        if ($clliclicita->numrows != 0) {
                            db_fieldsmemory($result, 0);
                            echo "<script>" . $funcao_js . "('$l20_objeto','$l20_numero','$l20_edital','$l20_anousu','$l03_codcom','$l03_pctipocompratribunal',false);</script>";
                        }else {
                            echo "<script>" . $funcao_js . "('Chave(" . $pesquisa_chave . ") no Encontrado',true);</script>";
                        }
                    } else if ($credenciamentotermo == "true") {
                        $result = $clliclicita->sql_record($clliclicita->sql_query_file(null, "*", null, "l20_codigo = $pesquisa_chave"));

                        if ($clliclicita->numrows != 0) {
                            db_fieldsmemory($result, 0);
                            echo "<script>" . $funcao_js . "('$l20_dtpubratificacao','$l20_veicdivulgacao',false);</script>";
                        } else {
                            echo "<script>" . $funcao_js . "('Chave(" . $pesquisa_chave . ") no Encontrado',true);</script>";
                        }
                    } else if($parecer == true){
                        $sql = "
                                    SELECT
                                        DISTINCT liclicita.l20_codigo,
                                        liclicita.l20_numero,
                                        liclicita.l20_edital,
                                        l20_anousu,
                                        pctipocompra.pc50_codcom,
                                        cflicita.l03_descr as dl_modalidade,
                                        cflicita.l03_tipo,
                                        pc50_descr,
                                        l20_objeto
                                    FROM
                                        liclicita
                                        INNER JOIN db_config             ON db_config.codigo            = liclicita.l20_instit
                                        INNER JOIN db_usuarios           ON db_usuarios.id_usuario      = liclicita.l20_id_usucria
                                        INNER JOIN cflicita              ON cflicita.l03_codigo         = liclicita.l20_codtipocom
                                        INNER JOIN liclocal              ON liclocal.l26_codigo         = liclicita.l20_liclocal
                                        INNER JOIN liccomissao           ON liccomissao.l30_codigo      = liclicita.l20_liccomissao
                                        INNER JOIN licsituacao           ON licsituacao.l08_sequencial  = liclicita.l20_licsituacao
                                        INNER JOIN cgm                   ON cgm.z01_numcgm              = db_config.numcgm
                                        INNER JOIN db_config AS dbconfig ON dbconfig.codigo             = cflicita.l03_instit
                                        INNER JOIN pctipocompra          ON pctipocompra.pc50_codcom    = cflicita.l03_codcom
                                        INNER JOIN bairro                ON bairro.j13_codi             = liclocal.l26_bairro
                                        INNER JOIN ruas                  ON ruas.j14_codigo             = liclocal.l26_lograd
                                        LEFT JOIN liclicitaproc          ON liclicitaproc.l34_liclicita = liclicita.l20_codigo
                                        LEFT JOIN protprocesso           ON protprocesso.p58_codproc    = liclicitaproc.l34_protprocesso
                                        LEFT JOIN liclicitem             ON liclicita.l20_codigo        = l21_codliclicita
                                        LEFT JOIN acordoliclicitem       ON liclicitem.l21_codigo       = acordoliclicitem.ac24_liclicitem
                                        LEFT JOIN pcprocitem             ON pcprocitem.pc81_codprocitem = liclicitem.l21_codpcprocitem
                                        LEFT JOIN pcproc                 ON pcproc.pc80_codproc         = pcprocitem.pc81_codproc
                                    WHERE
                                        l20_instit = " . db_getsession("DB_instit") . "
                                        AND l20_statusenviosicom IN (0, 1, 13)
                                        AND liclicita.l20_codigo = {$pesquisa_chave}
                                    ORDER BY
                                        l20_codigo ";

                        $result = $clliclicita->sql_record($sql);
                        if ($clliclicita->numrows != 0) {
                            db_fieldsmemory($result, 0);
                            echo "<script>" . $funcao_js . "('$l20_codigo', '$l20_numero', '$l20_edital', '$pc50_descr', '$dl_modalidade', '$l20_objeto', false);</script>";
                        } else {
                            echo "<script>" . $funcao_js . "('', '', '', '', '', '',true);</script>";
                        }
                    } else {
                        if ($obras == "true") {
                            if ($licitacaosistema == "1") {
                                $result = $clliclicita->sql_record($clliclicita->sql_query(null, "*", null, "$dbwhere l20_codigo = $pesquisa_chave $and $dbwhere_instit "));

                                if ($clliclicita->numrows != 0) {
                                    db_fieldsmemory($result, 0);
                                    echo "<script>" . $funcao_js . "('$l20_objeto','$l20_numero','$l03_descr',false,'$l20_tipojulg','$l20_codigo');</script>";
                                } else {
                                    echo "<script>" . $funcao_js . "('Chave(" . $pesquisa_chave . ") no Encontrado','Chave(" . $pesquisa_chave . ") no Encontrado','Chave(" . $pesquisa_chave . ") no Encontrado',true);</script>";
                                }
                            } else {
                                $result = $cllicobraslicitacao->sql_record($cllicobraslicitacao->sql_query($pesquisa_chave));
                                if ($cllicobraslicitacao->numrows != 0) {
                                    db_fieldsmemory($result, 0);
                                    echo "<script>" . $funcao_js . "('$l44_descricao','$obr07_objeto','$l20_numero',$false);</script>";
                                } else {
                                    echo "<script>" . $funcao_js . "('Chave(" . $pesquisa_chave . ") no Encontrado',true);</script>";
                                }
                            }
                        } else {
                            $result = $clliclicita->sql_record($clliclicita->sql_queryContratos(null, "*", null, "$dbwhere l20_codigo = $pesquisa_chave $and $dbwhere_instit "));
                            if ($clliclicita->numrows != 0) {
                                db_fieldsmemory($result, 0);
                                if ($tipoproc == "true") {
                                    echo "<script>" . $funcao_js . "('$l20_objeto','$l03_pctipocompratribunal',false,'$l20_tipoprocesso');</script>";
                                } else {
                                    echo "<script>" . $funcao_js . "('$l20_objeto',false);</script>";
                                }
                            } else {
                                echo "<script>" . $funcao_js . "('Chave(" . $pesquisa_chave . ") no Encontrado',true);</script>";
                            }
                        }
                    }
                } else {
                    echo "<script>" . $funcao_js . "('',false);</script>";
                }
            }
            ?>
        </td>
    </tr>
</table>
</body>

</html>

<script>
    if (typeof document.getElementsByName("l20_veicdivulgacao")[0] !== 'undefined') {
        document.getElementsByName("l20_veicdivulgacao")[0].value = "Veculo de Publicao";
    }
    if (typeof document.getElementsByName("l20_dtpubratificacao")[0] !== 'undefined') {
        document.getElementsByName("l20_dtpubratificacao")[0].value = "Publicao";
    }

    function js_limparCampos(){

        document.form2.chave_l20_codigo.value = "";
        document.form2.chave_l20_edital.value = "";
        document.form2.chave_l20_numero.value = "";
        document.form2.chave_l03_descr.value = "";
        document.form2.l20_anousu.value = "";

    }

</script>
<?
if (!isset($pesquisa_chave)) {
    ?>
    <script>
    </script>
    <?php
}
?>
