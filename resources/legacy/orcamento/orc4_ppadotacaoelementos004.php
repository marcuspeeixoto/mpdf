<?php
/*
 *     E-cidade Software Publico para Gestao Municipal
 *  Copyright (C) 2012  DBselller Servicos de Informatica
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
require("libs/db_utils.php");
require("libs/db_app.utils.php");
require("std/db_stdClass.php");
require("libs/db_conecta.php");
include("libs/db_sessoes.php");
include("libs/db_usuariosonline.php");
include("classes/db_ppadotacao_classe.php");
include("dbforms/db_funcoes.php");

$db_opcao = 1;
$clppadotacao = new cl_ppadotacao();
$clppadotacao->rotulo->label();
$clrotulo     = new rotulocampo();
$clrotulo->label("o54_anousu");
$clrotulo->label("o56_codele");
$clrotulo->label("o55_descr");
$clrotulo->label("o40_descr");
$clrotulo->label("o41_descr");
$clrotulo->label("o52_descr");
$clrotulo->label("o53_descr");
$clrotulo->label("o54_anousu");
$clrotulo->label("o55_descr");
$clrotulo->label("o55_descr");
$clrotulo->label("o56_codele");
$clrotulo->label("o56_elemento");
$clrotulo->label("o11_descricao");
$clrotulo->label("o08_concarpeculiar");
$clrotulo->label("c58_descr");

if (isset($_SESSION["dotacaoestimativa"])) {
	$oDotacao = $_SESSION["dotacaoestimativa"];
} else {

	db_msg("Não foi encontrado informações sobre a dotação.");
	db_redireciona("orc4_ppadespesamanual001.php");
}

/*
 * Pesquisamos as informações sobre a lei escolhida para a dotação
 */
$oDaoPPALei = db_utils::getDao("ppaversao");
$sSqlLei = $oDaoPPALei->sql_query($oDotacao->o05_ppaversao);
$rsLei = $oDaoPPALei->sql_record($sSqlLei);
if ($oDaoPPALei->numrows == 1) {
	$oLei = db_utils::fieldsMemory($rsLei, 0);
} else {
	db_msg("Não foi encontrado informações sobre a lei do ppa.");
	db_redireciona("orc4_ppadespesamanual001.php");
}
?>
<html>

<head>
	<title>DBSeller Inform&aacute;tica Ltda - P&aacute;gina Inicial</title>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
	<meta http-equiv="Expires" CONTENT="0">
	<script language="JavaScript" type="text/javascript" src="scripts/scripts.js"></script>
	<script language="JavaScript" type="text/javascript" src="scripts/strings.js"></script>
	<script language="JavaScript" type="text/javascript" src="scripts/prototype.js"></script>
	<script language="JavaScript" type="text/javascript" src="scripts/datagrid.widget.js"></script>
	<link href="estilos.css" rel="stylesheet" type="text/css">
	<link href="estilos/grid.style.css" rel="stylesheet" type="text/css">
	<style type="text/css">
		#o56_descr {
			width: 311px;
		}

		#o15_descr,
		#o11_descricao,
		#c58_descr {
			width: 420px;
		}
	</style>
</head>

