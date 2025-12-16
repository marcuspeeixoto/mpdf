<?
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

require_once "libs/db_stdlib.php";
require_once "libs/db_conecta.php";
require_once "libs/db_sessoes.php";
require_once "libs/db_usuariosonline.php";
require_once "libs/db_utils.php";
require_once "dbforms/db_funcoes.php";

db_postmemory($HTTP_POST_VARS);

parse_str($HTTP_SERVER_VARS["QUERY_STRING"]);

$clpcproc     = new cl_pcproc;
$clpcprocitem = new cl_pcprocitem;
$clsolicita   = new cl_solicita;
$clpcparam     = new cl_pcparam;

$clpcproc->rotulo->label("pc80_codproc");
$clsolicita->rotulo->label("pc10_numero");

$sWhereContrato = " and 1 = 1 ";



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
                            <td width="4%" align="right" nowrap title="<?= $Tpc80_codproc ?>">
                                <?= $Lpc80_codproc ?>
                            </td>
                            <td width="96%" align="left" nowrap>
                                <?
                                db_input("pc80_codproc", 10, $Ipc80_codproc, true, "text", 4, "", "chave_pc80_codproc");
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td width="4%" align="right" nowrap title="<?= $Tpc10_numero ?>">
                                <?= $Lpc10_numero ?>
                            </td>
                            <td width="96%" align="left" nowrap>
                                <?
                                db_input("pc10_numero", 10, $Ipc10_numero, true, "text", 4, "", "chave_pc10_numero");
                                ?>
                            </td>
                        </tr>

                        <tr>
                            <td width="4%" align="right" nowrap title="Data Inicial">
                                <b>Data Inicial:</b>
                            </td>
                            <td width="96%" align="left" nowrap>
                                <?
                                db_inputdata("dataini", "", "", "", true, "text", 1, "", "dataini");
                                ?>
                            </td>
                        </tr>

                        <tr>
                            <td width="4%" align="right" nowrap title="Data Final">
                                <b>Data Final:</b>
                            </td>
                            <td width="96%" align="left" nowrap>
                                <?
                                db_inputdata("datafim", "", "", "", true, "text", 1, "", "datafim");
                                ?>
                            </td>
                        </tr>

                        <tr>
                            <td colspan="2" align="center">
                                <input name="pesquisar" type="submit" id="pesquisar2" value="Pesquisar">
                                <input name="limpar" type="reset" id="limpar" value="Limpar">
                                <input name="Fechar" type="button" id="fechar" value="Fechar" onClick="parent.db_iframe_pcproc.hide();">
                            </td>
                        </tr>
                    </form>
                </table>
            </td>
        </tr>
        <tr>
            <td align="center" valign="top">
                <?
                if($chave_pc80_codproc){
                    $where_lic = " and pc80_codproc = $chave_pc80_codproc";
                }
                if($chave_pc10_numero){
                    $where_lic .= " and pc10_numero = $chave_pc10_numero";
                }

                if($dataini){
                    $datas = " and pc80_data >= '$dataini'";
                }
                if($datafim){
                    $datas .= " and pc80_data <= '$datafim'";
                }

                if($telaanexos = "true"){
                   $campos = "pcproc.pc80_codproc,
                                pc80_numdispensa||'/'||EXTRACT(YEAR FROM pcproc.pc80_data) AS dl_Numero_Contratacao,
                                case when pc80_modalidadecontratacao = 8 then 'Dispensa sem disputa' else 'Inexigibilidade' end as dl_Modalidade,
                                pcproc.pc80_resumo,
                                pcproc.pc80_dadoscomplementares as dl_Dados_Complementares";
                }
                if (!isset($pesquisa_chave)) {
                    $sql = "SELECT DISTINCT $campos
                    FROM pcproc
                    INNER JOIN db_usuarios ON db_usuarios.id_usuario = pcproc.pc80_usuario
                    INNER JOIN db_depart ON db_depart.coddepto = pcproc.pc80_depto
                    AND db_depart.instit = ". db_getsession('DB_instit') . "
                    INNER JOIN db_departorg ON db_departorg.db01_coddepto = db_depart.coddepto
                    AND db_departorg.db01_anousu = ". db_getsession('DB_anousu') . "
                    INNER JOIN orcorgao ON orcorgao.o40_orgao = db_departorg.db01_orgao
                    AND orcorgao.o40_anousu = db_departorg.db01_anousu
                    INNER JOIN pcprocitem ON pcprocitem.pc81_codproc = pcproc.pc80_codproc
                    LEFT JOIN acordopcprocitem ON pcprocitem.pc81_codprocitem = acordopcprocitem.ac23_pcprocitem
                    LEFT JOIN solicitem ON solicitem.pc11_codigo = pcprocitem.pc81_solicitem
                    LEFT JOIN solicitemprot ON solicitemprot.pc49_solicitem = solicitem.pc11_codigo
                    LEFT JOIN proctransferproc ON proctransferproc.p63_codproc = solicitemprot.pc49_protprocesso
                    LEFT JOIN proctransfer ON proctransfer.p62_codtran = proctransferproc.p63_codtran
                    LEFT JOIN proctransand ON proctransand.p64_codtran = proctransfer.p62_codtran
                    LEFT JOIN solicita ON solicita.pc10_numero = solicitem.pc11_numero
                    LEFT JOIN liclicitem ON pcprocitem.pc81_codprocitem = liclicitem.l21_codpcprocitem
                    LEFT JOIN empautitempcprocitem ON empautitempcprocitem.e73_pcprocitem = pcprocitem.pc81_codprocitem
                    LEFT JOIN empautitem ON empautitem.e55_autori = empautitempcprocitem.e73_autori
                    AND empautitem.e55_sequen = empautitempcprocitem.e73_sequen
                    LEFT JOIN empautoriza ON empautoriza.e54_autori = empautitem.e55_autori
                    WHERE db_depart.instit = ". db_getsession('DB_instit') . "
                        AND pc80_dispvalor = 't'
                        $where_lic
                        $datas
                        AND NOT EXISTS
                            (SELECT 1
                             FROM solicitaanulada
                             WHERE pc67_solicita = pc10_numero)
                    ORDER BY pc80_codproc DESC
                    ";

                    db_lovrot($sql, 15, "()", "", $funcao_js, "", "NoMe", $repassa);
                } else {



                    if ($pesquisa_chave != null && $pesquisa_chave != "") {

                        $sql = "
                                SELECT DISTINCT pcproc.pc80_codproc,
                                    pc80_numdispensa||'/'||EXTRACT(YEAR
                                                                   FROM pcproc.pc80_data) AS dl_Numero_Contratacao,
                                    CASE
                                        WHEN pc80_modalidadecontratacao = 8 THEN 'Dispensa sem disputa'
                                        ELSE 'Inexigibilidade'
                                    END AS dl_Modalidade,
                                    pcproc.pc80_resumo,
                                    pcproc.pc80_dadoscomplementares AS dl_Dados_Complementares
                                        FROM pcproc
                                        INNER JOIN db_usuarios ON db_usuarios.id_usuario = pcproc.pc80_usuario
                                        INNER JOIN db_depart ON db_depart.coddepto = pcproc.pc80_depto
                                        AND db_depart.instit = ".db_getsession('DB_instit')."
                                        INNER JOIN db_departorg ON db_departorg.db01_coddepto = db_depart.coddepto
                                        AND db_departorg.db01_anousu = ".db_getsession('DB_anousu')."
                                        INNER JOIN orcorgao ON orcorgao.o40_orgao = db_departorg.db01_orgao
                                        AND orcorgao.o40_anousu = db_departorg.db01_anousu
                                        INNER JOIN pcprocitem ON pcprocitem.pc81_codproc = pcproc.pc80_codproc
                                        LEFT JOIN acordopcprocitem ON pcprocitem.pc81_codprocitem = acordopcprocitem.ac23_pcprocitem
                                        LEFT JOIN solicitem ON solicitem.pc11_codigo = pcprocitem.pc81_solicitem
                                        LEFT JOIN solicitemprot ON solicitemprot.pc49_solicitem = solicitem.pc11_codigo
                                        LEFT JOIN proctransferproc ON proctransferproc.p63_codproc = solicitemprot.pc49_protprocesso
                                        LEFT JOIN proctransfer ON proctransfer.p62_codtran = proctransferproc.p63_codtran
                                        LEFT JOIN proctransand ON proctransand.p64_codtran = proctransfer.p62_codtran
                                        LEFT JOIN solicita ON solicita.pc10_numero = solicitem.pc11_numero
                                        LEFT JOIN liclicitem ON pcprocitem.pc81_codprocitem = liclicitem.l21_codpcprocitem
                                        LEFT JOIN empautitempcprocitem ON empautitempcprocitem.e73_pcprocitem = pcprocitem.pc81_codprocitem
                                        LEFT JOIN empautitem ON empautitem.e55_autori = empautitempcprocitem.e73_autori
                                        AND empautitem.e55_sequen = empautitempcprocitem.e73_sequen
                                        LEFT JOIN empautoriza ON empautoriza.e54_autori = empautitem.e55_autori
                                        WHERE db_depart.instit = ".db_getsession('DB_instit')."
                                            AND pc80_dispvalor = 't'
                                            AND pc80_codproc = $pesquisa_chave
                                            AND NOT EXISTS
                                                (SELECT 1
                                                 FROM solicitaanulada
                                                 WHERE pc67_solicita = pc10_numero)
                                        ORDER BY pc80_codproc DESC
                        ";

                        $result = $clpcproc->sql_record($sql);
                        if ($clpcproc->numrows != 0) {
                            db_fieldsmemory($result, 0);
                            if ($itemobras == "true") {
                                echo "<script>" . $funcao_js . "('$pc80_codproc','$pc80_resumo',false);</script>";
                            } else {
                                echo "<script>" . $funcao_js . "('$pc80_resumo',false);</script>";
                            }
                        } else {
                            echo "<script>" . $funcao_js . "('Chave(" . $pesquisa_chave . ") não Encontrado', '', true);</script>";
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
<?
if (!isset($pesquisa_chave)) {
    ?>
    <script>
    </script>
    <?
}
?>
