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
include("dbforms/db_funcoes.php");
include("classes/db_cfautent_classe.php");
include("classes/db_saltes_classe.php");
include("dbforms/db_classesgenericas.php");
$aux_conta	 = new cl_arquivo_auxiliar;
$rotulocampo = new rotulocampo;
$rotulocampo->label("k11_id");
$rotulocampo->label("k13_conta");

$k00_dtoper = date('Y-m-d', db_getsession("DB_datausu"));
$k00_dtoper_dia = date('d', db_getsession("DB_datausu"));
$k00_dtoper_mes = date('m', db_getsession("DB_datausu"));
$k00_dtoper_ano = date('Y', db_getsession("DB_datausu"));

?>
<html>

<head>
	<title>DBSeller Inform&aacute;tica Ltda - P&aacute;gina Inicial</title>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
	<meta http-equiv="Expires" CONTENT="0">
	<script language="JavaScript" type="text/javascript"
		src="scripts/scripts.js"></script>
	<script>
		function js_relatorio2() {
			var F = document.form1;
			var aData = document.getElementById('datai').value.split("/");
			var datai = aData[2] + '-' + aData[1] + '-' + aData[0];
			aData = document.getElementById('dataf').value.split("/");
			var dataf = aData[2] + '-' + aData[1] + '-' + aData[0];
			var query = "";
			var contadorcontas = 0;
			var contanova = 0;
			var queryCapa = "";

			if (document.getElementById('contas')) {
				//Le os itens lançados na combo da conta
				vir = "";
				listacontas = "";
				if (F.contas.length > 0) {
					for (i = 0; i < F.contas.length; i++) {
						listacontas += vir + document.form1.contas.options[i].value;
						vir = ",";
					}
				}
			}

			if (F.emitir_capa.value == 's') {
				queryCapa += "conta_nova=(" + listacontas + ")";
				queryCapa += "&data_inicial=" + datai;
				queryCapa += "&data_final=" + dataf;
				queryCapa += "&saldo_extrato=" + 0;
				queryCapa += "&quebrar_contas=" + F.quebrar_contas.value;
				queryCapa += "&somente_capa_com_pendencia=" + F.somente_capa_com_pendencia.value;
				sUrl = "cai4_concbancnovo002.php?" + queryCapa;
				window.open(sUrl, '', 'location=0');
			}

			if (listacontas != "") {
				query += 'conta=(' + listacontas + ')';
			} else {
				query += 'conta=';
			}

			query += "&imprime_historico=" + F.imprime_historico.value;
			query += "&imprime_analitico=" + F.imprime_analitico.value;
			query += "&totalizador_diario=" + F.totalizador_diario.value;
			query += "&somente_contas_com_movimento=" + F.somente_contas_com_movimento.value
			query += "&datai=" + datai
			query += "&dataf=" + dataf;
			query += "&agrupapor=" + F.agrupapor.value;
			query += "&receitaspor=" + F.receitaspor.value;
			query += "&pagempenhos=" + F.pagempenhos.value;
			query += "&imprime_pdf=" + F.imprime_pdf.value;
			query += "&quebrar_contas=" + F.quebrar_contas.value;
			//query += "&conta="+F.k13_conta.value;
			query += "&somente_contas_bancarias=" + F.somente_contas_bancarias.value;
			query += "&exibir_retencoes=" + F.exibir_retencoes.value;

			jan = window.open('cai2_extratobancario002.php?' + query, '', 'width=' + (screen.availWidth - 5) + ',height=' + (screen.availHeight - 40) + ',scrollbars=1,location=0');
			jan.moveTo(0, 0);

		}
	</script>
	<link href="estilos.css" rel="stylesheet" type="text/css">
	<style>
		#contaAutocomplete,
		#receitaAutocomplete {
			left: 850;
			list-style-type: none;
			padding: 0;
			margin: 0;
			display: none;
			overflow-y: auto;
			overflow-x: hidden;
			position: absolute;
			max-height: 200px;
		}

		#contaAutocomplete li,
		#receitaAutocomplete li {
			border: 1px solid #ddd;
			margin-top: -1px;
			/*Prevent double borders */
			background-color: #f6f6f6;
			padding: 10px;
			text-decoration: none;
			color: black;
			display: block
		}

		#contaAutocomplete li:hover:not(.header),
		#receitaAutocomplete li:hover:not(.header) {
			background-color: #eee;
			cursor: pointer;
		}

		.codtipo {
			display: none;
		}
	</style>
</head>

