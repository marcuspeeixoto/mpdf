<?php
/*
 *     E-cidade Software Público para Gestão Municipal
 *  Copyright (C) 2014  DBseller Serviços de Informática
 *                            www.dbseller.com.br
 *                         e-cidade@dbseller.com.br
 *
 *  Este programa é software livre; você pode redistribuí-lo e/ou
 *  modificá-lo sob os termos da Licença Pública Geral GNU, conforme
 *  publicada pela Free Software Foundation; tanto a versão 2 da
 *  Licença como (a seu critério) qualquer versão mais nova.
 *
 *  Este programa e distribuído na expectativa de ser útil, mas SEM
 *  QUALQUER GARANTIA; sem mesmo a garantia implícita de
 *  COMERCIALIZAÇÃO ou de ADEQUAÇÃO A QUALQUER PROPÓSITO EM
 *  PARTICULAR. Consulte a Licença Pública Geral GNU para obter mais
 *  detalhes.
 *
 *  Você deve ter recebido uma cópia da Licença Pública Geral GNU
 *  junto com este programa; se não, escreva para a Free Software
 *  Foundation, Inc., 59 Temple Place, Suite 330, Boston, MA
 *  02111-1307, USA.
 *
 *  Cópia da licença no diretório licenca/licenca_en.txt
 *                                licenca/licenca_pt.txt
 */

require_once("libs/db_stdlib.php");
require_once("libs/db_conecta.php");
require_once("libs/db_utils.php");
require_once("libs/db_sessoes.php");
require_once("libs/db_usuariosonline.php");
require_once("dbforms/db_funcoes.php");
require_once("classes/db_pcmaterele_classe.php");
require_once("classes/db_pctabelaitem_classe.php");
require_once("classes/db_pcparam_classe.php");
require_once("model/empenho/AutorizacaoEmpenho.model.php");

db_postmemory($HTTP_POST_VARS);
parse_str($HTTP_SERVER_VARS["QUERY_STRING"]);
$clpcmaterele   = new cl_pcmaterele;
$clpctabelaitem = new cl_pctabelaitem;
$clpcparam = new cl_pcparam;
$clpcmaterele->rotulo->label("pc07_codmater");
$clpcmaterele->rotulo->label("pc07_codele");

$clrotulo = new rotulocampo;
$clrotulo->label("pc01_descrmater");
$clrotulo->label("o56_elemento");

$aTabFonec = array("" => "Selecione");
$tabsFonecVencedor = $clpctabelaitem->buscarTabFonecVencedor($iCodigoAutorizacao, $z01_numcgm);
if (!empty($tabsFonecVencedor)) {
    foreach ($tabsFonecVencedor as $tabFonecVencedor) {
        $aTabFonec += array($tabFonecVencedor->pc94_sequencial => "$tabFonecVencedor->pc94_sequencial - $tabFonecVencedor->pc01_descrmater");
    }
}
$oGet = db_utils::postMemory($_GET);

/*
 * Buscamos o código do cliente para filtrar pelo estrutural
 * Somente um cliente irá utilizar o bloqueio os demais estarão liberados
 * @todo implementar parametro para este controle via sprint
 */
$lFiltroElemento = false;

$oDBConfig = db_utils::getDao("db_config");
$rsCodCli  = $oDBConfig->sql_record($oDBConfig->sql_query_file(db_getsession("DB_instit"), "db21_codcli"));
$iCodCli   = db_utils::fieldsMemory($rsCodCli, 0)->db21_codcli;
if (!empty($oGet->iCodigoAutorizacao) && in_array($iCodCli, array(1, 20, 123))) {

    $oAutorizacaoEmpenho = new AutorizacaoEmpenho($oGet->iCodigoAutorizacao);
    $lPessoaFisica       = $oAutorizacaoEmpenho->getFornecedor()->isFisico();
    $lFiltroElemento     = true;
    $sEstrutural = "36";
    if ($lPessoaFisica) {
        $sEstrutural = "39";
    }
}

if ($taxatabela == "false") {
    $libera = false;
} else {
    $libera = true;
}

?>
<html lang="pt-BR">

