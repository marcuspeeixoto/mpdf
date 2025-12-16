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

/**
 * @author $Author: dbmauricio $
 * @version $Revision: 1.6 $
 */

use App\Repositories\Configuracoes\DbhistandamentosolicitacaoRepository;

require_once("libs/db_stdlib.php");
require_once("libs/db_utils.php");
require_once("libs/db_app.utils.php");
require_once("libs/db_conecta.php");
require_once("libs/db_sessoes.php");
require_once("dbforms/db_funcoes.php");
require_once("libs/JSON.php");

define("MENSAGENS", "patrimonial.compras.com4_processocompra.");

$oJson                  = new services_json();
$oParam                 = $oJson->decode(str_replace("\\", "", $_POST["json"]));
$oRetorno               = new stdClass();
$oRetorno->erro         = false;
$oRetorno->sMessage     = '';
$DbhistandamentosolicitacaoRepository = new DbhistandamentosolicitacaoRepository();

try {

    db_inicio_transacao();

    switch ($oParam->sExecutar) {

        case "getDadosProcesso":

            $iSequencialProcessoCompra = $oParam->iProcessoCompra;

            if (empty($iSequencialProcessoCompra)) {
                throw new BusinessException(_M(MENSAGENS . "nao_informado_processo_compra"));
            }

            $oRetorno->lLicitacao = false;
            $oRetorno->lOrcamento = false;

            /**
             * Verifica se o processo de compra possui algum item na licitação
             */
            $clsolicita = new cl_solicita;
            $oDAOLiclicitem  = new cl_liclicitem();
            $sQueryLicitacao = $oDAOLiclicitem->sql_query(null, "*", null, "pc80_codproc = {$iSequencialProcessoCompra} limit 1");

            $oDAOLiclicitem->sql_record($sQueryLicitacao);
            if ($oDAOLiclicitem->numrows > 0) {
                $oRetorno->lLicitacao = true;
            }

            /**
             * Verifica se o processo de compras possui algum item em um orçamento
             */
            $oDaoOrcamentoItem = new cl_pcorcamitemproc();
            $sQueryOrcamento   = $oDaoOrcamentoItem->sql_query(null, null, "*", null, "pc80_codproc = {$iSequencialProcessoCompra} limit 1");
            $teste = $oDaoOrcamentoItem->sql_record($sQueryOrcamento);
            if ($oDaoOrcamentoItem->numrows > 0) {
                $oRetorno->lOrcamento = true;
            }

            $oProcessoCompra = new ProcessoCompras($iSequencialProcessoCompra);

            $oRetorno->pc80_codproc = $oProcessoCompra->getCodigo();
            $oRetorno->pc80_data =  $oProcessoCompra->getDataEmissao();
            $oRetorno->id_usuario = $oProcessoCompra->getUsuario();
            $oRetorno->nome = urlencode($oProcessoCompra->getNomeUsuario());
            $oRetorno->coddepto = $oProcessoCompra->getCodigoDepartamento();
            $oRetorno->descrdepto = urlencode($oProcessoCompra->getDescricaoDepartamento());
            $oRetorno->pc80_resumo = urlencode($oProcessoCompra->getResumo());
            $oRetorno->pc80_tipoprocesso = $oProcessoCompra->getTipoProcesso();
            $oRetorno->pc80_numdispensa = $oProcessoCompra->getNumerodispensa();
            $oRetorno->pc80_dadoscomplementares = $oProcessoCompra->getDadosComplementares();
            $oRetorno->pc80_dispvalor = $oProcessoCompra->getDispensaPorValor();
            $oRetorno->pc80_categoriaprocesso = $oProcessoCompra->getCategoriaProcesso();
            $oRetorno->pc80_amparolegal = $oProcessoCompra->getAmparoLegal();
            $oRetorno->pc80_modalidadecontratacao = $oProcessoCompra->getModalidadeContratacao();
            $oRetorno->pc80_orcsigiloso = $oProcessoCompra->getOrcSigiloso();
            $oRetorno->pc80_subcontratacao = $oProcessoCompra->getSubContratacao();
            $oRetorno->pc80_criterioadjudicacao = $oProcessoCompra->getCriterioAdjudicacao();
            $oRetorno->pc80_criteriojulgamento = $oProcessoCompra->getCriterioJulgamento();

            $aLotes = array();
            foreach ($oProcessoCompra->getLotes() as $oLotesProcessoCompra) {
                $aLotes[$oLotesProcessoCompra->getCodigo()] = $oLotesProcessoCompra->getNome();
            }
            $oRetorno->aLotes = $aLotes;

            $rsSolicitacaoStatus = null;

            if(!empty($oProcessoCompra->getCodigo())){
                $oDaoSolicitaStatus = $clsolicita->sql_record("
                SELECT 
                    solicita.pc10_numero,
                    solicitacaostatus.pc98_codigo,
                    solicitacaostatus.pc98_desc
                FROM 
                    pcproc 
                    INNER JOIN pcprocitem ON pcprocitem.pc81_codproc = pcproc.pc80_codproc
                    INNER JOIN solicitem ON solicitem.pc11_codigo = pcprocitem.pc81_solicitem
                    INNER JOIN solicita ON solicita.pc10_numero = solicitem.pc11_numero
                    LEFT JOIN solicitacaostatus ON solicitacaostatus.pc98_codigo = solicita.pc10_solicitacaostatus
                WHERE
                    pcproc.pc80_codproc = " . $oProcessoCompra->getCodigo() . "
                GROUP BY
                    solicita.pc10_numero,
                    solicitacaostatus.pc98_codigo,
                    solicitacaostatus.pc98_desc
                ");
                $rsSolicitacaoStatus = db_utils::fieldsMemory($oDaoSolicitaStatus, 0);
            }

            $oRetorno->pc98_codigo = !empty($rsSolicitacaoStatus->pc98_codigo)? $rsSolicitacaoStatus->pc98_codigo : null;
            $oRetorno->pc98_desc = !empty($rsSolicitacaoStatus->pc98_desc)? db_utils::convertToUtf8($rsSolicitacaoStatus->pc98_desc) : null;

            break;

        case "getItens":

            $iSequencialProcessoCompra = $oParam->iProcessoCompra;

            if (empty($iSequencialProcessoCompra)) {
                throw new  BusinessException(_M(MENSAGENS . "nao_informado_processo_compra"));
            }

            $oProcessoCompra = new ProcessoCompras($iSequencialProcessoCompra);

            $aItens          = array();
            foreach ($oProcessoCompra->getItens() as $oItemProcessoCompra) {

                $iUnidadeMedida      = $oItemProcessoCompra->getItemSolicitacao()->getUnidade();
                $oLoteProcessoCompra = $oItemProcessoCompra->getLote();

                $aItem = array(
                    'codigo_item'        => $oItemProcessoCompra->getCodigo(),
                    'solicitacao'        => $oItemProcessoCompra->getItemSolicitacao()->getCodigoSolicitacao(),
                    'sequencial'         => $oItemProcessoCompra->getItemSolicitacao()->getOrdem(),
                    'codigo_material'    => $oItemProcessoCompra->getItemSolicitacao()->getCodigoMaterial(),
                    'descricao_material' => $oItemProcessoCompra->getItemSolicitacao()->getDescricaoMaterial(),
                    'unidade'            => ($iUnidadeMedida ? itemSolicitacao::getDescricaoUnidade($iUnidadeMedida) : ''),
                    'quantidade'         => $oItemProcessoCompra->getItemSolicitacao()->getQuantidade(),
                    'vlr_unitario'       => $oItemProcessoCompra->getItemSolicitacao()->getValorUnitario(),
                    'vlr_total'          => $oItemProcessoCompra->getItemSolicitacao()->getValorTotal(),
                    'lote'               => (!empty($oLoteProcessoCompra) ? $oLoteProcessoCompra->getCodigo() : '')
                );
                $aItens[] = $aItem;
            }

            $oRetorno->aItens = $aItens;

            break;

        case "salvar":

            $iSequencialProcessoCompra = $oParam->iProcessoCompra;
            $aLotes                    = $oParam->aItens;
            $sResumo                   = db_stdClass::normalizeStringJsonEscapeString($oParam->sResumo);
            /*OC3770*/
            $sCriterioAjudicacao       = $oParam->criterioaj;
            $iNumdispensa              = $oParam->pc80_numdispensa;
            $sDiepensaValor            = $oParam->pc80_dispvalor;
            $sOrcsigiloso              = $oParam->pc80_orcsigiloso;
            $sSubContratacao           = $oParam->pc80_subcontratacao;
            $sDadosComplementares      = $oParam->pc80_dadoscomplementares;
            $iAmparolegal              = $oParam->pc80_amparolegal;
            $iCategoriaprocesso        = $oParam->pc80_categoriaprocesso;
            $iModalidadeContratacao    = $oParam->pc80_modalidadecontratacao;
            $iCriterioJulgamento       = $oParam->pc80_criteriojulgamento;
            $data = implode("-", array_reverse(explode("/", $oParam->data)));
            $iSolicitacao = $oParam->iSolicitacao;

            $rsDataSolicitacao = db_query("select pc10_data from solicita where pc10_numero = $iSolicitacao;");
            $dataSolicitacao = db_utils::fieldsMemory($rsDataSolicitacao, 0)->pc10_data;

            if ($data < $dataSolicitacao) {
                throw new Exception("Usuário: a data do processo de compra não pode ser menor que a data da solicitação.");
            }

            if (empty($iSequencialProcessoCompra)) {
                throw new DBException(_M(MENSAGENS . "nao_informado_processo_compra"));
            }

            $oProcessoCompra = new ProcessoCompras($iSequencialProcessoCompra);
            $oProcessoCompra->setResumo($sResumo);
            $oProcessoCompra->setCriterioAdjudicacao($sCriterioAjudicacao);
            $oProcessoCompra->setDataEmissao($data);
            $oProcessoCompra->setNumerodispensa($iNumdispensa);
            $oProcessoCompra->setDispensaPorValor($sDiepensaValor);
            $oProcessoCompra->setOrcSigiloso($sOrcsigiloso);
            $oProcessoCompra->setSubContratacao($sSubContratacao);
            $oProcessoCompra->setDadosComplementares($sDadosComplementares);
            $oProcessoCompra->setAmparoLegal($iAmparolegal);
            $oProcessoCompra->setCategoriaProcesso($iCategoriaprocesso);
            $oProcessoCompra->setModalidadeContratacao($iModalidadeContratacao);
            $oProcessoCompra->setCriterioJulgamento($iCriterioJulgamento);

            foreach ($aLotes as $oStdLote) {

                $oLote = $oProcessoCompra->getLotePorCodigo($oStdLote->lote);
                if (empty($oLote)) {
                    throw new BusinessException(_M(MENSAGENS . 'lote_nao_encontrado'));
                }
                $oLote->removerItens();
                foreach ($oStdLote->itens as $iCodigoItem) {

                    $oItem = $oProcessoCompra->getItemPorCodigo($iCodigoItem);
                    if (empty($oItem)) {
                        throw new BusinessException(_M(MENSAGENS . 'item_nao_encontrado'));
                    }
                    $oLote->adicionarItem($oItem);
                }
            }
            $oProcessoCompra->salvar();
            break;

        case "excluir":

            $iSequencialProcessoCompra = $oParam->iProcessoCompra;

            if (empty($iSequencialProcessoCompra)) {
                throw new  BusinessException(_M(MENSAGENS . "nao_informado_processo_compra"));
            }

            $verificaEnvioPncp = db_query('SELECT * FROM liccontrolepncp WHERE l213_processodecompras = ' . $iSequencialProcessoCompra);
            if (pg_num_rows($verificaEnvioPncp) > 0) {
                throw new Exception("Processo de compras já enviado ao PNCP, para excluí-lo é necessário que seja primeiro EXCLUÍDO no PNCP.");
            }
            $oProcessoCompra = new ProcessoCompras($iSequencialProcessoCompra);

            $DbhistandamentosolicitacaoRepository->excluirProcessoCompra($iSequencialProcessoCompra);

            $oProcessoCompra->remover();

            break;

        case "incluirLote":

            $iSequencialProcessoCompra = $oParam->iProcessoCompra;
            $sNomeLote                 = db_stdClass::normalizeStringJsonEscapeString($oParam->sDescricao);

            if (empty($iSequencialProcessoCompra)) {
                throw new  BusinessException(_M(MENSAGENS . "nao_informado_processo_compra"));
            }

            $oProcessoCompra     = new ProcessoCompras($iSequencialProcessoCompra);
            $oLoteProcessoCompra = $oProcessoCompra->adicionarLote($sNomeLote);
            $oLoteProcessoCompra->salvar();

            $oRetorno->iCodigoLote = $oLoteProcessoCompra->getCodigo();

            break;

        case "removerLote":

            $iSequencialProcessoCompra = $oParam->iProcessoCompra;
            $iCodigoLote               = $oParam->iCodigoLote;

            if (empty($iSequencialProcessoCompra)) {
                throw new  BusinessException(_M(MENSAGENS . "nao_informado_processo_compra"));
            }

            $oProcessoCompra = new ProcessoCompras($iSequencialProcessoCompra);
            $oLoteProcesso   = $oProcessoCompra->getLotePorCodigo($iCodigoLote);

            if ($oLoteProcesso) {
                $oLoteProcesso->remover();
            }

            break;
    }

    db_fim_transacao(false);
} catch (Exception $eErro) {

    db_fim_transacao(true);
    $oRetorno->erro     = true;
    $oRetorno->sMessage = urlencode($eErro->getMessage());
}

echo $oJson->encode($oRetorno);
