<?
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

use App\Services\RH\Pessoal\InssirfService;
use Illuminate\Support\Facades\DB;

require("libs/db_stdlib.php");
require("libs/db_conecta.php");
include("libs/db_sessoes.php");
include("libs/db_usuariosonline.php");
include("classes/db_inssirf_classe.php");
include("classes/db_rhrubricas_classe.php");
include("dbforms/db_funcoes.php");

//$r33_codele = null;
//$o56_descr  = null;

parse_str($HTTP_SERVER_VARS["QUERY_STRING"]);
db_postmemory($HTTP_POST_VARS);
//echo($HTTP_SERVER_VARS["QUERY_STRING"]);

$clinssirf    = new cl_inssirf;
$clrhrubricas = new cl_rhrubricas;
$oDaoRegimePrevidenciaInssirf = new cl_regimeprevidenciainssirf;
$inssirfService = new InssirfService;
/**
 * --------------------------------------------
 * INCLUIR
 * --------------------------------------------
 */
if(isset($incluir)){
	
  if (db_mesfolha() == "") {
    $erro_msg = "Não encontrados parâmetros configurados para esta instituição. [cfpess] ";
  } else {

	  $sqlerro = false;
	  $codigo  = (int)$codtab;

	  if(!isset($r33_basfer) || (isset($r33_basfer) && trim($r33_basfer) != "")){
	      $r33_basfer = "";
	    if($codigo > 2){
	      $r33_basfer = "B002";
	    }
	  }
	  if(!isset($r33_basfet) || (isset($r33_basfet) && trim($r33_basfet) != "")){
	      $r33_basfet = "";
	    if($codigo > 2){
	      $r33_basfet = "B977";
	    }
	  }
	
	  if($codigo > 2){
	    $r33_deduzi = 0;
	  }else{
	    $r33_tipo = "";
	    $r33_nome = "";
	  }

		$iInstit = db_getsession("DB_instit");

		try {

			DB::beginTransaction();

			$aDados = [
				'anousu' => db_anofolha(),
				'mesusu' => db_mesfolha(),
				'codtab' => $codtab,
				'inic'   => (float)$r33_inic,
				'fim'    => (float)$r33_fim,
				'perc'   => (float)$r33_perc,
				'deduzi' => (float)$r33_deduzi,
				'nome'   => $r33_nome,
				'tipo'   => $r33_tipo,
				'rubmat' => !empty($r33_rubmat) ? $r33_rubmat: null,
				'ppatro' => !empty($r33_ppatro) ? (float)$r33_ppatro: null,
				'rubsau' => !empty($r33_rubsau) ? $r33_rubsau: null,
				'basfer' => !empty($r33_basfer) ? $r33_basfer: null,
				'basfet' => !empty($r33_basfet) ? $r33_basfet: null,
				'rubaci' => !empty($r33_rubaci) ? $r33_rubaci: null,
				'tinati' => !empty($r33_tinati) ? (float)$r33_tinati: null,
				'instit' => $iInstit,
				'codele' => !empty($r33_codele) ? (int)$r33_codele: null,
				'novocalculo' => $r33_novocalculo,
				'rubmat13' => !empty($r33_rubmat13) ? $r33_rubmat13: null,
				'tiporegime' => $r33_tiporegime,
				'gilratajust' => !empty($r33_gilratajust) ? (float)$r33_gilratajust: null,
				'aliqsuplprev' => !empty($r33_aliqsuplprev) ? (float)$r33_aliqsuplprev: null,
				'codelesupl' => !empty($r33_codelesupl) ? (int)$r33_codelesupl: null,
			];

			$aInssirfRetorno = $inssirfService->inserirEmTransaction($aDados);

			if ($aInssirfRetorno['status'] === false)  throw new \Exception($aInssirfRetorno['message']);

			$iCodigo = $aInssirfRetorno['dados']->codigo;

			$aDadosAlteracao = [];

			db_inicio_transacao();

			/**
			 * Na inserção, insere o registro de vinculacao
			 */ 


			if (!empty($rh129_regimeprevidencia)) {
				$oDaoRegimePrevidenciaInssirf->rh129_codigo = $iCodigo;
				$oDaoRegimePrevidenciaInssirf->rh129_instit = $iInstit;
				$oDaoRegimePrevidenciaInssirf->rh129_regimeprevidencia = $rh129_regimeprevidencia;
				$oDaoRegimePrevidenciaInssirf->incluir(null);

				$rh129_regimeprevidencia = '';
				$rh127_descricao         = '';

				if($oDaoRegimePrevidenciaInssirf->erro_status == "0"){
					throw new \Exception($oDaoRegimePrevidenciaInssirf->erro_msg);
				}
			}
		
			if($codigo > 2){
				$aDadosAlteracao = [
					'tipo'   => $r33_tipo,
					'rubmat' => $r33_rubmat,
					'rubmat13' => $r33_rubmat13,
					'ppatro' => $r33_ppatro,
					'rubsau' => $r33_rubsau,
					'rubaci' => $r33_rubaci,
					'tinati' => $r33_tinati,
					'gilratajust' => (float)$r33_gilratajust,
					'aliqsuplprev' => (float)$r33_aliqsuplprev,
				];
				$completa = 0;
				$ini = (3 * $codigo) - 8;
				$fim = $ini + 2;
				for($i=$ini; $i<=$fim; $i++){
					$completa ++;
					$descricao = "% ".$r33_nome;
					if($completa == 1){
						$descricao.= " S/ SALÁRIO";
					} else if ($completa == 2){
						$descricao.= " S/ 13o SALÁRIO";
					} else {
						$descricao.= " S/ FÉRIAS";
					}
					$clrhrubricas->rh27_descr  = substr($descricao,0,30);
					$clrhrubricas->rh27_rubric = "R9".db_formatar($i,"s","0",2,"e",0);
					$clrhrubricas->rh27_instit = db_getsession('DB_instit');
					$clrhrubricas->alterar("R9".db_formatar($i,"s","0",2,"e",0), db_getsession('DB_instit'));
					if($clrhrubricas->erro_status == "0"){
						throw new \Exception($clrhrubricas->erro_msg);
					}
				}
			}

			db_fim_transacao();

			$aDadosAlteracao['nome'] = $r33_nome;
			$aDadosAlteracao['basfer'] = $r33_basfer;
			$aDadosAlteracao['basfet'] = $r33_basfet;
			$aDadosAlteracao['novocalculo'] = $r33_novocalculo;
			$aDadosAlteracao['tiporegime'] = $r33_tiporegime;
			$aDadosAlteracao['aliqsuplprev'] = $r33_aliqsuplprev;
			$aDadosAlteracao['codelesupl'] = $r33_codelesupl;
			
			$result_dadosinssirf = $clinssirf->sql_record($clinssirf->sql_query_file(null,null,"r33_codigo as codigo,r33_anousu,r33_mesusu,r33_codtab,r33_inic,r33_fim,r33_perc,r33_deduzi","","r33_anousu = ".db_anofolha()." and r33_mesusu = ".db_mesfolha()." and r33_codtab = '".$codtab."' and r33_instit = {$iInstit}"));
			$numrows_dadosinssirf = $clinssirf->numrows;

			for ($i=0; $i<$numrows_dadosinssirf; $i++) {
				db_fieldsmemory($result_dadosinssirf, $i);

				$aInssirfRetorno = $inssirfService->atualizar($codigo, $aDadosAlteracao);

				if ($aInssirfRetorno['status'] === false) {
					throw new \Exception($aInssirfRetorno['message']);
				}

			}
			DB::commit();

			$erro_msg = "Registro incluido com sucesso!";
		} catch(\Exception $e) {
			DB::rollBack();
			db_fim_transacao(true);
			$erro_msg = $e->getMessage();
		}
  	}
}