<body bgcolor=#CCCCCC leftmargin="0" topmargin="0" marginwidth="0" marginheight="0">
	<center>
		<form method="post" name='form1'>
			<table width="1000px">
				<tr>
					<td border="1px solid">
						<!-- Inicio campos tradicionais -->
						<fieldset height="100%">
							<legend><b>Elementos</b></legend>
							<table width="680px" height="100%">
								<tr>
									<td nowrap title="<?= @$To08_elemento ?>">
										<? db_ancora(@$Lo08_elemento, "js_pesquisao08_elemento(true);", $db_opcao); ?>
									</td>
									<td colspan="7">
										<?
										db_input('o08_elemento', 10, $Io08_elemento, true, 'text', $db_opcao, " tabindex='-1' onchange='js_pesquisao08_elemento(false,this);'");
										db_input('o56_elemento', 13, $Io56_elemento, true, 'text', $db_opcao, " tabindex='1' onchange='js_pesquisao08_elemento(false,this);'");
										db_input('o56_descr', 40, $Io56_codele, true, 'text', 3, " tabindex='-1' ")
										?>
									</td>
								</tr>
								<tr>
									<td nowrap title="<?= @$To08_recurso ?>">
										<? db_ancora(@$Lo08_recurso, "js_pesquisac62_codrec(true);", $db_opcao); ?>
									</td>
									<td colspan="7">
										<?
										db_input('o15_codigo', 10, $Io08_recurso, true, 'text', $db_opcao, "onchange='js_pesquisac62_codrec(false);'  tabindex='2' ");
										db_input('o15_descr', 40, $Io08_recurso, true, 'text', 3, "  tabindex='-1' ");
										?>
									</td>
								</tr>
								<tr>
									<td nowrap title="<?= @$To08_localizadorgastos ?>">
										<? db_ancora(@$Lo08_localizadorgastos, "js_pesquisao08_localizadorgastos(true);", $db_opcao); ?>
									</td>
									<td colspan="7">
										<?
										$o08_localizadorgastos = 3;
										db_input('o08_localizadorgastos', 10, $Io08_localizadorgastos, true, 'text', $db_opcao, " onchange='js_pesquisao08_localizadorgastos(false);'   tabindex='3'");
										db_input('o11_descricao', 40, $Io11_descricao, true, 'text', 3, " tabindex='-1' ");
										?>
									</td>
								</tr>

								<?
								$o08_concarpeculiar = '000';
								db_input('o08_concarpeculiar', 10, $Io08_concarpeculiar, true, 'hidden', $db_opcao, " onchange='js_pesquisao08_concarpeculiar(false);'");
								?>
								<tr>
									<td><b>Emenda M. Impositiva:</b></td>
									<td>
										<?php
										db_select('o08_emendaimpositiva', array('f' => "Não", 't' => 'Sim',), true, 1, '', '', '', $o08_emendaimpositiva);
										?>
									</td>
								</tr>

								<tr>
									<td>
										<b><?= $oLei->o01_anoinicio ?>:</b>
									</td>
									<td>
										<input type='text' class='anovalor' onkeypress='return js_mask(event,\"0-9|.\" )' name='valor<?= $oLei->o01_anoinicio ?>' onblur='js_calculaValores(<?= $oLei->o01_anoinicio ?>, <?= $oLei->o01_anofinal ?>, this.value)' size='10' id='<?= $oLei->o01_anoinicio ?>'>
									</td>

									<td>
										<b><?= $oLei->o01_anoinicio + 1 ?>:</b>
									</td>
									<td>
										<input type='text' class='anovalor' onkeypress='return js_mask(event,\"0-9|.\" )' name='valor<?= $oLei->o01_anoinicio + 1 ?>' onblur='js_calculaValores(<?= $oLei->o01_anoinicio + 1 ?>, <?= $oLei->o01_anofinal ?>, this.value)' size='10' id='<?= $oLei->o01_anoinicio + 1 ?>'>
									</td>

									<td>
										<b><?= $oLei->o01_anoinicio + 2 ?>:</b>
									</td>
									<td>
										<input type='text' class='anovalor' onkeypress='return js_mask(event,\"0-9|.\" )' name='valor<?= $oLei->o01_anoinicio  + 2 ?>' onblur='js_calculaValores(<?= $oLei->o01_anoinicio  + 2 ?>, <?= $oLei->o01_anofinal ?>, this.value)' size='10' id='<?= $oLei->o01_anoinicio  + 2 ?>'>
									</td>

									<td>
										<b><?= $oLei->o01_anoinicio + 3 ?>:</b>
									</td>
									<td>
										<input type='text' class='anovalor' onkeypress='return js_mask(event,\"0-9|.\" )' name='valor<?= $oLei->o01_anoinicio  + 3 ?>' onblur='js_calculaValores(<?= $oLei->o01_anoinicio + 3 ?>, <?= $oLei->o01_anofinal ?>, this.value)' size='10' id='<?= $oLei->o01_anoinicio + 3  ?>'>
									</td>
								</tr>
							</table>
						</fieldset>
						<!-- Final campos tradicionais -->
					</td>
				</tr>
				<tr>
				</tr>
				<tr>
					<td colspan='2' style='text-align:center;' valign="middle">
						<hr style='color:white'>
						<input type='button' value='Cadastrar' id='btncadastrar' onclick="return js_cadastrarDotacoes()">
						<input type='button' value='ver Parametros' onclick="js_mostraParametros();">
					</td>
				</tr>
				<tr>
					<td colspan="5">
						<fieldset>
							<legend><b>Elementos/Recursos</b></legend>
							<div id='gridItensPPA'>
							</div>
						</fieldset>
					</td>
				</tr>
			</table>
		</form>
	</center>
