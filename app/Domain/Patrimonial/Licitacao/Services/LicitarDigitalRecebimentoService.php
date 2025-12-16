<?php

namespace App\Domain\Patrimonial\Licitacao\Services;

use App\Models\Cgm;
use App\Models\Patrimonial\Compras\Pcorcamitem;
use App\Models\Patrimonial\Compras\Pcorcamjulg;
use App\Models\Patrimonial\Compras\Pcorcamjulgamentolog;
use App\Models\Patrimonial\Compras\Pcorcamjulgamentologitem;
use App\Models\Patrimonial\Compras\Pcorcamval;
use App\Models\Patrimonial\Compras\RegistroPrecoJulgamento;
use App\Models\Patrimonial\Compras\RegistroPrecoValores;
use App\Models\Patrimonial\Licitacao\Liclicita;
use App\Models\Patrimonial\Licitacao\LicLicitaSituacao;
use App\Models\Patrimonial\Licitacao\Liclicitem;
use App\Models\Patrimonial\Licitacao\Pcorcamforne;
use App\Models\Patrimonial\Licitacao\Pcorcamfornelic;
use App\Models\Patrimonial\Licitacao\Pcorcamitemlic;
use App\Models\Patrimonial\Licitacao\SituacaoItemCompra;
use App\Models\Patrimonial\Licitacao\SituacaoItemLic;
use App\Models\PcForne;
use App\Models\PcOrcam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

class LicitarDigitalRecebimentoService extends LicitarDigitalBaseService
{
    protected $fornecedorItem;


    /**
     * @param Request $request
     * @return array
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     * @throws \Throwable
     */
    public function resultadoLicitar(Request $request)
    {
        $this->inicializarAcesso($request);
        $licitacao = Liclicita::where('l20_codigo', $request->l20_codigo)
            ->where('l20_instit', session()->get("DB_instit"))
            ->first();

        if ($licitacao->l20_licsituacao !== 0) {
            throw new \Exception('Não foi possível realizar a importação do julgamento, ' .
                'pois a licitação não está na situação "Em Andamento".');
        }

        $response = $this->client->buscarProcesso($this->dadosAcesso->ca01_unitid, $request->l20_codigo);
        $this->validaRetorno($response);
        DB::beginTransaction();
        try {
            $response = $this->importar($response);
            DB::commit();
            return $response;
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception($e->getMessage());
        }
    }

    private function salvarFornecedor($fornecedor)
    {
        try {
            $data = [
                'z01_cgccpf' => $fornecedor['docNumber'],
                'z01_nome' => strlen($fornecedor['companyName']) > 40
                    ? substr($fornecedor['companyName'], 0, 40)
                    : $fornecedor['companyName'],
                'z01_nomefanta' => strlen($fornecedor['tradingName']) > 100
                    ? substr($fornecedor['tradingName'], 0, 100)
                    : $fornecedor['tradingName'],
                'z01_cep' => preg_replace('/\D/', '', $fornecedor['zipCode']),
                'z01_ender' => $fornecedor['publicPlace'],
                'z01_bairro' => strlen($fornecedor['district']) > 40
                    ? substr($fornecedor['district'], 0, 40)
                    : $fornecedor['district'],
                'z01_munic' => strlen($fornecedor['cityName']) > 40
                    ? substr($fornecedor['cityName'], 0, 40)
                    : $fornecedor['cityName'],
                'z01_uf' => $fornecedor['state'],
                'z01_numero' => $fornecedor['numberPlace'],
                'z01_compl' => strlen($fornecedor['complementPlace']) > 40
                    ? substr($fornecedor['complementPlace'], 0, 40)
                    : $fornecedor['complementPlace'],
                'z01_ibge' => $fornecedor['ibgeCode'],
                'z01_email' => $fornecedor['emailForNotifications'],
                'z01_emailc' => $fornecedor['emailForBilling'],
                'z01_telcel' => $fornecedor['phoneNumber'],
                'z01_obs' => 'Importado via LicitarDigital'
            ];

            $cgm = Cgm::firstOrCreate(['z01_cgccpf' => $fornecedor['docNumber']], $data);

            PcForne::firstOrCreate(
                [
                    'pc60_numcgm' => $cgm->z01_numcgm // chave de busca
                ],
                [
                    'pc60_dtlanc' => date('Y-m-d'),
                    'pc60_bloqueado' => false,
                    'pc60_hora' => date('H:i'),
                    'pc60_usuario' => session()->get('DB_id_usuario'),
                    'pc60_objsocial' => 'Fornecedor criado de forma automática via LicitarDigital',
                    'pc60_cnpjcpf' => $cgm->z01_cgccpf,
                    'pc60_uf' => $cgm->z01_uf,
                ]
            );

            return $cgm;
        } catch (\Exception $exception) {
            //tratar erro de salvamento
            throw new \Exception('Erro ao salvar fornecedor CGM: ' . $exception->getMessage());
        }

    }