/**
 * --------------------------------------------
 * ALTERAR
 * --------------------------------------------
 */
else if(isset($alterar)){
  if (db_mesfolha() == "") {
    $erro_msg = "Não encontrados parâmetros configurados para esta instituição. [cfpess] ";
  } else {
	  $sqlerro = false;
	  $codigo  = (int)$codtab;
	
	  if($codigo > 2){
	    $r33_deduzi = 0;
	  }else{
	    $r33_tipo = "";
	    $r33_nome = "";
	  }
	
		$iInstit = db_getsession("DB_instit");

		try {

			DB::beginTransaction();

			$aDados = [
				'instit'       => $iInstit,
				'anousu'       => db_anofolha(),
				'mesusu'       => db_mesfolha(),
				'codtab'       => $codtab,
				'inic'         => $r33_inic,
				'fim'          => $r33_fim,
				'perc'         => $r33_perc,
				'deduzi'       => $r33_deduzi,
				'nome'         => $r33_nome,
				'tipo'         => $r33_tipo,
				'rubmat'       => $r33_rubmat,
				'rubmat13'     => $r33_rubmat13,
				'ppatro'       => $r33_ppatro,
				'rubsau'       => $r33_rubsau,
				'rubaci'       => $r33_rubaci,
				'basfer'       => $r33_basfer,
				'basfet'       => $r33_basfet,
				'tinati'       => $r33_tinati,
				'codele'       => $r33_codele,
				'novocalculo'  => $r33_novocalculo,
				'tiporegime'   => $r33_tiporegime,
				'gilratajust'  => (float)$r33_gilratajust,
				'aliqsuplprev' => (float)$r33_aliqsuplprev,
				'codelesupl'   => (int)$r33_codelesupl,
			];

			$aInssirfRetorno = $inssirfService->atualizar($r33_codigo, $aDados);

			if ($aInssirfRetorno['status'] === false) $sqlerro = true;
			
			db_inicio_transacao();
			
			/**
			 * Na alteração, apagas os registros atuais e insere denovo
			*/ 
			
			$oDaoRegimePrevidenciaInssirf->excluir(null, "rh129_codigo = " . $r33_codigo . " and rh129_instit = " . $iInstit);

			if (!empty($rh129_regimeprevidencia)) {

				$oDaoRegimePrevidenciaInssirf->rh129_codigo = $r33_codigo;
				$oDaoRegimePrevidenciaInssirf->rh129_instit = $iInstit;
				$oDaoRegimePrevidenciaInssirf->rh129_regimeprevidencia = $rh129_regimeprevidencia;
				$oDaoRegimePrevidenciaInssirf->incluir(null);

				$rh129_regimeprevidencia = '';
				$rh127_descricao         = '';

				if($oDaoRegimePrevidenciaInssirf->erro_status == "0"){
					throw new \Exception($oDaoRegimePrevidenciaInssirf->erro_msg);
				}
			}
			
			if($codigo > 2){
				$completa = 0;
				$ini = (3 * $codigo) - 8;
				$fim = $ini + 2;
				for($i=$ini; $i<=$fim; $i++){
					$completa ++;
					$descricao = "%".$r33_nome;
					if($completa == 1){
						$descricao.= " S/ SALÁRIO";
					}else if($completa == 2){
						$descricao.= " S/13o SALÁRIO";
					}else{
						$descricao.= " S/ FÉRIAS";
					}
					$clrhrubricas->rh27_descr  = $descricao;
					$clrhrubricas->rh27_rubric = "R9".db_formatar($i,"s","0",2,"e",0);
					$clrhrubricas->rh27_instit = db_getsession('DB_instit');
					$clrhrubricas->rh27_codincidprev = 'null';
					$clrhrubricas->alterar("R9".db_formatar($i,"s","0",2,"e",0), db_getsession('DB_instit'));
					if($clrhrubricas->erro_status=="0"){
						throw new \Exception($clrhrubricas->erro_msg);
					}
				}

				db_fim_transacao();

				$aDadosAlteracao = [
					'nome'         => $r33_nome,
					'tipo'         => $r33_tipo,
					'rubmat'       => $r33_rubmat,
					'rubmat13'     => $r33_rubmat13,
					'ppatro'       => $r33_ppatro,
					'rubsau'       => $r33_rubsau,
					'basfer'       => $r33_basfer,
					'basfet'       => $r33_basfet,
					'rubaci'       => $r33_rubaci,
					'tinati'       => $r33_tinati,
					'gilratajust'  => (float)$r33_gilratajust,
					'aliqsuplprev' => (float)$r33_aliqsuplprev,
					'codele'       => $r33_codele,
					'codelesupl'   => (int)$r33_codelesupl,
				];
				$result_dadosinssirf = $clinssirf->sql_record($clinssirf->sql_query_file(null,null,"r33_codigo as codigo","","r33_instit = {$iInstit} and r33_anousu = ".db_anofolha()." and r33_mesusu = ".db_mesfolha()." and r33_codtab = '{$codtab}'"));
				$numrows_dadosinssirf = $clinssirf->numrows;
				for ($i=0; $i<$numrows_dadosinssirf; $i++) {
					db_fieldsmemory($result_dadosinssirf, $i);

					$aInssirfRetorno = $inssirfService->atualizar($codigo, $aDadosAlteracao);

					if ($aInssirfRetorno['status'] === false) {
						throw new \Exception($aInssirfRetorno['message']);
					}
				}
			}

			unset($r33_codigo);

			DB::commit();
			$erro_msg = "Registro alterado com sucesso!";
		} catch(\Exception $e) {
			DB::rollBack();
			db_fim_transacao(true);
			$erro_msg = $e->getMessage();
		}
  	}
}

