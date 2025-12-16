<?php
/*
 *     E-cidade Software Publico para Gestao Municipal                
 *  Copyright (C) 2013  DBselller Servicos de Informatica             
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
require_once 'model/relatorios/Relatorio.php';
include("classes/db_db_docparag_classe.php");

use App\Services\Financeiro\Orcamento\OrcSuplementacaoParametroService;

require_once("libs/db_utils.php");
require_once("std/db_stdClass.php");
require_once("dbforms/db_funcoes.php");
require_once("libs/db_liborcamento.php");
$oGet = db_utils::postMemory($_GET);
parse_str($HTTP_SERVER_VARS['QUERY_STRING']);
db_postmemory($HTTP_POST_VARS);


$iAno = db_getsession("DB_anousu");

$sql = "
SELECT z01_nome prefeito, z01_sexo genero FROM identificacaoresponsaveis JOIN cgm ON si166_numcgm = z01_numcgm WHERE si166_tiporesponsavel = 1 AND si166_instit = " . db_getsession("DB_instit") . " ORDER BY si166_dataini DESC LIMIT 1";
$result = db_query($sql);
db_fieldsmemory($result, 0);

$sql = "select nomeinst,
 bairro,
 cgc,
 trim(ender)||','||trim(cast(numero as text)) as ender,
 upper(munic) as munic,
 uf,
 telef,
 email,
 url,
 logo, 
 db12_extenso
 from db_config 
 inner join db_uf on db12_uf = uf
 where codigo = " . db_getsession("DB_instit");
$result = db_query($sql);
db_fieldsmemory($result, 0);

$sTitulo = "PROJETO DE LEI _____/" . ($iAno - 1);

$instituicao = InstituicaoRepository::getInstituicaoByCodigo(1);
$sMunicipio = $instituicao->getMunicipio();
$sUf = $instituicao->getUf();

?>

<?php
header("Content-type: application/vnd.ms-word; charset=UTF-8");
header("Content-Disposition: attachment; Filename=capa_proposta_orcamentaria.doc");
?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/html">

<head>
    <title>Relatório</title>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<style>
    div {
        font-size: 14px;
        text-align: center;
        border: 1px solid black;
    }

    table {
        font-size: 12px;
        border: 1px solid black;
    }

    .headerpref {
        margin-top: 10px;
        font-size: 11px;
    }

    .headertitulo {
        border: 1px solid black;
        border-collapse: collapse;
        background-color: #DCDCDC;
        margin-top: 10px;
        text-align: center;
        font-size: 11px;
    }

    .headertr {
        margin-top: 10px;
        font-size: 11px;
        width: auto;
    }
</style>
<?php
$baseUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http");
$baseUrl .= "://" . $_SERVER['HTTP_HOST'];
$baseUrl .= rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

$imgUrl = $baseUrl . "/imagens/files/$logo"; // caminho relativo ao site
?>

<body>
    <div style="text-align: center; font-size:36px">


        <div style="text-align: center; font-size:36px">
            <div style="text-align: center; font-size:36px">
                PROPOSTA ORÇAMENTÁRIA
            </div>
            <br />
            <br />
            <br />

            <img src="<?= $imgUrl ?>" height="160" width="220" />
            <br />
            <br />
            <div style="text-align: center; font-size:36px">
                PREFEITURA MUNICIPAL DE
                <br /><?= $sMunicipio ?>
                <br />MINAS GERAIS
            </div>
            <br />
            <br />

            <br />
            <br />
            <br />
            <br />

            <div style="text-align: center; font-size:36px">
                EXERCÍCIO <br /> <?= $iAno ?>
            </div>
            <br>
</body>

</html>