    private function validaRetorno($dadosRetorno)
    {
        $estagioAtual = $dadosRetorno['data']['stage']['description'];
        $estagiosPermitidos = ['contract', 'decision'];

        if (!empty($dadosRetorno['data']['typeOfCancel'])) {
            $mensagem = 'Não foi possível importar o julgamento da plataforma LicitarDigital,';
            $mensagem .= ' pois o processo está cancelado pelo motivo: ' . $dadosRetorno['data']['typeOfCancel'];
            throw new \Exception($mensagem);
        }

        if (!in_array($estagioAtual, $estagiosPermitidos)) {
            $fase = $dadosRetorno['data']['stage']['description'];
            $mensagem = 'Não foi possível importar o julgamento da plataforma LicitarDigital,';
            $mensagem .= ' pois o processo está no estágio: ' . $this->traduzirFase($fase);
            throw new \Exception($mensagem);
        }
    }

    private function importar(array $dadosRetorno)
    {
        if (isset($dadosRetorno['data']['proposals']) && empty($dadosRetorno['data']['proposals'])) {
            throw new \Exception('Não foi possível realizar a ação, ' .
                'pois não há propostas a serem importadas. Verifique.');
        }
        try {
            $orcamento = PcOrcam::create([
                'pc20_dtate' => date("Y-m-d"),
                'pc20_hrate' => date("H:i"),
                'pc20_obs' => "Orçamento criado automático via importação LicitarDigital.",
                'pc20_prazoentrega' => 0,
                'pc20_validadeorcamento' => 0,
                'pc20_cotacaoprevia' => 0,
                'pc20_importado' => true,
            ]);
        } catch (\Exception $exception) {
            throw new \Exception('Erro ao criar o orçamento automático ' . $exception->getMessage());
        }

        foreach ($dadosRetorno['data']['providers'] as $k => $fornecedor) {
            $this->importarFornecedor($orcamento->pc20_codorc, $fornecedor, $dadosRetorno['data'], $k);
        }

        $dados = $this->importarItens($this->fornecedorItem, $dadosRetorno['data'], $orcamento->pc20_codorc);
        $this->julgar($dados, $dadosRetorno['data']['externalId']);

        return ['error' => false, 'message' => 'Importação do julgamento do processo realizada com sucesso!'];
    }

    private function importarFornecedor($orcamento, $fornecedor, $licitacao, $k)
    {
        $codigoCgm = $this->salvarFornecedor($fornecedor);

        try {
            // Processa o fornecedor
            $orcamforne = Pcorcamforne::create([
                'pc21_codorc' => $orcamento,
                'pc21_numcgm' => $codigoCgm->z01_numcgm,
                'pc21_importado' => true
            ]);

            $doc = $fornecedor['docNumber'];
            $representante = array_filter($licitacao['representatives'], function ($rep) use ($doc) {
                return $rep['providerDoc'] === $doc;
            });

            Pcorcamfornelic::create([
                'pc31_orcamforne' => $orcamforne->pc21_orcamforne,
                'pc31_liclicitatipoempresa' => $this->tipoEmpresa($fornecedor),
                'pc31_regata' => 1,
                'pc31_renunrecurso' => 2,
                'pc31_liclicita' => $licitacao['externalId'],
                'pc31_representante' => strlen($representante[$k]['name']) > 100
                    ? substr($representante[$k]['name'], 0, 100)
                    : $representante[$k]['name'],
                'pc31_cpf' => strlen($representante[$k]['cpf']) > 11
                    ? substr($representante[$k]['cpf'], 0, 11)
                    : $representante[$k]['cpf'],
            ]);

            $this->fornecedorItem[] = [
                'documento' => $codigoCgm->z01_cgccpf,
                'id' => $orcamforne->pc21_orcamforne
            ];

        } catch (\Exception $exception) {
            throw new \Exception($exception->getMessage());
        }
    }

    private function tipoEmpresa($fornecedor)
    {
        if (!$fornecedor['isItSimpleCompany']) {
            return 1;
        } else {
            return $fornecedor['simpleCompanyType'] === 'me' ? 2 : 3;
        }
    }

