<?php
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

require("libs/db_stdlib.php");
require("libs/db_conecta.php");
include("libs/db_sessoes.php");
include("libs/db_usuariosonline.php");
include("dbforms/db_funcoes.php");
include("classes/db_cgm_classe.php");

db_postmemory($HTTP_POST_VARS);

if (!isset($pesquisar)) {
  parse_str($HTTP_SERVER_VARS["QUERY_STRING"]);
}

$clcgm = new cl_cgm;
$clrotulo = new rotulocampo;

$clcgm->rotulo->label("z01_numcgm");
$clcgm->rotulo->label("z01_nome");
$clcgm->rotulo->label("z01_cgccpf");

$clrotulo->label("DBtxt30");
$clrotulo->label("DBtxt31");

if (isset($script) && !empty($script)) { ?>
  <script>
    <?php
    $vals = "";
    $vir  = "";
    $camp = explode(",", $valores);

    for ($f = 0; $f < count($camp); $f++) {
      $vals .= $vir . "'" . $camp[$f] . "'";
      $vir   = ",";
    }
    echo $script . "(" . $vals . ")";
    ?>
  </script>
<?php
  exit;
}

if (isset($testanome) && !isset($pesquisa_chave)) {

  $funmat = explode("\|", $funcao_js);
  $func_antes = $funmat[0];
  $valores = "";
  $camp = "";
  $vir = "";

  for ($i = 1; $i < count($funmat); $i++) {
    if ($funmat[$i] == "0") {
      $funmat[$i] = "z01_numcgm";
    }

    if ($funmat[$i] == "1") {
      $funmat[$i] = "z01_nome";
    }

    $valores .= "|" . $funmat[$i];
    $camp  .= $vir . $funmat[$i];
    $vir .= ",";
  }

  $funmat[0] = "js_testanome";
  $funcao_js = $funmat[0] . "|z01_numcgm|z01_ender|z01_cgccpf" . $valores;
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pesquisa CGM</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="estilos.css" rel="stylesheet">
  <script src="scripts/scripts.js"></script>
  <script>
    function js_limpa() {
      document.querySelectorAll('#form2 input[type="text"]').forEach(el => el.value = "");
    }

    function js_hide() {
      if (parent.db_iframe_cgm) parent.db_iframe_cgm.hide();
    }

    <?php if (isset($testanome) && !isset($pesquisa_chave)): ?>

      function js_testanome(z01_numcgm, ender, cgccpf, <?= $camp; ?>) {
        let alerta = "";
        if (!ender) alerta += "Endereço\n";
        if (!cgccpf) alerta += "CPF/CNPJ\n";

        if (alerta) {
          alert("O Contribuinte não possui o CGM atualizado");
          location.href = 'prot1_cadcgm002.php?chavepesquisa=' + z01_numcgm +
            '&testanome=<?= $func_antes ?>&valores=<?= $valores ?>&funcao_js=<?= $func_antes . $valores ?>';
        } else {
          <?= $func_antes . "(" . $camp . ")"; ?>;
        }
      }
    <?php endif; ?>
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
      <form id="form2" name="form2" method="post" class="bg-white p-4 rounded shadow-sm">
      <fieldset class="form-fieldset">
      <legend style="font-size: 1.2rem; font-weight: bold; text-align: center; width: 100%; margin-bottom: 1.5rem;">Pesquisa CGM</legend>
        <div class="row justify-content-center">
          <!-- Campo Nome -->
          <div class="col-md-6">
            <div class="form-group row align-items-center">
              <label for="nomeDigitadoParaPesquisa" class="col-sm-3 col-form-label text-end">NOME:</label>
              <div class="col-sm-9">
                <?php db_input('z01_nome', 40, $Iz01_nome, true, 'text', 4, "class='form-control form-control-sm'", 'nomeDigitadoParaPesquisa'); ?>
              </div>
            </div>
          </div>

          <!-- Campo CGM -->
          <div class="col-12 col-md-6 mb-3">
            <div class="form-group row align-items-center">
              <label for="z01_numcgm" class="col-sm-3 col-form-label text-end">CGM:</label>
              <div class="col-sm-9">
                <?php db_input('z01_numcgm', 6, $Iz01_numcgm, true, 'text', 4, "class='form-control form-control-sm'", "numcgmDigitadoParaPesquisa"); ?>
              </div>
            </div>
          </div>

          <!-- Campo CPF -->
          <div class="col-12 col-md-6 mb-3">
            <div class="form-group row align-items-center">
              <label for="cpf" class="col-sm-3 col-form-label text-end">CPF:</label>
              <div class="col-sm-9">
                <?php db_input('z01_cgccpf', 20, 1, true, 'text', 4, "class='form-control form-control-sm'", 'cpf'); ?>
              </div>
            </div>
          </div>

          <!-- Campo CNPJ -->
          <div class="col-12 col-md-6 mb-4">
            <div class="form-group row align-items-center">
              <label for="cnpj" class="col-sm-3 col-form-label text-end">CNPJ:</label>
              <div class="col-sm-9">
                <?php db_input('z01_cgccpf', 20, 1, true, 'text', 4, "class='form-control form-control-sm'", 'cnpj'); ?>
              </div>
            </div>
          </div>
        </div>
        </fieldset>
        <div class="d-flex justify-content-center gap-2">
          <button name="pesquisar" type="submit" id="pesquisar2" class="btn btn-primary">Pesquisar</button>
          <button name="limpar" type="button" id="limpar" class="btn btn-secondary" onclick="js_limpa()">Limpar</button>
          <button name="Fechar" type="button" id="Fechar" class="btn btn-danger" onclick="js_hide()">Fechar</button>
          <?php if (isset($testanome)) { ?>
            <button name="Incluir" type="button" class="btn btn-success" onclick="location.href = 'prot1_cadcgm001.php?testanome=<?= $func_antes ?>&valores=<?= $valores ?>&funcao_js=<?= $func_antes . $valores ?>'">Incluir Novo CGM</button>
            <script>
              var permissao_parcelamento = <?= db_permissaomenu(db_getsession("DB_anousu"), 604, 1305); ?>;
              if (!permissao_parcelamento) document.form2.Incluir.disabled = true;
            </script>
          <?php } ?>

        </div>
      </form>
      <div class="container mt-4">
        <?php
        if (!isset($pesquisa_chave)) {

          if (!isset($campos)) {
            $campos = "cgm.z01_numcgm, z01_nome,trim(z01_cgccpf) as z01_cgccpf, case when length(trim(z01_cgccpf)) = 14 then 'JURIDICA' else 'FÍSICA' end as tipo, trim(z01_ender) as z01_ender, z01_munic, z01_uf, z01_cep, z01_email, z01_login, z01_mae, z01_pai";
          }
          $clnome = new cl_cgm;
          $sql = '';
          if (isset($nomeDigitadoParaPesquisa) && !empty($nomeDigitadoParaPesquisa)) {
            $nomeDigitadoParaPesquisa = strtoupper($nomeDigitadoParaPesquisa);
            $sql = $clnome->sqlnome($nomeDigitadoParaPesquisa, $campos);
          } else if (isset($numcgmDigitadoParaPesquisa) && !empty($numcgmDigitadoParaPesquisa)) {
            $sql = $clnome->sql_query($numcgmDigitadoParaPesquisa, $campos);
          } else if (isset($cpf) && !empty($cpf)) {
            $sql = $clnome->sql_query("", $campos, "", " z01_cgccpf = '$cpf' ");
          } else if (isset($cnpj) && !empty($cnpj)) {
            $sql = $clnome->sql_query("", $campos, "", " z01_cgccpf = '$cnpj' ");
          } else if (isset($z01_numcgm) && !empty($z01_numcgm)) {
            $sql = $clnome->sql_query($z01_numcgm, $campos);
          }
          db_lovrot($sql, 14, "()", "", $funcao_js);
        } else if (!empty($pesquisa_chave)) {
          $result = $clcgm->sql_record($clcgm->sql_query($pesquisa_chave," * , case when length(trim(z01_cgccpf)) = 14 then 'JURIDICA' else 'FÍSICA' end as tipo "));
          if (!isset($testanome)) {
            if ($result && pg_numrows($result) != 0) {
              db_fieldsmemory($result, 0);
              if (!empty($lNovoDetalhe)) {
                echo "<script>{$funcao_js}('{$z01_nome}', false, \"$tipo\");</script>";
              } else if (!empty($lNovoDetalheDesc)) {
                echo "<script>{$funcao_js}('{$z01_nome}', false, \"$z01_cgccpf\");</script>";
              } else {
                echo "<script>" . $funcao_js . "(false, \"$z01_nome\",\"$tipo\");</script>";
              }
            } else {
              $msg = "Código ($pesquisa_chave) não Encontrado";
              if (!empty($lNovoDetalhe) || !empty($lNovoDetalheDesc)) {
                echo "<script>{$funcao_js}('$msg', true);</script>";
              } else {
                echo "<script>{$funcao_js}(true, '$msg');</script>";
              }
            }
          } else if ($result && pg_numrows($result) != 0) {
            db_fieldsmemory($result, 0);
            echo "<script>\n";
            if (empty($z01_ender) || empty($z01_cgccpf)) {
              echo "alert('Contribuinte com o CGM desatualizado')\n{$funcao_js}(true, 'Contribuinte com o CGM desatualizado');\n";
            } else {
              echo "{$funcao_js}(false, \"$z01_nome\");\n";
            }
            echo "</script>\n";
          } else {
            echo "<script>{$funcao_js}(true, 'Código ($pesquisa_chave) não Encontrado');</script>\n";
          }
        }
        ?>
      </div>
    <script>
      function js_limpa() {
        document.querySelectorAll('#form2 input[type="text"]').forEach(el => el.value = "");
      }

      function js_hide() {
        if (parent.db_iframe_cgm) parent.db_iframe_cgm.hide();
      }
      <?php if (isset($testanome) && !isset($pesquisa_chave)): ?>

        function js_testanome(z01_numcgm, ender, cgccpf, <?= $camp; ?>) {
          let alerta = "";
          if (!ender) alerta += "Endereço\n";
          if (!cgccpf) alerta += "CPF/CNPJ\n";
          if (alerta) {
            alert("O Contribuinte não possui o CGM atualizado");
            location.href = 'prot1_cadcgm002.php?chavepesquisa=' + z01_numcgm + '&testanome=<?= $func_antes ?>&valores=<?= $valores ?>&funcao_js=<?= $func_antes . $valores ?>';
          } else {
            <?= $func_antes . "(" . $camp . ")"; ?>;
          }
        }
      <?php endif; ?>
    </script>
  </div>
</body>

</html>