<?php

namespace App\Http\Controllers\Modules\Protocolo;

use App\Support\String\StringHelper;
use App\Http\Controllers\Controller;
use App\Http\Controllers\DataGridController;
use App\Models\Cgm;
use App\Services\Cgm\GetCgmService;
use App\Services\Cgm\GetCgmsService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class CgmController extends DataGridController{
    private $columnsCgm = [];

    protected $getCgmService;
    protected $getCgmsService;

    public function __construct(
        GetCgmService $getCgmService,
        GetCgmsService $getCgmsService
    )
    {
        $this->columnsCgm = [
            ['label' => ['name' => 'NumCgm',                                            'width' => '5%',  'align' => 'center'],         'name' => 'cgm.z01_numcgm as z01_numcgm'],
            ['label' => ['name' => StringHelper::convertToUtf8('Nome/Razão Social'),    'width' => '20%',  'align' => 'center'],        'name' => 'z01_nome'],
            ['label' => ['name' => 'CPF',                                               'width' => '7%',  'align' => 'center'],         'name' => 'z01_cpf'],
            ['label' => ['name' => 'Tipo',                                              'width' => '7%', 'align' => 'left'],            'name' => 'CASE WHEN length(trim(z01_cpf)) = 11 THEN \'FISICA\' ELSE \'JURIDICA\' END as tipo'],
            ['label' => ['name' => StringHelper::convertToUtf8('Endereço'),             'width' => '12%', 'align' => 'center'],         'name' => 'CASE WHEN z01_ender IS NOT NULL THEN z01_ender ELSE \'\' END as z01_ender'],
            ['label' => ['name' => StringHelper::convertToUtf8('Município'),            'width' => '10%',  'align' => 'center'],        'name' => 'CASE WHEN z01_munic IS NOT NULL THEN z01_munic ELSE \'\' END as z01_munic'],
            ['label' => ['name' => 'UF',                                                'width' => '5%',  'align' => 'center'],         'name' => 'CASE WHEN z01_uf IS NOT NULL THEN z01_uf ELSE \'\' END as z01_uf'],
            ['label' => ['name' => 'CEP',                                               'width' => '5%',  'align' => 'center'],         'name' => 'CASE WHEN z01_cep IS NOT NULL THEN z01_cep ELSE \'\' END as z01_cep'],
            ['label' => ['name' => 'Email',                                             'width' => '10%', 'align' => 'left'],           'name' => 'CASE WHEN z01_email IS NOT NULL THEN z01_email ELSE \'\' END as z01_email'],
            ['label' => ['name' => StringHelper::convertToUtf8('Inscrição Estadual'),   'width' => '10%', 'align' => 'left'],           'name' => 'CASE WHEN z01_incest IS NOT NULL THEN z01_incest ELSE \'\' END as z01_incest'],
        ];

        $this->getCgmService = new GetCgmService();
        $this->getCgmsService = new GetCgmsService();
    }

    public function getCgm(Cgm $model, Request $request){
        DB::statement("SET NAMES 'UTF8'");

        $query = $model->newQuery();

        $columnsNames = $this->columns($request, $query, $this->columnsCgm);
        $this->includeColumns($columnsNames, $query);
        

        $query->leftJoin('issbase', 'cgm.z01_numcgm', '=', 'issbase.q02_numcgm')
            ->join('db_cgmcpf', 'db_cgmcpf.z01_numcgm', '=', 'cgm.z01_numcgm')
            ->whereRaw("LENGTH(trim(z01_cpf)) = 11");

        $query->groupBy('cgm.z01_numcgm', 'z01_nome', 'z01_cpf', 'z01_ender', 'z01_munic', 'cgm.z01_uf', 'z01_cep', 'z01_email', 'cgm.z01_incest');

        $this->order($request, $query);

        $page = $request->query('page', 1);
        $show = $request->query('show', $query->getModel()->getPerPage());

        $this->filter($query, $request, $this->columnsCgm);

        $collection = $query->paginate($show, ['*'], 'page', $page);
        
        $collection->getCollection()->transform(function($item){
            return $item;
        });

        return $this->newCollection($collection, $this->columnsCgm);

    }

    public function find(Request $request){
        try {
            $cgm = $request->query('cgm');
            if(empty($cgm)) {
                throw new \Exception(StringHelper::convertToUtf8('CGM não informado.'));
            }

            $oCgm = $this->getCgmService->execute((object)[
                'z01_numcgm' => $cgm
            ]);

            if($oCgm['status'] != 200){
                throw new \Exception($oCgm['message']);
            }
            
            return response()->json(['success' => true, 'data' => $oCgm['data']['cgm']], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage())], 500);
        }
    }

    public function getCgms(Request $request){
        try {
            $q = $request->query('q');
            if(empty($q)) {
                throw new \Exception(StringHelper::convertToUtf8('Filtro não informado.'));
            }

            $oCgm = $this->getCgmsService->execute((object)[
                'q' => $q
            ]);

            if($oCgm['status'] != 200){
                throw new \Exception($oCgm['message']);
            }
            
            return response()->json(['success' => true, 'data' => $oCgm['data']['cgm']], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage()), 'data' => []], 500);
        }
    }

    public function getCgmsLogin(Cgm $model, Request $request){
        DB::statement("SET NAMES 'UTF8'");

        $query = $model->newQuery();

        $columnsNames = $this->columns($request, $query, $this->columnsCgm);
        $this->includeColumns($columnsNames, $query);
        

        $query->leftJoin('issbase', 'cgm.z01_numcgm', '=', 'issbase.q02_numcgm')
            ->join('db_cgmcpf', 'db_cgmcpf.z01_numcgm', '=', 'cgm.z01_numcgm')
            ->join('db_usuacgm', 'db_usuacgm.cgmlogin', '=', 'cgm.z01_numcgm')
            ->join('db_usuarios', 'db_usuarios.id_usuario', '=', 'db_usuacgm.id_usuario')
            ->whereRaw("LENGTH(trim(z01_cpf)) = 11");

        $query->groupBy('cgm.z01_numcgm', 'z01_nome', 'z01_cpf', 'z01_ender', 'z01_munic', 'cgm.z01_uf', 'z01_cep', 'z01_email', 'cgm.z01_incest');

        $this->order($request, $query);

        $page = $request->query('page', 1);
        $show = $request->query('show', $query->getModel()->getPerPage());

        $this->filter($query, $request, $this->columnsCgm);

        $collection = $query->paginate($show, ['*'], 'page', $page);
        
        $collection->getCollection()->transform(function($item){
            return $item;
        });

        return $this->newCollection($collection, $this->columnsCgm);
    }

    function searchCgmsLogin(Request $request){
        try {
            $q = $request->query('q');
            if(empty($q)) {
                throw new \Exception(StringHelper::convertToUtf8('Filtro não informado.'));
            }

            $oCgm = $this->getCgmsService->execute((object)[
                'q'     => $q,
                'isOnlyLogin' => true
            ]);

            if($oCgm['status'] != 200){
                throw new \Exception($oCgm['message']);
            }
            
            return response()->json(['success' => true, 'data' => $oCgm['data']['cgm']], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage()), 'data' => []], 500);
        }
    }

    public function findLogin(Request $request){
        try {
            $cgm = $request->query('cgm');
            if(empty($cgm)) {
                throw new \Exception(StringHelper::convertToUtf8('CGM não informado.'));
            }

            $oCgm = $this->getCgmService->execute((object)[
                'z01_numcgm' => $cgm,
                'isOnlyLogin' => true
            ]);

            if($oCgm['status'] != 200){
                throw new \Exception($oCgm['message']);
            }

            return response()->json(['success' => true, 'data' => $oCgm['data']['cgm']], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage())], 500);
        }
    }

}