    private function importarItens($fornecedorItem, $itens, $orcamento)
    {
        $propostasAgrupadas = $this->processarPropostas($itens);
        $propostasComId = $this->processarPropostasComId($propostasAgrupadas, $fornecedorItem);

        $externalId = $itens['externalId'];

        $itensImportar = Liclicitem::where('l21_codliclicita', $itens['externalId'])->get();

        $registroPreco = Liclicita::where('l20_codigo', $externalId)
            ->where('l20_instit', session()->get("DB_instit"))
            ->firstOrFail();

        $tipoEnvioLoteItem = $registroPreco->l20_tipojulg === 3;


        foreach ($itensImportar as $item) {
            $orcamItem = PcOrcamItem::create(['pc22_codorc' => $orcamento]);

            PcOrcamItemLic::firstOrcreate([
                'pc26_orcamitem' => $orcamItem->pc22_orcamitem,
                'pc26_liclicitem' => $item->l21_codigo
            ], [
                'pc26_orcamitem' => $orcamItem->pc22_orcamitem,
                'pc26_liclicitem' => $item->l21_codigo
            ]);
        }

        foreach ($propostasComId as &$proposta) {
            $fornecedorId = $proposta['fornecedorId'];

            foreach ($proposta['itens'] as &$propostaItem) {
                try {
                    // 1. Buscar o item do orçamento
                    $pcOrcamItem = $this->buscarItemOrcamento($externalId, $propostaItem, $proposta, $tipoEnvioLoteItem);

                    if (is_null($pcOrcamItem)) {
                        continue; // Pula para o próximo item se não encontrou
                    }

                    $orcamItemId = $pcOrcamItem->pcorcamitemlic->pc26_orcamitem;
                    $propostaItem['pc22_orcamitem'] = $orcamItemId;

                    $this->processaSituacaoitemcompra($externalId, $pcOrcamItem);

                    // 2. Processar Pcorcamval
                    $this->processarPcorcamval($fornecedorId, $orcamItemId, $propostaItem);

                    // 3. Processar RegistroPrecoValores
                    if ($registroPreco->l20_tipnaturezaproced === 2) {
                        $this->processarRegistroPreco($fornecedorId, $orcamItemId, $propostaItem);
                    }


                } catch (\Exception $exception) {
                    throw new \Exception('Erro ao processar item: ' . $exception->getMessage());
                }
            }
        }

        unset($proposta, $propostaItem);
        return $propostasComId;
    }

    /**
     * Busca item do orçamento
     */
    private function buscarItemOrcamento($externalId, $propostaItem, $proposta, $isPorLote = true)
    {
        return Liclicitem::with('pcorcamitemlic')
            ->where('l21_codliclicita', $externalId)
            ->where('l21_ordem', $propostaItem['itemNumber'])
            ->whereHas('liclicitemlote', function ($query) use ($proposta, $propostaItem, $isPorLote) {
                if ($isPorLote) {
                    $query->where('l04_numerolote', $proposta['lotNumber']);
                } else {
                    $query->where('l04_seq', $propostaItem['itemNumber']);
                }
            })
            ->first();
    }

    /**
     * Processa Pcorcamval
     */
    private function processarPcorcamval($fornecedorId, $orcamItemId, $propostaItem)
    {
        $existePcorcamval = Pcorcamval::where('pc23_orcamforne', $fornecedorId)
            ->where('pc23_orcamitem', $orcamItemId)
            ->exists();

        if (!$existePcorcamval) {
            Pcorcamval::firstOrCreate(
                [
                    'pc23_orcamforne' => $fornecedorId,
                    'pc23_orcamitem' => $orcamItemId
                ],
                [
                    'pc23_valor' => round($propostaItem['quantity'] * $propostaItem['finalValue'], 2),
                    'pc23_quant' => $propostaItem['quantity'],
                    'pc23_obs' => $propostaItem['mark'],
                    'pc23_vlrun' => $propostaItem['finalValue'],
                ]
            );
        }
    }

