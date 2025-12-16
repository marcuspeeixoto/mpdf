<?php

namespace App\Http\Controllers\Modules\Patrimonial\Licitacoes\Procedimentos\JulgamentoPorLance\Relatorios;

use App\Http\Controllers\DataGridController;
use App\Models\Patrimonial\Licitacao\Liclicita;
use App\Services\Patrimonial\Licitacao\Procedimentos\JulgamentoPorLance\FaseDeLancesService;
use App\Support\String\StringHelper;
use App\Traits\ValidatesControllerProperties;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class RelatoriosController extends DataGridController
{
    use ValidatesControllerProperties;

    protected $faseDeLancesService;
    protected $pcorcamitemRepository;
    private $columns;

    /**
     * Construtor do controller para injeção de dependência do JulgamentoService.
     *
     * @param FaseDeLancesService $faseDeLancesService
     */
    public function __construct(
        FaseDeLancesService $faseDeLancesService
    )
    {
        $this->faseDeLancesService = $faseDeLancesService;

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

        return view()->file(base_path('resources/legacy/licitacao/lic_fasedelance007.php'), [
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
        $query->whereIn('l20_licsituacao', [1, 10, 13]);

        return $this->newCollection(
            $query->paginate($show, $page),
            $this->columns
        );
    }
}
