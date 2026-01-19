<?php

namespace App\Http\Controllers\Modules\Patrimonial\Compras\Cadastros\PcMater;

use App\Support\String\StringHelper;
use App\Http\Controllers\DataGridController;
use App\Models\PcMater;
use App\Services\PcMater\GetPcMaterService;
use App\Services\PcMater\SearchPcMaterService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class PcMaterController extends DataGridController{
    private $columnsPcMater = [];

    protected $searchPcMaterService;
    protected $getPcMaterService;

    public function __construct(
        SearchPcMaterService $searchPcMaterService,
        GetPcMaterService $getPcMaterService
    )
    {
        $this->columnsPcMater = [
            ['label' => ['name' => StringHelper::convertToUtf8('Código'),        'width' => '75px',    'align' => 'center'],    'name' => 'pc01_codmater'],
            ['label' => ['name' => StringHelper::convertToUtf8('Descrição'),   'width' => '25%',     'align' => 'left'],      'name' => 'pc01_descrmater'],
            ['label' => ['name' => StringHelper::convertToUtf8('Complemento'),     'width' => '20%',     'align' => 'left'],      'name' => 'pc01_complmater'],
            ['label' => ['name' => StringHelper::convertToUtf8('Cód. Elemento'), 'width' => '110px',   'align' => 'left'],      'name' => 'o56_codele'],
            ['label' => ['name' => StringHelper::convertToUtf8('Elemento'),        'width' => '100px',   'align' => 'left'],      'name' => 'o56_elemento'],
            ['label' => ['name' => StringHelper::convertToUtf8('Desc. Elemento'),  'width' => '15%',     'align' => 'left'],      'name' => '(COALESCE(substr(o56_descr,1,40), \'\')) as o56_descr'],
            ['label' => ['name' => StringHelper::convertToUtf8('Sub Grupo'),       'width' => '15%',     'align' => 'left'],      'name' => 'pc04_descrsubgrupo'],
            ['label' => ['name' => StringHelper::convertToUtf8('Serviço'),       'width' => '80px',    'align' => 'left'],      'name' => 'pc01_servico'],
            ['label' => ['name' => StringHelper::convertToUtf8('Veiculo'),         'width' => '80px',    'align' => 'left'],      'name' => 'pc01_veiculo']
        ];

        $this->searchPcMaterService = new SearchPcMaterService();
        $this->getPcMaterService = new GetPcMaterService();
    }

    public function getPcMater(PcMater $model, Request $request){
        DB::statement("SET NAMES 'UTF8'");

        $query = $model->newQuery();

        $columnsNames = $this->columns($request, $query, $this->columnsPcMater);
        $this->includeColumns($columnsNames, $query);
        
        $query
            ->join('pcsubgrupo', 'pc04_codsubgrupo', '=', 'pc01_codsubgrupo')
            ->join('pcgrupo', 'pc03_codgrupo', '=', 'pc04_codgrupo')
            ->join('pctipo', 'pc05_codtipo', '=', 'pc04_codtipo')
            ->join('pcmaterele', 'pc07_codmater', '=', 'pc01_codmater')
            ->join('orcelemento', function($join){
                $join->on('o56_codele', '=', 'pc07_codele')
                    ->on('o56_anousu', '=', DB::raw(Session::get('DB_anousu') ?? date('Y')));
            })
            ->leftJoin('db_usuarios', 'id_usuario', '=', 'pc01_id_usuario')
            ->join('matunid', 'pc01_unid', '=', 'm61_codmatunid');

        $query->whereNotNull('pc07_codele')
            ->whereIn('pc01_instit', [0, Session::get('DB_instit') ?? 1])
            ->where('pc01_conversao', false);

        $query->distinct();

        $this->order($request, $query);
            
        $page = $request->query('page', 1);
        $show = $request->query('show', $query->getModel()->getPerPage());

        $this->filter($query, $request, $this->columnsPcMater);

        $collection = $query->paginate($show, ['*'], 'page', $page);
        
        $collection->getCollection()->transform(function($item){
            $item->pc01_servico = !empty($item->pc01_servico)? "Sim" : StringHelper::convertToUtf8('Não');
            $item->pc01_veiculo = !empty($item->pc01_veiculo)? "Sim" : StringHelper::convertToUtf8('Não');

            $item->pc01_descrmater = preg_replace("/[\r\n]+/", " ", trim($item->pc01_descrmater));

            return $item;
        });

        return $this->newCollection($collection, $this->columnsPcMater);

    }

    public function find(Request $request){
        try {
            $pcmater = $request->query('pcmater');
            if(empty($pcmater)) {
                throw new \Exception(StringHelper::convertToUtf8('PcMater não informado.'));
            }

            $oPcMater = $this->getPcMaterService->execute((object)[
                'pc01_codmater' => $pcmater
            ]);

            if($oPcMater['status'] != 200){
                throw new \Exception($oPcMater['message']);
            }
            
            return response()->json(['success' => true, 'data' => $oPcMater['data']['pcMater']], 200);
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

            $oPcMater = $this->searchPcMaterService->execute((object)[
                'q'      => $q,
                'anousu' => Session::get('DB_anousu') ?? date('Y')
            ]);

            if($oPcMater['status'] != 200){
                throw new \Exception($oPcMater['message']);
            }
            
            return response()->json(['success' => true, 'data' => $oPcMater['data']['pcMater'] ?? []], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage()), 'data' => []], 500);
        }
    }
}
