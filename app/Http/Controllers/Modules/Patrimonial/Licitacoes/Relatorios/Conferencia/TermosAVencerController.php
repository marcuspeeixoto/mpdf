<?php

namespace App\Http\Controllers\Modules\Patrimonial\Licitacoes\Relatorios\Conferencia;

use App\Http\Controllers\DataGridController;
use App\Models\CredenciamentoTermo;
use App\Models\Patrimonial\Licitacao\Liclicita;
use App\Repositories\Patrimonial\Licitacao\CredenciamentoTermoRepository;
use App\Services\Patrimonial\Licitacao\Procedimentos\JulgamentoPorLance\FaseDeLancesService;
use App\Support\String\StringHelper;
use App\Traits\ValidatesControllerProperties;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class TermosAVencerController extends DataGridController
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
            ['label' => ['name' => 'NumCgm',                                            'width' => '5%',    'align' => 'center'],   'name' => 'cgm.z01_numcgm as z01_numcgm'],
            ['label' => ['name' => StringHelper::convertToUtf8('Nome/Razão Social'),    'width' => '20%',   'align' => 'center'],   'name' => 'z01_nome'],
            ['label' => ['name' => 'CPF',                                               'width' => '7%',    'align' => 'center'],   'name' => 'z01_cgccpf'],
            ['label' => ['name' => 'Tipo',                                              'width' => '7%',    'align' => 'left'],     'name' => 'CASE WHEN length(trim(z01_cgccpf)) = 11 THEN \'FISICA\' ELSE \'JURIDICA\' END as tipo'],
            ['label' => ['name' => StringHelper::convertToUtf8('Endereço'),             'width' => '12%',   'align' => 'center'],   'name' => 'CASE WHEN z01_ender IS NOT NULL THEN z01_ender ELSE \'\' END as z01_ender'],
            ['label' => ['name' => StringHelper::convertToUtf8('Município'),            'width' => '10%',   'align' => 'center'],   'name' => 'CASE WHEN z01_munic IS NOT NULL THEN z01_munic ELSE \'\' END as z01_munic'],
            ['label' => ['name' => 'UF',                                                'width' => '5%',    'align' => 'center'],   'name' => 'CASE WHEN z01_uf IS NOT NULL THEN z01_uf ELSE \'\' END as z01_uf'],
            ['label' => ['name' => 'CEP',                                               'width' => '5%',    'align' => 'center'],   'name' => 'CASE WHEN z01_cep IS NOT NULL THEN z01_cep ELSE \'\' END as z01_cep'],
            ['label' => ['name' => 'Email',                                             'width' => '10%',   'align' => 'left'],     'name' => 'CASE WHEN z01_email IS NOT NULL THEN z01_email ELSE \'\' END as z01_email'],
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

        return view()->file(base_path('resources/legacy/licitacao/lic_termosavencer001.php'), [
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
    public function getCgm(CredenciamentoTermo $model, Request $request) : JsonResource
    {
        DB::statement("SET NAMES 'UTF8'");

        $request = $request->merge([
            'filter' => $request->input('filter', 'l20_instit:' . Session::get('DB_instit')),
            'order' => $request->input('order', 'z01_numcgm'),
            'dir' => $request->input('dir', 'desc'),
        ]);

        $query = $model->newQuery();
        $columns = $this->columns($request, $query, $this->columns);

        $this->includeColumns($columns, $query);
        $query->join('cgm', 'cgm.z01_numcgm', '=', 'credenciamentotermo.l212_fornecedor');
        $query->join('liclicita', 'liclicita.l20_codigo', '=', 'credenciamentotermo.l212_licitacao');

        $this->order($request, $query);
        $page = $request->query('page', 1);
        $show = $request->query('show', $query->getModel()->getPerPage());
        $this->filter($query, $request, $this->columns);

        return $this->newCollection(
            $query->paginate($show, $page), 
            $this->columns
        );
    }

    public function getCgms(Request $request)
    {
        try {
            $q = $request->query('q');
            if (empty($q)) {
                throw new \Exception(StringHelper::convertToUtf8('Filtro não informado.'));
            }

            $oCgm = $this->execute((object)[
                'q' => $q
            ]);

            if ($oCgm['status'] != 200) {
                throw new \Exception($oCgm['message']);
            }
            
            return response()->json(['success' => true, 'data' => $oCgm['data']['cgm']], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage()), 'data' => []], 500);
        }
    }

    private function execute(object $data)
    {
        if (empty($data->q)) {
            return [
                'status'  => 400,
                'message' => 'Por favor, infore o filtro',
                'data'    => []
            ];
        }

        $credenciamentoTermoRepository = new CredenciamentoTermoRepository();
        $oCgm = $credenciamentoTermoRepository->getCgmsByFilter($data->q, Session::get('DB_instit'));

        if (empty($oCgm)) {
            return [
                'status'  => 400,
                'message' => 'CGMs não foi encontrado!',
                'data'    => []
            ];
        }

        return [
            'status' => 200,
            'message' => 'CGMs encontrado com sucesso!',
            'data' => [
                'cgm' => $oCgm
            ]
        ];
    }
}
