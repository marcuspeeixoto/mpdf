<?php

namespace App\Services\LicLicitem;
use App\Models\Configuracoes\Dbhistandamentosolicitacao;
use App\Models\Patrimonial\Licitacao\LicLicitaLotes;
use App\Models\Patrimonial\Licitacao\Liclicitemlote;
use App\Repositories\Configuracoes\DbhistandamentosolicitacaoRepository;
use App\Repositories\Patrimonial\Compras\PcParamRepository;
use App\Repositories\Patrimonial\Compras\PcprocRepository;
use App\Repositories\Patrimonial\Compras\SolicitaRepository;
use App\Repositories\Patrimonial\Licitacao\LicilicitemRepository;
use App\Repositories\Patrimonial\Licitacao\LicLicitaLotesRepository;
use App\Repositories\Patrimonial\Licitacao\LiclicitaRepository;
use App\Repositories\Patrimonial\Licitacao\LiclicitemLoteRepository;
use App\Repositories\Patrimonial\Licitacao\ProcessoCompraLoteRepository;
use App\Services\Patrimonial\Licitacao\LiclicitemLoteService;
use App\Services\Patrimonial\Licitacao\LiclicitemService;
use Illuminate\Database\Capsule\Manager as DB;

class InsertLiclicitemService
{
    private LiclicitaRepository $liclicitaRepository;
    private PcprocRepository $pcprocRepository;
    private LiclicitemService $liclicitemService;
    private LiclicitemLoteService $liclicitemLoteService;
    private ProcessoCompraLoteRepository $processocompraloteRepository;
    private LicLicitaLotesRepository $liclicitalotesRepository;
    private LicilicitemRepository $licilicitemRepository;
    private LiclicitemLoteRepository $licilicitemloteRepository;
    private SolicitaRepository $SolicitaRepository;
    private DbhistandamentosolicitacaoRepository $DbhistandamentosolicitacaoRepository;

    public function __construct()
    {
        $this->liclicitaRepository = new LiclicitaRepository();
        $this->SolicitaRepository = new SolicitaRepository();
        $this->DbhistandamentosolicitacaoRepository = new DbhistandamentosolicitacaoRepository();
        $this->pcprocRepository = new pcprocRepository();
        $this->liclicitemService = new LiclicitemService();
        $this->liclicitemLoteService = new LiclicitemLoteService();
        $this->processocompraloteRepository = new ProcessoCompraLoteRepository();
        $this->liclicitalotesRepository = new LicLicitaLotesRepository();
        $this->licilicitemRepository = new LicilicitemRepository();
        $this->licilicitemloteRepository = new LiclicitemLoteRepository();
    }

