<?php

namespace App\Http\Controllers\Modules\Patrimonial\Compras\Cadastros\PerfilAprovacaoSolicitacaoCompras;

use App\Support\String\StringHelper;
use App\Http\Controllers\Controller;
use App\Http\Controllers\DataGridController;
use App\Models\Patrimonial\Compras\TramiteCgm;
use App\Models\Patrimonial\Compras\TramitePerfil;
use App\Services\DbUsuarios\CheckAdminService;
use App\Services\PcParam\GetPcParamService;
use App\Services\TramiteCgm\CreateTramiteCgmService;
use App\Services\TramiteCgm\DeleteAllTramiteCgmService;
use App\Services\TramiteCgm\DeleteSelectTramiteCgmService;
use App\Services\TramiteCgm\DeleteTramiteCgmService;
use App\Services\TramitePerfil\CreateTramitePerfilService;
use App\Services\TramitePerfil\DeleteTramitePerfilService;
use App\Services\TramitePerfil\GetTramitePerfilService;
use App\Services\TramitePerfil\UpdateTramitePerfilService;
use App\Services\TramiteTipoPerfil\GetTipoPerfisService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\URL;

class PerfilAprovacaoSolicitacaoComprasController extends DataGridController{

    protected $getPcParamService;
    protected $checkAdminService;
    protected $getTipoPerfisService;
    protected $getTramitePerfilService;
    protected $createTramitePerfilService;
    protected $updateTramitePerfilService;
    protected $deleteTramitePerfilService;
    protected $createTramiteCgmService;
    protected $deleteTramiteCgmService;
    protected $deleteSelectTramiteCgmService;
    protected $deleteAllTramiteCgmService;

    private $columns = [];
    private $columnsCgm = [];
    private $columnsTramiteCgm = [];