<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesquisa de Materiais</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="estilos.css" rel="stylesheet">
    <script src="scripts/scripts.js"></script>
    <script>
        function js_limpa() {
            document.querySelectorAll('#form2 input[type="text"]').forEach(el => el.value = "");
        }

        function js_hide() {
        if (parent.db_iframe_item) parent.db_iframe_item.hide();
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
    <div class="container py-4">
        <form id="form-pesquisa-materiais" method="post" class="bg-white p-4 rounded shadow-sm">
        <fieldset class="form-fieldset">
        <legend style="font-size: 1.2rem; font-weight: bold; text-align: center; width: 100%; margin-bottom: 1.5rem;">Pesquisa do Material</legend>
                <div class="row justify-content-center">
                    <!-- Código do Material -->
                    <div class="col-md-6">
                        <div class="form-group row align-items-center">
                            <label for="chave_pc07_codmater" class="col-sm-4 col-form-label text-end">Código do Material:</label>
                            <div class="col-sm-8">
                                <?php db_input("pc07_codmater", 15, $queryParams['Ipc07_codmater'] ?? '', true, "text", 4, "class='form-control form-control-sm'", "chave_pc07_codmater"); ?>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Elemento -->
                    <div class="col-12 col-md-6 mb-3">
                        <div class="form-group row align-items-center">
                            <label for="chave_o56_elemento" class="col-sm-4 col-form-label text-end">Elemento:</label>
                            <div class="col-sm-8">
                                <?php db_input("o56_elemento", 15, $queryParams['Io56_elemento'] ?? '', true, "text", 4, "class='form-control form-control-sm'", "chave_o56_elemento"); ?>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Descrição -->
                    <div class="col-12">
                        <div class="form-group row align-items-center">
                            <label for="chave_pc01_descrmater" class="col-sm-2 col-form-label text-end">Descrição do Material:</label>
                            <div class="col-sm-10">
                                <?php db_input("pc01_descrmater", 80, $queryParams['Ipc01_descrmater'] ?? '', true, "text", 4, "class='form-control form-control-sm'", "chave_pc01_descrmater"); ?>
                            </div>
                        </div>
                    </div>
                    
                    <?php if ($libera && !empty($aTabFonec)): ?>
                    <!-- Tabela -->
                    <div class="col-12">
                        <div class="form-group row align-items-center">
                            <label for="chave_tabela" class="col-sm-2 col-form-label text-end">Tabela:</label>
                            <div class="col-sm-10">
                                <div class="input-group">
                                    <?php 
                                    db_input("chave_pc94_sequencial", 15, $queryParams['Ipc94_sequencial'] ?? '', true, "text", 4, "class='form-control form-control-sm' onchange='mudaTabela(true)'", "chave_pc94_sequencial");
                                    db_select('chave_tabela', $aTabFonec, true, $queryParams['db_opcao'] ?? '', "class='form-select form-select-sm' onchange='mudaTabela(false)'");
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </fieldset>
            
            <div class="d-flex justify-content-center gap-2">
                <button type="submit" name="pesquisar" class="btn btn-primary btn-sm">Pesquisar</button>
                <button type="reset" class="btn btn-secondary btn-sm" onclick="js_limpa()">Limpar</button>
                <button type="button" class="btn btn-danger btn-sm" onclick="js_hide()">Fechar</button>
            </div>
        </form>
            </table>
        </td>
    </tr>
    <tr>
        <td align="center" valign="top">
            <?
            $where_libaut = "1=1";

            $instituicao = db_getsession('DB_instit');

            $where_instituicao = " and pcmater.pc01_instit in (0, $instituicao) ";

            $result_pcparam = $clpcparam->sql_record($clpcparam->sql_query_file(db_getsession("DB_instit"), "pc30_itenslibaut"));
            if ($clpcparam->numrows > 0) {
                db_fieldsmemory($result_pcparam, 0);
                if ($pc30_itenslibaut == 'f') {
                    $where_libaut = "pc01_libaut = 't'";
                }
            }
            $repassa = array();
            $where_ativo = "";
            $dDataAtual   = date('Y-m-d', db_getsession("DB_datausu"));
            $where_ativo .= " and pc01_data <= '$dDataAtual' ";
            if (isset($chave_pc07_codele)) {
                $where_ativo .= " and pc07_codele=$chave_pc07_codele ";
                $repassa["chave_pc07_codele"] = $chave_pc07_codele;
            }
            if (isset($opcao) && trim($opcao) != "i") {
                $where_ativo .= " and pc01_ativo='$opcao' ";
            }

            $sWhereElementoAutorizacao = "";
            if ($lFiltroElemento) {
                $sWhereElementoAutorizacao = " and substr(o56_elemento, 6, 2)::varchar <> {$sEstrutural}::varchar ";
            }

            if (!isset($pesquisa_chave)) {
                if (isset($campos) == false) {
                    if (file_exists("funcoes/db_func_pcmaterele.php") == true) {
                        include("funcoes/db_func_pcmaterele.php");
                    } else {
                        $campos = "pc01_codmater,pc01_descrmater,pc01_complmater,o56_elemento,o56_descr,pc07_codele,pc01_servico,pc01_instit,pc01_codmaterant";
                    }
                }
                if (isset($criterioadjudicacao) && $criterioadjudicacao == true && isset($z01_numcgm)) {
                    $whereTab = "";
                    if (isset($chave_pc94_sequencial) && (trim($chave_pc94_sequencial) != "")) {
                        $whereTab .= " AND pctabela.pc94_sequencial = {$chave_pc94_sequencial} ";
                    } else if (isset($chave_pc07_codmater) && (trim($chave_pc07_codmater) != "")) {
                        $whereTab .= " AND pcmater.pc01_codmater = {$chave_pc07_codmater} ";
                    } else if (isset($chave_o56_elemento) && (trim($chave_o56_elemento) != "")) {
                        $whereTab .= " and o56_elemento like '$chave_o56_elemento%'  ";
                    } else if (isset($chave_pc01_descrmater) && (trim($chave_pc01_descrmater) != "")) {
                        $whereTab .= "     pc01_descrmater like '%{$chave_pc01_descrmater}%' ";
                    }

                    $sql = "
            SELECT * FROM (
              SELECT DISTINCT pcmater.pc01_codmater,
                              pcmater.pc01_descrmater,
                              o56_elemento,
                              o56_descr,
                              pc07_codele,
                              pcmater.pc01_servico,
                              pc23_orcamforne,
                              z01_numcgm,
                              pc23_quant,
                              pc23_vlrun,
                              pc23_valor,
                              pc80_criterioadjudicacao,
                              pcmater.pc01_servico,
                              'itemtabela' as tipoitem,
                              pctabela.pc94_sequencial
              FROM liclicitem
              LEFT JOIN pcprocitem ON liclicitem.l21_codpcprocitem = pcprocitem.pc81_codprocitem
              LEFT JOIN pcproc ON pcproc.pc80_codproc = pcprocitem.pc81_codproc
              LEFT JOIN solicitem ON solicitem.pc11_codigo = pcprocitem.pc81_solicitem
              LEFT JOIN solicita ON solicita.pc10_numero = solicitem.pc11_numero
              LEFT JOIN db_depart ON db_depart.coddepto = solicita.pc10_depto
              LEFT JOIN liclicita ON liclicita.l20_codigo = liclicitem.l21_codliclicita
              LEFT JOIN cflicita ON cflicita.l03_codigo = liclicita.l20_codtipocom
              LEFT JOIN pctipocompra ON pctipocompra.pc50_codcom = cflicita.l03_codcom
              LEFT JOIN solicitemunid ON solicitemunid.pc17_codigo = solicitem.pc11_codigo
              LEFT JOIN matunid ON matunid.m61_codmatunid = solicitemunid.pc17_unid
              LEFT JOIN pcorcamitemlic ON l21_codigo = pc26_liclicitem
              LEFT JOIN pcorcamval ON pc26_orcamitem = pc23_orcamitem
              LEFT JOIN pcorcamforne ON pc21_orcamforne = pc23_orcamforne
              LEFT JOIN cgm ON z01_numcgm = pc21_numcgm
              LEFT JOIN pcorcamjulg ON pcorcamval.pc23_orcamitem = pcorcamjulg.pc24_orcamitem
                          AND pcorcamval.pc23_orcamforne = pcorcamjulg.pc24_orcamforne
              LEFT JOIN db_usuarios ON pcproc.pc80_usuario = db_usuarios.id_usuario
              LEFT JOIN solicitempcmater ON solicitempcmater.pc16_solicitem = solicitem.pc11_codigo
              LEFT JOIN pcmater itemtabela ON itemtabela.pc01_codmater = solicitempcmater.pc16_codmater
              LEFT JOIN pctabela ON pctabela.pc94_codmater = itemtabela.pc01_codmater
              LEFT JOIN pctabelaitem ON pctabelaitem.pc95_codtabela = pctabela.pc94_sequencial
              LEFT JOIN pcmater ON pcmater.pc01_codmater = pctabelaitem.pc95_codmater
              LEFT JOIN pcmaterele ON pcmaterele.pc07_codmater = pctabelaitem.pc95_codmater
              INNER JOIN orcelemento ON orcelemento.o56_codele = pcmaterele.pc07_codele
                          AND orcelemento.o56_anousu = " . db_getsession('DB_anousu') . "
              WHERE l20_codigo =
                      (SELECT e54_codlicitacao
                      FROM empautoriza
                      WHERE e54_autori = {$iCodigoAutorizacao})
                  AND pc24_pontuacao=1
                  {$whereTab}

              UNION

              SELECT DISTINCT pcmater.pc01_codmater,
                      pcmater.pc01_descrmater,
                      o56_elemento,
                      o56_descr,
                      pc07_codele,
                      pcmater.pc01_servico,
                      pc23_orcamforne,
                      z01_numcgm,
                      pc23_quant,
                      pc23_vlrun,
                      pc23_valor,
                      pc80_criterioadjudicacao,
                      pcmater.pc01_servico,
                      'naoitem' as tipoitem,
                      0 as pc94_sequencial
            FROM liclicitem
            LEFT JOIN pcprocitem ON liclicitem.l21_codpcprocitem = pcprocitem.pc81_codprocitem
            LEFT JOIN pcproc ON pcproc.pc80_codproc = pcprocitem.pc81_codproc
            LEFT JOIN solicitem ON solicitem.pc11_codigo = pcprocitem.pc81_solicitem
            LEFT JOIN solicita ON solicita.pc10_numero = solicitem.pc11_numero
            LEFT JOIN db_depart ON db_depart.coddepto = solicita.pc10_depto
            LEFT JOIN liclicita ON liclicita.l20_codigo = liclicitem.l21_codliclicita
            LEFT JOIN cflicita ON cflicita.l03_codigo = liclicita.l20_codtipocom
            LEFT JOIN pctipocompra ON pctipocompra.pc50_codcom = cflicita.l03_codcom
            LEFT JOIN solicitemunid ON solicitemunid.pc17_codigo = solicitem.pc11_codigo
            LEFT JOIN matunid ON matunid.m61_codmatunid = solicitemunid.pc17_unid
            LEFT JOIN pcorcamitemlic ON l21_codigo = pc26_liclicitem
            LEFT JOIN pcorcamval ON pc26_orcamitem = pc23_orcamitem
            LEFT JOIN pcorcamforne ON pc21_orcamforne = pc23_orcamforne
            LEFT JOIN cgm ON z01_numcgm = pc21_numcgm
            LEFT JOIN pcorcamjulg ON pcorcamval.pc23_orcamitem = pcorcamjulg.pc24_orcamitem
            AND pcorcamval.pc23_orcamforne = pcorcamjulg.pc24_orcamforne
            LEFT JOIN db_usuarios ON pcproc.pc80_usuario = db_usuarios.id_usuario
            LEFT JOIN solicitempcmater ON solicitempcmater.pc16_solicitem = solicitem.pc11_codigo
            LEFT JOIN pcmater ON pcmater.pc01_codmater = solicitempcmater.pc16_codmater
            LEFT JOIN pctabela ON pctabela.pc94_codmater = pcmater.pc01_codmater
            LEFT JOIN pcmaterele ON pcmaterele.pc07_codmater = pcmater.pc01_codmater
            LEFT JOIN orcelemento ON orcelemento.o56_codele = pcmaterele.pc07_codele
            AND orcelemento.o56_anousu = " . db_getsession('DB_anousu') . "
            WHERE l20_codigo =
                    (SELECT e54_codlicitacao
                      FROM empautoriza
                      WHERE e54_autori = {$iCodigoAutorizacao})
                AND pc24_pontuacao=1
                {$whereTab}
                AND (pcmater.pc01_tabela = 't' OR pcmater.pc01_taxa = 't')
                AND pcmater.pc01_codmater NOT IN (select pc94_codmater from pctabela)

            ) fornecedores
            WHERE fornecedores.z01_numcgm = {$z01_numcgm}
            ORDER BY fornecedores.pc01_codmater
            ";
                } else {
                    if (isset($chave_pc07_codmater) && (trim($chave_pc07_codmater) != "")) {

                        $sql = $clpcmaterele->sql_query(null, null, $campos, "pc07_codmater", " pc07_codmater=$chave_pc07_codmater $where_ativo and $where_libaut $where_instituicao {$sWhereElementoAutorizacao}");
                        $repassa["chave_pc07_codmater"] = $chave_pc07_codmater;
                    } else if (isset($chave_pc01_descrmater) && (trim($chave_pc01_descrmater) != "") && isset($chave_o56_elemento) && (trim($chave_o56_elemento) != "")) {

                        $sql = $clpcmaterele->sql_query_funcauteledescr("", "", $campos, "pc07_codmater", "$chave_pc01_descrmater#$chave_o56_elemento $where_instituicao", $sWhereElementoAutorizacao);
                        $repassa["chave_pc01_descrmater"] = $chave_pc01_descrmater;
                        $repassa["chave_o56_elemento"]    = $chave_o56_elemento;
                    } else if (isset($chave_pc01_descrmater) && (trim($chave_pc01_descrmater) != "")) {

                        $sPesquisaPorElemento = "";
                        if ((isset($chave_o56_elemento) and trim($chave_o56_elemento)  != "")) {
                            $sPesquisaPorElemento = " and o56_elemento like '$chave_o56_elemento%' ";
                        }

                        $sWhere  = "     pc01_descrmater like '%{$chave_pc01_descrmater}%' ";
                        $sWhere .= " and {$where_libaut} ";
                        $sWhere .= "     {$where_ativo} ";
                        $sWhere .= "     {$sPesquisaPorElemento}";
                        $sWhere .= "     {$where_instituicao}";

                        $sql = $clpcmaterele->sql_query_funcaut(null, null, $campos, "pc07_codmater", $sWhere, $sWhereElementoAutorizacao);
                        $repassa["chave_pc01_descrmater"] = $chave_pc01_descrmater;
                    } else if (isset($chave_o56_elemento) && (trim($chave_o56_elemento) != "")) {

                        $sql = $clpcmaterele->sql_query_funcautele("", "", $campos, "pc07_codmater", " o56_elemento like '$chave_o56_elemento%'  and o56_anousu = " . db_getsession("DB_anousu"),  " $where_instituicao $sWhereElementoAutorizacao ");
                        $repassa["chave_o56_elemento"]    = $chave_o56_elemento;
                    } else {
                        $sql = $clpcmaterele->sql_query_funcaut("", "", $campos, "pc07_codmater#pc07_codele", " 1=1 and $where_libaut $where_ativo $where_instituicao {$sWhereElementoAutorizacao}");
                    }
                }
                db_lovrot($sql, 12, "()", "", $funcao_js, "", "NoMe", $repassa);
            } else {
                if ($pesquisa_chave != null && $pesquisa_chave != "") {

                    $sWhereElemento = "";
                    if (isset($chave_o56_elemento) && !empty($chave_o56_elemento)) {
                        $sWhereElemento = " and o56_elemento like '{$chave_o56_elemento}%'";
                    }

                    $result = $clpcmaterele->sql_record($clpcmaterele->sql_query(null, null, "*", "", " pc07_codmater=$pesquisa_chave and $where_libaut $where_ativo $where_instituicao $sWhereElemento {$sWhereElementoAutorizacao}"));

                    if ($pesquisa) {
                        $sql = "
                                SELECT * FROM (
                                  SELECT DISTINCT pcmater.pc01_codmater,
                                                  pcmater.pc01_descrmater,
                                                  pc07_codele,
                                                  pcmater.pc01_servico,
                                                  pc23_orcamforne,
                                                  z01_numcgm,
                                                  pc23_quant,
                                                  pc23_vlrun,
                                                  pc23_valor,
                                                  pc80_criterioadjudicacao,
                                                  pcmater.pc01_servico,
                                                  'itemtabela' as tipoitem,
                                                  pctabela.pc94_sequencial
                                  FROM liclicitem
                                  LEFT JOIN pcprocitem ON liclicitem.l21_codpcprocitem = pcprocitem.pc81_codprocitem
                                  LEFT JOIN pcproc ON pcproc.pc80_codproc = pcprocitem.pc81_codproc
                                  LEFT JOIN solicitem ON solicitem.pc11_codigo = pcprocitem.pc81_solicitem
                                  LEFT JOIN solicita ON solicita.pc10_numero = solicitem.pc11_numero
                                  LEFT JOIN db_depart ON db_depart.coddepto = solicita.pc10_depto
                                  LEFT JOIN liclicita ON liclicita.l20_codigo = liclicitem.l21_codliclicita
                                  LEFT JOIN cflicita ON cflicita.l03_codigo = liclicita.l20_codtipocom
                                  LEFT JOIN pctipocompra ON pctipocompra.pc50_codcom = cflicita.l03_codcom
                                  LEFT JOIN solicitemunid ON solicitemunid.pc17_codigo = solicitem.pc11_codigo
                                  LEFT JOIN matunid ON matunid.m61_codmatunid = solicitemunid.pc17_unid
                                  LEFT JOIN pcorcamitemlic ON l21_codigo = pc26_liclicitem
                                  LEFT JOIN pcorcamval ON pc26_orcamitem = pc23_orcamitem
                                  LEFT JOIN pcorcamforne ON pc21_orcamforne = pc23_orcamforne
                                  LEFT JOIN cgm ON z01_numcgm = pc21_numcgm
                                  LEFT JOIN pcorcamjulg ON pcorcamval.pc23_orcamitem = pcorcamjulg.pc24_orcamitem
                                              AND pcorcamval.pc23_orcamforne = pcorcamjulg.pc24_orcamforne
                                  LEFT JOIN db_usuarios ON pcproc.pc80_usuario = db_usuarios.id_usuario
                                  LEFT JOIN solicitempcmater ON solicitempcmater.pc16_solicitem = solicitem.pc11_codigo
                                  LEFT JOIN pcmater itemtabela ON itemtabela.pc01_codmater = solicitempcmater.pc16_codmater
                                  LEFT JOIN pctabela ON pctabela.pc94_codmater = itemtabela.pc01_codmater
                                  LEFT JOIN pctabelaitem ON pctabelaitem.pc95_codtabela = pctabela.pc94_sequencial
                                  LEFT JOIN pcmater ON pcmater.pc01_codmater = pctabelaitem.pc95_codmater
                                  LEFT JOIN pcmaterele ON pcmaterele.pc07_codmater = pctabelaitem.pc95_codmater
                                  INNER JOIN orcelemento ON orcelemento.o56_codele = pcmaterele.pc07_codele
                                              AND orcelemento.o56_anousu = " . db_getsession('DB_anousu') . "
                                  WHERE l20_codigo =
                                          (SELECT e54_codlicitacao
                                          FROM empautoriza
                                          WHERE e54_autori = {$iCodigoAutorizacao})
                                      AND pc24_pontuacao=1
                                  UNION

                                  SELECT DISTINCT pcmater.pc01_codmater,
                                          pcmater.pc01_descrmater,
                                          pc07_codele,
                                          pcmater.pc01_servico,
                                          pc23_orcamforne,
                                          z01_numcgm,
                                          pc23_quant,
                                          pc23_vlrun,
                                          pc23_valor,
                                          pc80_criterioadjudicacao,
                                          pcmater.pc01_servico,
                                          'naoitem' as tipoitem,
                                          0 as pc94_sequencial
                                FROM liclicitem
                                LEFT JOIN pcprocitem ON liclicitem.l21_codpcprocitem = pcprocitem.pc81_codprocitem
                                LEFT JOIN pcproc ON pcproc.pc80_codproc = pcprocitem.pc81_codproc
                                LEFT JOIN solicitem ON solicitem.pc11_codigo = pcprocitem.pc81_solicitem
                                LEFT JOIN solicita ON solicita.pc10_numero = solicitem.pc11_numero
                                LEFT JOIN db_depart ON db_depart.coddepto = solicita.pc10_depto
                                LEFT JOIN liclicita ON liclicita.l20_codigo = liclicitem.l21_codliclicita
                                LEFT JOIN cflicita ON cflicita.l03_codigo = liclicita.l20_codtipocom
                                LEFT JOIN pctipocompra ON pctipocompra.pc50_codcom = cflicita.l03_codcom
                                LEFT JOIN solicitemunid ON solicitemunid.pc17_codigo = solicitem.pc11_codigo
                                LEFT JOIN matunid ON matunid.m61_codmatunid = solicitemunid.pc17_unid
                                LEFT JOIN pcorcamitemlic ON l21_codigo = pc26_liclicitem
                                LEFT JOIN pcorcamval ON pc26_orcamitem = pc23_orcamitem
                                LEFT JOIN pcorcamforne ON pc21_orcamforne = pc23_orcamforne
                                LEFT JOIN cgm ON z01_numcgm = pc21_numcgm
                                LEFT JOIN pcorcamjulg ON pcorcamval.pc23_orcamitem = pcorcamjulg.pc24_orcamitem
                                AND pcorcamval.pc23_orcamforne = pcorcamjulg.pc24_orcamforne
                                LEFT JOIN db_usuarios ON pcproc.pc80_usuario = db_usuarios.id_usuario
                                LEFT JOIN solicitempcmater ON solicitempcmater.pc16_solicitem = solicitem.pc11_codigo
                                LEFT JOIN pcmater ON pcmater.pc01_codmater = solicitempcmater.pc16_codmater
                                LEFT JOIN pcmaterele ON pcmaterele.pc07_codmater = pcmater.pc01_codmater
                                LEFT JOIN orcelemento ON orcelemento.o56_codele = pcmaterele.pc07_codele
                                AND orcelemento.o56_anousu = " . db_getsession('DB_anousu') . "
                                WHERE l20_codigo =
                                        (SELECT e54_codlicitacao
                                          FROM empautoriza
                                          WHERE e54_autori = {$iCodigoAutorizacao})
                                    AND pc24_pontuacao=1
                                    AND (pcmater.pc01_tabela = 't' OR pcmater.pc01_taxa = 't')
                                    AND pcmater.pc01_codmater NOT IN (select pc94_codmater from pctabela)
                                ) fornecedores
                                WHERE fornecedores.z01_numcgm = {$z01_numcgm}
                                ORDER BY fornecedores.pc01_codmater
                            ";

                        $result = db_query($sql);
                    }

                    if ($clpcmaterele->numrows != 0 || pg_num_rows($result)) {
                        db_fieldsmemory($result, 0);
                        echo "<script>" . $funcao_js . "('$pc01_descrmater',false,'$pc07_codele', '$pc23_quant', '$pc23_vlrun', '$tipoitem', '$pc23_valor', '$pc94_sequencial');</script>";
                    } else {
                        echo "<script>" . $funcao_js . "('Chave(" . $pesquisa_chave . ") não Encontrado',true,true);</script>";
                    }
                } else {
                    echo "<script>" . $funcao_js . "('',false,'');</script>";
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
    <?
}
?>
