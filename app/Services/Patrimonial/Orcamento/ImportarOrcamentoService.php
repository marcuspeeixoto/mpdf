<?php

namespace App\Services\Patrimonial\Orcamento;

use App\Models\Patrimonial\Compras\Pcorcamitem;
use App\Models\Patrimonial\Compras\Pcorcamjulgamentolog;
use App\Models\Patrimonial\Compras\Pcorcamjulgamentologitem;
use App\Models\Patrimonial\Licitacao\Liclicita;
use App\Models\Patrimonial\Licitacao\LicLicitaSituacao;
use App\Models\Patrimonial\Licitacao\Pcorcamforne;
use App\Models\Patrimonial\Licitacao\Pcorcamfornelic;
use App\Models\PcOrcam;
use App\Repositories\Configuracoes\DbhistandamentosolicitacaoRepository;
use App\Repositories\Patrimonial\Compras\SolicitaRepository;
use App\Repositories\Patrimonial\Licitacao\LiclicitaRepository;
use Illuminate\Database\Capsule\Manager as DB;

class ImportarOrcamentoService
{

    public const PONTUACAO_VENCEDORA = 1;
    public const SITUACAO_JULGADA = 1;

    private $codigoNovoOrcamento = null;

    public function execute(object $data)
    {

        DB::beginTransaction();

        try {

            $this->verificarLicitacaoComItemCota($data);
            $this->verificarTipoProcesso($data);
            $this->verificarFornecedoresCadastrados($data);
            $this->verificarItensSemLote($data);
            $this->inserirOrcamento($data);
            $this->inserirItens($data);
            $fornecedoresImportados = $this->importarFornecedores($data);
            $this->importarValoresEJulgamento($fornecedoresImportados,$data);
            $this->atualizarSituacaoLicitacao($data);
            $this->inserirAndamentoSolicitacao($data);

            DB::commit();

            return [
                'status' => 200,
                'message' => 'Importação de fornecedores, propostas e julgamentos realizados com sucesso.',
                'data' => []
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            return [
                'status' => 500,
                'message' => 'Erro ao importar orçamento: ' . $e->getMessage(),
                'data' => []
            ];
        }
    }
    private function inserirAndamentoSolicitacao($data)
    {
        $DbhistandamentosolicitacaoRepository = new DbhistandamentosolicitacaoRepository();
        $SolicitaRepository = new SolicitaRepository();
        $oDadosLicitacao = $SolicitaRepository->getSolicitaOnLicitacao($data->l20_codigo);

        $aAndamentoSolicitacao = [];
        $aAndamentoSolicitacao['db150_documento'] = $data->l20_codigo;
        $aAndamentoSolicitacao['db150_tipodocumento'] = 4;
        $aAndamentoSolicitacao['db150_descricao'] = 'Julgamento do(a) '.utf8_decode($oDadosLicitacao->l03_descr).' n° '.$oDadosLicitacao->l20_numero.'/'.$oDadosLicitacao->l20_anousu;
        $aAndamentoSolicitacao['db150_usuario'] = db_getsession("DB_id_usuario");
        $aAndamentoSolicitacao['db150_data'] = date('Y-m-d');
        $aAndamentoSolicitacao['db150_hora']    = date("H:i:s");
        $aAndamentoSolicitacao['db150_departamento'] = db_getsession("DB_coddepto");
        $aAndamentoSolicitacao['db150_solicitacaoorigem'] = $oDadosLicitacao->pc10_numero;
        $aAndamentoSolicitacao['db150_ultimoandamento'] = ' - ';
        $DbhistandamentosolicitacaoRepository->insert($aAndamentoSolicitacao);
    }

    private function verificarTipoProcesso($data){

        $liclicitaRepository = new LiclicitaRepository();
        $licitacao = $liclicitaRepository->getDispensasInexigibilidadeByCodigo($data->l20_codigo);

        $tiposPermitidos = [100, 101];

        if (!in_array($licitacao->l03_pctipocompratribunal, $tiposPermitidos)) {
            throw new \Exception("A importação de dados orçamento está limitada a tipos de processos DISPENSA DE LICITACAO e INEXIGIBILIDADE.");
        }
    }

    private function verificarLicitacaoComItemCota($data){

        $itensCota = DB::table('pcprocitem')
        ->join('solicitem', 'pc81_solicitem', '=', 'pc11_codigo')
        ->where('pc81_codproc', $data->pc80_codproc)
        ->where('pc11_reservado', true)
        ->first();

        if ($itensCota) {
            throw new \Exception("A importação de dados orçamento está limitada a processos sem itens Cota.");
        }
    }

    private function verificarFornecedoresCadastrados($data){

        $fornecedoresCadastrados = DB::table('pcorcamfornelic')->where('pc31_liclicita', $data->l20_codigo)->exists();

        if($fornecedoresCadastrados){
            throw new \Exception("Há um ou mais fornecedores lançados na licitação, verifique.");
        }
    }

    private function verificarItensSemLote($data){
        $sequencialItensLicitacao = DB::table('liclicitem')
            ->where('l21_codliclicita', $data->l20_codigo)
            ->pluck('l21_codigo')
            ->toArray();

        $totalItens = count($sequencialItensLicitacao);

        $totalItensComLote = DB::table('liclicitemlote')
            ->whereIn('l04_liclicitem', $sequencialItensLicitacao)
            ->whereNotNull('l04_descricao')
            ->count();

        if ($totalItensComLote < $totalItens) {
            throw new \Exception("Itens sem lote. Defina um lote para todos os itens antes de prosseguir com a importação.");
        }
    }

    private function getCodigoOrcamentoOriginal($data){
        return DB::table('pcprocitem')
        ->join('pcorcamitemproc', 'pc81_codprocitem', '=', 'pc31_pcprocitem')
        ->join('pcorcamitem', 'pc22_orcamitem', '=', 'pc31_orcamitem')
        ->where('pc81_codproc', $data->pc80_codproc)
        ->limit(1)
        ->value('pc22_codorc');
    }

    private function atualizarSituacaoLicitacao($data){

        Liclicita::where('l20_codigo', $data->l20_codigo)->update(['l20_licsituacao' => self::SITUACAO_JULGADA]);

        $dadosAlteracaoSituacao = [
            'l11_id_usuario'   => $data->id_usuario,
            'l11_licsituacao'  => self::SITUACAO_JULGADA,
            'l11_liclicita'    => $data->l20_codigo,
            'l11_obs'          => 'Licitação julgada com dados do orçamento de pc',
            'l11_data'         => $data->datajulgamento,
            'l11_hora'         => $data->horaatual,
        ];

        // Grava a alteração de situação da licitação em histórico.

        LicLicitaSituacao::create($dadosAlteracaoSituacao);

    }

    private function inserirOrcamento($data){

        $dadosOrcamento = [
            'pc20_dtate' => $data->datausu,
            'pc20_hrate' => $data->horaatual,
            'pc20_obs'   => 'Lançamento via importação orçamento PC',
        ];

        $orcamento = PcOrcam::create($dadosOrcamento);

        $this->codigoNovoOrcamento = $orcamento->pc20_codorc;

    }

    private function inserirItens($data){

        $itensLicitacao = DB::table('liclicitem')->where('l21_codliclicita', $data->l20_codigo)->get();

        foreach ($itensLicitacao as $itemLicitacao) {
            // Cria item para o novo orçamento
            $itemOrcamento = Pcorcamitem::create(['pc22_codorc' => $this->codigoNovoOrcamento,]);

            // Prepara array para vincular os itens do orçamento aos itens da licitação.
            $dadosPcOrcamItemLic[] = [
                'pc26_orcamitem'  => $itemOrcamento->pc22_orcamitem,
                'pc26_liclicitem' => $itemLicitacao->l21_codigo,
            ];

        }

        // vincula itens do orçamento aos itens da licitação.
        DB::table('licitacao.pcorcamitemlic')->insert($dadosPcOrcamItemLic);
    }

    private function importarFornecedores($data){

        $codigoOrcamentoOriginal = $this->getCodigoOrcamentoOriginal($data);

        // Forncedores vinculados ao orçamento
        $fornecedores = DB::table('pcorcamforne')->where('pc21_codorc', $codigoOrcamentoOriginal)->get();

        $fornecedoresImportados = [];

        foreach ($fornecedores as $fornecedor) {

            $dadosPcorcamforne = [
                'pc21_codorc' => $this->codigoNovoOrcamento,
                'pc21_numcgm' => $fornecedor->pc21_numcgm,
            ];

            // Replicando fornecedores do orçamento.
            $pcorcamforne = Pcorcamforne::create($dadosPcorcamforne);

            // Salva dados no array de retorno
            $fornecedoresImportados[] = $pcorcamforne;

            $dadosPcorcamfornelic = [
                'pc31_orcamforne'           => $pcorcamforne->pc21_orcamforne,
                'pc31_dtretira'             => $data->datausu,
                'pc31_horaretira'           => $data->horaatual,
                'pc31_liclicitatipoempresa' => 1,
                'pc31_regata'               => 2,
                'pc31_renunrecurso'         => 2,
                'pc31_liclicita'            => $data->l20_codigo,
            ];

            // Replicando fornecedores da licitação.
            Pcorcamfornelic::create($dadosPcorcamfornelic);
        }

        return $fornecedoresImportados;

    }

    private function importarValoresEJulgamento($fornecedoresImportados,$data){

        $codigoOrcamentoOriginal = $this->getCodigoOrcamentoOriginal($data);

        // Forncedores vinculados ao orçamento originial
        $fornecedores = DB::table('pcorcamforne')->where('pc21_codorc', $codigoOrcamentoOriginal)->get();

        $itensImportados = DB::table('pcorcamitemlic')
        ->join('liclicitem', 'pc26_liclicitem', '=', 'l21_codigo')
        ->whereIn('pc26_liclicitem', function ($query) use ($data) {
            $query->select('l21_codigo')
                  ->from('liclicitem')
                  ->where('l21_codliclicita', $data->l20_codigo);
        })
        ->get();

        $dadosLogJulgamento = [
            'pc92_usuario'         => $data->id_usuario,
            'pc92_datajulgamento'  => $data->datajulgamento,
            'pc92_hora'            => $data->horaatual,
            'pc92_ativo'           => true,
        ];

        $logJulgamento = Pcorcamjulgamentolog::create($dadosLogJulgamento);
        $sequencialLogJulgamento = $logJulgamento->pc92_sequencial;

        // percorre sobre os fornecedores e itens previamente importados e replica as informaçoes dos valores e julgamento dos itens.
        foreach ($fornecedoresImportados as $fornecedorImportado) {

            $codigoFornecedorOriginal = $fornecedores->firstWhere('pc21_numcgm', $fornecedorImportado->pc21_numcgm)->pc21_orcamforne;

            foreach ($itensImportados as $itemImportado) {
                $valoresDoItem = $this->replicarValoresDoItem($itemImportado, $fornecedorImportado, $codigoFornecedorOriginal);
                $this->replicarJulgamentoDoItem($itemImportado, $fornecedorImportado, $codigoFornecedorOriginal, $sequencialLogJulgamento,$valoresDoItem);
            }
        }

    }

    private function replicarValoresDoItem($itemImportado, $fornecedorImportado, $codigoFornecedorOriginal)
    {
        $valoresDoItemParaReplicar = DB::table('pcorcamval')
            ->join('pcorcamitem', 'pc22_orcamitem', '=', 'pc23_orcamitem')
            ->join('pcorcamitemproc', 'pc31_orcamitem', '=', 'pc22_orcamitem')
            ->where('pc23_orcamforne', $codigoFornecedorOriginal)
            ->where('pc31_pcprocitem', $itemImportado->l21_codpcprocitem)
            ->first();

        if ($valoresDoItemParaReplicar) {
            DB::table('compras.pcorcamval')->insert([
                'pc23_orcamforne'         => $fornecedorImportado->pc21_orcamforne,
                'pc23_orcamitem'          => $itemImportado->pc26_orcamitem,
                'pc23_valor'              => $valoresDoItemParaReplicar->pc23_valor,
                'pc23_quant'              => $valoresDoItemParaReplicar->pc23_quant,
                'pc23_obs'                => $valoresDoItemParaReplicar->pc23_obs,
                'pc23_vlrun'              => $valoresDoItemParaReplicar->pc23_vlrun,
                'pc23_validmin'           => $valoresDoItemParaReplicar->pc23_validmin,
                'pc23_percentualdesconto' => $valoresDoItemParaReplicar->pc23_percentualdesconto,
                'pc23_perctaxadesctabela' => $valoresDoItemParaReplicar->pc23_perctaxadesctabela,
            ]);
        }

        return $valoresDoItemParaReplicar;
    }

    private function replicarJulgamentoDoItem($itemImportado, $fornecedorImportado, $codigoFornecedorOriginal, $sequencialLogJulgamento,$valoresDoItem)
    {
        $pontuacaoDoItemParaReplicar = DB::table('pcorcamitemproc')
            ->join('pcorcamjulg', 'pc31_orcamitem', '=', 'pc24_orcamitem')
            ->where('pc24_orcamforne', $codigoFornecedorOriginal)
            ->where('pc31_pcprocitem', $itemImportado->l21_codpcprocitem)
            ->first();

        if ($pontuacaoDoItemParaReplicar) {
            DB::table('pcorcamjulg')->insert([
                'pc24_orcamitem'   => $itemImportado->pc26_orcamitem,
                'pc24_pontuacao'   => $pontuacaoDoItemParaReplicar->pc24_pontuacao,
                'pc24_orcamforne'  => $fornecedorImportado->pc21_orcamforne,
            ]);


            if ($pontuacaoDoItemParaReplicar->pc24_pontuacao == self::PONTUACAO_VENCEDORA) {
                Pcorcamjulgamentologitem::create([
                    'pc93_pcorcamjulgamentolog' => $sequencialLogJulgamento,
                    'pc93_pcorcamitem'          => $itemImportado->pc26_orcamitem,
                    'pc93_pcorcamforne'         => $fornecedorImportado->pc21_orcamforne,
                    'pc93_valorunitario'        => $valoresDoItem->pc23_vlrun,
                    'pc93_pontuacao'            => self::PONTUACAO_VENCEDORA,
                ]);
            }
        }
    }
}