    public function processaSituacaoitemcompra($licitacao, $pcOrcamItem)
    {
        $situacaoItemCompra = SituacaoItemCompra::firstOrcreate(
            [
                'l218_pcorcamitemlic' => $pcOrcamItem->pcorcamitemlic->pc26_orcamitem
            ],
            [
                'l218_codigolicitacao' => $licitacao,
                'l218_pcorcamitemlic' => $pcOrcamItem->pcorcamitemlic->pc26_orcamitem,
                'l218_liclicitem' => $pcOrcamItem->pcorcamitemlic->pc26_liclicitem,
                'l218_pcmater' => 0,
            ]);

        SituacaoItemLic::firstOrcreate(
            [
                'l219_codigo' => $situacaoItemCompra->l218_codigo,
                'l219_situacao' => 1,
            ],
            [
                'l219_codigo' => $situacaoItemCompra->l218_codigo,
                'l219_situacao' => 1,
                'l219_data' => date('Y-m-d'),
                'l219_id_usuario' => session()->get("DB_id_usuario"),
                'l219_hora' => date('H:i')
            ]
        );
    }

    /**
     * Processa RegistroPrecoValores
     */
    private function processarRegistroPreco($fornecedorId, $orcamItemId, $propostaItem)
    {
        $registroPreco = RegistroPrecoValores::where('pc56_orcamforne', $fornecedorId)
            ->where('pc56_orcamitem', $orcamItemId)
            ->exists();

        if (!$registroPreco) {
            $solicitem = $this->buscaSolicitem($orcamItemId);

            RegistroPrecoValores::create([
                'pc56_orcamforne' => $fornecedorId,
                'pc56_orcamitem' => $orcamItemId,
                'pc56_valorunitario' => $propostaItem['finalValue'],
                'pc56_ativo' => 'true',
                'pc56_pcorcamval' => 0,
                'pc56_solicitem' => $solicitem->pc81_solicitem,
            ]);
        }
    }

    public function buscaSolicitem($orcItem)
    {
        return PcOrcamItem::join(
            'pcorcamitemlic',
            'pcorcamitemlic.pc26_orcamitem',
            'pcorcamitem.pc22_orcamitem'
        )
            ->join('liclicitem', 'liclicitem.l21_codigo', 'pcorcamitemlic.pc26_liclicitem')
            ->join('pcprocitem', 'pcprocitem.pc81_codprocitem', 'liclicitem.l21_codpcprocitem')
            ->join('solicitem', 'solicitem.pc11_codigo', 'pcprocitem.pc81_solicitem')
            ->leftJoin('solicitempcmater', 'solicitempcmater.pc16_solicitem', 'solicitem.pc11_codigo')
            ->where('pcorcamitem.pc22_orcamitem', $orcItem)
            ->select(['pcprocitem.pc81_solicitem', 'solicitempcmater.pc16_codmater'])
            ->first();
    }

    private function processarPropostas($propostas)
    {
        $lotStageValidos = ['adjudication', 'homologation', 'contract'];
        $cancelados = [];

        foreach ($propostas['lotsItems'] as $proposta) {
            if (
                $proposta['lotStatus'] !== 'negotiation_finished' &&
                !in_array($proposta['lotStage'], $lotStageValidos)
            ) {
                $cancelados[] = $proposta['lotNumber'];
            }
        };


        $resultado = [];

        foreach ($propostas['proposals'] as $proposta) {
            $lotId = $proposta['lotId'];
            $docNumber = $proposta['docNumber'];

            // Chave única para agrupar por lote e fornecedor
            $chave = $lotId . '_' . $docNumber;

            if (!isset($resultado[$chave])) {
                // Criar estrutura base para o fornecedor no lote
                $resultado[$chave] = [
                    'lotId' => $lotId,
                    'lotNumber' => $proposta['lotNumber'],
                    'docNumber' => $docNumber,
                    'companyName' => $proposta['companyName'],
                    'dateProposal' => $proposta['dateProposal'],
                    'valueProposal' => $proposta['valueProposal'],
                    'finalValueProposal' => $proposta['finalValueProposal'],
                    'statusFinalClassification' => $proposta['statusFinalClassification'],
                    'providerRanking' => $proposta['providerRanking'],
                    'julgamentoValido' => !in_array($proposta['lotNumber'], $cancelados),
                    'itens' => []
                ];
            }

            // Adicionar itens da proposta
            foreach ($proposta['proposalItems'] as $item) {
                $resultado[$chave]['itens'][] = [
                    'itemId' => $item['id'],
                    'itemNumber' => $item['itemNumber'],
                    'description' => $item['description'],
                    'mark' => $item['mark'],
                    'quantity' => $item['quantity'],
                    'initialValue' => $item['initialValue'],
                    'finalValue' => $item['finalValue']
                ];
            }
        }

        return array_values($resultado);
    }