    public function __construct(
        GetPcParamService $getPcParamService,
        CheckAdminService $checkAdminService,
        GetTipoPerfisService $getTipoPerfisService,
        GetTramitePerfilService $getTramitePerfilService,
        CreateTramitePerfilService $createTramitePerfilService,
        UpdateTramitePerfilService $updateTramitePerfilService,
        DeleteTramitePerfilService $deleteTramitePerfilService,
        CreateTramiteCgmService $createTramiteCgmService,
        DeleteTramiteCgmService $deleteTramiteCgmService,
        DeleteSelectTramiteCgmService $deleteSelectTramiteCgmService,
        DeleteAllTramiteCgmService $deleteAllTramiteCgmService
    )
    {
        $this->getPcParamService    = $getPcParamService;
        $this->checkAdminService    = $checkAdminService;
        $this->getTipoPerfisService = $getTipoPerfisService;
        
        $this->getTramitePerfilService    = $getTramitePerfilService;
        $this->createTramitePerfilService = $createTramitePerfilService;
        $this->updateTramitePerfilService = $updateTramitePerfilService;
        $this->deleteTramitePerfilService = $deleteTramitePerfilService;
        
        $this->createTramiteCgmService = $createTramiteCgmService;
        $this->deleteTramiteCgmService = $deleteTramiteCgmService;
        $this->deleteSelectTramiteCgmService = $deleteSelectTramiteCgmService;
        $this->deleteAllTramiteCgmService = $deleteAllTramiteCgmService;

        $this->columns = [
            ['label' => ['name' => 'Cod. Sequencial',                                  'width' => '20px',  'align' => 'center'],   'name' => 'l102_codigo'],
            ['label' => ['name' => StringHelper::convertToUtf8('Descrição'),           'width' => '100px', 'align' => 'left'],   'name' => 'l102_desc'],
            ['label' => ['name' => StringHelper::convertToUtf8('Tipo de Permissão'),   'width' => '100px', 'align' => 'left'],   'name' => 'pc101_desc'],
            ['label' => ['name' => StringHelper::convertToUtf8('Ações'),               'width' => '90px',  'align' => 'center', 'action' => ['edit' => true, 'delete' => true, 'list' => true]], 'ignore' => true]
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
        
        $this->columnsTramiteCgm = [
            ['label' => ['name' => StringHelper::convertToUtf8('Cód. Sequencial'),     'width' => '5%',    'align' => 'center'],           'name' => 'l103_codigo'],
            ['label' => ['name' => StringHelper::convertToUtf8('Ordem'),               'width' => '5%',    'align' => 'center'],           'name' => '(ROW_NUMBER() OVER (ORDER BY l103_codigo)) as ordem'],
            ['label' => ['name' => StringHelper::convertToUtf8('Cgm'),                 'width' => '5%',    'align' => 'center'],           'name' => 'z01_numcgm'],
            ['label' => ['name' => StringHelper::convertToUtf8('Nome'),                'width' => '20%',   'align' => 'left'],             'name' => 'z01_nome'],
            ['label' => ['name' => StringHelper::convertToUtf8('Ações'),               'width' => '90px',  'align' => 'center', 'action' => ['edit' => false, 'delete' => true, 'list' => false]], 'ignore' => true]
        ];

    }

    public function index(){
        $redirect = request('redirect') ?? null;

        $oPcParam = (object) $this->getPcParamService->execute((object)['instit' => Session::get('DB_instit')]);
        $isAdmin = (object) $this->checkAdminService->execute((object)['id_usuario' => Session::get('DB_id_usuario')]);

        $basePath = url()->to('/');
        
        if(empty($oPcParam->pc30_aprovagestorcomissaogasto) && empty($isAdmin->data['is_admin'])){
            return view()->file(base_path('resources/legacy/compras/com1_perfilaprovacaosolicitacaocomprasempermissao.php'));
        }

        $tipoPerfis = (object)$this->getTipoPerfisService->execute((object)[]);
        
        return view()->file(base_path('resources/legacy/compras/com1_perfilaprovacaosolicitacaocompra.php'), [
            "redirect"   => $redirect,
            "columns"    => $this->columns,
            "columnsCgm" => $this->columnsCgm,
            "tipoPerfis" => $tipoPerfis->data['tramite_tipo_perfis'],
            "basePath"   => $basePath,
        ]);
    }

    public function getTramitePerfil(TramitePerfil $model, Request $request){
        DB::statement("SET NAMES 'UTF8'");

        $query = $model->newQuery();

        $request->merge([
            'filter' => $request->input('filter', 'l102_instit:'.Session::get('DB_instit'))
        ]);

        $columnsNames = $this->columns($request, $query, $this->columns);
        $this->includeColumns($columnsNames, $query);

        $query->join('compras.tramitetipoperfil', 'pc101_codigo', '=', 'l102_codtramitetipoperfil');

        if(empty($request->query('order'))){
            $request->merge([
                'order' => 'l102_codigo',
                'dir' => 'asc'
            ]);
        }

        $this->order($request, $query);

        $page = $request->query('page', 1);
        $show = $request->query('show', $query->getModel()->getPerPage());

        $this->filter($query, $request, $this->columns);

        $collection = $query->paginate($show, ['*'], 'page', $page);

        $collection->getCollection()->transform(function($item){
            return $item;
        });

        return $this->newCollection($collection, $this->columns);
    }

    public function get(Request $request){
        try{
            $l102_codigo = $request->query('l102_codigo');
            if(empty($l102_codigo)){
                throw new \Exception('Código do tramite perfil não encontrado');
            }

            $tramitePerfil = (object)$this->getTramitePerfilService->execute((object)['l102_codigo' => $l102_codigo]);
            if($tramitePerfil->status != 200){
                throw new \Exception($tramitePerfil->message);
            }

            return response()->json(['success' => true, 'data' => $tramitePerfil->data['tramite_perfil']], 200);
        } catch (\Exception $e){
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage())], 500);
        }
    }

    public function store(Request $request){
        try {
            $data = $request->all();

            $data['l102_instit'] = Session::get('DB_instit');

            $createData = $this->createTramitePerfilService->execute((object)$data);
            if($createData['status'] !== 200) {
                throw new \Exception($createData['message']);
            }

            return response()->json(['success' => true, 'message' => StringHelper::convertToUtf8('Perfil cadastrado com sucesso.'), 'data' => $createData['data']['tramite_perfil']], 200);
        } catch(\Exception $e){
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage())], 500);
        }
    }

    public function update(Request $request){
        try {
            $data = $request->all();

            $data['l102_instit'] = Session::get('DB_instit');

            $updateData = $this->updateTramitePerfilService->execute((object)$data);
            if($updateData['status'] !== 200) {
                throw new \Exception($updateData['message']);
            }
            
            return response()->json(['success' => true, 'message' => StringHelper::convertToUtf8('Perfil atualizado com sucesso.'), 'data' => $updateData['data']['tramite_perfil']], 200);
        } catch(\Exception $e) {
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage())], 500);
        }
    }

    public function destroy(Request $request){
        try {
            $l102_codigo = $request->input('l102_codigo');
            if(empty($l102_codigo)){
                throw new \Exception('Código do tramite perfil não encontrado');
            }

            $result = $this->deleteTramitePerfilService->execute((object)['l102_codigo' => $l102_codigo]);

            if ($result['status'] !== 200) {
                throw new \Exception($result['message']);
            }

            return response()->json(['success' => true, 'message' => StringHelper::convertToUtf8('Perfil excluído com sucesso.')], 200);
        } catch(\Exception $e) {
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage())], 500);
        }
    }

    public function listCgm(Request $request){
        $redirect    = request('redirect') ?? null;
        $l102_codigo = $request->query('l102_codigo');
        $basePath    = $request->query('basePath');

        if(!empty($basePath)){
            URL::forceRootUrl($basePath);
        }

        $tramitePerfil = (object)$this->getTramitePerfilService->execute((object)['l102_codigo' => $l102_codigo]);

        return view()->file(base_path('resources/legacy/compras/com1_perfilaprovacaosolicitacaocompracgm.php'), [
            "redirect"          => $redirect,
            "l102_codigo"       => $l102_codigo,
            "columnsCgm"        => $this->columnsCgm,
            "tramitePerfil"     => $tramitePerfil->data['tramite_perfil'] ?? null,
            "columnsTramiteCgm" => $this->columnsTramiteCgm
        ]);
    }

    public function createTramiteCgm(Request $request){
        try{
            $data = $request->all();

            $createData = $this->createTramiteCgmService->execute((object)$data);
            if($createData['status'] !== 200) {
                throw new \Exception($createData['message']);
            }

            return response()->json(['success' => true, 'message' => StringHelper::convertToUtf8('CGM salvo com sucesso.'), 'data' => $createData['data']['tramite_cgm']], 200);
        } catch(\Exception $e){
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage())], 500);
        }
    }

    public function getTramiteCgm(TramiteCgm $model, Request $request){
        DB::statement("SET NAMES 'UTF8'");
        
        $query = $model->newQuery();

        $request->merge([
            'filter' => $request->input('filter', 'l103_codtramiteperfil:' . $request->query('l103_codtramiteperfil'))
        ]);

        $columnsNames = $this->columns($request, $query, $this->columnsTramiteCgm);
        $this->includeColumns($columnsNames, $query);

        $query->join('protocolo.cgm', 'z01_numcgm', '=', 'l103_numcgm');

        $this->order($request, $query);

        $page = $request->query('page', 1);
        $show = $request->query('show', $query->getModel()->getPerPage());

        $this->filter($query, $request, $this->columnsTramiteCgm);

        $collection = $query->paginate($show, ['*'], 'page', $page);

        $collection->getCollection()->transform(function($item){
            return $item;
        });

        return $this->newCollection($collection, $this->columnsTramiteCgm);
    }

    public function destroyTramiteCgm(Request $request){
        try {
            $l103_codigo = $request->input('l103_codigo');
            if(empty($l103_codigo)){
                throw new \Exception('Código do tramite cgm não encontrado');
            }

            $result = $this->deleteTramiteCgmService->execute((object)['l103_codigo' => $l103_codigo]);

            if ($result['status'] !== 200) {
                throw new \Exception($result['message']);
            }

            return response()->json(['success' => true, 'message' => StringHelper::convertToUtf8('CGM removido com sucesso.')], 200);
        } catch(\Exception $e) {
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage())], 500);
        }
    }

    public function destroySelecionandosTramiteCgm(Request $request){
        try {
            $ids = $request->input('cgms');
            if(empty($ids)){
                throw new \Exception('Nenhum CGM selecionado para remoção');
            }

            $result = $this->deleteSelectTramiteCgmService->execute((object)['cgms' => $ids]);

            if ($result['status'] !== 200) {
                throw new \Exception($result['message']);
            }

            return response()->json(['success' => true, 'message' => StringHelper::convertToUtf8('CGM(s) removido(s) com sucesso.')], 200);
        } catch(\Exception $e) {
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage())], 500);
        }
    }

    public function destroyAllTramiteCgm(Request $request){
        try {
            $l103_codtramiteperfil = $request->input('l103_codtramiteperfil');
            if(empty($l103_codtramiteperfil)){
                throw new \Exception('Código do tramite perfil não encontrado');
            }

            $result = $this->deleteAllTramiteCgmService->execute((object)['l103_codtramiteperfil' => $l103_codtramiteperfil]);

            if ($result['status'] !== 200) {
                throw new \Exception($result['message']);
            }

            return response()->json(['success' => true, 'message' => StringHelper::convertToUtf8('Todos os CGMs foram removidos com sucesso.')], 200);
        } catch(\Exception $e) {
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage())], 500);
        }
    }
}