/**
 * --------------------------------------------
 * EXCLUIR
 * --------------------------------------------
 */
else if(isset($excluir)){
  if (db_mesfolha() == "") {
    $erro_msg = "Não encontrados parâmetros configurados para esta instituição. [cfpess] ";
  } else {	
	  db_inicio_transacao();
	  $sqlerro = false;
	  $clinssirf->r33_instit = db_getsession("DB_instit")	;

	  /**
	   * Na exclusão, apagas os registros atuais
	   */ 
	  $oDaoRegimePrevidenciaInssirf->excluir(null, "rh129_codigo = " . $r33_codigo . " and rh129_instit = " . db_getsession("DB_instit"));

	  $clinssirf->excluir($r33_codigo,db_getsession("DB_instit"));
	  $erro_msg = $clinssirf->erro_msg;
	  if($clinssirf->erro_status=="0"){
	    $sqlerro = true;
	  }
	  if ($sqlerro == false){
	    unset($r33_codigo);
	  }
	  db_fim_transacao($sqlerro);
  }
}else if(isset($r33_codigo) && trim($r33_codigo) != ""){
  $dbwhere = "r33_anousu = ".db_anofolha()." and r33_mesusu = ".db_mesfolha()." and r33_codigo = $r33_codigo and r33_instit = ".db_getsession("DB_instit")." and r33_codtab = '$codtab'";
  $result = $clinssirf->sql_record($clinssirf->sql_query_file(null,null,"r33_codigo,r33_codtab as codtab,round(r33_inic,2) as r33_inic,round(r33_fim,2) as r33_fim,round(r33_perc,2) as r33_perc,round(r33_deduzi,2) as r33_deduzi,r33_nome,r33_novocalculo,round(r33_aliqsuplprev,2) as r33_aliqsuplprev,round(r33_gilratajust,2) as r33_gilratajust",null,$dbwhere)); 
  db_fieldsmemory($result,0);
  $db_botao = true;

  /**
   * Busca os dados do regimeprevidencia inssirf
   */
  $rh129_regimeprevidencia    = '';
	$rh127_descricao            = ''; 
  $sWhereGetDados             = " rh129_codigo = $r33_codigo and rh129_instit = ".db_getsession("DB_instit");
  $sSqlRegime                 = $oDaoRegimePrevidenciaInssirf->sql_query(null, "rh129_regimeprevidencia, rh127_descricao", null, $sWhereGetDados);
  $rsRegimePrevidenciaInssirf = $oDaoRegimePrevidenciaInssirf->sql_record($sSqlRegime);

  if ($oDaoRegimePrevidenciaInssirf->numrows > 0) {

    $oDadosRegime             = db_utils::fieldsMemory($rsRegimePrevidenciaInssirf,0);
    $rh129_regimeprevidencia  = $oDadosRegime->rh129_regimeprevidencia;
    $rh127_descricao          = $oDadosRegime->rh127_descricao;
  }
}
/**
 * --------------------------------------------
 * IMPORTAR
 * --------------------------------------------
 */
