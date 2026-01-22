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
require_once("libs/db_stdlib.php");
require_once("libs/db_utils.php");
require_once("libs/db_conecta.php");
require_once("libs/db_sessoes.php");
require_once("dbforms/db_funcoes.php");
require_once("libs/JSON.php");
require_once(Modification::getFile('model/agendaPagamento.model.php'));
require_once("libs/db_libcontabilidade.php");
require_once("libs/db_liborcamento.php");
require_once("model/CgmFactory.model.php");
require_once("model/CgmBase.model.php");
require_once("model/CgmJuridico.model.php");
require_once("model/CgmFisico.model.php");
require_once("model/Dotacao.model.php");
require_once('model/empenho/EmpenhoFinanceiro.model.php');
require_once('model/empenho/EmpenhoFinanceiroItem.model.php');
require_once('model/MaterialCompras.model.php');
require_once("classes/ordemPagamento.model.php");
require_once("libs/db_app.utils.php");
require_once("model/contabilidade/planoconta/ContaPlano.model.php");
require_once("model/contabilidade/planoconta/ContaOrcamento.model.php");
require_once("model/contabilidade/planoconta/ContaPlanoPCASP.model.php");
require_once("std/DBDate.php");
db_app::import("exceptions.*");
db_app::import("configuracao.*");
db_app::import("caixa.*");
db_app::import("contabilidade.*");
db_app::import("contabilidade.planoconta.*");
db_app::import("contabilidade.lancamento.*");
db_app::import("financeiro.*");
db_app::import("Dotacao");
db_app::import("contabilidade.contacorrente.*");
db_app::import("orcamento.*");

include("classes/db_slip_classe.php");

use App\Services\Financeiro\Empenho\RetencaoreceitasService;
use Illuminate\Support\Facades\DB;
use App\Helpers\MontarJoins;
use App\Repositories\Contabilidade\CondataconfRepository;
use App\Services\Financeiro\Contabilidade\ConlancamService;
use App\Services\Financeiro\Empenho\EmpagemovcontaService;
use App\Services\Financeiro\Empenho\EmpagemovService;
use App\Services\Financeiro\Empenho\EmpordService;
use App\Services\Financeiro\Empenho\PagordemService;
use App\Services\Patrimonial\Fornecedores\PcforneconService;
use App\Services\Financeiro\Empenho\EmpageService;
use App\Services\Financeiro\Empenho\RetencaoempagemovService;

$oGet     = db_utils::postMemory($_GET);
$oJson    = new services_json();
$sStringToParse = str_replace("<aspa>",'\"',str_replace("\\","",$_POST["json"]));
$oParam   = $oJson->decode($sStringToParse);