    public function execute(object $data)
    {
        DB::beginTransaction();
        try {
            $oDispensa = $this->liclicitaRepository->getDispensasInexigibilidadeByCodigo($data->l20_codigo);
            if (empty($data->itens)) {
                return [
                    'status' => 500,
                    'message' => 'Nenhum item foi selecionado!',
                    'data' => []
                ];
            }

            $pcprocLote = $this->pcprocRepository->getDadosProcesso($data->itens[0]->pc81_codproc);
            $liclicitaLote = $this->liclicitaRepository->getLicitacao($data->l20_codigo);

            if ($pcprocLote[0]->pc80_tipoprocesso == 2 && $liclicitaLote->l20_tipojulg == 1) {
                throw new \Exception('Inclusão abortada! O Processo de Compra selecionado é por LOTE, confira a LICITAÇÃO');
            }

            $aLotes = [];
            $aSequencialPorLote = [];
            $aNumeroLotePorDescricao = [];
            $sequencialPorItem = $this->licilicitemloteRepository->getMaxSequencialItemByLicitacao($data->l20_codigo);

            foreach ($data->itens as &$value) {
                $value->l20_codigo = $oDispensa->l20_codigo;

                $oLiclicitem = $this->liclicitemService->salvarItensLicitacao($value, true);

                if (empty($oLiclicitem)) {
                    throw new \Exception('Não foi possível inserir o item na tabela Liclicitem');
                }

                $value->l04_liclicitem = $oLiclicitem->l21_codigo;

                // Verifica e obtém o código do lote
                $iSeqLote = null;
                if (!empty($value->pc68_nome)) {
                    if (!empty($aLotes[$value->pc68_nome])) {
                        $iSeqLote = $aLotes[$value->pc68_nome];
                    } else {
                        $oLote = $this->liclicitalotesRepository->getLoteByDescricaoAndLicitacao($value->pc68_nome, $oDispensa->l20_codigo);
                        if (empty($oLote)) {
                            $oData = new LicLicitaLotes([
                                'l24_codigo'       => $this->liclicitalotesRepository->getCodigo(),
                                'l24_codliclicita' => $oDispensa->l20_codigo,
                                'l24_pcdesc'       => $value->pc68_nome
                            ]);
                            $oLote = $this->liclicitalotesRepository->save($oData);
                        }
                        $aLotes[$value->pc68_nome] = $oLote->l24_codigo;
                        $iSeqLote = $oLote->l24_codigo;
                    }
                }

                $value->l04_codlilicitalote = $iSeqLote;

                if (!empty($value->pc68_nome)) {
                    $value->l04_descricao = $value->pc68_nome;
                }

                if ($oDispensa->l20_tipojulg != 3) {
                    // JULGAMENTO DIFERENTE DE 3 - SALVA AUTOMATICAMENTE
                    $value->l04_seq = $sequencialPorItem;
                    $oLiclicitemLote = $this->liclicitemLoteService->salvarItensLicitacaoLoteAutomatico($value);
                    $sequencialPorItem++;
                    if (empty($oLiclicitemLote->l04_codigo)) {
                        throw new \Exception('Não foi possível inserir o item na tabela Liclicitemlote');
                    }
                } else {
                    // Gera número do lote apenas uma vez por descrição
                    if (!isset($aNumeroLotePorDescricao[$value->pc68_nome])) {
                        $aNumeroLotePorDescricao[$value->pc68_nome] = $this->licilicitemloteRepository->getCodigoLote();
                    }
                    $oNumeroLote = $aNumeroLotePorDescricao[$value->pc68_nome];

                    // Calcula o sequencial do item no lote
                    if (!isset($aSequencialPorLote[$value->pc68_nome])) {
                        $aSequencialPorLote[$value->pc68_nome] = 1;
                    } else {
                        $aSequencialPorLote[$value->pc68_nome]++;
                    }
                    $iSeq = $aSequencialPorLote[$value->pc68_nome];

                    // JULGAMENTO IGUAL A 3 - SALVA COM CONTROLE MANUAL
                    $liclicitemLote = new Liclicitemlote([
                        'l04_codigo'          => $this->licilicitemloteRepository->getCodigo(),
                        'l04_liclicitem'      => $oLiclicitem->l21_codigo,
                        'l04_descricao'       => $value->pc68_nome ?? '',
                        'l04_codlilicitalote' => $iSeqLote,
                        'l04_numerolote'      => $oNumeroLote,
                        'l04_seq'             => $iSeq
                    ]);

                    $oLiclicitemLote = $this->liclicitemLoteService->salvarItensLicitacaoLote($liclicitemLote, false);

                    if (empty($oLiclicitemLote->l04_codigo)) {
                        throw new \Exception('Não foi possível inserir o item na tabela Liclicitemlote');
                    }
                }
            }

            $oDadosLicitacao = $this->liclicitaRepository->getLicitacao($data->l20_codigo);
            $oDadosSolicitacao = $this->SolicitaRepository->getSolicitaOnPcproc($data->itens[0]->pc81_codproc);

            $oDadosAndamento = $this->DbhistandamentosolicitacaoRepository->getAndamentoOnDocumento($data->l20_codigo,4);
            if(empty($oDadosAndamento)){
                if($oDadosLicitacao->l03_pctipocompratribunal == 101 || $oDadosLicitacao->l03_pctipocompratribunal == 100){
                    $aAndamentoSolicitacao = [];
                    $aAndamentoSolicitacao['db150_documento'] = $data->l20_codigo;
                    $aAndamentoSolicitacao['db150_tipodocumento'] = 4;
                    $aAndamentoSolicitacao['db150_descricao'] = 'Cadastro do(a) '.utf8_decode($oDadosLicitacao->l03_descr).' n° '.$oDadosLicitacao->l20_numero.'/'.$oDadosLicitacao->l20_anousu;
                    $aAndamentoSolicitacao['db150_usuario'] = db_getsession("DB_id_usuario");
                    $aAndamentoSolicitacao['db150_data'] = date('Y-m-d');
                    $aAndamentoSolicitacao['db150_hora']    = date("H:i:s");
                    $aAndamentoSolicitacao['db150_departamento'] = db_getsession("DB_coddepto");
                    $aAndamentoSolicitacao['db150_solicitacaoorigem'] = $oDadosSolicitacao->pc10_numero;
                    $aAndamentoSolicitacao['db150_ultimoandamento'] = ' - ';
                    $this->DbhistandamentosolicitacaoRepository->insert($aAndamentoSolicitacao);
                }
            }

            DB::commit();

            $this->updateSeqItens($oDispensa->l20_codigo);

            return [
                'status' => 200,
                'message' => 'Itens salvos com sucesso!',
                'data' => []
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            return [
                'status' => 500,
                'message' => $e->getMessage(),
                'data' => []
            ];
        }
    }

    public function updateSeqItens($l20_codigo)
    {
        DB::beginTransaction();
        try {
            $itens = $this->licilicitemRepository->getAll($l20_codigo);
            if (!empty($itens)) {
                $seq = 1;
                foreach ($itens as $item) {
                    $item['l21_ordem'] = $seq;
                    $this->licilicitemRepository->updateSeq($item['l21_codigo'], $seq);
                    $seq++;
                }
            }

            DB::commit();
            return [
                'status' => 200,
                'message' => 'Itens salvos com sucesso',
                'data' => []
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            return [
                'status' => 500,
                'message' => $e->getMessage(),
                'data' => []
            ];
        }
    }

    public function updateSeqItensLote($l20_codigo)
    {
        DB::beginTransaction();
        try {
            $lotes = $this->licilicitemloteRepository->getItensByLiclicitam($l20_codigo);
            if (!empty($lotes)) {
                $seq = 1;
                foreach ($lotes as $lote) {
                    if (!empty($lote['pc11_seq'])) {
                        $seq = $lote['pc11_seq'];
                    }
                    $oNumeroLote = $this->licilicitemloteRepository->getCodigoLote();
                    $this->licilicitemloteRepository->updateSeqAndNumeroLote($lote['l04_codigo'], $seq, $oNumeroLote);
                    $seq++;
                }
            }

            DB::commit();
            return [
                'status' => 200,
                'message' => 'Lotes salvos com sucesso',
                'data' => []
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            return [
                'status' => 500,
                'message' => $e->getMessage(),
                'data' => []
            ];
        }
    }
}
