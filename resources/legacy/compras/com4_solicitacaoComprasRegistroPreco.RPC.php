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
use App\Repositories\Configuracoes\DbhistandamentosolicitacaoRepository;

require_once("libs/db_stdlib.php");
require_once("std/db_stdClass.php");
require_once("model/aberturaRegistroPreco.model.php");
require_once("model/estimativaRegistroPreco.model.php");
require_once("model/compilacaoRegistroPreco.model.php");
require_once("model/ItemEstimativa.model.php");
require_once("libs/db_utils.php");
require_once("libs/db_conecta.php");
require_once("libs/db_sessoes.php");
require_once("dbforms/db_funcoes.php");
require_once("libs/JSON.php");

$oJson             = new services_json();
$oParam            = $oJson->decode(db_stdClass::db_stripTagsJson(str_replace("\\", "", $_POST["json"])));
$oRetorno          = new stdClass();
$oRetorno->status  = 1;
$oRetorno->message = '';
$oRetorno->erro    = false;
$DbhistandamentosolicitacaoRepository = new DbhistandamentosolicitacaoRepository();

switch ($oParam->exec) {

    /*
	 * case para gerar um arquivo CSV de uma estimativa de registro de preço
	 */
  case 'gerarestimativaCSV':

    $iAbertura      = $oParam->iAbertura;
    $sArquivo       = "tmp/abertura_{$iAbertura}.csv";
    $aDepartamentos = array();

    try {

      $oAbertura            = new aberturaRegistroPreco($iAbertura);
      $aItensAbertura       = $oAbertura->getItens();
      $aEstimativas         = $oAbertura->getEstimativas();
      $aCodigoDepartamentos = array();

      $aHeaderArquivo       = array(0 => "RESUMO DAS ESTIMATIVAS - ABERTURA REGISTRO DE PREÇO {$iAbertura} ");


      //Define objeto standart para representar a abertura com suas estimativas
      $oAbertura                              = new stdClass();
      $oAbertura->aItens                     = array();
      $oAbertura->aDepartamentosEstimativas = array();

      // percorre as estimativas de cada departamento
      foreach ($aEstimativas as $oEstimativa) {

        $aItensEstimativa                                     = $oEstimativa->getItens();
        $iDepartamento                                        = $oEstimativa->getCodigoDepartamento();
        $oDepartamento                                        = new DBDepartamento($iDepartamento);
        $sDepartamento                                        = $oDepartamento->getNomeDepartamento();
        $oAbertura->aDepartamentosEstimativas[$iDepartamento] = $sDepartamento;
        $aCodigoDepartamentos[$iDepartamento]                 = 0;
        $iQuantidadeItem = 0;

        //Totaliza as quantidades de cada item, por departamento
        foreach ($aItensEstimativa as $oItemEstimativa) {

          $sIndice = $oItemEstimativa->getOrdem() . "|" . $oItemEstimativa->getCodigoMaterial();
          if (empty($oAbertura->aItens[$sIndice])) {

            $oStdItemAbertura                  = new stdClass();
            if ($oItemEstimativa->reservado == 't')
              $oStdItemAbertura->sDescricao      = '[ITEM ME/EPP] ' . urldecode($oItemEstimativa->getDescricaoMaterial());
            else
              $oStdItemAbertura->sDescricao      = urldecode($oItemEstimativa->getDescricaoMaterial());

            $oStdItemAbertura->aDepartamentos  = array();
            $oStdItemAbertura->iTotal          = 0;
            $oAbertura->aItens[$sIndice] =  $oStdItemAbertura;
          }

          $oAbertura->aItens[$sIndice]->aDepartamentos[$iDepartamento] = $oItemEstimativa->getQuantidade();
          $oAbertura->aItens[$sIndice]->iTotal                        += $oItemEstimativa->getQuantidade();
        }
      }

      /**
       * Monta csv
       */
      $fArquivo            = fopen($sArquivo, "w");
      $aDepartamentos      = $oAbertura->aDepartamentosEstimativas;
      $aDepartamentos['0'] = "";
      $aDepartamentos[]     = "TOTAL";
      ksort($aDepartamentos);
      fputcsv($fArquivo, $aHeaderArquivo, ";");
      fputcsv($fArquivo, $aDepartamentos, ";");

      foreach ($oAbertura->aItens as $oItem) {

        $sDescricao            = $oItem->sDescricao;
        $aQuantidades          = $oItem->aDepartamentos + $aCodigoDepartamentos;
        $aLinha                = array();
        $aLinha[]              = $sDescricao;
        ksort($aQuantidades);
        $aLinha               += $aQuantidades;
        $aLinha[]              = $oItem->iTotal;
        fputcsv($fArquivo, $aLinha, ";");
      }
      fclose($fArquivo);
      $oRetorno->sArquivo = $sArquivo;
    } catch (Exception $eErro) {

      db_fim_transacao(true);
      $oRetorno->message = urlencode($eErro->getMessage());
      $oRetorno->status  = 2;
    }

    break;


  case "salvarCompilacao":

    db_inicio_transacao();
    try {

      if (isset($_SESSION["oSolicita"]) && $_SESSION["oSolicita"] instanceof compilacaoRegistroPreco) {
        $oEstimativa = $_SESSION["oSolicita"];
      } else {
        $oSolicita = new compilacaoRegistroPreco();
      }

      $oSolicita->validaEstimativasStatus($oParam->iAbertura);

      $oSolicita->setLiberado($oParam->liberado);
      $oSolicita->setResumo(addslashes(utf8_decode($oParam->resumo)));
      $oSolicita->setDataInicio($oParam->datainicio);
      $oSolicita->setDataTermino($oParam->datatermino);
      $oSolicita->setCodigoAbertura($oParam->iAbertura);
      $oSolicita->save();
      $oRetorno->iCodigoSolicita = $oSolicita->getCodigoSolicitacao();

      $aEstimativas = 'pegar as estimativas vinculadas';
      //update na db150_solicitacaoorigem para compilacao

      $aAndamentoSolicitacao = [];
      $aAndamentoSolicitacao['db150_documento'] = $oSolicita->getCodigoSolicitacao();
      $aAndamentoSolicitacao['db150_tipodocumento'] = 1;
      $aAndamentoSolicitacao['db150_descricao'] = 'Compilação de Registro de Preços n° '.$oSolicita->getCodigoSolicitacao().' Incluída.';
      $aAndamentoSolicitacao['db150_usuario'] = db_getsession("DB_id_usuario");
      $aAndamentoSolicitacao['db150_data'] = date('Y-m-d');
      $aAndamentoSolicitacao['db150_hora']    = date("H:i:s");
      $aAndamentoSolicitacao['db150_departamento'] = db_getsession("DB_coddepto");
      $aAndamentoSolicitacao['db150_solicitacaoorigem'] = $oSolicita->getCodigoSolicitacao();
      $aAndamentoSolicitacao['db150_ultimoandamento'] = ' - ';
      $DbhistandamentosolicitacaoRepository->insert($aAndamentoSolicitacao);

      $_SESSION["oSolicita"] = $oSolicita;
      $aItens = $oSolicita->getItens();

      foreach ($aItens as $iIndice => $oItem) {

        if ($oRetorno->itens) {
          $itemIncluido = false;
          foreach ($oRetorno->itens as $key => $item) {
            if ($item->codigoitem == $oItem->getCodigoMaterial()) {
              $oRetorno->itens[$key]->quantidade += $oItem->getQuantidade();
              $oRetorno->itens[$key]->qtdemax += $oItem->getQuantidadeMaxima();
              $itemIncluido = true;
            }
          }

          if ($itemIncluido) {
            continue;
          }
        }

        $oItemRetono = new stdClass;
        $oItemRetono->codigoitem     = $oItem->getCodigoMaterial();
        $oItemRetono->descricaoitem  = $oItem->getDescricaoMaterial();
        $oItemRetono->quantidade     = $oItem->getQuantidade();
        $oItemRetono->quantidadeunid = $oItem->getQuantidadeUnidade();
        $oItemRetono->qtdemin        = $oItem->getQuantidadeMinima();
        $oItemRetono->qtdemax        = $oItem->getQuantidadeMaxima();
        $oItemRetono->automatico     = $oItem->isAutomatico();
        $oItemRetono->resumo         = $oItem->getResumo();
        $oItemRetono->justificativa  = $oItem->getJustificativa();
        $oItemRetono->prazo          = $oItem->getPrazos();
        $oItemRetono->pagamento      = $oItem->getPagamento();
        $oItemRetono->unidade        = $oItem->getUnidade();
        $oItemRetono->indice         = $iIndice;
        $oItemRetono->ativo          = $oItem->isAtivo();
        $oRetorno->itens[] = $oItemRetono;
      }
      db_fim_transacao(false);
    } catch (Exception $eErro) {

      db_fim_transacao(true);
      $oRetorno->message = db_utils::convertToUtf8($eErro->getMessage());
      $oRetorno->status  = 2;
    }
    break;


    break;
  case "salvarItensAbertura":
    try {

      db_inicio_transacao();
      $oSolicita = $_SESSION["oSolicita"];
      $oItens    = $oSolicita->getItens();
      foreach ($oParam->aItens as $oItemSolicitacao) {

        if (isset($oItens[$oItemSolicitacao->iIndice])) {
          $oItens[$oItemSolicitacao->iIndice]->setAtivo($oItemSolicitacao->lAtivo);
        }
      }
      $oSolicita->save();
      db_fim_transacao(false);
    } catch (Exception $eErro) {

      db_fim_transacao(true);
      $oRetorno->status  = 2;
      $oRetorno->message = urlencode($eErro->getMessage());
    }
    break;

  case "clearSession":

    unset($_SESSION["oSolicita"]);
    break;

  case "pesquisarAbertura":

    try {

      $oSolicita             = new compilacaoRegistroPreco($oParam->iSolicitacao);
      $_SESSION["oSolicita"] = $oSolicita;
      $aitens = $oSolicita->getItens();
      foreach ($aitens as $iIndice => $oItem) {

        if ($oRetorno->itens) {
          $itemIncluido = false;
          foreach ($oRetorno->itens as $key => $item) {
            if ($item->codigoitem == $oItem->getCodigoMaterial()) {
              $oRetorno->itens[$key]->quantidade += $oItem->getQuantidade();
              $oRetorno->itens[$key]->qtdemax += $oItem->getQuantidadeMaxima();
              $itemIncluido = true;
            }
          }

          if ($itemIncluido) {
            continue;
          }
        }

        $oItemRetono = new stdClass;
        $oItemRetono->codigoitem     = $oItem->getCodigoMaterial();
        $oItemRetono->descricaoitem  = $oItem->getDescricaoMaterial();
        $oItemRetono->quantidade     = $oItem->getQuantidade();
        $oItemRetono->quantidadeunid = $oItem->getQuantidadeUnidade();
        $oItemRetono->qtdemin        = $oItem->getQuantidadeMinima();
        $oItemRetono->qtdemax        = $oItem->getQuantidadeMaxima();
        $oItemRetono->automatico     = $oItem->isAutomatico();
        $oItemRetono->resumo         = $oItem->getResumo();
        $oItemRetono->justificativa  = $oItem->getJustificativa();
        $oItemRetono->prazo          = $oItem->getPrazos();
        $oItemRetono->valor_unitario = $oItem->getValorUnitario();
        $oItemRetono->valor_total    = $oItem->getValorTotal();
        $oItemRetono->pagamento      = $oItem->getPagamento();
        $oItemRetono->unidade        = $oItem->getUnidade();
        $oItemRetono->indice         = $iIndice;
        $oItemRetono->ativo          = $oItem->isAtivo();
        $oRetorno->itens[] = $oItemRetono;
      }
      $oRetorno->datainicio     = db_formatar($oSolicita->getDataInicio(), "d");
      $oRetorno->datatermino    = db_formatar($oSolicita->getDataTermino(), "d");
      $oRetorno->liberado       = $oSolicita->isLiberado();
      $oRetorno->resumo         = urlencode($oSolicita->getResumo());
      $oRetorno->formacontrole  = $oSolicita->getFormaDeControle();
      $oRetorno->codigoabertura = $oSolicita->getCodigoAbertura();
      $oRetorno->solicitacao    = $oSolicita->getCodigoSolicitacao();
    } catch (Exception $eErro) {

      $oRetorno->status  = 2;
      $oRetorno->message = urlencode($eErro->getMessage());
    }
    break;

    break;

  case "salvarItensValor":

    try {

      db_inicio_transacao();
      $oSolicita = $_SESSION["oSolicita"];
      $aitens = $oSolicita->getItens();
      if (isset($aitens[$oParam->iIndice])) {
        if ($oParam->iTipo == 1) {
          $aitens[$oParam->iIndice]->setQuantidadeMinima($oParam->quantidade);
        } else {
          $aitens[$oParam->iIndice]->setQuantidadeMaxima($oParam->quantidade);
        }
      }
      db_fim_transacao(true);
    } catch (Exception $eErro) {
      db_fim_transacao(true);
    }
    break;

  case "alterarItem":

    try {

      $oSolicita =  $_SESSION["oSolicita"];
      $aItens    = $oSolicita->getItens();
      $oItem     = $aItens[$oParam->iIndice];
      if (!$oItem->isAutomatico()) {

        $oItem->setResumo(utf8_decode(urldecode($oParam->sResumo)));
        $oItem->setJustificativa(utf8_decode(urldecode($oParam->sJustificativa)));
        $oItem->setPagamento(utf8_decode(urldecode($oParam->sPgto)));
        $oItem->setPrazos(utf8_decode(urldecode($oParam->sPrazo)));
        $oItem->setUnidade($oParam->iUnidade);
        $oItem->setQuantidadeUnidade($oParam->nQuantUnidade);
        $aitens = $oSolicita->getItens();
      }
      foreach ($aitens as $iIndice => $oItem) {

        $oItemRetono = new stdClass;
        $oItemRetono->codigoitem     = $oItem->getCodigoMaterial();
        $oItemRetono->descricaoitem  = $oItem->getDescricaoMaterial();
        $oItemRetono->quantidade     = $oItem->getQuantidade();
        $oItemRetono->quantidadeunid = $oItem->getQuantidadeUnidade();
        $oItemRetono->qtdemin        = $oItem->getQuantidadeMinima();
        $oItemRetono->qtdemax        = $oItem->getQuantidadeMaxima();
        $oItemRetono->automatico     = $oItem->isAutomatico();
        $oItemRetono->resumo         = $oItem->getResumo();
        $oItemRetono->justificativa  = $oItem->getJustificativa();
        $oItemRetono->prazo          = $oItem->getPrazos();
        $oItemRetono->pagamento      = $oItem->getPagamento();
        $oItemRetono->unidade        = $oItem->getUnidade();
        $oItemRetono->indice         = $iIndice;
        $oItemRetono->ativo          = $oItem->isAtivo();
        $oRetorno->itens[] = $oItemRetono;
      }
    } catch (Exception $eErro) {

      $oRetorno->status  = 2;
      $oRetorno->message = urlencode($eErro->getMessage());
    }

    break;

  case 'geraProcessoCompras':

    $oSolicita =  $_SESSION["oSolicita"];
    try {

      $criterio = null;
      if (isset($oParam->criterioadj)) {
        $criterio = $oParam->criterioadj;
      }
      db_inicio_transacao();
      $oSolicita->toProcessoCompra($criterio,$oParam->tipoProcesso);
      $oRetorno->iProcessoCompras = $oSolicita->getProcessodeCompras();

      $aAndamentoSolicitacao = [];
      $aAndamentoSolicitacao['db150_documento'] = $oSolicita->getProcessodeCompras();
      $aAndamentoSolicitacao['db150_tipodocumento'] = 2;
      $aAndamentoSolicitacao['db150_descricao'] = 'Inclusão do Processo de Compras n° '.$oSolicita->getProcessodeCompras();
      $aAndamentoSolicitacao['db150_usuario'] = db_getsession("DB_id_usuario");
      $aAndamentoSolicitacao['db150_data'] = date('Y-m-d');
      $aAndamentoSolicitacao['db150_hora']    = date("H:i:s");
      $aAndamentoSolicitacao['db150_departamento'] = db_getsession("DB_coddepto");
      $aAndamentoSolicitacao['db150_solicitacaoorigem'] = $oSolicita->getCodigoSolicitacao();;
      $aAndamentoSolicitacao['db150_ultimoandamento'] = ' - ';

      $DbhistandamentosolicitacaoRepository->insert($aAndamentoSolicitacao);

      db_fim_transacao(false);
    } catch (Exception $eErro) {

      db_fim_transacao(true);
      $oRetorno->status  = 2;
      $oRetorno->message = urlencode($eErro->getMessage());
    }
    break;

  case 'cancelaProcessoCompras':

    $oSolicita =  $_SESSION["oSolicita"];
    try {

      db_inicio_transacao();
      $oSolicita->cancelarProcessoCompras();

      $DbhistandamentosolicitacaoRepository = new DbhistandamentosolicitacaoRepository();
      $aAndamentos =  $DbhistandamentosolicitacaoRepository->getAndamentoOnSolicitacaoOrigem($oSolicita->getCodigoSolicitacao(),2);

      foreach($aAndamentos as $aAndamento){
          $DbhistandamentosolicitacaoRepository->excluir($aAndamento->db150_sequencial);
      }

      db_fim_transacao(false);
    } catch (Exception $eErro) {

      db_fim_transacao(true);
      $oRetorno->status  = 2;
      $oRetorno->message = urlencode($eErro->getMessage());
    }
    break;

  case 'anularAberturaRegistroPreco':

    try {

      db_inicio_transacao();

      $sMotivo   = db_stdClass::db_stripTagsJson($oParam->sMotivo);

      $oSolicita = new aberturaRegistroPreco($oParam->iCodigoSolicitacao);
      $oSolicita->anular($sMotivo);

      $DbhistandamentosolicitacaoRepository = new DbhistandamentosolicitacaoRepository();
      $DbhistandamentosolicitacaoRepository->excluirByDocumento($oParam->iCodigoSolicitacao);

      db_fim_transacao(false);
    } catch (Exception $eErro) {

      db_fim_transacao(true);
      $oRetorno->status = 2;
      $oRetorno->message = urlencode($eErro->getMessage());
    }


    break;

  case 'anularEstimativaRegistroPreco':

    try {

      db_inicio_transacao();

      $sMotivo   = db_stdClass::db_stripTagsJson($oParam->sMotivo);

      $oSolicita = new estimativaRegistroPreco($oParam->iCodigoSolicitacao);
      $oResult = $oSolicita->anular($sMotivo);

      $aAndamentoSolicitacao = [];
      $aAndamentoSolicitacao['db150_documento'] = $oParam->iCodigoSolicitacao;
      $aAndamentoSolicitacao['db150_tipodocumento'] = 1;
      $aAndamentoSolicitacao['db150_descricao'] = 'Estimativa de Registro de Preços n° '.$oParam->iCodigoSolicitacao.' anulada.';
      $aAndamentoSolicitacao['db150_usuario'] = db_getsession("DB_id_usuario");
      $aAndamentoSolicitacao['db150_data'] = date('Y-m-d');
      $aAndamentoSolicitacao['db150_hora']    = date("H:i:s");
      $aAndamentoSolicitacao['db150_departamento'] = db_getsession("DB_coddepto");
      $aAndamentoSolicitacao['db150_solicitacaoorigem'] = $oParam->iCodigoSolicitacao;
      $aAndamentoSolicitacao['db150_ultimoandamento'] = ' - ';
      $DbhistandamentosolicitacaoRepository->insert($aAndamentoSolicitacao);

      db_fim_transacao(false);

      if(is_string($oResult)){
        $oRetorno->message = $oResult;
      } else {
        $oRetorno->message = db_utils::convertToUtf8("Anulação efetuada com sucesso.");
      }

    } catch (Exception $eErro) {

      db_fim_transacao(true);
      $oRetorno->status = 2;
      $oRetorno->message = urlencode($eErro->getMessage());
    }


    break;

  case 'anularCompilacaoRegistroPreco':

    try {

      db_inicio_transacao();

      $sMotivo   = db_stdClass::db_stripTagsJson($oParam->sMotivo);

      $oSolicita = new compilacaoRegistroPreco($oParam->iCodigoSolicitacao);
      $oSolicita->anular($sMotivo);

      $DbhistandamentosolicitacaoRepository = new DbhistandamentosolicitacaoRepository();
      $DbhistandamentosolicitacaoRepository->excluirByDocumento($oParam->iCodigoSolicitacao);

      db_fim_transacao(false);
    } catch (Exception $eErro) {

      db_fim_transacao(true);
      $oRetorno->status  = 2;
      $oRetorno->message = urlencode($eErro->getMessage());
    }


    break;

  case 'consAberturaDetalhes':

    $aDados = false;

    $oRetorno->detalhe = $oParam->detalhe;
    $adados  = array();
    if ($oParam->detalhe == 'estimativa') {

      $oConsulta = new aberturaRegistroPreco($oParam->pc10_numero);
      $aDados    = $oConsulta->getEstimativas();

      foreach ($aDados as $oEstimativa) {

        if (!empty($oParam->apenasativas) && $oParam->apenasativas) {
          if ($oEstimativa->isAnulada()) {
            continue;
          }
        }
        $oEst = new stdClass();

        $oEst->codigo        = $oEstimativa->getCodigoSolicitacao();
        $oEst->emissao       = $oEstimativa->getDataSolicitacao();
        $oEst->anulacao      = $oEstimativa->getDataAnulacao();
        $oEst->departamento  = $oEstimativa->getDepartamento() . "-" . urlencode($oEstimativa->getDescricaoDepartamento());
        $oInstituicao        = new Instituicao($oEstimativa->getCodigoInstituicao());
        $oEst->sInstituicao  = $oInstituicao->getSequencial() . "-" . urlencode($oInstituicao->getDescricao());
        $adados[]            = $oEst;
      }

      //print_r($aDados);
    } else if ($oParam->detalhe == 'compilacao') {

      $oConsulta = new aberturaRegistroPreco($oParam->pc10_numero);
      $aDados    = $oConsulta->getCompilacoes();
      foreach ($aDados as $oCompilacao) {

        $oComp = new stdClass();

        $oComp->codigo           = $oCompilacao->getCodigoSolicitacao();
        $oComp->emissao          = $oCompilacao->getDataSolicitacao();
        $oComp->datainicial      = $oCompilacao->getDataInicio();
        $oComp->datafinal        = $oCompilacao->getDataTermino();
        $oComp->datacancelamento = $oCompilacao->getDataAnulacao();
        $oComp->departamento     = urlencode($oCompilacao->getDescricaoDepartamento());
        $oComp->processocompra   = $oCompilacao->getProcessodeCompras();
        $oComp->processamento    = urlencode($oComp->processocompra == null ? 'Não' : 'Sim');

        $adados[]             = $oComp;
      }
    } else if ($oParam->detalhe == 'itens') {

      $oConsulta               = new aberturaRegistroPreco($oParam->pc10_numero);
      $aDados                  = $oConsulta->getItens();
      $oRetorno->formacontrole = $oConsulta->getFormaDeControle();
      $oRetorno->resumo        = urlencode($oConsulta->getResumo());
      /**
       * Utilizamos este mesmo item para preencher os itens da compilação, quando a mesma é por valor.
       * O valor Unitário é o valor de referencia do registro de preço
       */
      foreach ($aDados as $oItemAbertura) {

        $oItem = new stdClass();

        $oItem->codigo         = $oItemAbertura->getCodigoMaterial();
        $oItem->material       = $oItemAbertura->getDescricaoMaterial();
        $oItem->resumo         = $oItemAbertura->getResumo();
        $oItem->ordem          = $oItemAbertura->getOrdem();
        $oItem->valor_unitario = $oItemAbertura->getValorUnitario();
        $oItem->unidade        = urlencode($oItemAbertura->getDadosUnidade()->m61_descr); //getUnidade();
        $adados[]             = $oItem;
      }
    } else if ($oParam->detalhe == "getItensEstimativa") {

      $oConsulta = new estimativaRegistroPreco($oParam->pc10_numero);
      $aDados    = $oConsulta->getItens();
      foreach ($aDados as $oIt) {

        $oItem = new stdClass();
        $oItem->iCodItemSol    = $oIt->getCodigoItemSolicitacao();
        $oItem->codigo         = $oIt->getCodigoMaterial();
        $oItem->material       = $oIt->getDescricaoMaterial();
        $oItem->resumo         = $oIt->getResumo();
        $oItem->unidade        = urlencode($oIt->getDadosUnidade()->m61_descr); //$oIt->getUnidade();
        $oItem->quantidade     = $oIt->getQuantidade();
        $oQtdDisponiveis       = $oIt->getMovimentacao();
        $oItem->iQtdSaldo      = $oQtdDisponiveis->saldo;
        $oItem->iQtdTotal      = $oQtdDisponiveis->quantidade;
        $oItem->iQtdCedida     = $oQtdDisponiveis->cedidas;
        $oItem->iQtdRecebida   = $oQtdDisponiveis->recebidas;
        $oItem->iQtdSolicitada = $oQtdDisponiveis->solicitada;
        $oItem->iQtdEmpenhada  = $oQtdDisponiveis->empenhada;
        $oItem->iQtdeExecedido = $oQtdDisponiveis->execedente;

        $adados[]             = $oItem;
      }
    } else if ($oParam->detalhe == "getItensCompilacao") {

      $oCompilacao             = new compilacaoRegistroPreco($oParam->pc10_numero);
      $aDados                  = $oCompilacao->getItens();
      $oRetorno->formacontrole = $oCompilacao->getFormaDeControle();
      foreach ($aDados as $oIt) {

        $oItem = new stdClass();
        $oItem->codigo        = $oIt->getCodigoMaterial();
        $oItem->material      = $oIt->getDescricaoMaterial();
        $oItem->resumo        = $oIt->getResumo();
        $oItem->unidade       = $oIt->getUnidade();
        $oItem->quantmax      = $oIt->getQuantidadeMaxima();
        $oItem->quantmin      = $oIt->getQuantidadeMinima();
        $oItem->valortotal    = $oIt->getValorTotal();
        $oDadosItem           = $oCompilacao->getFornecedorItem($oIt->getCodigoMaterial(), $oIt->getCodigoItemSolicitacao());
        $oItem->fornecedor    = $oDadosItem->codigocgm . "-" . $oDadosItem->vencedor;
        $oItem->valorunitario = $oDadosItem->valorunitario;
        $oItem->percentual    = $oDadosItem->percentualdesconto;
        $oItem->ativo         = $oIt->isAtivo();
        $oItem->automatico    = $oIt->isAutomatico();
        $adados[]             = $oItem;
      }
    }
    $oRetorno->dados = $adados;
    break;

    /**
     * Pega os dados dos itens cedidos a um departamento
     */
  case "getItensCedidos":

    $oItemEstimativa = new ItemEstimativa($oParam->iCodItemSol);
    $aDadosItemCede  = $oItemEstimativa->getCedenciasRealizadas();
    $oRetorno->aDados = $aDadosItemCede;

    break;

    /**
     * Pega os dados dos itens recebidos de um departamento
     */
  case "getItensRecebidos":

    $oItemEstimativa  = new ItemEstimativa($oParam->iCodItemSol);
    $aDadosItemRecebe = $oItemEstimativa->getCedenciasRecebidas();
    $oRetorno->aDados = $aDadosItemRecebe;

    break;

    /**
     * Pesquisa a quantidade restante do item da estimativa para o departamento logado
     */
  case "getQuantidadeRestanteItemEstimativa":

    $oRetorno->iQuantidadeRestante = 0;

    $sSqlItemEstimativa  = "select pc11_codigo";
    $sSqlItemEstimativa .= "  from solicitemvinculo";
    $sSqlItemEstimativa .= "       inner join solicitem on pc55_solicitempai = pc11_codigo";
    $sSqlItemEstimativa .= "       inner join solicita  on pc10_numero       = pc11_numero";
    $sSqlItemEstimativa .= "       left  join solicitaanulada on pc10_numero = pc67_solicita";
    $sSqlItemEstimativa .= " where pc10_depto = " . db_getsession("DB_coddepto");
    $sSqlItemEstimativa .= "   and pc55_solicitemfilho = {$oParam->iItemOrigem}";
    $sSqlItemEstimativa .= "   and pc67_solicita is null";
    $rsItemEstimativa    = db_query($sSqlItemEstimativa);

    /**
     * Nao encontrou item
     */
    if (!$rsItemEstimativa || pg_num_rows($rsItemEstimativa) == 0) {
      break;
    }

    $iCodigoItemEstimativa = db_utils::fieldsMemory($rsItemEstimativa, 0)->pc11_codigo;

    $oItemEstimativa = new ItemEstimativa($iCodigoItemEstimativa);
    $oSaldosItem     = $oItemEstimativa->getMovimentacao();

    $oRetorno->iQuantidadeRestante = $oSaldosItem->saldo;

    break;

  case "statusSolicitacao":
    $oSolicitacaoCompras = new compilacaoRegistroPreco($oParam->iCodigoSolicitacao);
    $solicitacao = $oSolicitacaoCompras->getSolicitacao();
    $oRetorno->solicitacao = (object) [
      'pc10_numero' => $solicitacao->pc10_numero,
      'pc10_solicitacaostatus' => $solicitacao->pc10_solicitacaostatus,
      'pc98_desc' => db_utils::convertToUtf8($solicitacao->pc98_desc)
    ];
    break;
}
echo $oJson->encode($oRetorno);
