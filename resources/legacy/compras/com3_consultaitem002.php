<?
/*
 *     E-cidade Software Publico para Gestao Municipal
 *  Copyright (C) 2009  DBselller Servicos de Informatica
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
include("classes/db_pcmater_classe.php");
include("classes/db_pcmaterele_classe.php");
include("classes/db_pcgrupo_classe.php");
include("classes/db_pcsubgrupo_classe.php");
include("dbforms/db_funcoes.php");
use Illuminate\Support\Facades\DB;
parse_str($HTTP_SERVER_VARS["QUERY_STRING"]);
db_postmemory($HTTP_POST_VARS);
$clpcmater = new cl_pcmater;
$clpcmaterele = new cl_pcmaterele;
$clpcgrupo = new cl_pcgrupo;
$clpcsubgrupo = new cl_pcsubgrupo;
$clpcmater->rotulo->label();
$clrotulo = new rotulocampo;
$clrotulo->label("pc03_codgrupo");
$clrotulo->label("pc04_codsubgrupo");
$clrotulo->label("pc04_descrsubgrupo");
$clrotulo->label("pc03_descrgrupo");
$db_opcao = 3;
$db_botao = false;
if(isset($pc01_codmater)){
   $db_botao = true;
   $result = $clpcmater->sql_record($clpcmater->sql_query($pc01_codmater));
   db_fieldsmemory($result,0);
}
?>
<html>
<head>
<title>DBSeller Inform&aacute;tica Ltda - P&aacute;gina Inicial</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta http-equiv="Expires" CONTENT="0">
<script language="JavaScript" type="text/javascript" src="scripts/scripts.js"></script>
<link href="estilos.css" rel="stylesheet" type="text/css">
</head>
<style>
	.table__historicoitem{
		border-collapse: collapse;
	}

	.table__historicoitem td{
		border: 1px solid #2f2f2f;
		padding: 4px;
	}

	.tr__conteudoitem{
		background: #fff;
	}

</style>
<body bgcolor=#CCCCCC leftmargin="0" topmargin="0" marginwidth="0" marginheight="0" onLoad="a=1" >
<table width="790" border="0" cellpadding="0" cellspacing="0" bgcolor="#CCCCCC">
  <tr>
    <td width="360" height="18">&nbsp;</td>
    <td width="263">&nbsp;</td>
    <td width="25">&nbsp;</td>
    <td width="140">&nbsp;</td>
  </tr>
</table>
<center>
<table  style="border-collapse: separate; border-spacing: 0 10px;">
	<tr>
    	<td  align="left" valign="top" bgcolor="#CCCCCC">
    		<center>
			<form name="form1" method="post" action="">
				<table>
  					<tr>
    					<td nowrap title="<?=@$Tpc01_codmater?>"><?=@$Lpc01_codmater?></td>
    					<td>
							<?db_input('pc01_codmater',6,$Ipc01_codmater,true,'text',3,"");?>
							<strong style="margin-left:20%;">Data de cadastro</strong>
							<?
							$pc01_data = implode("/", array_reverse(explode("-", $pc01_data)));
							db_input('pc01_data',10,$Ipc01_data,true,'text',3);
							?>
							<div style="float: right; white-space: nowrap;">
								<strong >Material Inativo</strong>
								<?
								$arr_truefalse = array('f'=>'Não','t'=>'Sim');
								db_select("pc01_ativo", $arr_truefalse, true, $db_opcao);
								?>
							</div>
						</td>
  					</tr>
  					<tr>
    					<td nowrap title="<?=@$Tpc01_descrmater?>"> <?=@$Lpc01_descrmater?></td>
    					<td><?db_input('pc01_descrmater',68,$Ipc01_descrmater,true,'text',$db_opcao,"style='width: 100%; background-color:#DEB887'")?></td>
  					</tr>
  					<tr>
    					<td nowrap title="<?=@$Tpc01_complmater?>"><?=@$Lpc01_complmater?></td>
    					<td><?db_textarea('pc01_complmater',0,66,$Ipc01_complmater,true,'text',$db_opcao,"style='width: 100%; background-color:#DEB887'")?></td>
  					</tr>
  					<tr>
					  <td nowrap title="Unidade de Medida"><b>Unidade de Medida:</b></td>
						<td>
							<?
							$descricaoUnidade = DB::table('matunid')->where('m61_codmatunid', $pc01_unid)->value('m61_descr');
							$descricaoUnidade = mb_convert_encoding($descricaoUnidade, 'ISO-8859-1', 'UTF-8');
							db_input('descricaoUnidade',10,$descricaoUnidade,true,'text',3,"");
							?>

							<strong style="padding-left: 6px;">Tipo:</strong>
							<?
							$arr_tipo = array('t' => 'Serviço/Material Permanente', 'f' => 'Material');
							db_select("pc01_servico", $arr_tipo, true, $db_opcao);
							?>

							<strong> Item p/Obra/Serviço: </strong>
							<?
							$arr_truefalse = array('f'=>'Não','t'=>'Sim');
							db_select("pc01_obras", $arr_truefalse, true, $db_opcao);
							?>

							<strong> Taxa: </strong>
							<?
							$arr_truefalse = array('f'=>'Não','t'=>'Sim');
							db_select("pc01_taxa", $arr_truefalse, true, $db_opcao);
							?>

							<strong> Tabela: </strong>
							<?
							$arr_truefalse = array('f'=>'Não','t'=>'Sim');
							db_select("pc01_tabela", $arr_truefalse, true, $db_opcao);
							?>
						</td>


  					</tr>
  					<tr>
    					<td ><?=$Lpc03_codgrupo?></td>
    					<td >
							<?
							db_input('pc04_codgrupo',6,$Ipc01_codsubgrupo,true,'text',3);
							db_input('pc03_descrgrupo',60,$Ipc04_descrsubgrupo,true,'text',3);
							?>
    				    </td>
  					</tr>
   				    <tr>
       					<td><?=$Lpc04_codsubgrupo?></td>
       					<td >
        				<?
        				db_input('pc01_codsubgrupo',6,$Ipc01_codsubgrupo,true,'text',3);
        				db_input('pc04_descrsubgrupo',60,$Ipc04_descrsubgrupo,true,'text',3);
				       	?>
      					</td>
      				</tr>

					</table>
  					<tr>
					    <td colspan="2" align="center">
					    	<div align="center"><b>Lista de desdobramentos<b></div>
      						<iframe scrolling="yes" width="800" height="120" name="lista" src="com3_consultaitem003.php?pc01_codmater=<?=@$pc01_codmater?>"></iframe>
    					</td>
  					</tr>
  					<tr>
  					   	<td colspan="2" align="center">
  					   		<input type="button" value="Solicitações" onclick="js_mostrainfo('sol');";>
  					   		<input type="button" value="Autorizações" onclick="js_mostrainfo('aut');";>
  					   		<input type="button" value="Empenhos" onclick="js_mostrainfo('emp');";>
							<input type="button" value="Contratos" onclick="js_mostrainfo('con');";>
							<input type="button" value="Licitações" onclick="js_mostrainfo('lic');";>
  					   	</td>
  					</tr>


			</form>
		    </center>
		</td>
  	</tr>
</table>
<?php	
	$sSql = "SELECT pc96_dataalteracao, pc96_descricaoanterior,id_usuario,nome
	 				FROM historicoitem
					INNER JOIN db_usuarios on pc96_usuario = id_usuario
					 where pc96_codigomaterial = " . $pc01_codmater . "
					ORDER BY pc96_dataalteracao, pc96_horaalteracao ASC ";
	$rsSql = db_query($sSql);
	
	if(pg_numrows($rsSql)){
?>
		<table style="width: 800px" class="table__historicoitem">
		<tr>
			<td colspan="3" style="text-align: center">
				<b>Histórico de Alteração</b>
			</td>  
		</tr>
		<tr class="tr__conteudoitem">
			<td style="text-align: center; width: 10%">
				<b>Data Alteração</b>
			</td>
			<td style="text-align: center; width: 60%">
				<b>Descrição Anterior</b>
			</td>
			<td style="text-align: center; width: 30%">
				<b>Usuário</b>
			</td>
		</tr>
<?php
		for($count = 0; $count < pg_numrows($rsSql); $count++){
			$oHistorico = db_utils::fieldsMemory($rsSql, $count);
?>
			<tr class="tr__conteudoitem">
				<td style="text-align: center; width: 10%">
					<?= db_formatar($oHistorico->pc96_dataalteracao, 'd');?>
				</td>
				<td style="text-align: center; width: 60%">
					<?=$oHistorico->pc96_descricaoanterior?>
				</td>
				<td style="text-align: center; width: 30%">
					<?="$oHistorico->id_usuario - $oHistorico->nome"?>
				</td>
			</tr>	
		<?php
		}
	}
?>
</table>
</center>
</body>
</html>
<script>
function js_mostrainfo(mostra){
		js_OpenJanelaIframe('CurrentWindow.corpo','db_iframe_mostrainfo','com3_consultaiteminfo.php?pc01_codmater='+document.form1.pc01_codmater.value+'&mostra='+mostra,'..::Consulta Item::..',true);
}
</script>