    private function processarPropostasComId($propostas, $documentosIds)
    {
        foreach ($propostas as &$proposta) {
            $docNumber = $proposta['docNumber'];
            $proposta['fornecedorId'] = $this->encontrarIdPorDocumento($docNumber, $documentosIds);
        }
        unset($proposta);
        return $propostas;
    }

    private function encontrarIdPorDocumento($docNumber, $documentosIds)
    {
        foreach ($documentosIds as $doc) {
            if ($doc['documento'] === $docNumber) {
                return $doc['id'];
            }
        }
        return null; // Retorna null se não encontrar
    }

    private function julgar($dados, $licitacao)
    {
        try {
            $orcamLog = Pcorcamjulgamentolog::create([
                'pc92_usuario' => session()->get("DB_id_usuario"),
                'pc92_datajulgamento' => date("Y-m-d"),
                'pc92_hora' => date("H:i"),
                'pc92_ativo' => "t",
            ]);
        } catch (\Exception $exception) {
            throw new \Exception($exception->getMessage());
        }

        foreach ($dados as $dado) {
            foreach ($dado['itens'] as $item) {
                if ($dado['julgamentoValido'] === false) {
                    $itemCompra = SituacaoItemCompra::where(
                        'l218_pcorcamitemlic',
                        $item['pc22_orcamitem']
                    )->first();

                    SituacaoItemLic::create(
                        [
                            'l219_codigo' => $itemCompra->l218_codigo,
                            'l219_situacao' => 4,
                            'l219_data' => date('Y-m-d'),
                            'l219_id_usuario' => session()->get("DB_id_usuario"),
                            'l219_hora' => date('H:i')
                        ]
                    );
                    continue;
                }
                try {
                    $pcorcamjulg = Pcorcamjulg::where('pc24_orcamitem', $item['pc22_orcamitem'])
                        ->where('pc24_orcamforne', $dado['fornecedorId'])->exists();

                    $registroPreco = Liclicita::where('l20_codigo', $licitacao)
                        ->where('l20_instit', session()->get("DB_instit"))
                        ->firstOrFail();

                    if (!$pcorcamjulg) {
                        Pcorcamjulg::create([
                            'pc24_orcamitem' => $item['pc22_orcamitem'],
                            'pc24_pontuacao' => is_null($dado['providerRanking']) ? 0 : $dado['providerRanking'],
                            'pc24_orcamforne' => $dado['fornecedorId'],
                        ]);

                        if ($registroPreco->l20_tipnaturezaproced === 2) {
                            RegistroPrecoJulgamento::create([
                                'pc65_orcamitem' => $item['pc22_orcamitem'],
                                'pc65_orcamforne' => $dado['fornecedorId'],
                                'pc65_pontuacao' => is_null($dado['providerRanking']) ? 0 : $dado['providerRanking'],
                                'pc65_ativo' => 1,
                                'pc65_orcamjulg' => 0,
                                'pc65_solicitem' => $this->buscaSolicitem($item['pc22_orcamitem'])->pc81_solicitem,
                                'pc65_valorunitario' => $item['finalValue']
                            ]);
                        }

                        Pcorcamjulgamentologitem::create([
                            'pc93_pcorcamjulgamentolog' => $orcamLog->pc92_sequencial,
                            'pc93_pcorcamitem' => $item['pc22_orcamitem'],
                            'pc93_pcorcamforne' => $dado['fornecedorId'],
                            'pc93_valorunitario' => $item['finalValue'],
                            'pc93_pontuacao' => is_null($dado['providerRanking']) ? 0 : $dado['providerRanking'],
                        ]);
                    }

                } catch (\Exception $exception) {
                    throw new \Exception('Erro ao processar o julgamento: ' . $exception->getMessage());
                }
            }
        }

        try {
            Liclicita::where('l20_codigo', $licitacao)->update(['l20_licsituacao' => 1]);
        } catch (\Exception $exception) {
            throw new \Exception('Erro ao atualizar a situação da licitação: ' . $exception->getMessage());
        }

        try {
            LicLicitaSituacao::create([
                'l11_id_usuario' => session()->get("DB_id_usuario"),
                'l11_licsituacao' => 1,
                'l11_liclicita' => $licitacao,
                'l11_obs' => 'Licitação Julgada via LicitarDigital',
                'l11_data' => date('Y-m-d'),
                'l11_hora' => date('H:i'),
            ]);
        } catch (\Exception $exception) {
            throw new \Exception('Erro ao registrar o log de situação da licitação: ' . $exception->getMessage());
        }
    }
}
