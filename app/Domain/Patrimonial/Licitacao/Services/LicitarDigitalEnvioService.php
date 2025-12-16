<?php

namespace App\Domain\Patrimonial\Licitacao\Services;

use App\Domain\Patrimonial\Licitacao\Clients\LicitarDigitalClient;
use App\Domain\Patrimonial\Licitacao\Enums\AmparoLegalInex;
use App\Domain\Patrimonial\Licitacao\Enums\CriterioJulgamentoEnum;
use App\Domain\Patrimonial\Licitacao\Enums\InversaoFasesEnum;
use App\Domain\Patrimonial\Licitacao\Enums\TipoCompraTribunalEnum;
use App\Domain\Patrimonial\Licitacao\Enums\MetodoDisputaEnum;
use App\Domain\Patrimonial\Licitacao\Exceptions\LicitarDigitalException;
use App\Models\Patrimonial\Licitacao\Liclicita;
use App\Models\Patrimonial\Licitacao\LicLicitaParam;
use App\Models\Patrimonial\Licitacao\Liclicitem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\HigherOrderBuilderProxy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use App\Domain\Patrimonial\Licitacao\Models\ChavesAcessoApiModel;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class LicitarDigitalEnvioService extends LicitarDigitalBaseService
{
    private const MODALIDADES_VALIDAS = [50, 53, 101, 100];
    private const TIPO_JULGAMENTO_LOTE = 3;


    /**
     * @param Request $request
     * @return mixed
     * @throws \Exception
     */
    public function envioLicitar(Request $request)
    {
        $this->inicializarAcesso($request);

        $licitacao = $this->buscarLicitacao($request);

        $this->validarModalidade($licitacao);
        $this->validaLicitacao($licitacao);
        $this->validarItens($licitacao);

        $buscarProcesso = $this->buscarProcesso($request);

        // Verifica se já existe processo e precisa confirmar atualização
        if (!$request->confirmar && isset($buscarProcesso['enviar'])) {
            return response()->json([
                'message' => 'confirmar',
                'confirmarMensagem' => 'O processo encontra-se na plataforma LicitarDigital como ' .
                    $buscarProcesso['stage'] . ', deseja reenviar? Esta ação irá ' .
                    'sobrescrever os dados já enviados! ' .
                    'Caso o fornecedor já tenha apresentado propostas, estas serão excluídas.'
            ]);
        }

        $dados = $this->montarDados($licitacao, $buscarProcesso);

        // Se passou por todas as confirmações, faz o envio final
        return $this->cadastrarProcesso($dados, $request->confirmar);
    }

    /**
     * @param $licitacao
     * @param $id
     * @return array
     * @throws \Exception
     */
    private function montarDados($licitacao, $id): array
    {
        $parametro = LicLicitaParam::where('l12_instit', session()->get('DB_instit'))->first();
        $validaTipoCompra = $licitacao->cflicita->l03_pctipocompratribunal === 100
        || $licitacao->cflicita->l03_pctipocompratribunal === 101 ? $licitacao->l20_dataaberproposta :
            $licitacao->l20_dtpublic;


        if ($licitacao->cflicita->l03_pctipocompratribunal === 101 && $licitacao->l20_leidalicitacao === 2) {
            $amparoLegal = 0;
        } else {
            $amparoLegal = $licitacao->cflicita->l03_pctipocompratribunal === 100
            || $licitacao->cflicita->l03_pctipocompratribunal === 101 ?
                AmparoLegalInex::getAmparoLegalKey($licitacao->l20_amparolegal) : $licitacao->l20_amparolegal;
        }

        $dados = [
            'id' => isset($id['id']) ? $id['id'] : null,
            "unitId" => $this->dadosAcesso->ca01_unitid,
            "externalId" => $licitacao->l20_codigo,
            "processType" => TipoCompraTribunalEnum::getTipoCompraTribunal(
                $licitacao->cflicita->l03_pctipocompratribunal
            ),
            "processNumber" => $licitacao->l20_edital,
            "processYear" => $licitacao->l20_anousu,
            "methodDispute" => MetodoDisputaEnum::getMetodoDisputa($licitacao->l20_mododisputa),
            "judgmentCriteria" => CriterioJulgamentoEnum::getCriterioJulgamento($licitacao->l20_tipliticacao),
            "purcharseNumber" => $licitacao->l20_numero,
            "purcharseYear" => $licitacao->l20_anousu,
            "decimalPlaces" => $this->buscarCasasDecimais($licitacao->liclicitem),
            "legalSupportId" => $parametro->l12_pncp === false ? null: $amparoLegal,
            "typeValueBid" => $licitacao->l20_tipojulg === 1 ? 'unit' : 'kit',
            "budgetAllocationNumber" => $this->buscarDotacao($licitacao->liclicitem),
            "isPhaseReversal" => InversaoFasesEnum::getInversaoFases($licitacao->l20_inversaofases),
            "startDateTimeToSendProposal" => $validaTipoCompra,
            "startDateTimeToDispute" => $licitacao->l20_dataencproposta . ' ' . $licitacao->l20_horaencerramentoprop,
            "objectDescription" => $licitacao->l20_objeto,
            "priceRegistration" => $licitacao->l20_tipnaturezaproced,
            "docNumberCompetentAuthority" => $this->getDocNumberCompetentAuthority($licitacao->l20_codigo, 1),
            "docNumberAgent" => $this->getDocNumberCompetentAuthority($licitacao->l20_codigo, 5),
            "docNumbersCommitteeMembers" => $this->getDocNumbersCommitteeMembers($licitacao->l20_codigo),
            "lotsItems" => $this->montarItensLotes($licitacao),
        ];

        return array_filter($dados, function ($value) {
            return !is_null($value);
        });
    }

    /**
     * @param $licitacao
     * @return array
     */
    private function getDocNumbersCommitteeMembers($licitacao): array
    {
        return DB::table('liclicita')
            ->join('licpregao', 'liclicita.l20_equipepregao', '=', 'licpregao.l45_sequencial')
            ->join('licpregaocgm', 'licpregaocgm.l46_licpregao', '=', 'licpregao.l45_sequencial')
            ->join('cgm', 'licpregaocgm.l46_numcgm', '=', 'cgm.z01_numcgm')
            ->where('liclicita.l20_codigo', $licitacao)
            ->where('licpregaocgm.l46_tipo', 2)
            ->pluck('cgm.z01_cgccpf')
            ->toArray();
    }

    /**
     * @param $licitacao
     * @param $tipo
     * @return HigherOrderBuilderProxy|mixed|null
     */
    private function getDocNumberCompetentAuthority($licitacao, $tipo)
    {
        $response = Liclicita::with('liccomissaocgm.cgm')
            ->where('l20_codigo', $licitacao)
            ->whereHas('liccomissaocgm', function ($query) use ($tipo) {
                $query->where('l31_tipo', $tipo);
            })
            ->first();

        return $response->liccomissaocgm->cgm->z01_cgccpf ?? null;
    }

    /**
     * @param $licitacao
     * @return array
     */
    private function montarItensLotes($licitacao): array
    {
        $lotes = [];
        foreach ($licitacao->liclicitem as $item) {

            if ($licitacao->l20_tipojulg == 3) {
                $typeOfBenefit = $this->validarBeneficios($licitacao->liclicitem);
            } else {
                $reservado = $item->pcprocitem->solicitem->pc11_reservado;
                $exclusivo = $item->pcprocitem->solicitem->pc11_exclusivo;

                if ($reservado === false && $exclusivo === false) {
                    $typeOfBenefit = "noBenefit";
                } else if ($reservado) {
                    $typeOfBenefit = "reservedQuota";
                } else if ($exclusivo) {
                    $typeOfBenefit = "isExclusive";
                }

            }

            $lotNumber = $licitacao->l20_tipojulg == 3 ? $item->liclicitemlote->l04_numerolote : $item->l21_ordem;
            $lotDescription = $licitacao->l20_tipojulg == 3 ?
                $item->liclicitemlote->l04_descricao : 'Lote ' . $lotNumber;

            if (!isset($lotes[$lotNumber])) {
                $lote = [
                    "lotNumber" => $lotNumber,
                    "typeOfItems" => $item->pcprocitem->solicitem->solicitempcmater->pcmater->pc01_servico ? "service" : "product",
                    "lotDescription" => $lotDescription,
                    "bidAmountDifference" => 0.01,
                    "typeOfBenefit" => $typeOfBenefit,
                    "hideReferenceValue" => $licitacao->l20_tipojulg !== 3 ? $item->l21_sigilo : null,
                    "lotMultiplier" => 1,
                    "itemsLot" => []
                ];

                // Remove a chave se o valor for null
                $lote = array_filter($lote, function ($v, $k) {
                    return !is_null($v) || $k !== 'hideReferenceValue';
                }, ARRAY_FILTER_USE_BOTH);

                $lotes[$lotNumber] = $lote;
            }
            $descr = $item->pcprocitem->solicitem->solicitempcmater->pcmater->pc01_descrmater;
            $complemento = $item->pcprocitem->solicitem->solicitempcmater->pcmater->pc01_complmater;

            if ($descr === $complemento || empty($complemento)) {
                $descricao = $descr;
            } else {
                $descricao = $descr . ' - ' . $complemento;
            }

            $lotes[$lotNumber]["itemsLot"][] = [
                "itemNumber" => $item->l21_ordem,
                'sequentialNumber' => $item->l21_ordem,
                "itemDescription" => $descricao,
                "quantity" => $item->pcprocitem->pcorcamitemprocs->pcorcamitem->itemprecoreferencia->si02_qtditem,
                "unitMeasurement" => $item->pcprocitem->solicitem->solicitemunid->matunid->m61_abrev,
                "unitValue" => $item->pcprocitem
                    ->pcorcamitemprocs
                    ->pcorcamitem
                    ->itemprecoreferencia
                    ->si02_vlprecoreferencia
            ];
        }

        return array_values($lotes);
    }

    private function validarBeneficios($itens)
    {
        $temReservado = false;
        $temExclusivo = false;

        foreach ($itens as $item) {
            // Verifica se o item tem pc11_reservado = true
            $reservado = $item->pcprocitem->solicitem->pc11_reservado;
            $exclusivo = $item->pcprocitem->solicitem->pc11_exclusivo;
            if (isset($reservado) && $reservado === true) {
                $temReservado = true;
            }

            // Verifica se o item tem pc11_reservado = false e pc11_exclusivo = true
            if (isset($reservado) && $reservado === false &&
                isset($exclusivo) && $exclusivo === true) {
                $temExclusivo = true;
            }
        }

        // Aplica as regras de prioridade
        if ($temExclusivo && $temReservado) {
            return 'reservedQuota';
        } elseif ($temReservado) {
            return 'isExclusive';
        } else {
            return 'noBenefit';
        }
    }

    /**
     * @param $dados
     * @return mixed
     */
    private function cadastrarProcesso($dados, $atualizarProcesso = false)
    {
        return $this->client->cadastrarProcess($dados, $atualizarProcesso);
    }

    /**
     * @param Request $request
     * @return Builder|Model|object
     * @throws \Exception
     */
    private function buscarLicitacao(Request $request)
    {
        $licitacao = Liclicita::with(
            [
                'cflicita',
                'liclicitem',
                'liclicitem.liclicitemlote',
                'liclicitem.pcprocitem.solicitem.solicitemunid.matunid',
                'liclicitem.pcprocitem.solicitem.solicitempcmater.pcmater',
                'liclicitem.pcprocitem.pcorcamitemprocs.pcorcamitem.itemprecoreferencia',
                'liclicitem.pcprocitem.precoreferencia.itemprecoreferencia',
                'liclicitem.pcprocitem.pcdotac',
            ]
        )
            ->where('l20_codigo', $request->l20_codigo)
            ->where('l20_instit', $request->session()->get('DB_instit'))
            ->first();


        if (!$licitacao) {
            throw new \Exception('Licitação não encontrada');
        }

        if (!$licitacao->cflicita) {
            throw new \Exception('Dados complementares da licitação nÃ£o encontrados');
        }

        return $licitacao;
    }

    /**
     * @param Collection $collection
     * @return mixed|null
     */
    private function buscarCasasDecimais(Collection $collection)
    {
        $casasDecimais = collect($collection)
            ->pluck('pcprocitem.precoreferencia.si01_casasdecimais')
            ->filter() // Remove valores nulos
            ->unique() // Remove duplicatas
            ->values(); // Reindexa o array
        return $casasDecimais->count() === 1 ? $casasDecimais->first() : null;
    }

    /**
     * @param $itens
     * @return string
     */
    private function buscarDotacao($itens): string
    {
        $codDots = [];
        foreach ($itens as $item) {
            if (isset($item->pcprocitem->pcdotac)) {
                foreach ($item->pcprocitem->pcdotac as $dotac) {
                    $codDots[] = $dotac->pc13_coddot;
                }
            }
        }

        $codDotsUnicos = array_unique($codDots);
        return implode(', ', $codDotsUnicos);
    }

    /**
     * @param $licitacao
     * @return void
     * @throws \Exception
     */
    private function validaLicitacao($licitacao): void
    {
        if ($licitacao->l20_licsituacao !== 0) {
            throw new \Exception(
                'Verifique a situação da licitação, somente é possível o envio de licitações ' .
                '"Em Andamento" a LicitarDigital.'
            );
        }
        $mensagem = 'A Lei de Licitação ou o amparo legal informado não é válido para a LicitarDigital, verifique.';
        $parametro = LicLicitaParam::where('l12_instit', session()->get('DB_instit'))->first();

        if ($parametro->l12_pncp) {
            if ($licitacao->cflicita->l03_pctipocompratribunal === 53) {
                if ($licitacao->l20_leidalicitacao !== 1 || $licitacao->l20_amparolegal !== 1) {
                    throw new \Exception($mensagem);
                }
            }

            if ($licitacao->cflicita->l03_pctipocompratribunal === 50) {
                if ($licitacao->l20_leidalicitacao !== 1 || $licitacao->l20_amparolegal !== 2) {
                    throw new \Exception($mensagem);
                }
            }
        }

        if ($licitacao->l20_tipliticacao !== 1 &&
            (
                $licitacao->cflicita->l03_pctipocompratribunal === 50
                || $licitacao->cflicita->l03_pctipocompratribunal === 53
                || $licitacao->cflicita->l03_pctipocompratribunal === 101
            )
            && $licitacao->cflicita->l03_presencial === false) {
            throw new \Exception('Verifique o critério de julgamento, somente é possível o envio de ' .
                'licitações cujo critério seja "Menor Preço"'
            );
        }

        if ($licitacao->l20_criterioadjudicacao !== 3) {
            throw new \Exception('Verifique o critério de adjudicação. Somente é possível o envio ' .
                'de licitações cujo critério seja "3 - Outros"'
            );
        }
    }


    /**
     * @param $licitacao
     * @return void
     * @throws \Exception
     */
    private function validarModalidade($licitacao): void
    {
        $modalidade = $licitacao->cflicita->l03_pctipocompratribunal;
        $presencial = $licitacao->cflicita->l03_presencial ?? false;

        if (in_array($modalidade, self::MODALIDADES_VALIDAS) && $presencial === true) {
            throw new \Exception('Modalidade de licitação inválida para o envio à LicitarDigital, verifique');
        }
    }


    /**
     * @param $licitacao
     * @return void
     * @throws \Exception
     */
    private function validarItens($licitacao): void
    {
        $itens = Liclicitem::where('l21_codliclicita', $licitacao->l20_codigo)->exists();

        if (!$itens) {
            throw new \Exception('Licitação sem itens vinculados, verifique.');
        }

        if ($licitacao->l20_tipojulg === self::TIPO_JULGAMENTO_LOTE) {
            $lotesNaoVinculados = Liclicitem::leftJoin(
                'liclicitemlote',
                'liclicitemlote.l04_liclicitem',
                'liclicitem.l21_codigo'
            )
                ->whereNull('l04_codlilicitalote')
                ->where('l21_codliclicita', $licitacao->l20_codigo)->exists();

            if ($lotesNaoVinculados) {
                throw new \Exception('Licitação sem lotes ou com itens não vinculados, verifique.');
            }
        }
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws \Exception
     */
    private function buscarProcesso(Request $request)
    {
        $fasesTraduzidas = [
            'dispute' => 'Disputa',
            'contract' => 'Contrato',
            'decision' => 'Decisão',
            'draft' => 'Fase Interna',
            'receivingProposals' => 'Recebendo Propostas'
        ];

        $this->inicializarAcesso($request);

        $unitId = $this->dadosAcesso->ca01_unitid;
        $externalId = $request->input('l20_codigo');

        if (empty($externalId)) {
            throw new \Exception('O ID externo do processo não foi informado.');
        }

        try {
            $response = $this->client->buscarProcesso($unitId, $externalId);
            $stage = $response['data']['stage']['description'] ?? 'unknown';

            if (in_array($stage, ['dispute', 'contract', 'decision'])) {
                throw new \Exception("O processo encontra-se na plataforma LicitarDigital e não " .
                    "poderá ser atualizado, pois o mesmo encontra-se na fase de {$this->traduzirFase($stage)}.");
            }

            return [
                'enviar' => in_array($stage, ['draft', 'receivingProposals']),
                'id' => $response['data']['id'],
                'stage' => $this->traduzirFase($stage)
            ];

        } catch (LicitarDigitalException $e) {
            return false;
        }
    }
}