switch ($oParam->exec) {

  case "getNotas" :

  $oAgenda = new agendaPagamento();
  $oAgenda->setUrlEncode(true);
  $sWhere  = " ((round(e53_valor,2)-round(e53_vlranu,2)-round(e53_vlrpag,2)) > 0 ";
  $sWhere .= " and (round(e60_vlremp,2)-round(e60_vlranu,2)-round(e60_vlrpag,2)) > 0) ";
  $sWhere .= " and e80_data  <= '".date("Y-m-d",db_getsession("DB_datausu"))."'";
  $sWhere .= " and e97_codforma = {$oParam->params[0]->iForma} and e81_cancelado is null";

  if ($oParam->params[0]->iForma == 2) {

    $sWhere .= " and e91_codcheque is not null";
    if ($oParam->params[0]->dtChequeIni != "" && $oParam->params[0]-> dtChequeFim== "") {
      $sWhere .= " and e86_data = '".implode("-",array_reverse(explode("/",$oParam->params[0]->dtChequeIni)))."'";
    } else if ($oParam->params[0]->dtChequeIni != "" && $oParam->params[0]->dtChequeFim != "") {

      $dtChequeIni = implode("-",array_reverse(explode("/",$oParam->params[0]->dtChequeIni)));
      $dtChequeFim = implode("-",array_reverse(explode("/",$oParam->params[0]->dtChequeFim)));
      $sWhere .= " and e86_data between '{$dtChequeIni}' and '{$dtChequeFim}'";

    } else if ($oParam->params[0]->dtChequeIni == "" && $oParam->params[0]->dtChequeFim != "") {

      $dtChequeFim  = implode("-",array_reverse(explode("/",$oParam->params[0]->dtChequeFim)));
      $sWhere    .= " and e86_data <= '{$dtChequeFim}'";
    }

    if ($oParam->params[0]->sNumeroCheque != "") {
      $sWhere    .= " and e91_cheque = '{$oParam->params[0]->sNumeroCheque}'";
    }

  }

  $sWhere .= " and k12_data is null";
  $sWhere .= " and e60_instit = ".db_getsession("DB_instit");
  if ($oParam->params[0]->iOrdemIni != '' && $oParam->params[0]->iOrdemFim == "") {
    $sWhere .= " and e50_codord = {$oParam->params[0]->iOrdemIni}";
  } else if ($oParam->params[0]->iOrdemIni != '' && $oParam->params[0]->iOrdemFim != "") {
    $sWhere .= " and e50_codord between  {$oParam->params[0]->iOrdemIni} and {$oParam->params[0]->iOrdemFim}";
  }

  if (isset($oParam->params[0]->iOrdemBanc) && $oParam->params[0]->iOrdemBanc != '') {
    $sSqlOrdem = "select k00_codord from ordembancariapagamento where k00_codordembancaria = {$oParam->params[0]->iOrdemBanc}";
    $rsResultOrdem = db_query($sSqlOrdem);
    $aOrdem = array();
    for ($iCont = 0; $iCont < pg_num_rows($rsResultOrdem); $iCont++) {
      $aOrdem[] = db_utils::fieldsMemory($rsResultOrdem, $iCont)->k00_codord;
    }
    $sWhere .= " and e50_codord in (".implode(",", $aOrdem).") ";
  }

  if ($oParam->params[0]->dtDataIni != "" && $oParam->params[0]->dtDataFim == "") {
    $sWhere .= " and e50_data = '".implode("-",array_reverse(explode("/",$oParam->params[0]->dtDataIni)))."'";
  } else if ($oParam->params[0]->dtDataIni != "" && $oParam->params[0]->dtDataFim != "") {

    $dtDataIni = implode("-",array_reverse(explode("/",$oParam->params[0]->dtDataIni)));
    $dtDataFim = implode("-",array_reverse(explode("/",$oParam->params[0]->dtDataFim)));
    $sWhere .= " and e50_data between '{$dtDataIni}' and '{$dtDataFim}'";

  } else if ($oParam->params[0]->dtDataIni == "" && $oParam->params[0]->dtDataFim != "") {

    $dtDataFim  = implode("-",array_reverse(explode("/",$oParam->params[0]->dtDataFim)));
    $sWhere    .= " and e50_data <= '{$dtDataFim}'";
  }

    //Filtro para Empenho
  if ($oParam->params[0]->iCodEmp != '' and $oParam->params[0]->iCodEmp2 == "") {

    if (strpos($oParam->params[0]->iCodEmp,"/")) {

      $aEmpenho = explode("/",$oParam->params[0]->iCodEmp);
      $sWhere .= " and e60_codemp = '{$aEmpenho[0]}' and e60_anousu={$aEmpenho[1]}";

    } else {
      $sWhere .= " and e60_codemp = '{$oParam->params[0]->iCodEmp}' and e60_anousu=".db_getsession("DB_anousu");
    }

  } else if ($oParam->params[0]->iCodEmp != "" and $oParam->params[0]->iCodEmp2 != "") {

    $sWhere .= "  and (";
    if (strpos($oParam->params[0]->iCodEmp,"/")) {

      $aEmpenho = explode("/",$oParam->params[0]->iCodEmp);
      $sWhere .= " (cast(e60_codemp as integer) >= {$aEmpenho[0]} and e60_anousu={$aEmpenho[1]} )";

    } else {
      $sWhere .= " (cast(e60_codemp as integer) >= {$oParam->params[0]->iCodEmp} and e60_anousu=".db_getsession("DB_anousu").")";
    }
    if (strpos($oParam->params[0]->iCodEmp2,"/")) {

      $aEmpenho = explode("/",$oParam->params[0]->iCodEmp2);
      $sWhere .= " or  (cast(e60_codemp as integer) <= {$aEmpenho[0]} and e60_anousu={$aEmpenho[1]} )";

    } else {
      $sWhere .= "  or (cast(e60_codemp as integer) <= {$oParam->params[0]->iCodEmp2} and e60_anousu=".db_getsession("DB_anousu").")";
    }
    $sWhere .= ") ";

  }
    //echo "<br>".$sWhere;
    //filtro para filtrar por credor
  if ($oParam->params[0]->iNumCgm != '') {
    $sWhere .= " and (e60_numcgm = {$oParam->params[0]->iNumCgm})";
  }

    /*
     * Conta pagadora
     */
    if ($oParam->params[0]->iCtaPagadora != '0') {
      $sWhere .= " and e83_codtipo = {$oParam->params[0]->iCtaPagadora}";
    }
    if ($oParam->params[0]->iRecurso != '') {
      $sWhere .= " and o15_codigo = {$oParam->params[0]->iRecurso}";
    }

    if ($oParam->params[0]->sDtAut != '') {

      $oParam->params[0]->sDtAut = implode("-", array_reverse(explode("/", $oParam->params[0]->sDtAut)));
      $sWhere .= " and e42_dtpagamento = '{$oParam->params[0]->sDtAut}'";

    }

    if ($oParam->params[0]->iOPauxiliar != '') {
      $sWhere .= " and e42_sequencial = {$oParam->params[0]->iOPauxiliar}";
    }
    $sJoin  = " left join empagenotasordem on e81_codmov  = e43_empagemov     ";
    $sJoin .= " left join empageordem      on e43_ordempagamento = e42_sequencial ";
    $aOrdensAgenda = $oAgenda->getMovimentosAgenda($sWhere, $sJoin, false, false, ",e83_conta, e83_descr,e91_codcheque, e91_valor");


    $oRetorno->status           = 2;
    $oRetorno->mensagem         = "";
    if (count($aOrdensAgenda) > 0) {

      $oRetorno->status           = 1;
      $oRetorno->mensagem         = 1;
      $oRetorno->aNotasLiquidacao = $aOrdensAgenda;
      echo $oJson->encode($oRetorno);

    } else {

      $oRetorno->status           = 2;
      $oRetorno->mensagem         = "";
      echo $oJson->encode($oRetorno);

    }
    break;

    case "getSlipSemCheque":
        $clslip = new cl_slip;

        // Montando Condições da Busca
        $dbwhere = '(e97_codforma = 1 or  e97_codforma = 4) and k17_instit = ' . db_getsession("DB_instit");
        $dbwhere .= ' and k17_dtaut is null and e81_cancelado IS NULL and c60_anousu = ' . db_getsession("DB_anousu");
        $dbwhere .= ' and k17_situacao = 1 ';

        if (isset($oParam->params[0]->iOrdemIni) && $oParam->params[0]->iOrdemIni != '' && isset($oParam->params[0]->iOrdemFim) && $oParam->params[0]->iOrdemFim != '') {
            $dbwhere .= " and s.k17_codigo >= " . $oParam->params[0]->iOrdemIni . " and s.k17_codigo <= " . $oParam->params[0]->iOrdemFim;
        } else if ((empty($oParam->params[0]->iOrdemIni) || (isset($oParam->params[0]->iOrdemIni) && $oParam->params[0]->iOrdemIni == ''))  && isset($oParam->params[0]->iOrdemFim) && $oParam->params[0]->iOrdemFim != '') {
            $dbwhere .= " and s.k17_codigo <= " . $oParam->params[0]->iOrdemFim;
        } else if (isset($oParam->params[0]->iOrdemIni) && $oParam->params[0]->iOrdemIni != '') {
            $dbwhere .= " and s.k17_codigo = " . $oParam->params[0]->iOrdemIni;
        }

        if (isset($oParam->params[0]->iOrdemBanc) && $oParam->params[0]->iOrdemBanc != '') {
            $sSqlOrdemSlip = "select k00_slip from ordembancariapagamento where k00_codordembancaria = {$oParam->params[0]->iOrdemBanc}";
            $rsResultOrdemSlip = db_query($sSqlOrdemSlip);
            $aOrdemSlip = array();
            for ($iCont = 0; $iCont < pg_num_rows($rsResultOrdemSlip); $iCont++) {
                $aOrdemSlip[] = db_utils::fieldsMemory($rsResultOrdemSlip, $iCont)->k00_slip;
            }
            $dbwhere .= " and s.k17_codigo in (" . implode(",", $aOrdemSlip) . ") ";
        }

        if (isset($oParam->params[0]->z01_numcgm) && $oParam->params[0]->z01_numcgm != '') {
            $dbwhere .= " and z01_numcgm = " . $oParam->params[0]->z01_numcgm;
        }

        if (isset($oParam->params[0]->dtDataIni) && !isset($oParam->params[0]->dtDataFim)) {
            $oParam->params[0]->dtDataIni = implode("-", array_reverse(explode("/", $oParam->params[0]->dtDataIni)));
            if ($oParam->params[0]->dtDataIni != '') {
                $dbwhere .= " and k17_data = '{$oParam->params[0]->dtDataIni}'";
            }
        } else if (isset($oParam->params[0]->dtDataIni) && isset($oParam->params[0]->dtDataFim)) {
            $oParam->params[0]->dtDataFim = implode("-", array_reverse(explode("/", $oParam->params[0]->dtDataFim)));
            $oParam->params[0]->dtDataIni = implode("-", array_reverse(explode("/", $oParam->params[0]->dtDataIni)));
            if ($oParam->params[0]->dtDataFim != '' && $oParam->params[0]->dtDataIni != '') {
                $dbwhere .= " and k17_data between '{$oParam->params[0]->dtDataFim}'";
                $dbwhere .= " and '{$oParam->params[0]->dtDataFim}'";
            }
        }

        $sql_disabled = $clslip->sql_query_tipo(null, "s.k17_codigo, k17_valor", "", $dbwhere . " and k17_autent > 0");
        $sql = $clslip->sql_query_tipo(null, "s.k17_codigo, k17_situacao, k17_valor, k17_credito, k17_debito, k17_data, c50_descr, c60_descr, z01_nome, k17_instit,e81_numdoc, e81_codmov, e97_codforma", 's.k17_codigo', $dbwhere);
        
        $query = pg_query($sql);
        while ($oOrdem = pg_fetch_object($query)) {
            $oOrdem->e81_numdoc = $oOrdem->e81_numdoc ? $oOrdem->e81_numdoc : '';
            $aOrdensAgenda[] = $oOrdem;
        }

        // Condição do Slip Sem Cheque
        $oRetorno->status = 2;
        $oRetorno->mensagem = "";

        if (count($aOrdensAgenda) > 0) {
            $oRetorno->status = 1;
            $oRetorno->mensagem = 1;
            $oRetorno->aNotasLiquidacao = $aOrdensAgenda;
            echo $oJson->encode($oRetorno);
        } else {
            $oRetorno->status = 2;
            $oRetorno->mensagem = $oParam->params[0];
            echo $oJson->encode($oRetorno);
        }

        break;

    case "pagarSlip" :
        // Condição para slip sem cheque, retirada do arquivo emp4_empagepagamento001.php
        $oRetorno = new stdClass();
        $oRetorno->status = 1;
        $oRetorno->message = "";
        if (is_array($oParam->aMovimentos)) {
            try {
                db_inicio_transacao();
                foreach ($oParam->aMovimentos as $oMovimento) {
                    $codigo = $oMovimento->iCodSlip;
                    $numslip = $oMovimento->iCodSlip;
                    $e91_codcheque = '0';
                    $codigomovimento = '0';

                    if (!empty($oParam->dtPagamento) && $oParam->dtPagamento != '//') {
                        $dtAuxData = new DBDate($oParam->dtPagamento);
                        $dtAuxData = $dtAuxData->getDate();
                        $data = $dtAuxData; // aqui ele atribui a data_para_pagamento enviada pelo usuário
                        unset($dtAuxData);
                    } else {
                        $data = date("Y-m-d", db_getsession("DB_datausu"));
                    }

                    $ip = db_getsession("DB_ip");
                    $instit = db_getsession("DB_instit");

                    $sql = "select fc_auttransf($codigo, '" . $data . "', '" . $ip . "', true, $e91_codcheque, " . $instit . ") as verautenticacao";
                    $result03 = db_query($sql);
                    
                    if (pg_numrows($result03) == 0) {
                        $oRetorno->status = 1;
                        $oRetorno->mensagem = "Erro ao Autenticar SLIP $numslip!";
                        break;
                    } else {
                      
                        db_fieldsmemory($result03, 0);
                        if (substr($verautenticacao, 0, 1) != "1") {
                            throw new Exception($verautenticacao);
                            break;
                        }
                        

                        if (USE_PCASP) {
                            try {
                              
                                $oDaocfautent = db_utils::getDao('cfautent');
                                $oDaoSlipTipoOperacao  = db_utils::getDao('sliptipooperacaovinculo');
                                $sSqlBuscaTipoOperacao = $oDaoSlipTipoOperacao->sql_query_file($codigo);
                                $rsBuscaTipoOperacao   = $oDaoSlipTipoOperacao->sql_record($sSqlBuscaTipoOperacao);
                                if ($oDaoSlipTipoOperacao->numrows == 0) {
                                    throw new Exception("Não foi possí­vel localizar o tipo de operação do slip {$codigo}.");
                                }
                                $sSqlAutenticadora = $oDaocfautent->sql_query_file(null, "k11_id, k11_tipautent", '', "k11_ipterm = '{$ip}' and k11_instit = " . db_getsession("DB_instit"));
                                $rsAutenticador = $oDaocfautent->sql_record($sSqlAutenticadora);

                                if ($oDaocfautent->numrows == '0') {
                                    throw new Exception("Cadastre o ip {$iIp} como um caixa.");
                                }

                                $iCodigoTerminal = db_utils::fieldsMemory($rsAutenticador, 0)->k11_id;
                                $iTipoOperacao = db_utils::fieldsMemory($rsBuscaTipoOperacao, 0)->k153_slipoperacaotipo;
                                $oTransferencia = TransferenciaFactory::getInstance($iTipoOperacao, $codigo);
                                $oTransferencia->setDataAutenticacao($data);
                                $oTransferencia->setIDTerminal($iCodigoTerminal);
                                $oTransferencia->setNumeroAutenticacao(substr($verautenticacao, 1, 7));
                                $oTransferencia->executarLancamentoContabil(null, false, $e91_codcheque);
                                
                                $oDaoEmpageMov = db_utils::getDao("empagemov");
                                $oDaoEmpageMov->e81_numdoc = (isset($oMovimento->sNumDoc) && $oMovimento->sNumDoc != '') ? $oMovimento->sNumDoc : '';
                                $oDaoEmpageMov->e81_codmov = $oMovimento->iCodMov;
                                $oDaoEmpageMov->alterar($oMovimento->iCodMov);

                                if ($oDaoEmpageMov->erro_status == 0) {
                                    $sErroMsg = "Erro [8] - Não foi possivel incluir o número do documento ao movimento.";
                                    throw new Exception($sErroMsg);
                                }

                                $oRetorno->message = urlencode("Pagamento(s) Efetuado(s) com sucesso!");
                            } catch (Exception $eErro) {
                                db_fim_transacao(true);
                                $oRetorno->status = 2;
                                $oRetorno->message = urlencode($eErro->getMessage());
                            }
                        }
                    }
                } 
            } catch (Exception $eErro) {
                db_fim_transacao(true);
                $oRetorno->status = 2;
                $oRetorno->message = urlencode($eErro->getMessage());
            }
        }
        db_fim_transacao(false);
        echo $oJson->encode($oRetorno);
        // Final da slip sem cheque
        break;

    case "pagarMovimento" :

    $oRetorno = new stdClass();
    $oRetorno->status       = 1;
    $oRetorno->message      = "";
    $oRetorno->iItipoAutent = null;
    if (is_array($oParam->aMovimentos)) {

      try {
        $oRetorno->aAutenticacoes = array();
        $oRetorno->iItipoAutent   = 0;
        $oRetorno->aAutenticacoes = array();
        db_inicio_transacao();
        foreach ($oParam->aMovimentos as $oMovimento) {

          if (!empty($oParam->dtPagamento) && $oParam->dtPagamento != '//') {
            $dtAuxData = new DBDate($oParam->dtPagamento);
            $dtAuxData = $dtAuxData->getDate();
            $data = $dtAuxData; // aqui ele atribui a data_para_pagamento enviada pelo usuário
            unset($dtAuxData);
          } else {
              $data = date("Y-m-d", db_getsession("DB_datausu"));
          }

          $oOrdemPagamento = new ordemPagamento($oMovimento->iNotaLiq, $data);

          $oOrdemPagamento->setCheque($oMovimento->iCheque);
          $oOrdemPagamento->setChequeAgenda($oMovimento->iCodCheque);
          $oOrdemPagamento->setConta($oMovimento->iConta);
          $oOrdemPagamento->setValorPago($oMovimento->nValorPagar);
          $oOrdemPagamento->setMovimentoAgenda($oMovimento->iCodMov);
          $oOrdemPagamento->setHistorico($oMovimento->sHistorico);
          $oOrdemPagamento->pagarOrdem();
          $oRetorno->iItipoAutent     = $oOrdemPagamento->oAutentica->k11_tipautent;
          $c70_codlan                 = $oOrdemPagamento->iCodLanc;
          $oAutentica                 = new stdClass();
          $oAutentica->iNota          = $oMovimento->iNotaLiq;
          $oAutentica->sAutentica     = $oOrdemPagamento->getRetornoautenticacao();
          $oRetorno->aAutenticacoes[] = $oAutentica;

          $oDaoEmpageMov = db_utils::getDao("empagemov");
          $oDaoEmpageMov->e81_numdoc = (isset($oMovimento->sNumDoc) && $oMovimento->sNumDoc != '') ? $oMovimento->sNumDoc : '';
          $oDaoEmpageMov->e81_codmov = $oMovimento->iCodMov;
          $oDaoEmpageMov->alterar($oMovimento->iCodMov);
  
          if ($oDaoEmpageMov->erro_status == 0) {
              $sErroMsg = "Erro [8] - Não foi possivel incluir o número do documento ao movimento.";
              throw new Exception($sErroMsg);
          }
        }

        db_fim_transacao(false);


        $oRetorno->message = urlencode("Pagamento(s) Efetuado(s) com sucesso!");
      }
      catch (Exception $eErro) {

        db_fim_transacao(true);
        $oRetorno->status = 2;
        $oRetorno->message = urlencode($eErro->getMessage());
      }
    }

    echo $oJson->encode($oRetorno);
    break;

    case "estornarPagamento":

    $oRetorno = new stdClass();
    $oRetorno->status         = 1;
    $oRetorno->message        = "";
    $oRetorno->iTipoAutentica = 0;
    $oRetorno->sAutenticacao  = null;
    $oRetorno->sCodLanc       = null;
    try {


      db_inicio_transacao();
      $dtDataLancamento = new DBDate($oParam->dataLancamento);
      $iAnoLancamento   = $dtDataLancamento->getAno();
      $sDataLancamento  = $dtDataLancamento->getDate();
      $oOrdemPagamento = new ordemPagamento($oParam->iNota, $sDataLancamento);
      $oOrdemPagamento->setCheque($oParam->iCheque);
      $oOrdemPagamento->setChequeAgenda($oParam->iCodCheque);
      $oOrdemPagamento->setConta($oParam->iConta);
      $oOrdemPagamento->setValorPago($oParam->nValorEstornar);
      $oOrdemPagamento->setMovimentoAgenda($oParam->iCodMov);
      $oOrdemPagamento->setHistorico($oParam->sHistorico);
      $nEmpenho = $oOrdemPagamento->getDadosOrdem()->e50_numemp;

      $sSqlConsultaFimPeriodoContabil   = "SELECT * FROM condataconf WHERE c99_anousu = ".db_getsession('DB_anousu')." and c99_instit = ".db_getsession('DB_instit');
      $rsConsultaFimPeriodoContabil     = db_query($sSqlConsultaFimPeriodoContabil);

      if (pg_num_rows($rsConsultaFimPeriodoContabil) > 0) {

        $oFimPeriodoContabil = db_utils::fieldsMemory($rsConsultaFimPeriodoContabil, 0);

        if ($oFimPeriodoContabil->c99_data != '' && $dtDataLancamento->getTimeStamp() < db_strtotime($oFimPeriodoContabil->c99_data)) {
            throw new Exception("Data informada inferior à data do fim do período contábil.");
        }

      }

      if ($iAnoLancamento != $oOrdemPagamento->getDataPagamento()->c70_anousu) {
        throw new Exception("Não é possível estornar pagamentos de anos anteriores.");
      }

      if ($dtDataLancamento->getTimeStamp() < db_strtotime($oOrdemPagamento->getDataPagamento()->c70_data)) {
        throw new Exception("Não é possível estornar com data anterior ao pagamento.");
      }

      if ($oParam->lEstornarPgto) {

        $iMovimento              = $oOrdemPagamento->getMovimentoAgenda();
        $iCaracteristicaPeculiar = null;

        if (!empty($iMovimento)) {

          $oDaoEmpAgeConcarPeculiar = db_utils::getDao("empageconcarpeculiar");
          $sSqlConCarPeculiar = $oDaoEmpAgeConcarPeculiar->sql_query_file(null, "e79_concarpeculiar", null, "e79_empagemov = {$iMovimento}");
          $rsConcarPeculiar = $oDaoEmpAgeConcarPeculiar->sql_record($sSqlConCarPeculiar);
          if ($oDaoEmpAgeConcarPeculiar->numrows > 0) {

            $iCaracteristicaPeculiar = db_utils::fieldsMemory($rsConcarPeculiar, 0)->e79_concarpeculiar;
          }
        }

        $oOrdemPagamento->estornarOrdem($iCaracteristicaPeculiar, $sDataLancamento);

        $oRetorno->iTipoAutentica = $oOrdemPagamento->getTipoAutenticacao();
        $oRetorno->sAutenticacao  = $oOrdemPagamento->getRetornoautenticacao();
        $oRetorno->sCodLanc       = $oOrdemPagamento->iCodLanc;

      }
      if (count($oParam->aRetencoes) > 0) {

        $oOrdemPagamento->setRetencoes($oParam->aRetencoes);
        $oOrdemPagamento->estornarRetencoes($oParam->dataLancamento ?? null);
        if ($oRetorno->iTipoAutentica == 0) {

          $oRetorno->iTipoAutentica = $oOrdemPagamento->getTipoAutenticacao();
          $oRetorno->sAutenticacao  = urlEncode($oOrdemPagamento->getRetornoautenticacao());
        }
        if ($oRetorno->sCodLanc != "") {
          $oRetorno->sCodLanc       += ",{$oOrdemPagamento->iCodLanc}";
        } else {
          $oRetorno->sCodLanc       = "{$oOrdemPagamento->iCodLanc}";
        }
      }

      /*
       * Verificamos se o usuario solicitou a anulação do cheque
       */
      if ($oParam->iCodCheque != ""  && $oParam->lEstornaCheque) {

        $oAgendaPagamento  = new agendaPagamento();
        $oAgendaPagamento->cancelarCheque($oParam->iCodMov);

      }

      /**
       * Verifica se é uma devolução e pega os itens da nota vinculada a ordem de pagamento e aplica um desconto
       */
      if ($oParam->lDevolucao) {
        $rsExecutaQuery = db_query(  " select e69_codnota, empnotaitem.* from empnota              "
          . "        inner join empnotaitem on e72_codnota = e69_codnota  "
          . "        inner join pagordemnota on e71_codnota = e69_codnota "
          . "  where e71_codord = {$oParam->iNota}                        " );

        $iCodigoNota = db_utils::fieldsMemory($rsExecutaQuery, 0)->e69_codnota;

        $oNota = new stdClass;
        $oNota->e69_codnota = $iCodigoNota;
        $oNota->aItens = array();

        $nDescontoSaldo = $oParam->nValorEstornar;

        for ($i =0 ; $i< pg_num_rows($rsExecutaQuery); $i++) {

          $oStdDadosNota = db_utils::fieldsMemory($rsExecutaQuery, $i);

          if ($nDescontoSaldo != 0) {

            if ($nDescontoSaldo >= $oStdDadosNota->e72_vlrliq) {

              $oStdDadosNota->nTotalDesconto = $oStdDadosNota->e72_vlrliq;
              $nDescontoSaldo               -= $oStdDadosNota->e72_vlrliq;
            } else {
              $oStdDadosNota->nTotalDesconto = $nDescontoSaldo;
              $nDescontoSaldo                = 0;
            }

            $oNota->aItens[] = $oStdDadosNota;
          }
        }

        $oOrdemPagamento->desconto($oNota, $oParam->nValorEstornar, $oParam->sHistorico);
      }

      $clempempenho = new cl_empempenho;
      $controlaDivida = $clempempenho->getControlaDividaParam(db_getsession("DB_anousu"));
      if ($controlaDivida == true) {
          
        $clempelemento = new cl_empelemento;
        $where = "empempenho.e60_numemp = '{$oParam->empenho}' ";
        $result = $clempelemento->sql_record($clempelemento->sql_query(null, null, "substr(o56_elemento,2,2) as elemento ,e60_codemp||'/'||e60_anousu as numempenho ", "e64_codele",$where));  
                
        if($clempelemento->numrows > 0){
          $oResult = db_utils::fieldsMemory($result,0);
        }

        if ($oResult->elemento == 32 || $oResult->elemento == 46) {
          $sDataMovimento = App\Support\String\DateFormatter::convertDateFormatBRToISO($oParam->dataLancamento);
          $sSqlConsultaFimPeriodoContabil = "SELECT * FROM condataconf WHERE c99_anousu = ".db_getsession('DB_anousu')." and c99_instit = ".db_getsession('DB_instit');
          $rsConsultaFimPeriodoContabil   = db_query($sSqlConsultaFimPeriodoContabil);
          if (pg_num_rows($rsConsultaFimPeriodoContabil) > 0) {
            $oFimPeriodoContabil = db_utils::fieldsMemory($rsConsultaFimPeriodoContabil, 0);
                
            if ($oFimPeriodoContabil->c99_data != '' && db_strtotime($sDataMovimento) <= db_strtotime($oFimPeriodoContabil->c99_data)) {                
              $erro = true;
            }
          }
           
          if (!$erro) {
            $dtPagamento    = App\Support\String\DateFormatter::convertDateFormatBRToISO($oParam->dataLancamento);
              
            $clsaltes = new cl_saltes;
            $where    = " saltes.k13_conta = {$oParam->iConta }";
            $sqlsaltes = $clsaltes->sql_query_anousu(null,"db83_codigoopcredito",null,$where);
            $rsSaltes  = $clsaltes->sql_record($sqlsaltes);
            if ($clsaltes->numrows > 0) {
              $oDadosSaltes = db_utils::fieldsMemory($rsSaltes, 0);
            } 

            $justificativa = "Estorno do Pagamento da OP ($oParam->iNota) do Empenho ($oResult->numempenho)";
                    
            $clMovimentacao = new cl_movimentacaodedivida();
            $clMovimentacao->op02_operacaodecredito = $oDadosSaltes->db83_codigoopcredito;
            $clMovimentacao->op02_movimentacao      = 5;
            $clMovimentacao->op02_tipo              = $oResult->elemento == 46? 1 : 2;
            $clMovimentacao->op02_data              = $dtPagamento;
            $clMovimentacao->op02_justificativa     = $justificativa;
            $clMovimentacao->op02_valor             = $oParam->nValorEstornar;
            $clMovimentacao->op02_movautomatica     = 't';
            $clMovimentacao->op02_codigoplanilha    = $oParam->iCodMov;
            $clMovimentacao->incluir();
  
            if ($clMovimentacao->erro_status == "0"){
              $oRetorno->status = 2;
              $oRetorno->message = "Erro ao incluir movimentação automática na Dívida Consolidada.";
              throw new Exception($oRetorno->message);
            } 
          } else {
  
            $oRetorno->status = 2;
            $oRetorno->message = "Não foi possível alterar a movimentação automática na Dívida Consolidada.<br> A data é inferior à data de encerramento do período contábil.";
            throw new Exception($oRetorno->message);
          }
        } 
      }

      //$oOrdemPagamento->estornarOrdem();
      //$oRetorno->aAutenticacoes[] = $oAutentica;
      db_fim_transacao(false);

    }
    catch (Exception $eErro) {

      $oRetorno->message = urlencode($eErro->getMessage());
      $oRetorno->status  = 2;
      db_fim_transacao(true);

    }
    echo $oJson->encode($oRetorno);
    break;

    case "Autenticar" :

    $oRetorno = new stdClass();
    $oRetorno->status         = 1;
    $oRetorno->message        = "";

    require_once 'model/impressaoAutenticacao.php';
    try {
      $oImpressao = new impressaoAutenticacao($oParam->sString);
      $oModelo = $oImpressao->getModelo();
      $oModelo->imprimir();
    }catch (Exception $eErroAutenticacao){
      $oRetorno->status  = 2;
      $oRetorno->message = urlEncode($eErroAutenticacao->getMessage());
    }

    $oRetorno->sAutenticacao = urlEncode($oParam->sString);
    echo $oJson->encode($oRetorno);

    /*
    $fd = @fsockopen(db_getsession('DB_ip'),4444);
    if ($fd) {
     fputs($fd, chr(15)."{$oParam->sString}".chr(18).chr(10).chr(13));
     $oRetorno->sAutenticacao = urlEncode($oParam->sString);
   } else {
      $oRetorno->status         = 2;
      $oRetorno->message        = urlencode("Não foi possí­vel encontrar Impressora");
      $oRetorno->sAutenticacao = urlEncode($oParam->sString);
   }
   echo $oJson->encode($oRetorno);
   if ($fd) {
    fclose($fd);
  } */

  break;

    case "getDados":
                    
      $conlancamService = new ConlancamService;
      
      $iCodOrdem = $oParam->iCodOrd == '' ? 0 : $oParam->iCodOrd;

      $conlancamRetorno = $conlancamService->buscarPagamentosParaExclusao($iCodOrdem);
      
      if ($conlancamRetorno['status']) {
        $oRetorno->status = 200;
        $oRetorno->aPagamentos = $conlancamRetorno['dados'];
      } else {
        $oRetorno->status = 400;
        $oRetorno->message = mb_convert_encoding($conlancamRetorno['message'], 'UTF-8','ISO-8859-1');
      }

      echo $oJson->encode($oRetorno);
    break;

    case 'excluirPagamentos':

      $iAnoUsu = db_getsession('DB_anousu');

      $empordService            = new EmpordService;
      $empageService            = new EmpageService;
      $pagordemService          = new PagordemService;
      $conlancamService         = new ConlancamService;
      $empagemovService         = new EmpagemovService;
      $pcforneconService        = new PcforneconService;
      $empagemovcontaService    = new EmpagemovcontaService;
      $condataconfRepository    = new CondataconfRepository;
      $retencaoreceitasService  = new RetencaoreceitasService;
      $retencaoempagemovService = new RetencaoempagemovService;

      try {
        
        $iCodord     = $oParam->codord;
        $aPagamentos = $oParam->lancamentosPagamento;
        $aEstornos   = $oParam->lancamentosEstorno;
        
        $sLancamentosPagamento = implode(',', $aPagamentos);
        $sLancamentosExtorno   = implode(',', $aEstornos);
        $sPagamentos           = implode(',', array_diff($aPagamentos, $aEstornos));
        $sLancamentos          = trim(implode(',', array_merge(array_diff($aPagamentos, $aEstornos), $aEstornos)), ',');

        $aTipoEmpRetorno = $pagordemService->verificarSePrestacaoContas($iCodord);
        
        if($aTipoEmpRetorno['status'] && $aTipoEmpRetorno['dados'][0]->tipo === 4){
          throw new \Exception('Empenho classificado no tipo de evento PRESTAÇÃO DE CONTAS. A exclusão não poderá ser efetuada!');
        }

        $aLancamentosRetorno = $conlancamService->buscarDataMaisAntigaEntreLancamentos($sLancamentosPagamento);	
        
        if (!$aLancamentosRetorno['status']) {
          throw new \Exception('Não foi possivel verificar a data de lançamento.');
        }

        $dataPeriodoContabil = $condataconfRepository->getEncerramentoPatrimonial(db_getsession('DB_anousu'), db_getsession('DB_instit'), ['c99_data'])->c99_data;
        
        if ($dataPeriodoContabil >= $aLancamentosRetorno['dados'][0]->data) {
          throw new \Exception('Há Lançamentos selecionados com data anterior a data de encerramento Contabil!');
        }   

        if ($sLancamentosExtorno !== "") {
          $aVerificaRetorno = $conlancamService->verificarLancamentosParaExclusao($sLancamentosPagamento, $aPagamentos);
          if (!$aVerificaRetorno['status']) {
            throw new \Exception("Erro na exclusão! Não é possível excluir um pagamento com retenção estornado, o pagamento da retenção deve ser excluído primeiro ou junto do valor principal!!\nVerifique os lançamentos selecionados.");
          }
        }

        DB::beginTransaction();

        $aMovimentosRetorno = $conlancamService->excluirPagamento($sPagamentos, $sLancamentos, $iAnoUsu);
        // dd($aMovimentosRetorno);
        if (!$aMovimentosRetorno['status']) throw new \Exception('Dados não encontrados!');

          /**
           *  Trata todos os movimentos excluidos
          */
            foreach ($aMovimentosRetorno['dados'] as $oMovimento) {
              if (!isset($oMovimento->movimento)) {
                $empagemovService->excluiMovimentoTodasTabelas(null, $oMovimento->conta, $oMovimento->emp ,$oMovimento->data, $oMovimento->op, $oMovimento->valor);
                continue;
              }

              $aRetencoesRetorno = $retencaoempagemovService->buscarPorMovimentoEValor($oMovimento->movimento, $oMovimento->valor_excluido);

              if(!$aRetencoesRetorno['status']) throw new \Exception('Houve um erro ao processar retenções.');

              if(count($aRetencoesRetorno['dados']) > 0){

                $aRetencoesReceitasRetorno = $retencaoempagemovService->buscarPorMovimentoEValor($oMovimento->movimento);

                foreach($aRetencoesReceitasRetorno['dados'] as $retencao){

                  $dados = [
                    'recolhido' => false
                  ];

                  $aRetencaoRetorno = $retencaoreceitasService->atualizar($retencao->retencao, $dados);

                  if(!$aRetencaoRetorno['status']){
                    throw new \Exception('Houve um erro ao processar retenções.');
                  }
                }
              }

              if ($oMovimento->valor_excluido == $oMovimento->valor_mov) {
                
                $empagemovService->excluiMovimentoTodasTabelas($oMovimento->movimento);
                
                $val = $oMovimento->valor_mov;
              } else if ($oMovimento->configurado !== null && $oMovimento->valor_mov == 0) {

                $empagemovService->excluiMovimentoTodasTabelas($oMovimento->movimento);
                
                $val = $oMovimento->valor_excluido;
              } else {
                $iSaldo = $oMovimento->valor_mov - $oMovimento->valor_excluido;

                $lEstornoCompleto = array_filter($aMovimentosRetorno['dados'], function($movimento) use ($iSaldo) {
                  return (float)$movimento->c70_valor == $iSaldo;
                }); 

                if (empty($lEstornoCompleto)) {
                  
                  $val = $oMovimento->valor_excluido;
  
                  $dados = [
                    'valor' => $iSaldo
                  ];
                  
                  $empagemovService->atualizar($oMovimento->movimento, $dados);
                }
              }
              // dd(1);
              if($oMovimento->estorno !== null) continue;
              
              /**
               * Inclui na tabela empagemov					  
               */
              $aEmpagemovRetorno = $empagemovService->buscarConsemp($iCodord);

              if(!$aEmpagemovRetorno['status']) throw new \Exception('Houve um erro ao processar movimento.');

              if (count($aEmpagemovRetorno['dados']) > 0) {
                $iMovimento = $aEmpagemovRetorno['dados'][0]->movimento;
                $iMovValor = $aEmpagemovRetorno['dados'][0]->valor;

                $dados = [
                  'codmov' => $iMovimento,
                  'valor' => $val + $iMovValor
                ];

                $empagemovService->atualizar($iMovimento, $dados);

              } else {
                /**
                 * INCLUIR A AGENDA
                 */

                $aPagordemRetorno = $pagordemService->buscarOrdemNaoZerada($iCodord, db_getsession("DB_instit"));

                if(!$aPagordemRetorno['status']) throw new \Exception('Houve um erro ao processar agenda.');

                $aAgendaRetorno = $empageService->buscarPorDataEInstit($aPagordemRetorno['dados'][0]->dataordem, db_getsession("DB_instit"));

                if(!$aAgendaRetorno['status']) throw new \Exception('Houve um erro ao processar agenda.');

                /**
                 * caso não exista agenda para a data, será criada uma nova
                */					
                if(count($aAgendaRetorno['dados']) === 0){
                  $dadosEmpage = [
                    'data' => $aPagordemRetorno['dados'][0]->dataordem,
                    'instit' => db_getsession("DB_instit")
                  ];
                  
                  $aAgendaRetorno = $empageService->inserirEmTransaction($dadosEmpage);
                  
                  if(!$aAgendaRetorno['status']) throw new \Exception('Houve um erro ao processar agenda.');

                  $e80_codage = $aAgendaRetorno['dados'][0]->codage;

                } else if(count($aAgendaRetorno['dados']) > 0) {
                  $e80_codage = $aAgendaRetorno['dados'][0]->agenda;
                }

                $dados = [
                  'codage' => $e80_codage,
                  'numemp' => $aPagordemRetorno['dados'][0]->empenho,
                  'valor'  => $val
                ];

                $aEmpagemovRetorno = $empagemovService->inserirEmTransaction($dados);

                if(!$aEmpagemovRetorno['status']) throw new \Exception('Houve um erro ao processar agenda.');

                $iMovimento = $aEmpagemovRetorno['dados']->codmov;

                //inclui contas dos fornecedores tabela empagemovconta

                $aFornecedoresRetorno = $pcforneconService->buscarPorEmpenho($aPagordemRetorno['dados'][0]->empenho);

                if(!$aFornecedoresRetorno['status']) throw new \Exception('Houve um erro ao processar fornecedores.');

                if(count($aFornecedoresRetorno['dados']) > 0){

                  $dados = [
                    'codmov' => $iMovimento,
                    'contabanco' => $aFornecedoresRetorno['dados'][0]->contabanco
                  ];

                  $aEmpagemovcontaRetorno = $empagemovcontaService->inserirEmTransaction($dados);

                  if(!$aEmpagemovcontaRetorno['status']) throw new \Exception('Houve um erro ao processar conta.');

                }

                //inclui na tabela empord

                $dados = [
                  'codord' => $iCodord,
                  'codmov' => $iMovimento
                ];
                $aEmpordRetorno = $empordService->inserirEmTransaction($dados);
                
                if(!$aEmpordRetorno['status']) throw new \Exception('Houve um erro ao processar vinculo entre movimento e OP.');
              }

              if (count($aRetencoesReceitasRetorno['dados']) > 0) {
                foreach($aRetencoesReceitasRetorno['dados'] as $oRetencao){
                  $aDados = [
                    'empagemov' => $iMovimento,
                    'principal' => true,
                    'retencaoreceitas' => $oRetencao->retencao,
                  ];

                  $retencaoempagemovRetorno = $retencaoempagemovService->inserirOuAtualizar($aDados);

                  if(!$retencaoempagemovRetorno['status']) throw new \Exception('Houve um erro ao processar vinculo entre movimento e retenção.');
                }
              }
            }
          DB::commit();
          $oRetorno->status = 200;
          $oRetorno->message = mb_convert_encoding('Pagamentos excluídos com sucesso!', 'UTF-8', 'ISO-8859-1');
      } catch (Exception $erro) {
        DB::rollback();
        $oRetorno->status = 400;
        $erro = $erro->getMessage();
        $oRetorno->message = mb_convert_encoding("Erro na exclusão!\n".$erro, 'UTF-8', 'ISO-8859-1');
      }

      echo $oJson->encode($oRetorno);

    break;
}