else if(isset($importar)){

	$path = "tmp/";
	$diretorio = dir($path);
	$sArquivo = $diretorio->read();
	$x=0;
	while ($tempArquivo = $diretorio->read())  {

		if($tempArquivo == 'TABELA_IRRF.csv' || $tempArquivo == 'TABELA_INSS.csv'){

			$clinssirf->excluir('',db_getsession("DB_instit"),"r33_mesusu = ".db_mesfolha()." and r33_anousu = ".db_anofolha()." and r33_codtab = $codtab ");

			if (($handle = fopen($path.$tempArquivo, "r")) !== FALSE) {

				while (($data = fgetcsv($handle, 1000, ";")) !== FALSE) {

					$clinssirf->r33_anousu = db_anofolha();
					$clinssirf->r33_mesusu = db_mesfolha();
					$clinssirf->r33_codtab = $codtab;

					$clinssirf->r33_basfer = $r33_basfer;
					$clinssirf->r33_basfet = $r33_basfet;
					$clinssirf->r33_instit = db_getsession("DB_instit");
					$clinssirf->r33_codele = $r33_codele;
					$clinssirf->r33_novocalculo = TRUE;

					$clinssirf->r33_inic = $data[0];
					$clinssirf->r33_fim = $data[1];

					$clinssirf->r33_perc = $data[2];
					$clinssirf->r33_deduzi = $data[3];
					$clinssirf->incluir(null, db_getsession("DB_instit"));
					if($clinssirf->erro_status=="0"){
						db_msgbox($clinssirf->erro_msg);
					}

				}
				fclose($handle);

			}
		}

	}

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
<body bgcolor=#CCCCCC leftmargin="0" topmargin="0" marginwidth="0" marginheight="0" onLoad="a=1" >
<table width="100%" border="0" cellpadding="0" cellspacing="0" bgcolor="#5786B2">
  <tr> 
    <td width="360" height="18">&nbsp;</td>
    <td width="263">&nbsp;</td>
    <td width="25">&nbsp;</td>
    <td width="140">&nbsp;</td>
  </tr>
</table>
<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr> 
    <td height="430" align="left" valign="top" bgcolor="#CCCCCC"> 
      <center>
      <?
      include("forms/db_frminssirf001.php");
      ?>
      </center>
    </td>
  </tr>
</table>
<?
db_menu(db_getsession("DB_id_usuario"),db_getsession("DB_modulo"),db_getsession("DB_anousu"),db_getsession("DB_instit"));
?>
</body>
</html>
<?
if(isset($incluir) || isset($alterar) || isset($excluir)){
  db_msgbox($erro_msg);
  if($sqlerro == true){
    if($clinssirf->erro_campo!=""){
      echo "<script> document.form1.".$clinssirf->erro_campo.".style.backgroundColor='#99A9AE';</script>";
      echo "<script> document.form1.".$clinssirf->erro_campo.".focus();</script>";
    }
  }else{
    echo "<script>location.href='pes1_inssirf002.php?codtab=$codtab'</script>";
  }
}
?>
<script>
js_setar_foco();
</script>