<body bgcolor=#CCCCCC leftmargin="0" topmargin="0" marginwidth="0"
	marginheight="0"
	onLoad="if(document.form1) document.form1.elements[0].focus()">
	<table width="790" border="0" cellpadding="0" cellspacing="0"
		bgcolor="#5786B2">
		<tr>
			<td width="360">&nbsp;</td>
			<td width="263">&nbsp;</td>
			<td width="25">&nbsp;</td>
			<td width="140">&nbsp;</td>
		</tr>
	</table>
	<table width="790" height="100%" border="0" cellspacing="0"
		cellpadding="0" align=center style="margin-top: 15px;">
		<tr>
			<td height="430" align="center" valign="top" bgcolor="#CCCCCC">
				<center>
					<fieldset style="width: 430px;">
						<legend><b>Extrato Bancário</b></legend>

						<form name="form1" method="post" action="">
							<table border="0" cellspacing="3" cellpadding="0" align=center>

								<tr>
									<td align="right" nowrap><strong>Data inicial:</strong></td>
									<td nowrap>
										<?= db_inputdata("datai", $k00_dtoper_dia, $k00_dtoper_mes, $k00_dtoper_ano, true, "text", 1); ?>
									</td>
								</tr>

								<tr>
									<td align="right" nowrap><strong>Data final:</strong></td>
									<td nowrap>
										<?= db_inputdata("dataf", $k00_dtoper_dia, $k00_dtoper_mes, $k00_dtoper_ano, true, "text", 1); ?>
									</td>
								</tr>

								<tr>
									<td colspan="2">
										<div>
											<fieldset>
												<legend><b>Contas</b></legend>
												<form action="">
													<div><b> <a class="DBAncora" style="text-decoration:underline;" onclick="js_BuscaDadosArquivocontas(true);"><strong>Código Conta:</strong></a>

															<input title="Código da Conta do plano de contas Campo:k13_conta" name="k13_conta" type="text" id="k13_conta" value="" size="10" maxlength="5" onchange="js_BuscaDadosArquivocontas(false);" tabindex="0" onblur="js_ValidaMaiusculo(this,'f',event);" oninput="js_ValidaCampos(this,0,'Código Conta','f','f',event);" onkeydown="return js_controla_tecla_enter(this,event);" autocomplete="off">

															<input title="Descrição da conta na tesouraria Campo:k13_descr" name="k13_descr" type="text" id="k13_descr" value="" size="25" maxlength="40" style="text-transform:uppercase;" autocomplete="off" onkeyup="buscaConta()">

															<input id="db_lanca_conta" name="db_lanca_conta" type="button" value="Lançar">
														</b>
													</div>

													<div id='contaAutocomplete' nowrap onclick="js_pequisaconta()"></div>
												</form>

												<div style="text-align:center; margin-top: 5px">
													<select name="contas[]" id="contas" size="5" style="width:250px" multiple="" ondblclick="js_excluir_itemcontas()">
													</select>
												</div>

												<div style="text-align:center; margin-top: 5px">
													<strong>Dois Cliques sobre o item o exclui.</strong>
												</div>
											</fieldset>
										</div>
									</td>
								</tr>

								<tr>
									<td align="right" nowrap title="<?= "Agrupamentos das receitas" ?>"><b>Agrupamento das receitas:</b></td>
									<td align="left" nowrap>
										<?
										$x = array(1 => "Analítico", 2 => "Pela conta de receita", 3 => "Pelos códigos de empenho e receita");
										db_select("agrupapor", $x, true, 1);
										?>
									</td>
								</tr>
								<tr>
									<td align="right" nowrap title="<?= "Receitas por baixa bancária" ?>"><b>Receitas por baixa bancária:</b></td>
									<td align="left" nowrap>
										<?
										$x = array(1 => "Não agrupar pela classificação", 2 => "Agrupar pela classificação");
										db_select("receitaspor", $x, true, 1);
										?>
									</td>
								</tr>
								<tr>
									<td align="right" nowrap title="<?= "Pagamentos de empenhos" ?>"><b>Pagamentos de empenhos:</b></td>
									<td align="left" nowrap>
										<?
										$x = array(1 => "Detalhar", 3 => "Agrupar por Fornecedor", 2 => "Agrupar");
										db_select("pagempenhos", $x, true, 1);
										?>
									</td>
								</tr>

								<tr>
									<td nowrap align="right"><b>Exibir Retenções:</b></td>
									<td><?
										$matriz = array("s" => "sim", "n" => "nao");
										db_select("exibir_retencoes", $matriz, true, 1);
										?></td>
								</tr>

								<tr>
									<td nowrap align="right"><b>Emitir Conciliação:</b></td>
									<td><?
										$matriz = array("n" => "nao", "s" => "sim");
										db_select("emitir_capa", $matriz, true, 1);
										?></td>
								</tr>

								<tr>
									<td nowrap align="right"><b>Somente Conciliações com Pendências:</b></td>
									<td><?
										$matriz = array("s" => "sim", "n" => "nao");
										db_select("somente_capa_com_pendencia", $matriz, true, 1);
										?></td>
								</tr>

								<tr>
									<td nowrap align=right><b>Somente contas com movimento:</b></td>
									<td><? $matriz = array("n" => "nao", "s" => "sim");
										$somente_contas_com_movimento = "s";
										db_select("somente_contas_com_movimento", $matriz, true, 1);
										?></td>
								</tr>

								<tr>
									<td nowrap align=right><b>Totalizador diário:</b></td>
									<td><? $matriz = array("n" => "nao", "s" => "sim");
										db_select("totalizador_diario", $matriz, true, 1);
										?></td>
								</tr>
								<tr>
									<td nowrap align=right><b>Imprime histórico:</b></td>
									<td><? $matriz = array("s" => "sim", "n" => "nao");
										db_select("imprime_historico", $matriz, true, 1);
										?></td>
								</tr>
								<tr>
									<td nowrap align=right><b>Tipo Impressão:</b></td>
									<td><? $matriz = array("s" => "Sintético", "a" => "Analítico");
										db_select("imprime_analitico", $matriz, true, 1);
										?>
									</td>
								</tr>
								<tr>
								</tr>
								<tr>
									<td nowrap align="right"><b>Somente contas bancárias:</b></td>
									<td><?
										$matriz = array("s" => "sim", "n" => "nao");
										db_select("somente_contas_bancarias", $matriz, true, 1);
										?></td>
								</tr>
								<tr>
									<td nowrap align="right"><b>Formato do relatório:</b></td>
									<td><?
										$matriz = array("p" => "pdf", "t" => "csv");
										db_select("imprime_pdf", $matriz, true, 1);
										?></td>
								</tr>
								<tr>
									<td nowrap align="right"><b>Quebrar páginas por Contas:</b></td>
									<td><?
										$matriz = array("s" => "sim", "n" => "nao");
										db_select("quebrar_contas", $matriz, true, 1);
										?></td>
								</tr>
							</table>
						</form>
					</fieldset>
				</center>
			</td>
		</tr>
		<tr>
			<td align="center" valign="top"><input name="imprimir" type="button"
					id="imprimir" onClick="js_relatorio2()" value="Imprimir"></td>
		</tr>
	</table>

	<?
	db_menu(db_getsession("DB_id_usuario"), db_getsession("DB_modulo"), db_getsession("DB_anousu"), db_getsession("DB_instit"));
	?>
