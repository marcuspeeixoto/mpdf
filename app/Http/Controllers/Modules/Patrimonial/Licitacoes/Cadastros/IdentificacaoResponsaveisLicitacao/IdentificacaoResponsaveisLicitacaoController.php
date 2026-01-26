<?php

namespace App\Http\Controllers\Modules\Patrimonial\Licitacoes\Cadastros\IdentificacaoResponsaveisLicitacao;

use App\Exceptions\Modules\Patrimonial\Licitacoes\Procedimentos\JulgamentoPorLance\FaseDeLances\JulgamentoException;
use App\Support\String\StringHelper;
use App\Http\Controllers\Controller;
use App\Http\Controllers\DataGridController;
use App\Models\Patrimonial\Licitacao\Licresp;
use App\Services\Licresp\CreateLicrespService;
use App\Services\Licresp\DeleteLicrespService;
use App\Services\Licresp\GetLicrespService;
use App\Services\Licresp\UpdateLicrespService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class IdentificacaoResponsaveisLicitacaoController extends DataGridController
{
    private $columnsCgm = [];
    private $columns = [];
    private $columnsQuery = [];

    protected $deleteLicRespService;
    protected $createLicRespService;
    protected $updateLicRespService;
    protected $getLicRespService;

    public function __construct(
        DeleteLicrespService $deleteLicRespService,
        CreateLicrespService $createLicRespService,
        UpdateLicrespService $updateLicRespService,
        GetLicrespService $getLicRespService
    )
    {
        $this->columns = [
            ['label' => ['name' => StringHelper::convertToUtf8('Código'),           'width' => '50px',    'align' => 'center'],       'name' => 'l228_codigo'],
            ['label' => ['name' => 'NumCgm',                                        'width' => '50px',    'align' => 'center'],       'name' => 'l228_numcgm'],
            ['label' => ['name' => StringHelper::convertToUtf8('Nome/Razão Social'),'width' => '170px',   'align' => 'left'],         'name' => 'z01_nome'],
            ['label' => ['name' => 'Tipo',                                          'width' => '200px',   'align' => 'left'],         'name' => 'l228_tipo'],
            ['label' => ['name' => StringHelper::convertToUtf8('Início'),           'width' => '70px',    'align' => 'center'],       'name' => 'l228_datainicio'],
            ['label' => ['name' => 'Fim',                                           'width' => '70px',    'align' => 'center'],       'name' => 'l228_datafim'],
            ['label' => ['name' => StringHelper::convertToUtf8('Ações'),            'width' => '70px',  'align' => 'center', 'action' => ['edit' => true, 'delete' => true]], 'ignore' => true]
        ];

        $this->columnsQuery = [
            ['label' => ['name' => StringHelper::convertToUtf8('Código'),           'width' => '5%',    'align' => 'center'],       'name' => 'l228_codigo'],
            ['label' => ['name' => 'NumCgm',                                        'width' => '5%',    'align' => 'center'],       'name' => 'l228_numcgm'],
            ['label' => ['name' => StringHelper::convertToUtf8('Nome/Razão Social'),'width' => '15%',   'align' => 'center'],       'name' => 'z01_nome'],
            ['label' => ['name' => 'Tipo',                                          'width' => '20%',   'align' => 'left'],         'name' => "
                CASE 
                    WHEN l228_tipo = 1  THEN '".StringHelper::convertToUtf8('Autorização para abertura do procedimento licitatório')."' 
                    WHEN l228_tipo = 2  THEN '".StringHelper::convertToUtf8('Emissão do edital')."' 
                    WHEN l228_tipo = 3  THEN '".StringHelper::convertToUtf8('Pesquisa de preços')."'
                    WHEN l228_tipo = 4  THEN '".StringHelper::convertToUtf8('Informação de existência de recursos orçamentários')."' 
                    WHEN l228_tipo = 5  THEN '".StringHelper::convertToUtf8('Condução do procedimento licitatório')."' 
                    WHEN l228_tipo = 8  THEN '".StringHelper::convertToUtf8('Publicação em órgão Oficial')."' 
                    WHEN l228_tipo = 9  THEN '".StringHelper::convertToUtf8('Avaliação de Bens')."' 
                    WHEN l228_tipo = 21 THEN '".StringHelper::convertToUtf8('Orçamento de Obras e Serviços de Engenharia')."' 
                END as l228_tipo
            "],
            ['label' => ['name' => StringHelper::convertToUtf8('Início'),   'width' => '7%',    'align' => 'center'],       'name' => 'CASE WHEN l228_datainicio IS NOT NULL THEN to_char(l228_datainicio, \'DD/MM/YYYY\') ELSE \'\' END as l228_datainicio'],
            ['label' => ['name' => 'Fim',                                   'width' => '7%',    'align' => 'center'],       'name' => 'CASE WHEN l228_datafim IS NOT NULL THEN to_char(l228_datafim, \'DD/MM/YYYY\') ELSE \'\' END as l228_datafim'],
            ['label' => ['name' => StringHelper::convertToUtf8('Ações'),            'width' => '5%',    'align' => 'center', 'action' => ['edit' => true, 'delete' => true]], 'ignore' => true]
        ];

        $this->columnsCgm = [
            ['label' => ['name' => 'NumCgm',                                            'width' => '5%',    'align' => 'center'],           'name' => 'cgm.z01_numcgm'],
            ['label' => ['name' => StringHelper::convertToUtf8('Nome/Razão Social'),    'width' => '20%',   'align' => 'left'],             'name' => 'z01_nome'],
            ['label' => ['name' => 'CPF',                                               'width' => '7%',    'align' => 'center'],           'name' => 'z01_cpf'],
            ['label' => ['name' => 'Tipo',                                              'width' => '7%',    'align' => 'left'],             'name' => 'tipo'],
            ['label' => ['name' => StringHelper::convertToUtf8('Endereço'),             'width' => '12%',   'align' => 'center'],           'name' => 'z01_ender'],
            ['label' => ['name' => StringHelper::convertToUtf8('Município'),            'width' => '10%',   'align' => 'center'],           'name' => 'z01_munic'],
            ['label' => ['name' => 'UF',                                                'width' => '5%',    'align' => 'center'],           'name' => 'z01_uf'],
            ['label' => ['name' => 'CEP',                                               'width' => '5%',    'align' => 'center'],           'name' => 'z01_cep'],
            ['label' => ['name' => 'Email',                                             'width' => '10%',   'align' => 'left'],             'name' => 'z01_email'],
            ['label' => ['name' => StringHelper::convertToUtf8('Inscrição Estadual'),   'width' => '10%',   'align' => 'left'],             'name' => 'z01_incest'],
        ];

        $this->deleteLicRespService = $deleteLicRespService;
        $this->createLicRespService = $createLicRespService;
        $this->getLicRespService = $getLicRespService;
        $this->updateLicRespService = $updateLicRespService;
    }

    public function index()
    {
        $redirect = request('redirect') ?? null;

        return view()->file(base_path('resources/legacy/compras/com1_identificacaoresponsavellicitacao.php'), [
            "redirect" => $redirect,
            "columns" => $this->columns,
            "columnsCgm" => $this->columnsCgm,
        ]);
    }

    public function getLicresp(Licresp $model, Request $request){
        DB::statement("SET NAMES 'UTF8'");

        $query = $model->newQuery();

        $request->merge([
            'filter' => $request->input('filter', 'l228_instit:'.Session::get('DB_instit'))
        ]);

        $columnsNames = $this->columns($request, $query, $this->columnsQuery);
        $this->includeColumns($columnsNames, $query);

        $query->join('protocolo.cgm', 'l228_numcgm', '=', 'z01_numcgm');
        
        if(empty($request->query('order'))) {
            $query->orderBy('l228_codigo', 'desc');
        } else{
            $this->order($request, $query);
        }
        
        $page = $request->query('page', 1);
        $show = $request->query('show', $query->getModel()->getPerPage());

        $this->filter($query, $request, $this->columnsQuery);
        
        $collection = $query->paginate($show, ['*'], 'page', $page);
        
        $collection->getCollection()->transform(function($item){
            return $item;
        });

        return $this->newCollection($collection, $this->columns);
    }

    public function destroy(Request $request){
        try {
            $l228_codigo = $request->input('l228_codigo');

            $result = $this->deleteLicRespService->execute((object)[
                'l228_codigo' => $l228_codigo
            ]);

            if ($result['status'] !== 200) {
                throw new \Exception($result['message']);
            }

            return response()->json(['success' => true, 'message' => StringHelper::convertToUtf8('Responsável excluído com sucesso.')], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage())], 500);
        }
    }

    public function store(Request $request) {
        try{
            $data = $request->all();

            $data['l228_instit'] = Session::get('DB_instit');

            $createData = $this->createLicRespService->execute((object)$data);
            if($createData['status'] !== 200) {
                throw new \Exception($createData['message']);
            }

            return response()->json(['success' => true, 'message' => StringHelper::convertToUtf8('Responsável cadastrado com sucesso.'), 'data' => $createData['data']['licresp']], 200);
        } catch(\Exception $e) {
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage())], 500);
        }
    }
    
    public function get(Request $request) {
        try {
            $l228_codigo = $request->query('l228_codigo');
            if(empty($l228_codigo)) {
                throw new \Exception('Código do responsável não informado.');
            }

            $licresp = $this->getLicRespService->execute((object)[
                'l228_codigo' => $l228_codigo
            ])['data']['licresp'];

            return response()->json(['success' => true, 'data' => $licresp], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage())], 500);
        }
    }

    public function update(Request $request) {
        try {
            $data = $request->all();

            $data['l228_instit'] = Session::get('DB_instit');

            $updateData = $this->updateLicRespService->execute((object)$data);
            if($updateData['status'] !== 200) {
                throw new \Exception($updateData['message']);
            }

            return response()->json(['success' => true, 'message' => StringHelper::convertToUtf8('Responsável atualizado com sucesso.'), 'data' => $updateData['data']['licresp']], 200);
        } catch(\Exception $e) {
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage())], 500);
        }
    }
}
