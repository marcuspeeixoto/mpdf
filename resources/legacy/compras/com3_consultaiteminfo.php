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

require("libs/db_stdlib.php");
require("libs/db_conecta.php");
include("libs/db_sessoes.php");
include("libs/db_usuariosonline.php");
include("classes/db_solicitem_classe.php");
include("classes/db_empautitem_classe.php");
include("classes/db_empempitem_classe.php");
include("dbforms/db_funcoes.php");
parse_str($HTTP_SERVER_VARS["QUERY_STRING"]);
db_postmemory($HTTP_POST_VARS);
$clsolicitem = new cl_solicitem;
$clempautitem = new cl_empautitem;
$clempempitem = new cl_empempitem;
$clacordoitem = new cl_acordoitem;
$clrotulo = new rotulocampo;
$clrotulo->label("");
?>
<html>
<head>
<title>DBSeller Inform&aacute;tica Ltda - P&aacute;gina Inicial</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta http-equiv="Expires" CONTENT="0">
<script language="JavaScript" type="text/javascript" src="scripts/scripts.js"></script>
<link href="estilos.css" rel="stylesheet" type="text/css">
<script>
</script>
<style>
<?//$cor="#999999"?>
.bordas{
    border: 2px solid #cccccc;
    border-top-color: #999999;
    border-right-color: #999999;
    border-left-color: #999999;
    border-bottom-color: #999999;
    background-color: #999999;
}
.bordas_corp{
    border: 1px solid #cccccc;
    border-top-color: #999999;
    border-right-color: #999999;
    border-left-color: #999999;
    border-bottom-color: #999999;
    background-color: #cccccc;
}
</style>
</head>
<body bgcolor=#CCCCCC leftmargin="0" topmargin="0" marginwidth="0" marginheight="0"> 
<table  border="0" cellspacing="0" cellpadding="0" width='100%'>
<tr> 
<td  align="center" valign="top" > 

<table border='0'>  
  <tr>
    <td colspan=6 align=center>
    <br>
    <br>
    <br>
    </td>
  </tr>
<?
db_input("mostra",10,"",true,"hidden",3);
db_input("pc01_codmater",10,"",true,"hidden",3);
if (!isset($filtroquery)){
	if ($mostra=='sol'){	
		$sql=$clsolicitem->sql_query_pcmater(null,"pc10_numero dl_Solicitação,pc10_data,descrdepto,nome,pc11_seq, pc11_quant,pc11_vlrun,pc11_vlrun*pc11_quant as dl_Valor","pc10_numero desc","pc16_codmater=$pc01_codmater");
	}else if ($mostra=='aut'){
		$sql=$clempautitem->sql_query(null,null,"e54_autori,e54_emiss,e54_anulad,descrdepto,e55_quant,e55_vlrun,e55_vltot",null,"e55_item=$pc01_codmater");
	}else if ($mostra=='emp'){
		$sql=$clempempitem->sql_query(null,null,"e60_numemp,e60_codemp,e60_emiss,nome,e62_quant,e62_vlrun,e62_vltot",null,"e62_item=$pc01_codmater");
	}else if ($mostra=='con'){
    $sql = "SELECT ac16_sequencial,ac16_numeroacordo,ac16_anousu,ac20_pcmater,ac20_resumo,ac16_datainclusao,ac16_valor FROM acordo
            JOIN acordoposicao ON ac26_acordo = ac16_sequencial
            JOIN acordoitem ON ac20_acordoposicao = ac26_sequencial
            WHERE ac20_pcmater = $pc01_codmater";
            
  }else if ($mostra=='lic'){
		$sql= "SELECT  l20_codigo,l20_objeto,pc01_codmater,pc01_descrmater
          FROM liclicita 
          JOIN liclicitem ON l21_codliclicita = l20_codigo
          JOIN pcprocitem ON l21_codpcprocitem = pc81_codprocitem
          JOIN solicitem ON pc11_codigo = pc81_solicitem
          JOIN solicitempcmater ON pc16_solicitem = pc11_codigo
          JOIN pcmater ON pc01_codmater = pc16_codmater
          WHERE pc01_codmater = $pc01_codmater";
  }
}

db_lovrot(@$sql,15,"()","",$mostra == 'con' ? "js_mostraContrato|ac16_sequencial" : ($mostra == 'lic' ? "js_mostraLic|l20_codigo" : ($mostra == 'sol' ? "js_mostraSol|dl_Solicitação" : "")));?>     
</table>

</td>
</tr>
</table>
<script>
  function js_mostraContrato(iAcordo) {

     js_OpenJanelaIframe('CurrentWindow.corpo',
                        'db_iframe_pesquisacontrato',
                        'con4_consacordos003.php?ac16_sequencial='+iAcordo,
                        'Dados do Contrato',
                        true
                       );
  }
  function js_mostraLic(iLic) {
   js_OpenJanelaIframe('CurrentWindow.corpo',
                      'db_iframe_pesquisalic',
                      'lic3_licitacao002.php?l20_codigo='+iLic,
                      'Dados da Licitação',
                      true
                     );
  }
  function js_mostraSol(iSol) {

     js_OpenJanelaIframe('CurrentWindow.corpo',
                         'db_iframe_pesquisasol',
                         'com3_conssolicitacao002.php?pc10_numero='+iSol,
                         'Dados da Solicitação',
                         true
                       );
  }
</script>
</body>
</html>