</body>
<script>
	function buscaConta() {
		let inputField = "k13_descr";
		let inputCodigo = "k13_conta";
		let ulField = "contaAutocomplete";
		buscaContaAutoComplete(inputField, inputCodigo, ulField, document.getElementById('k13_descr').value);
	}

	function buscaContaAutoComplete(inputField, inputCodigo, ulField, descricao) {
		var oParam = new Object();
		oParam.exec = "verificaContaAutoComplete";
		oParam.iDescricao = descricao;
		oParam.inputField = inputField;
		oParam.inputCodigo = inputCodigo;
		oParam.ulField = ulField;

		if (oParam.iDescricao.length == 3) {
			document.getElementById("k13_descr").setAttribute("readonly", "readonly");
			js_divCarregando("Aguarde, verificando Contas...", "msgBox");
		};

		let oAjax = new Ajax.Request("cai4_planilhaarrecadacao.RPC.php", {
			method: 'post',
			parameters: 'json=' + Object.toJSON(oParam),
			onComplete: fillAutoComplete
		});
	}

	function fillAutoComplete(oAjax) {
		js_removeObj("msgBox");
		require_once('scripts/classes/autocomplete/AutoComplete.js');
		performsAutoComplete(oAjax);
		document.getElementById("k13_descr").removeAttribute("readonly");
		document.form1.db_lanca_conta.onclick = js_insSelectcontas;
	}


	/* SCRIPTS PRE GERADOS PARA APROVEITAMENTO */
	function js_atualiza_itemcontas() {
		var F = document.getElementById("contas").options;
		if (F.length == 0) {
			alert('Cadastre um item para prosseguir.');
			document.form1.k13_conta.focus();
			return false;
		} else {
			for (var i = 0; i < F.length; i++) {
				F[i].selected = true;
			}
		}
		return true;
	}

	// esta função abaixo, retorna os valores do objeto contas para uma variável
	// utlize o seguinte javaScript:
	// variavel_exempo = js_campo_recebe_valores(); *** a variavel_exempo receberá os valores selecionados

	function js_campo_recebe_valores() {
		var F = document.getElementById("contas").options;
		variavel_recebe_valores = '';
		virgula = '';
		lengthcampo = F.length;
		if (lengthcampo == 0) {
			alert('Cadastre um item para prosseguir.');
			document.form1.k13_conta.focus();
			return false;
		} else {
			for (var i = 0; i < F.length; i++) {
				variavel_recebe_valores += virgula + F[i].value;
				virgula = ',';
			}
		}
		return variavel_recebe_valores;
	}

	function js_excluir_itemcontas() {
		var F = document.getElementById("contas");
		if (F.length == 1)
			F.options[0].selected = true;
		var SI = F.selectedIndex;
		if (F.selectedIndex != -1 && F.length > 0) {
			F.options[SI] = null;
			js_trocacordeselect();
			if (SI <= (F.length - 1))
				F.options[SI].selected = true;
		}
	}

	function js_insSelectcontas() {
		var texto = document.form1.k13_descr.value;
		var valor = document.form1.k13_conta.value;
		if (texto != "" && valor != "") {
			var F = document.getElementById("contas");
			var valor_default_novo_option = F.length;
			var testa = false;
			for (var x = 0; x < F.length; x++) {
				if (F.options[x].value == valor) {
					testa = true;
					break;
				}
			}
			if (testa == false) {
				F.options[valor_default_novo_option] = new Option(texto, valor);
				for (i = 0; i < F.length; i++) {
					F.options[i].selected = false;
				}
				F.options[valor_default_novo_option].selected = true;
				js_trocacordeselect();
			}
		}
		texto = document.form1.k13_descr.value = "";
		valor = document.form1.k13_conta.value = "";
		document.form1.db_lanca_conta.onclick = '';
	}

	function js_BuscaDadosArquivocontas(chave) {
		document.form1.db_lanca_conta.onclick = '';
		if (chave) {
			js_OpenJanelaIframe('', 'db_iframe_saltes', 'func_saltes.php?funcao_js=parent.js_mostra_contas|k13_conta|k13_descr', 'Pesquisa', true);
		} else {
			js_OpenJanelaIframe('', 'db_iframe_saltes', 'func_saltes.php?pesquisa_chave=' + document.form1.k13_conta.value + '&funcao_js=parent.js_mostra_contas1', 'Pesquisa', false);
		}
	}

	function js_mostra_contas(chave, chave1) {
		document.form1.k13_conta.value = chave;
		document.form1.k13_descr.value = chave1;
		db_iframe_saltes.hide();
		document.form1.db_lanca_conta.onclick = js_insSelectcontas;
	}

	function js_mostra_contas1(chave, chave1) {
		console.log("Entro na 1");
		document.form1.k13_descr.value = chave;
		if (chave1) {
			document.form1.k13_conta.value = '';
			document.form1.k13_conta.focus();
		} else {
			document.form1.db_lanca_conta.onclick = js_insSelectcontas;
		}
		db_iframe_saltes.hide();
	}

	function js_mostra_contas2(chave, chave1) {
		console.log("Entro na 2");
		if (chave1) {
			document.form1.k13_conta.value = '';
			document.form1.k13_conta.focus();
		} else {
			document.form1.db_lanca_conta.onclick = js_insSelectcontas;
		}
		db_iframe_saltes.hide();
	}

	function js_pequisaconta() {
		var sFuncao = 'funcao_js=parent.js_mostra_contas|k13_conta|k13_descr';
		var sPesquisa = 'func_saltes.php?pesquisa_chave=' + document.form1.k13_conta.value + '&funcao_js=parent.js_mostra_contas2'

		if ($F('k13_conta') == '') {
			document.getElementById('k13_descr').value = '';
		} else {
		    sFuncao = 'funcao_js=parent.js_mostra_contas|k13_conta|k13_descr';
			sPesquisa = 'func_saltes.php?pesquisa_chave=' + document.form1.k13_conta.value + '&funcao_js=parent.js_mostra_contas2'
		}
	
		js_OpenJanelaIframe('top.corpo', 'db_iframe_saltes', sPesquisa, 'Pesquisa', false);
	}

	function js_pesquisaConta(lMostra) {
		var sFuncao = 'funcao_js=parent.js_mostra_contas|k13_conta|k13_descr';
		var sPesquisa = 'func_saltes.php?pesquisa_chave=' + document.form1.k13_conta.value + '&funcao_js=parent.js_mostra_contas1'

		if (!lMostra) {
			if ($F('k13_conta') == '') {
				document.getElementById('k13_descr').value = '';
			} else {
				sFuncao = 'funcao_js=parent.js_mostra_contas|k13_conta|k13_descr';
				sPesquisa = 'func_saltes.php?pesquisa_chave=' + document.form1.k13_conta.value + '&funcao_js=parent.js_mostra_contas1'
			}
		}

		js_OpenJanelaIframe('top.corpo', 'db_iframe_saltes', sPesquisa, 'Pesquisa', lMostra);
	}

	function js_preencheSaltes(iCodigoConta, sDescricao, iCodigoRecurso, idb83_codigoopcredito, db83_tipoconta, lErro) {
		$tipocontabancaria = db83_tipoconta
		$('k13_conta').value = iCodigoConta;
		$('k13_descr').value = sDescricao;
	}
</script>

</html>