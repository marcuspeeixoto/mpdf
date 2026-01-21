<?php

namespace App\Http\Controllers\Modules\Patrimonial\Compras\Cadastros\PcSubGrupo;

use App\Support\String\StringHelper;
use App\Http\Controllers\DataGridController;
use App\Models\PcSubGrupo;
use App\Services\SubGrupo\GetSubGrupoService;
use App\Services\SubGrupo\SearchSubGrupoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class PcSubGrupoController extends DataGridController{
    private $columnsPcSubGrupo = [];

    protected $searchSubGrupoService;
    protected $getSubGrupoService;

    public function __construct(
        SearchSubGrupoService $searchSubGrupoService,
        GetSubGrupoService $getSubGrupoService
    )
    {
        $this->columnsPcSubGrupo = [
            ['label' => ['name' => StringHelper::convertToUtf8('Código'),      'width' => '75px',    'align' => 'center'],    'name' => 'pc04_codsubgrupo'],
            ['label' => ['name' => StringHelper::convertToUtf8('Descrição'),   'width' => '25%',     'align' => 'left'],      'name' => 'pc04_descrsubgrupo'],
        ];

        $this->searchSubGrupoService = new SearchSubGrupoService();
        $this->getSubGrupoService = new GetSubGrupoService();
    }

    public function getListPcSubGrupo(PcSubGrupo $model, Request $request){
        DB::statement("SET NAMES 'UTF8'");

        $query = $model->newQuery();

        $columnsNames = $this->columns($request, $query, $this->columnsPcSubGrupo);
        $this->includeColumns($columnsNames, $query);
        
        $query
            ->join('pcgrupo', 'pc03_codgrupo', '=', 'pc04_codgrupo')
            ->join('pctipo', 'pc05_codtipo', '=', 'pc04_codtipo');

        $query->whereIn('pc04_instit', [0, Session::get('DB_instit') ?? 1])
            ->where('pc04_ativo', true);

        $this->order($request, $query);
            
        $page = $request->query('page', 1);
        $show = $request->query('show', $query->getModel()->getPerPage());

        $this->filter($query, $request, $this->columnsPcSubGrupo);

        $collection = $query->paginate($show, ['*'], 'page', $page);
        
        $collection->getCollection()->transform(function($item){
            return $item;
        });

        return $this->newCollection($collection, $this->columnsPcSubGrupo);

    }

    public function find(Request $request){
        try {
            $subgrupo = $request->query('subgrupo');
            if(empty($subgrupo)) {
                throw new \Exception(StringHelper::convertToUtf8('SubGrupo não informado.'));
            }

            $oSubGrupo = $this->getSubGrupoService->execute((object)[
                'pc04_codsubgrupo' => $subgrupo,
                'instit' => Session::get('DB_instit') ?? 1
            ]);

            if($oSubGrupo['status'] != 200){
                throw new \Exception($oSubGrupo['message']);
            }
            
            return response()->json(['success' => true, 'data' => $oSubGrupo['data']['subGrupo']], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage())], 500);
        }
    }

    public function search(Request $request){
        try {
            $q = $request->query('q');
            if(empty($q)) {
                throw new \Exception(StringHelper::convertToUtf8('Filtro não informado.'));
            }

            $oSubGrupo = $this->searchSubGrupoService->execute((object)[
                'q'      => $q,
                'instit' => Session::get('DB_instit') ?? 1
            ]);

            if($oSubGrupo['status'] != 200){
                throw new \Exception($oSubGrupo['message']);
            }
            
            return response()->json(['success' => true, 'data' => $oSubGrupo['data']['subGrupo']], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage()), 'data' => []], 500);
        }
    }
}
