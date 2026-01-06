<?php

namespace App\Http\Controllers\Modules\Patrimonial\Licitacoes\Procedimentos\JulgamentoPorLance\FaseDeLances;

use App\Exceptions\Modules\Patrimonial\Licitacoes\Procedimentos\JulgamentoPorLance\FaseDeLances\JulgamentoException;
use App\Http\Controllers\DataGridController;
use App\Http\Requests\Modules\Patrimonial\Licitacoes\Procedimentos\JulgamentoPorLance\FaseDeLances\AnexarDocumentoLicitacaoRequest;
use App\Http\Requests\Modules\Patrimonial\Licitacoes\Procedimentos\JulgamentoPorLance\FaseDeLances\FinalizarRequest;
use App\Http\Requests\Modules\Patrimonial\Licitacoes\Procedimentos\JulgamentoPorLance\FaseDeLances\Julgamento\AlterarStatusFornecedorLicRequest;
use App\Http\Requests\Modules\Patrimonial\Licitacoes\Procedimentos\JulgamentoPorLance\FaseDeLances\Julgamento\AlterarStatusItemRequest;
use App\Http\Requests\Modules\Patrimonial\Licitacoes\Procedimentos\JulgamentoPorLance\FaseDeLances\Julgamento\LimparLancesRequest;
use App\Models\Patrimonial\Licitacao\Liclicita;
use App\Models\Patrimonial\Licitacao\Liclicitem;
use App\Models\Patrimonial\Licitacao\Pcorcamanexos;
use App\Repositories\Patrimonial\Compras\PcorcamitemRepository;
use App\Repositories\Patrimonial\Licitacao\JulgForneRepository;
use App\Repositories\Patrimonial\Licitacao\JulgForneStatusRepository;
use App\Repositories\Patrimonial\Licitacao\JulgItemRepository;
use App\Repositories\Patrimonial\Licitacao\LicilicitemRepository;
use App\Repositories\Patrimonial\Licitacao\LiclicitaRepository;
use App\Repositories\Patrimonial\Licitacao\LiclicitemLoteRepository;
use App\Repositories\Patrimonial\Licitacao\PcorcamanexosRepository;
use App\Services\Patrimonial\Licitacao\Procedimentos\JulgamentoPorLance\FaseDeLancesService;
use App\Services\Patrimonial\Licitacao\Procedimentos\JulgamentoPorLance\JulgamentoItemService;
use App\Services\Patrimonial\Licitacao\Procedimentos\JulgamentoPorLance\JulgamentoLoteService;
use App\Support\String\StringHelper;
use App\Traits\ValidatesControllerProperties;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class FaseDeLancesController extends DataGridController
{
    use ValidatesControllerProperties;

    protected $julgamentoItemService;
    protected $faseDeLancesService;
    protected $julgamentoLoteService;
    protected $pcorcamitemRepository;
    protected $liclicitemLoteRepository;
    protected $julgItemRepository;
    protected $julgForneRepository;
    protected $julgForneStatusRepository;
    protected $liclicitaRepository;
    protected $licilicitemRepository;
    private $columns;

    /**
     * Construtor do controller para injeção de dependência do JulgamentoService.
     *
     * @param FaseDeLancesService $faseDeLancesService
     */
    public function __construct(
        FaseDeLancesService $faseDeLancesService,
        JulgamentoItemService $julgamentoItemService,
        JulgamentoLoteService $julgamentoLoteService,
        LicilicitemRepository $licilicitemRepository,
        LiclicitaRepository $liclicitaRepository,
        PcorcamitemRepository $pcorcamitemRepository,
        LiclicitemLoteRepository $liclicitemLoteRepository,
        JulgItemRepository $julgItemRepository,
        JulgForneRepository $julgForneRepository,
        JulgForneStatusRepository $julgForneStatusRepository
    )
    {
        $this->faseDeLancesService = $faseDeLancesService;
        $this->julgamentoItemService = $julgamentoItemService;
        $this->julgamentoLoteService = $julgamentoLoteService;
        $this->licilicitemRepository = $licilicitemRepository;
        $this->liclicitaRepository = $liclicitaRepository;
        $this->pcorcamitemRepository = $pcorcamitemRepository;
        $this->liclicitemLoteRepository = $liclicitemLoteRepository;
        $this->julgItemRepository = $julgItemRepository;
        $this->julgForneRepository = $julgForneRepository;
        $this->julgForneStatusRepository = $julgForneStatusRepository;

        $this->columns = [
            ['label' => ['name' => StringHelper::convertToUtf8('Código'),           'id' => 'codigo',       'width' => '7%',  'align' => 'center'],     'name' => 'l20_codigo'],
            ['label' => ['name' => StringHelper::convertToUtf8('Processo'),         'id' => 'processo',     'width' => '9%',  'align' => 'center'],     'name' => 'l20_edital'],
            ['label' => ['name' => StringHelper::convertToUtf8('Exercício'),        'id' => 'exercicio',    'width' => '9%',  'align' => 'center'],     'name' => 'l20_anousu'],
            ['label' => ['name' => StringHelper::convertToUtf8('Modalidade'),       'id' => 'modalidade',   'width' => '20%', 'align' => 'left'],       'name' => 'l03_descr'],
            ['label' => ['name' => StringHelper::convertToUtf8('Numeração'),        'id' => 'numeracao',    'width' => '12%',  'align' => 'center'],    'name' => 'l20_numero'],
            ['label' => ['name' => StringHelper::convertToUtf8('Edital'),           'id' => 'edital',       'width' => '7%',  'align' => 'center'],     'name' => 'l20_nroedital'],
            ['label' => '',                                                                                                                             'name' => 'l20_objeto as l20_objeto_full'],
            ['label' => '',                                                                                                                             'name' => 'l20_mododisputa'],
            ['label' => ['name' => StringHelper::convertToUtf8('Objeto'),           'id' => 'objeto',       'width' => '50%', 'align' => 'left'],       'name' => 'l20_objeto'],
        ];

        $this->validateRequiredProperties();
    }

    /**
     * Exibe a página principal de Fase de Lances.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $param = $this->faseDeLancesService->obterParametros();
        $statusItens = $this->faseDeLancesService->obterStatusDosItens();

        $statusItensLabels = [];

        foreach ($statusItens as $key => $statusItem) {
            $key++;
            if ($statusItem['l31_codigo'] !== 2 && $statusItem['l31_codigo'] !== 7) {
                $statusItensLabels[$key] = $statusItem['l31_label'];
            }
        }

        $statusFornecedores = $this->faseDeLancesService->obterStatusDosFornecedoresLic();

        $statusFornecedoresLabels = [];

        foreach ($statusFornecedores as $key => $statusFornecedor) {
            $key++;
            $statusFornecedoresLabels[$key] = $statusFornecedor['l37_label'];
        }

        $redirect = request('redirect') ?? null;

        return view()->file(base_path('resources/legacy/licitacao/lic_fasedelance.php'), [
            "columns" => $this->columns,
            "param" => $param,
            "statusItensLabels" => $statusItensLabels,
            "statusFornecedoresLabels" => $statusFornecedoresLabels,
            "redirect" => $redirect
        ]);
    }

    /**
     * Recupera os dados de Licitação para o grid.
     *
     * @param Liclicita $model
     * @param Request $request
     * @return JsonResource
     */
    public function getLiclicita(Liclicita $model, Request $request) : JsonResource
    {
        $request = $request->merge([
            'filter' => $request->input('filter', 'l20_lances:true,l20_instit:' . Session::get('DB_instit')),
            'order' => $request->input('order', 'l20_codigo'),
            'dir' => $request->input('dir', 'desc'),
        ]);

        $query = $model->newQuery();
        $columns = $this->columns($request, $query, $this->columns);
        
        $indices = array_keys($columns, 'l20_objeto');

        foreach ($indices as $indice) {
            unset($columns[$indice]);
        }

        $columns = array_values($columns);

        $this->includeColumns($columns, $query);

        if ($request->input('truncate') == 'false') {
            $query->addSelect(DB::raw("l20_objeto as l20_objeto"));
        } else {
            $query->addSelect(DB::raw("CASE WHEN LENGTH(l20_objeto) > 50 THEN CONCAT(SUBSTRING(l20_objeto, 1, 100), ' ...') ELSE l20_objeto END as l20_objeto"));
        }

        $this->include($request, $query);
        $query->join('licitacao.cflicita', 'liclicita.l20_codtipocom', '=', 'licitacao.cflicita.l03_codigo');
        $this->order($request, $query);
        $page = $request->query('page', 1);
        $show = $request->query('show', $query->getModel()->getPerPage());
        $this->filter($query, $request, $this->columns);
        $query->whereIn('l20_licsituacao', [0, 1]);

        return $this->newCollection(
            $query->paginate($show, $page),
            $this->columns
        );
    }

    /**
     * Recupera os itens da Licitação para o grid.
     *
     * @param Liclicitem $model
     * @param Request $request
     * @return \Illuminate\Http\Resources\Json\JsonResource
     */
    public function getLiclicitaItens(Liclicitem $model, Request $request)
    {
        $columns = [
            ['label' => ['name' => StringHelper::convertToUtf8('Seq.Item'),      'id' => 'seq.item',        'width' => '7%',    'align' => 'center'],      'name' => 'l21_ordem'],
            ['label' => ['name' => StringHelper::convertToUtf8('Item'),          'id' => 'item',            'width' => '7%',    'align' => 'center'],      'name' => 'pc01_codmater'],
            ['label' => ['name' => StringHelper::convertToUtf8('Descrição'),     'id' => 'descricao',       'width' => '60%',   'align' => 'left'],        'name' => 'pc01_descrmater'],
            ['label' => ['name' => StringHelper::convertToUtf8('Status'),        'id' => 'status',          'width' => '7%',    'align' => 'center'],      'name' => 'l31_label'],
            ['label' => '',                                                                                                                                'name' => 'pc22_orcamitem'],
            ['label' => '',                                                                                                                                'name' => 'pc01_complmater'],
            ['label' => '',                                                                                                                                'name' => 'pc11_reservado'],
            ['label' => '',                                                                                                                                'name' => 'pc11_codigo'],
        ];

        $request = $request->merge([
            'order' => $request->input('order', 'l21_ordem'),
            'dir' => $request->input('dir', 'asc'),
        ]);

        // Inicia uma nova consulta no modelo Liclicitem
        $query = $model->newQuery();

        $columnsNames = $this->columns($request, $query, $columns);
        $this->includeColumns($columnsNames, $query);

        $query->join('compras.pcprocitem', 'pcprocitem.pc81_codprocitem', '=', 'licitacao.liclicitem.l21_codpcprocitem')
            ->join('compras.solicitem', 'solicitem.pc11_codigo', '=', 'pcprocitem.pc81_solicitem')
            ->join('compras.solicitempcmater', 'solicitempcmater.pc16_solicitem', '=', 'solicitem.pc11_codigo')
            ->join('compras.pcmater', 'pcmater.pc01_codmater', '=', 'solicitempcmater.pc16_codmater')
            ->join('licitacao.pcorcamitemlic', 'pcorcamitemlic.pc26_liclicitem', '=', 'liclicitem.l21_codigo')
            ->join('compras.pcorcamitem', 'pcorcamitem.pc22_orcamitem', '=', 'pcorcamitemlic.pc26_orcamitem')
            ->leftJoin('licitacao.julgitem', 'julgitem.l30_orcamitem', '=', 'pcorcamitem.pc22_orcamitem')
            ->leftJoin('licitacao.julgitemstatus', 'julgitemstatus.l31_codigo', '=', 'julgitem.l30_julgitemstatus');

        // Ordena os resultados para que os itens com status "Em aberto" apareçam primeiro
        $query->orderByRaw("CASE WHEN l31_label IS NULL OR l31_label = '' OR LOWER(l31_label) = 'em aberto' THEN 0 ELSE 1 END ASC");

        // Ordena os resultados para que os itens julgados apareçam por ultimo
        $query->orderByRaw("CASE WHEN LOWER(l31_label) = 'julgado' THEN 1 ELSE 0 END ASC");

        $this->order($request, $query);

        $page = $request->query('page', 1);
        $show = $request->query('show', $query->getModel()->getPerPage());

        $this->filter($query, $request, $columns);

        $collection = $query->paginate($show, ['*'], 'page', $page);

        $collection->getCollection()->transform(function ($item) {
            if (empty($item->l31_label)) {
                $item->l31_label = 'Em aberto';
            }
            return $item;
        });

        return $this->newCollection(
            $collection,
            $columns
        );
    }

    /**
     * Recupera os lotes da Licitação para o grid.
     *
     * @param Liclicitem $model
     * @param Request $request
     * @return \Illuminate\Http\Resources\Json\JsonResource
     */
    public function getLiclicitaLotes(Liclicitem $model, Request $request)
    {
        $columns = [
            ['label' => ['name' => StringHelper::convertToUtf8('N.Lote'),        'id' => 'n.lote',      'width' => '15%',    'align' => 'center'],   'name' => 'l04_numerolote'],
            ['label' => ['name' => StringHelper::convertToUtf8('Descrição'),     'id' => 'descricao',   'width' => '65%',    'align' => 'left'],     'name' => 'l04_descricao'],
            ['label' => ['name' => StringHelper::convertToUtf8('Status'),        'id' => 'status',      'width' => '20%',    'align' => 'left'],     'name' => 'l31_label'],
        ];

        // Inicia uma nova consulta no modelo Liclicitem
        $query = $model->newQuery();

        $columnsNames = $this->columns($request, $query, $columns);
        $this->includeColumns($columnsNames, $query);

        $query->join('compras.pcprocitem', 'compras.pcprocitem.pc81_codprocitem', '=', 'licitacao.liclicitem.l21_codpcprocitem')
            ->join('compras.solicitem', 'compras.solicitem.pc11_codigo', '=', 'compras.pcprocitem.pc81_solicitem')
            ->join('compras.solicitempcmater', 'compras.solicitempcmater.pc16_solicitem', '=', 'compras.solicitem.pc11_codigo')
            ->join('compras.pcmater', 'compras.pcmater.pc01_codmater', '=', 'compras.solicitempcmater.pc16_codmater')
            ->join('licitacao.pcorcamitemlic', 'licitacao.pcorcamitemlic.pc26_liclicitem', '=', 'licitacao.liclicitem.l21_codigo')
            ->join('compras.pcorcamitem', 'compras.pcorcamitem.pc22_orcamitem', '=', 'licitacao.pcorcamitemlic.pc26_orcamitem')
            ->join('licitacao.liclicitemlote', 'licitacao.liclicitemlote.l04_liclicitem', '=', 'licitacao.liclicitem.l21_codigo')
            ->leftJoin('licitacao.julgitem', 'licitacao.julgitem.l30_numerolote', '=', 'licitacao.liclicitemlote.l04_numerolote')
            ->leftJoin('licitacao.julgitemstatus', 'licitacao.julgitemstatus.l31_codigo', '=', 'licitacao.julgitem.l30_julgitemstatus')
            ->groupBy('l04_numerolote', 'l04_descricao', 'l31_label');

        // Ordena os resultados para que os itens com status "Em aberto" apareçam primeiro
        $query->orderByRaw("CASE WHEN l31_label IS NULL OR l31_label = '' OR LOWER(l31_label) = 'em aberto' THEN 0 ELSE 1 END ASC");
        
        // Ordena os resultados para que os lotes julgados apareçam por ultimo
        $query->orderByRaw("CASE WHEN LOWER(l31_label) = 'julgado' THEN 1 ELSE 0 END ASC");

        $this->order($request, $query);

        $page = $request->query('page', 1);
        $show = $request->query('show', $query->getModel()->getPerPage());

        $this->filter($query, $request, $columns);

        $collection = $query->paginate($show, ['*'], 'page', $page);

        $cont = 1;
        $collection->getCollection()->transform(function ($item) use (&$cont) {
            if (empty($item->l31_label)) {
                $item->l31_label = 'Em aberto';
            }
            return $item;
        });

        return $this->newCollection(
            $collection,
            $columns
        );
    }

    public function getFornecedores(Liclicitem $model, Request $request)
    {
        $columns = [
            ['label' => ['name' => StringHelper::convertToUtf8('Cod Participante'),    'id' => 'codParticipante',       'width' => '10%',    'align' => 'center'],   'name' => 'pc21_orcamforne'],
            ['label' => ['name' => StringHelper::convertToUtf8('CNPJ'),                'id' => 'cnpj',                  'width' => '20%',    'align' => 'left'],     'name' => 'z01_cgccpf'],
            ['label' => ['name' => StringHelper::convertToUtf8('Razão Social'),        'id' => 'razaoSocial',           'width' => '40%',    'align' => 'left'],     'name' => 'z01_nome'],
            ['label' => ['name' => StringHelper::convertToUtf8('Situação'),            'id' => 'situacao',              'width' => '30%',    'align' => 'left'],     'name' => 'l37_label'],
            ['label' => '',                                                                                                                                          'name' => 'l37_codigo'],
            ['label' => '',                                                                                                                                          'name' => 'l38_julgfornelicstatus'],
        ];

        // Inicia uma nova consulta no modelo Liclicitem
        $query = $model->newQuery();

        $columnsNames = $this->columns($request, $query, $columns);
        $this->includeColumns($columnsNames, $query);

        $query->join('licitacao.pcorcamitemlic', 'licitacao.pcorcamitemlic.pc26_liclicitem', '=', 'licitacao.liclicitem.l21_codigo')
            ->join('compras.pcorcamitem', 'compras.pcorcamitem.pc22_orcamitem', '=', 'licitacao.pcorcamitemlic.pc26_orcamitem')
            ->join('licitacao.liclicita', 'licitacao.liclicita.l20_codigo', '=', 'licitacao.liclicitem.l21_codliclicita')
            ->join('compras.pcorcam', 'compras.pcorcam.pc20_codorc', '=', 'compras.pcorcamitem.pc22_codorc')
            ->join('compras.pcorcamforne', 'compras.pcorcamforne.pc21_codorc', '=', 'compras.pcorcam.pc20_codorc')
            ->join('protocolo.cgm', 'protocolo.cgm.z01_numcgm', '=', 'compras.pcorcamforne.pc21_numcgm')
            ->join('licitacao.pcorcamfornelic', 'licitacao.pcorcamfornelic.pc31_orcamforne', '=', 'compras.pcorcamforne.pc21_orcamforne')
            ->join('compras.pcprocitem', 'compras.pcprocitem.pc81_codprocitem', '=', 'licitacao.liclicitem.l21_codpcprocitem')
            ->join('compras.pcorcamitemproc', 'compras.pcorcamitemproc.pc31_pcprocitem', '=', 'compras.pcprocitem.pc81_codprocitem')
            ->join('compras.pcorcamitem as orcitemcompras', 'orcitemcompras.pc22_orcamitem', '=', 'compras.pcorcamitemproc.pc31_orcamitem')
            ->join('sicom.itemprecoreferencia', 'sicom.itemprecoreferencia.si02_itemproccompra', '=', 'orcitemcompras.pc22_orcamitem')
            ->leftJoin('licitacao.julgfornelic', function($join) {
                $join->on('julgfornelic.l38_liclicita', '=', 'liclicita.l20_codigo')
                     ->on('julgfornelic.l38_orcamforne', '=', 'pcorcamforne.pc21_orcamforne');
            })
            ->leftJoin('licitacao.julgfornelicstatus', 'julgfornelic.l38_julgfornelicstatus', '=', 'julgfornelicstatus.l37_codigo')
            ->groupBy([
                'compras.pcorcamforne.pc21_orcamforne',
                'protocolo.cgm.z01_cgccpf',
                'protocolo.cgm.z01_nome',
                'julgfornelicstatus.l37_codigo',
                'julgfornelicstatus.l37_label',
                'julgfornelic.l38_julgfornelicstatus'
            ]);

        $this->order($request, $query);

        $page = $request->query('page', 1);
        $show = $request->query('show', $query->getModel()->getPerPage());

        $this->filter($query, $request, $columns);

        $collection = $query->paginate($show, ['*'], 'page', $page);

        $cont = 1;
        $collection->getCollection()->transform(function ($item) use (&$cont) {
            $documentoFormatado = StringHelper::formatarDocumento($item->z01_cgccpf);
            $item->z01_cgccpf = $documentoFormatado['formatado'];

            if (empty($item->l37_label)) {
                $item->l37_label = 'Normal';
            }

            return $item;
        });

        return $this->newCollection(
            $collection,
            $columns
        );
    }

    /**
     * Finaliza uma licitação de modo de disputa fechado e retorna o status.
     * Em caso de falha, lança exceções personalizadas ou genéricas conforme o tipo de erro.
     * 
     * @param FinalizarRequest $request A requisição com os dados para finalizar o julgamento.
     * 
     * @return \Illuminate\Http\JsonResponse Resposta com a mensagem de sucesso ou erro.
     * 
     * @throws JulgamentoException Se ocorrer erro no processo de finalização.
     * @throws \Exception Se ocorrer erro inesperado.
     */
    public function finalizar(FinalizarRequest $request)
    {
        $validated = $request->validated();
        $param = $this->faseDeLancesService->obterParametros();

        try {

            if ($validated['tipoJulg'] == 1) {

                $fornecedoresEPropostas = $this->julgamentoItemService->obterListaDeFornecedoresEProposta($validated['licitacaoCodigo'], $validated['licitacaoItemCodigo'], $param->l13_clapercent, true);

                if ($fornecedoresEPropostas->isEmpty()) {

                    $pcorcamitem = $this->licilicitemRepository->getPcorcamitemThroughLiclicitemAndLiclicta($validated['licitacaoCodigo'], $validated['licitacaoItemCodigo']);

                    $alterarStatusItem = $this->julgamentoItemService->alterarStatusItem(
                        $pcorcamitem->pc22_orcamitem,
                        8,
                        mb_convert_encoding('O status do item foi alterado para em aberto após a remoção dos lances.', 'UTF-8', 'ISO-8859-1'),
                    );

                    if ($alterarStatusItem) {
                        return response()->json(['warning' => StringHelper::convertToUtf8('%#JUF01% A proposta associada ao item selecionado não foi encontrada. O status do item foi alterado para "Frustado".')], 400);
                    } else {
                        return response()->json(['error' => StringHelper::convertToUtf8('%#JUF03% A proposta associada ao item selecionado não foi encontrada.')], 400);
                    }

                } else {

                    foreach ($fornecedoresEPropostas as $i => $fornecedorEProposta) {
                        $this->julgamentoItemService->registrarLance(
                            $validated['licitacaoCodigo'],
                            $validated['licitacaoItemCodigo'],
                            $fornecedorEProposta->pc21_orcamforne,
                            null,
                            $fornecedorEProposta->pc22_orcamitem
                        );
                    }
    
                    $finalizar = $this->julgamentoItemService->finalizar(
                        $validated['licitacaoCodigo'],
                        $validated['licitacaoItemCodigo'],
                        $fornecedoresEPropostas[0]->pc22_orcamitem,
                    );
                }

                if ($this->julgamentoItemService->obterEValidarItensDaLicitacao($validated['licitacaoCodigo']) && $finalizar) {
                    $situacaoLicitacao = $this->faseDeLancesService->atualizarERegistrarSituacaoLicitacao($validated['licitacaoCodigo'], 1, Session::get('DB_id_usuario'), 'Julgamento por lance finalizado');
                }

            } else if ($validated['tipoJulg'] == 3) {

                $fornecedoresEPropostas = $this->julgamentoLoteService->obterListaDeFornecedoresEProposta($validated['licitacaoCodigo'], $validated['numeroLoteCodigo'], $param->l13_clapercent, true);

                if ($fornecedoresEPropostas->isEmpty()) {

                    $pcorcamitem = $this->licilicitemRepository->getPcorcamitemThroughLiclicitemloteAndLiclicta($validated['licitacaoCodigo'], $validated['numeroLoteCodigo']);

                    $alterarStatusItem = $this->julgamentoItemService->alterarStatusItem(
                        $pcorcamitem->pc22_orcamitem,
                        8,
                        mb_convert_encoding('O status do item foi alterado para em aberto após a remoção dos lances.', 'UTF-8', 'ISO-8859-1'),
                    );

                    if ($alterarStatusItem) {
                        return response()->json(['warning' => StringHelper::convertToUtf8('%#JUF01% A proposta associada ao item selecionado não foi encontrada. O status do item foi alterado para "Frustado".')], 400);
                    } else {
                        return response()->json(['error' => StringHelper::convertToUtf8('%#JUF04% A proposta associada ao item selecionado não foi encontrada.')], 400);
                    }

                } else {

                    $lancesParaOLote = $this->julgamentoLoteService->obterCodigoDoItemDeJulgamento($validated['numeroLoteCodigo']);
    
                    if (!empty($lancesParaOLote)) {
                        $this->julgamentoLoteService->limparLances(
                            $validated['numeroLoteCodigo']
                        );
                    }
    
                    foreach ($fornecedoresEPropostas as $i => $fornecedorEProposta) {
                        $this->julgamentoLoteService->registrarLance(
                            $validated['licitacaoCodigo'], 
                            $fornecedorEProposta->pc21_orcamforne,
                            $fornecedorEProposta->l224_vlrun,
                            $validated['numeroLoteCodigo'],
                            false
                        );
                    }
    
                    $finalizar = $this->julgamentoLoteService->finalizar(
                        $validated['numeroLoteCodigo'],
                        $validated['tipoJulg'],
                    );
                }
                
                if ($this->julgamentoLoteService->obterEValidarLotesDaLicitacao($validated['licitacaoCodigo']) && $finalizar) {
                    $situacaoLicitacao = $this->faseDeLancesService->atualizarERegistrarSituacaoLicitacao($validated['licitacaoCodigo'], 1, Session::get('DB_id_usuario'), 'Julgamento por lance finalizado');
                }
            }

            return response()->json([
                'message' => 'Julgamento finalizado com sucesso.',
                'finalizar' => $finalizar,
            ], 200);

        } catch (JulgamentoException $e) {

            return response()->json(['error' => StringHelper::convertToUtf8($e->getMessage())], 400);

        } catch (\Exception $e) {

            return response()->json(['error' => 'Erro inesperado.'], 500);

        }
    }

    /**
     * Altera o status de um item com motivo detalhado.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function alterarStatusItem(AlterarStatusItemRequest $request)
    {
        $validated = $request->validated();

        $codigosItensOuLotesLista = explode(",", $validated['ids']);

        try {

            if ($validated['tipoJulg'] == 1) {

                $licitacao = $this->pcorcamitemRepository->getLicititaThroughPcorcamitem($codigosItensOuLotesLista[0]);

                if (!$licitacao) {
                    return response()->json(['error' => StringHelper::convertToUtf8('Erro #90S: Ocorreu uma exceção ao tentar buscar a licitação selecionada. Verifique os detalhes e tente novamente.')], 400);
                }

                $obterEValidarItensDaLicitacaoAntesDoUpdate = $this->julgamentoItemService->obterEValidarItensDaLicitacao($licitacao->l20_codigo);

                $status = $this->julgamentoItemService->alterarStatusItem(
                    $validated['ids'],
                    $validated['categorias'],
                    $validated['motivo']
                );

                if ($this->julgamentoItemService->obterEValidarItensDaLicitacao($licitacao->l20_codigo) && $status) {
                    $situacaoLicitacao = $this->faseDeLancesService->atualizarERegistrarSituacaoLicitacao($licitacao->l20_codigo, 1, Session::get('DB_id_usuario'), 'Julgamento por lance finalizado');
                } else {
                    if ($obterEValidarItensDaLicitacaoAntesDoUpdate) {
                        $situacaoLicitacao = $this->faseDeLancesService->atualizarERegistrarSituacaoLicitacao($licitacao->l20_codigo, 0, Session::get('DB_id_usuario'), 'Julgamento por lance cancelado');
                    }
                }

            } else if ($validated['tipoJulg'] == 3) {
                
                $licitacao = $this->liclicitemLoteRepository->getLicititaThroughLotNumber($codigosItensOuLotesLista[0]);

                if (!$licitacao) {
                    return response()->json(['error' => StringHelper::convertToUtf8('Erro #91S: Ocorreu uma exceção ao tentar buscar a licitação selecionada. Verifique os detalhes e tente novamente.')], 400);
                }

                $obterEValidarLotesDaLicitacaoAntesDoUpdate = $this->julgamentoLoteService->obterEValidarLotesDaLicitacao($licitacao->l20_codigo);

                $status = $this->julgamentoLoteService->alterarStatusItem(
                    $validated['ids'],
                    $validated['categorias'],
                    $validated['motivo']
                );


                if ($this->julgamentoLoteService->obterEValidarLotesDaLicitacao($licitacao->l20_codigo) && $status) {
                    $situacaoLicitacao = $this->faseDeLancesService->atualizarERegistrarSituacaoLicitacao($licitacao->l20_codigo, 1, Session::get('DB_id_usuario'), 'Julgamento por lance finalizado');
                } else {
                    if ($obterEValidarLotesDaLicitacaoAntesDoUpdate) {
                        $situacaoLicitacao = $this->faseDeLancesService->atualizarERegistrarSituacaoLicitacao($licitacao->l20_codigo, 0, Session::get('DB_id_usuario'), 'Julgamento por lance cancelado');
                    }
                }

            }

            return response()->json(['message' => 'Status do item alterado com sucesso.']);

        } catch (JulgamentoException $e) {

            return response()->json(['error' => StringHelper::convertToUtf8($e->getMessage())], 400);

        } catch (\Exception $e) {

            return response()->json(['error' => 'Erro inesperado.'], 500);

        }
    }

    /**
     * Altera o status de um item com motivo detalhado.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function alterarStatusFornecedorLic(AlterarStatusFornecedorLicRequest $request)
    {
        $validated = $request->validated();

        try {

            $statusAtualizado = $this->julgamentoItemService->atualizaStatusFornecedorLic($validated['codigoLic'], $validated['fornecedorCodigoLic'], $validated['fornecedorStatusLic'], $validated['fornecedorMotivoLic']);

            if ($statusAtualizado) {
                $atualizaResultadosDosFornecedores = $this->julgamentoItemService->atualizaResultadosDosFornecedores($validated['codigoLic'], $validated['fornecedorCodigoLic']);
            }

            return response()->json([
                'message' => 'Status do item alterado com sucesso.',
                'tipojulg' => $atualizaResultadosDosFornecedores['tipojulg']
            ]);

        } catch (JulgamentoException $e) {

            return response()->json(['error' => StringHelper::convertToUtf8($e->getMessage())], 400);

        } catch (\Exception $e) {

            return response()->json(['error' => 'Erro inesperado.'], 500);

        }
    }

    public function verificarAnexo(Request $request)
    {
        $liclicita = $request->input('liclicita');
        $codorc = $this->liclicitaRepository->getCodorc($liclicita);
        $anexos = Pcorcamanexos::where('pc98_codorc', $codorc[0]['pc22_codorc'])->get();

        return response()->json([
            'anexos' => $anexos,
        ], 200);
    }

    public function anexarDocumentoLicitacao(AnexarDocumentoLicitacaoRequest $request)
    {
        $validated = $request->validated();

        try {
            return DB::transaction(function () use ($validated) {
                $liclicita = $validated['liclicita'];
                $codorc = $this->liclicitaRepository->getCodorc($liclicita);
                $file = $validated['pdf_file'];

                // Verifica se já existe documento para o processo
                if (Pcorcamanexos::where('pc98_codorc', $codorc[0]['pc22_codorc'])->exists()) {
                    return response()->json([
                        'error' => StringHelper::convertToUtf8('Somente uma ata de julgamento é permitida por processo.')
                    ], 400);
                }

                $destinationPath = base_path('tmp');
                $fileName = $file->getClientOriginalName();

                // 1. Remove acentos
                $nome_arq = iconv('UTF-8', 'ASCII//TRANSLIT', $fileName);

                // 2. Converte para minúsculas
                $nome_arq = strtolower($nome_arq);

                // 3. Substitui espaços por "_"
                $nome_arq = str_replace(' ', '_', $nome_arq);

                // 4. Remove tudo que não for a-z, 0-9, "_" ou "."
                $nome_arq = preg_replace('/[^a-z0-9_.]/', '', $nome_arq);

                // 5. Troca múltiplos "_" por apenas um
                $nome_arq = preg_replace('/_+/', '_', $nome_arq);

                // 6. Adiciona um código único (timestamp + hash)
                $ext = pathinfo($nome_arq, PATHINFO_EXTENSION);       // Extensão do arquivo
                $nome_base = pathinfo($nome_arq, PATHINFO_FILENAME);  // Nome sem extensão
                $nome_arq = $nome_base . '_' . $liclicita . '.' . $ext;

                // 7. Define o caminho final
                $arquivo = 'tmp/' . $nome_arq;

                // 8. Move o arquivo
                $file->move($destinationPath, $nome_arq);

                return response()->json([
                    'message'  => StringHelper::convertToUtf8('Documento salvo com sucesso!'),
                    'codorc'   => $codorc[0]['pc22_codorc'],
                    'file'     => $nome_arq,
                    'filePath' => $arquivo
                ], 200);
            });
        } catch (JulgamentoException $e) {
            return response()->json([
                'error' => StringHelper::convertToUtf8($e->getMessage())
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'error' => StringHelper::convertToUtf8('Erro inesperado.')
            ], 500);
        }
    }

    /**
     * Limpa os lances de itens de orçamento e altera seu status.
     *
     * - Valida os dados da requisição.
     * - Chama os serviços para limpar lances e atualizar status.
     * - Retorna JSON com sucesso ou erro (400 para erros específicos, 500 para inesperados).
     *
     * @param LimparLancesRequest $request Dados validados da requisição.
     * @return \Illuminate\Http\JsonResponse Resultado da operação.
     */
    public function limparLances(LimparLancesRequest $request)
    {
        $validated = $request->validated();

        try {

            if ($validated['tipoJulg'] == 1) {

                $orcamentoItemCodigo = explode(",", $validated['orcamentoItemCodigo']);

                foreach ($orcamentoItemCodigo as $indice => $value) {

                    $preLicitacao = $this->pcorcamitemRepository->getLicititaThroughPcorcamitem($value);
                    $itensJulgados = $this->julgamentoItemService->obterEValidarItensDaLicitacao($preLicitacao->l20_codigo);

                    $limparLances = $this->julgamentoItemService->limparLances(
                        $value
                    );

                    if ($limparLances) {
                        $alterarStatusItem = $this->julgamentoItemService->alterarStatusItem(
                            $value,
                            1,
                            mb_convert_encoding('O status do item foi alterado para em aberto após a remoção dos lances.', 'UTF-8', 'ISO-8859-1'),
                            false
                        );
                    }

                    $licitacao = $this->pcorcamitemRepository->getLicititaThroughPcorcamitem($value);

                    if (!$licitacao) {
                        return response()->json(['error' => StringHelper::convertToUtf8("Erro #92S: Ocorreu uma exceção ao tentar buscar a licitação selecionada. Verifique os detalhes e tente novamente.")], 400);
                    }

                    if (!$this->julgamentoItemService->obterEValidarItensDaLicitacao($licitacao->l20_codigo) && $limparLances && $alterarStatusItem && $itensJulgados) {
                        $situacaoLicitacao = $this->faseDeLancesService->atualizarERegistrarSituacaoLicitacao($licitacao->l20_codigo, 0, Session::get('DB_id_usuario'), 'Julgamento por lance cancelado');
                    }
                }

            } else if ($validated['tipoJulg'] == 3) {
                
                $numeroLoteCodigo = explode(",", $validated['numeroLoteCodigo']);

                foreach ($numeroLoteCodigo as $indice => $value) {

                    $preLicitacao = $this->liclicitemLoteRepository->getLicititaThroughLotNumber($value);
                    $lotesJulgados = $this->julgamentoLoteService->obterEValidarLotesDaLicitacao($preLicitacao->l20_codigo);
    
                    $limparLances =  $this->julgamentoLoteService->limparLances(
                        $value
                    );
    
                    if ($limparLances) {
                        $alterarStatusItem = $this->julgamentoLoteService->alterarStatusItem(
                            $value,
                            1,
                            mb_convert_encoding('O status do item foi alterado para em aberto após a remoção dos lances.', 'UTF-8', 'ISO-8859-1'),
                            false
                        );
                    }
    
                    $licitacao = $this->liclicitemLoteRepository->getLicititaThroughLotNumber($value);
    
                    if (!$licitacao) {
                        return response()->json(['error' => StringHelper::convertToUtf8("Erro #93S: Ocorreu uma exceção ao tentar buscar a licitação selecionada. Verifique os detalhes e tente novamente.")], 400);
                    }
    
                    if (!$this->julgamentoLoteService->obterEValidarLotesDaLicitacao($licitacao->l20_codigo) && $limparLances && $alterarStatusItem && $lotesJulgados) {
                        $situacaoLicitacao = $this->faseDeLancesService->atualizarERegistrarSituacaoLicitacao($licitacao->l20_codigo, 0, Session::get('DB_id_usuario'), 'Julgamento por lance cancelado');
                    }
                }
            }

            return response()->json([
                'message' => 'Lances limpos com sucesso.',
            ], 200);

        } catch (JulgamentoException $e) {

            return response()->json(['error' => StringHelper::convertToUtf8($e->getMessage())], 400);

        } catch (\Exception $e) {

            return response()->json(['error' => 'Erro inesperado.'], 500);

        }
    }
}