</body>

</html>
<script>
	sUrlRPC = 'orc4_ppaRPC.php';

	document.addEventListener("DOMContentLoaded", function() {
		const campo = document.querySelector("select[name='o08_emendaimpositiva']");
		if (campo) {
			campo.style.width = "86px";

		}
	});


	js_init();
	getElementos();

	function js_init() {
		document.getElementById('gridItensPPA').innerHTML = "";
		iCodigoItem = null;
		oGridPPA = new DBGrid('oGridPPA');
		oGridPPA.nameInstance = 'oGridPPA';
		oGridPPA.allowSelectColumns(true);
		oGridPPA.setHeight(150);
		oGridPPA.setCellWidth(new Array("30%", "10%", "10%", "14%", "9%", "9%", "9%", "9%"));
		oGridPPA.setCellAlign(new Array("left", "center", "center", "center", "right", "right", "right", "right"));
		oGridPPA.setHeader(new Array(
			"Elemento",
			"Recurso",
			"Localizador",
			"Emenda M. Impositiva",
			"Valor 1",
			"Valor 2",
			"Valor 3",
			"Valor 4"
		));
		oGridPPA.aHeaders[4].content = <?= $oLei->o01_anoinicio ?>;
		oGridPPA.aHeaders[5].content = <?= $oLei->o01_anoinicio + 1 ?>;
		oGridPPA.aHeaders[6].content = <?= $oLei->o01_anoinicio + 2 ?>;
		oGridPPA.aHeaders[7].content = <?= $oLei->o01_anoinicio + 3 ?>;
		oGridPPA.show(document.getElementById('gridItensPPA'));
	}

	function getElementos() {
		oGrupoOriginal = new Object();

		// js_divCarregando('Aguarde, Carregando estimativas', 'msgbox');
		oGrupoOriginal.exec = "getElementosFromAcao";

		oGrupoOriginal.o40_orgao = CurrentWindow.corpo.iframe_ppadotacao.$F('o08_orgao');

		oGrupoOriginal.o41_unidade = CurrentWindow.corpo.iframe_ppadotacao.$F('o08_unidade');
		oGrupoOriginal.o52_funcao = CurrentWindow.corpo.iframe_ppadotacao.$F('o08_funcao');
		oGrupoOriginal.o53_subfuncao = CurrentWindow.corpo.iframe_ppadotacao.$F('o08_subfuncao');
		oGrupoOriginal.o54_programa = CurrentWindow.corpo.iframe_ppadotacao.$F('o08_programa');
		oGrupoOriginal.o55_projativ = CurrentWindow.corpo.iframe_ppadotacao.$F('o08_projativ');
		oGrupoOriginal.o08_ppaversao = <?= $oDotacao->o05_ppaversao ?>

		var oRequest = new Ajax.Request(
			'orc4_ppadotacaoalteracaoRPC.php', {
				method: 'post',
				parameters: 'json=' + Object.toJSON(oGrupoOriginal),
				onComplete: js_retornoPesquisa
			}
		);
	}

	function js_pesquisao08_elemento(mostra, elemento) {

		let sUrl = '';

		if (mostra == true) {

			sUrl = 'func_orcelemento.php?funcao_js=parent.js_mostraorcelemento1|o56_codele|o56_descr|o56_elemento&analitica=1';
			js_openJanela(sUrl, true);

		} else {

			if (elemento.name == 'o08_elemento' && document.form1.o08_elemento.value != '') {

				sUrl = 'func_orcelemento.php?pesquisa_chave=' + document.form1.o08_elemento.value +
					'&funcao_js=parent.js_mostraorcelemento&tipo_pesquisa=1&analitica=1&busca_elemento=true';

			} else if (elemento.name == 'o56_elemento' && document.form1.o56_elemento.value != '') {

				sUrl = 'func_orcelemento.php?pesquisa_chave=' + document.form1.o56_elemento.value +
					'&funcao_js=parent.js_mostraorcelemento&analitica=1&busca_elemento=true';

			} else {
				document.form1.o56_descr.value = '';
			}

			js_openJanela(sUrl, false);

		}
	}

	function js_openJanela(sUrl = '', mostra = null) {

		if (sUrl != '' && mostra != null) {

			js_OpenJanelaIframe('top.corpo.iframe_ppadotacaoele',
				'db_iframe_orcelemento',
				sUrl,
				'Elementos da Despesa',
				mostra);
		}
	}

	function js_mostraorcelemento(chave1, erro, chave2, chave3) {

		document.form1.o56_descr.value = chave1;
		document.form1.o56_elemento.value = chave2;
		document.form1.o08_elemento.value = chave3;

		if (erro == true) {
			document.form1.o08_elemento.focus();
			document.form1.o08_elemento.value = '';
			document.form1.o56_elemento.value = '';
			document.form1.o08_elemento.value = '';
		}
	}

	function js_mostraorcelemento1(chave1, chave2, chave3) {
		document.form1.o08_elemento.value = chave1;
		document.form1.o56_descr.value = chave2;
		document.form1.o56_elemento.value = chave3;
		db_iframe_orcelemento.hide();
	}

	function js_pesquisao08_localizadorgastos(mostra) {

		if (mostra == true) {
			js_OpenJanelaIframe('CurrentWindow.corpo.iframe_ppadotacaoele',
				'db_iframe_ppasubtitulolocalizadorgasto',
				'func_ppasubtitulolocalizadorgasto.php?funcao_js=parent.js_mostrappasubtitulolocalizadorgasto1|o11_sequencial|o11_descricao',
				'Pesquisa', true);
		} else {
			if (document.form1.o08_localizadorgastos.value != '') {
				js_OpenJanelaIframe('CurrentWindow.corpo.iframe_ppadotacaoele', 'db_iframe_ppasubtitulolocalizadorgasto', 'func_ppasubtitulolocalizadorgasto.php?pesquisa_chave=' + document.form1.o08_localizadorgastos.value + '&funcao_js=parent.js_mostrappasubtitulolocalizadorgasto', 'Pesquisa', false);
			} else {
				document.form1.o11_descricao.value = '';
			}
		}
	}

	function js_mostrappasubtitulolocalizadorgasto(chave, erro) {
		document.form1.o11_descricao.value = chave;
		if (erro == true) {
			document.form1.o08_localizadorgastos.focus();
			document.form1.o08_localizadorgastos.value = '';
		}
	}

	function js_mostrappasubtitulolocalizadorgasto1(chave1, chave2) {
		document.form1.o08_localizadorgastos.value = chave1;
		document.form1.o11_descricao.value = chave2;
		db_iframe_ppasubtitulolocalizadorgasto.hide();
	}

	function js_pesquisac62_codrec(mostra) {
		if (mostra == true) {
			js_OpenJanelaIframe('CurrentWindow.corpo.iframe_ppadotacaoele',
				'db_iframe_orctiporec',
				'func_orctiporec.php?funcao_js=parent.js_mostraorctiporec1|o15_codigo|o15_descr',
				'Recursos', true);
		} else {
			if (document.form1.o15_codigo.value != '') {
				js_OpenJanelaIframe('CurrentWindow.corpo.iframe_ppadotacaoele',
					'db_iframe_orctiporec', 'func_orctiporec.php?pesquisa_chave=' +
					document.form1.o15_codigo.value + '&funcao_js=parent.js_mostraorctiporec',
					'Pesquisa', false);
			} else {
				document.form1.o15_descr.value = '';
			}
		}
	}

	function js_mostraorctiporec(chave, erro) {
		document.form1.o15_descr.value = chave;
		if (erro == true) {
			$('o15_codigo').focus();
			$('o15_codigo').setValue("");
		}
	}

	function js_mostraorctiporec1(chave1, chave2) {
		$('o15_codigo').setValue(chave1);
		$('o15_descr').setValue(chave2);
		db_iframe_orctiporec.hide();
	}

	function js_calculaValores(iAno, iAnoFinal, nValor) {
		if ($F('o08_elemento') == "") {
			alert('antes de informar os valores, informe o elemento');
			return false;
		}

		js_divCarregando("Aguarde, Calculando Valores", "msgBox");
		$('btncadastrar').disabled = true;
		var oParam = new Object();
		oParam.exec = "calculaValorEstimativa";
		oParam.iCodCon = $F('o08_elemento');
		oParam.iAno = iAno;
		oParam.iAnoFinal = iAnoFinal;
		oParam.nValor = nValor;
		oParam.iTipo = 2;
		oParam.iCodigoLei = <?= $oLei->o01_sequencial ?>;
		oParam.iCodigoVersao = <?= $oLei->o119_sequencial ?>;
		var oAjax = new Ajax.Request(
			sUrlRPC, {
				method: 'post',
				parameters: 'json=' + js_objectToJson(oParam),
				onComplete: js_retornoCalculo
			}
		);
	}

	function js_retornoCalculo(oAjax) {

		js_removeObj("msgBox");
		$('btncadastrar').disabled = false;
		var oRetorno = eval("(" + oAjax.responseText + ")");
		if (oRetorno.status == 1) {
			var aInputsValores = js_getElementbyClass(form1, "anovalor");
			if (oRetorno.itens.length == 0) {
				document.getElementById('btncadastrar').focus();
			}
			for (var i = 0; i < aInputsValores.length; i++) {
				for (var j = 0; j < oRetorno.itens.length; j++) {
					if (oRetorno.itens[j].iAno == aInputsValores[i].id) {
						aInputsValores[i].value = oRetorno.itens[j].nValor;
					}
				}


			}
		}
	}

	function js_cadastrarDotacoes() {

		if ($F('o08_elemento') == "") {
			alert('informe o elemento da Dotação');
			return false;

		}

		if ($F('o15_codigo') == "") {
			alert('informe o recurso da Dotação');
			return false;
		}

		if ($F('o08_localizadorgastos') == "") {
			alert('informe o localizador de gastos da Dotação');
			return false;
		}

		if ($F('o08_concarpeculiar') == "") {
			alert('Você deve selecionar uma C.Peculiar/Cod de Aplicação antes de incluir o registro.');
			return false;
		}

		var oParam = new Object();
		oParam.exec = "adicionaEstimativaDespesa";
		oParam.iElemento = $F('o08_elemento');
		oParam.iRecurso = $F('o15_codigo');
		oParam.iLocalizadorgasto = $F('o08_localizadorgastos');
		oParam.sCaracteristicaPeculiar = $F('o08_concarpeculiar');
		oParam.sEmendaImpositiva = $F('o08_emendaimpositiva');
		oParam.iTipo = 2;
		oParam.iCodigoLei = <?= $oLei->o01_sequencial ?>;
		oParam.iCodigoVersao = <?= $oLei->o119_sequencial ?>;
		oParam.aAnos = new Array();
		/*
		 * percorremos os valores cadastrados para o anos da lei,
		 * verificamos quais nao foram prrenchidos.
		 *
		 */
		var aInputsValores = js_getElementbyClass(form1, "anovalor");
		var sMsgValores = "";
		var sVirgula = " ";
		for (var i = 0; i < aInputsValores.length; i++) {

			var nValor = new Number(aInputsValores[i].value);
			if (nValor == 0 || nValor == "") {

				sMsgValores += sVirgula + aInputsValores[i].id;
				sVirgula = ", ";

			} else {

				var aAno = new Object();
				aAno.iAno = aInputsValores[i].id;
				aAno.nValor = aInputsValores[i].value;
				oParam.aAnos.push(aAno);
			}
		}
		if (sMsgValores != "") {
			var sMSgUsuario = 'O(s) ano(s) ' + sMsgValores + ' estão sem valores definidos.\nPara esses anos, não sera cadastrados ';
			sMSgUsuario += 'Dotações\nDeseja continuar?';
			if (!confirm(sMSgUsuario)) {
				return false;
			}
		}
		js_divCarregando("Aguarde, Cadastrando Despesas", "msgBox");
		$('btncadastrar').disabled = true;
		var oAjax = new Ajax.Request(
			sUrlRPC, {
				method: 'post',
				parameters: 'json=' + js_objectToJson(oParam),
				onComplete: js_retornoAdicaoDotacao
			}
		);
	}

	function js_retornoAdicaoDotacao(oAjax) {
		js_removeObj("msgBox");
		$('btncadastrar').disabled = false;
		var oRetorno = eval("(" + oAjax.responseText + ")");
		if (oRetorno.status == 1) {
			if (!confirm('Cadastro das Estimativas Realizadas com sucesso.\nDeseja incluir novas estimativas para a ação?')) {
				parent.location.href = "orc4_ppadespesamanual001.php";
			} else {
				$('o08_elemento').value = "";
				$('o56_descr').value = "";
				$('o15_codigo').value = "";
				$('o15_descr').value = "";
				$('o56_elemento').value = "";
				var aInputsValores = js_getElementbyClass(form1, "anovalor");
				for (var i = 0; i < aInputsValores.length; i++) {
					aInputsValores[i].value = "";
				}
				getElementos();
			}
		} else {
			alert(oRetorno.message.urlDecode());
		}
	}

	function js_mostraParametros() {

		var iCodCon = $F('o08_elemento');
		if (iCodCon == "") {

			alert('Informe o elemento');
			return;

		}
		var iCodigoLei = <?= $oLei->o01_sequencial ?>;
		var iCodigoVersao = <?= $oLei->o119_sequencial ?>;
		js_OpenJanelaIframe('',
			'db_iframe_reprocppaestimativa',
			'orc4_mostraparametrosestimativa.php?o01_sequencial=' + iCodigoLei + '&iCodCon=' + iCodCon +
			"&iTipo=2",
			'Parâmetro das estimativas',
			true,
			((screen.availHeight - 700) / 2),
			((screen.availWidth - 500) / 2),
			650,
			350);

	}

	function js_pesquisao08_concarpeculiar(mostra) {

		if (mostra == true) {
			js_OpenJanelaIframe('CurrentWindow.corpo.iframe_ppadotacaoele',
				'db_iframe_concarpeculiar',
				'func_concarpeculiar.php?funcao_js=parent.js_mostraconcarpeculiar1|c58_sequencial|c58_descr',
				'Pesquisa', true, 0, 0);
		} else {
			if (document.form1.o08_concarpeculiar.value != '') {
				js_OpenJanelaIframe('CurrentWindow.corpo.iframe_ppadotacaoele', 'db_iframe_concarpeculiar', 'func_concarpeculiar.php?pesquisa_chave=' + document.form1.o08_concarpeculiar.value.trim() + '&funcao_js=parent.js_mostraconcarpeculiar', 'Pesquisa', false);
			} else {
				$("o08_concarpeculiar").setValue('');
			}
		}
	}

	function js_mostraconcarpeculiar(chave, erro) {
		// $("c58_descr").value = chave;
		if (erro == true) {
			$("o08_concarpeculiar").focus();
			$("o08_concarpeculiar").setValue('');
		}
	}

	function js_mostraconcarpeculiar1(chave1, chave2) {
		$("o08_concarpeculiar").setValue(chave1);
		// $("c58_descr").setValue(chave2);
		db_iframe_concarpeculiar.hide();
	}

	function js_retornoPesquisa(oRequest) {
		js_removeObj('msgbox');

		var oRetorno = eval("(" + oRequest.responseText + ")");
		console.log(oRetorno);
		if (oRetorno.status == 1) {
			addValoresGrid(oRetorno.itens, 1);
		}
	}

	function addValoresGrid(aValores, db_opcao = null) {
		// js_limparCampos();
		oGridPPA.clearAll(true);
		var index = 0;
		for (const [id, oElemento] of Object.entries(aValores)) {
			console.log(oElemento);
			var aLinha = new Array();
			var posicao = 0;
			aLinha[posicao] = oElemento.o05_sequencial;
			aLinha[posicao++] = oElemento.o56_elemento + ' - ' + oElemento.o56_descr.urlDecode();
			aLinha[posicao++] = oElemento.o08_recurso;
			aLinha[posicao++] = oElemento.o08_localizadorgastos;
			aLinha[posicao++] = oElemento.o08_emendaimpositiva.urlDecode();
			var mostraAno = 0;
			for (const [ano, oValor] of Object.entries(oElemento.valor_ano)) {
				aLinha[posicao++] = js_formatar(oValor, 'f');
			};

			console.log(oElemento);
			oGridPPA.addRow(aLinha);
			if (oElemento.o19_coddot != "") {
				oGridPPA.aRows[index].setClassName('dotacaoautomatica');
			} else {
				oGridPPA.aRows[index].setClassName('dotacaonormal');
			}

			index++;
		}
		oGridPPA.renderRows();
	}

	let eChange = new Event('change');
	$('o08_localizadorgastos').dispatchEvent(eChange);
	$('o08_concarpeculiar').dispatchEvent(eChange);
</script>