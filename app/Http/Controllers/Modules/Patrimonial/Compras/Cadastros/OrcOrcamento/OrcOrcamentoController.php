<?php

namespace App\Http\Controllers\Modules\Patrimonial\Compras\Cadastros\OrcOrcamento;

use App\Support\String\StringHelper;
use App\Http\Controllers\DataGridController;
use App\Services\Orcelemento\SearchOrcelementoService;
use App\Services\PcMater\GetPcMaterService;
use App\Services\PcMater\SearchPcMaterService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class OrcOrcamentoController extends DataGridController{
    protected $searchOrcelementoService;
    

    public function __construct(
        SearchOrcelementoService $searchOrcelementoService
    )
    {
        $this->searchOrcelementoService = new SearchOrcelementoService();
    }

    public function search(Request $request){
        try {
            $q = $request->query('q');
            if(empty($q)) {
                throw new \Exception(StringHelper::convertToUtf8('Filtro não informado.'));
            }

            $oSubGrupo = $this->searchOrcelementoService->execute((object)[
                'q'      => $q,
                'anousu' => Session::get('DB_anousu') ?? date('Y')
            ]);

            if($oSubGrupo['status'] != 200){
                throw new \Exception($oSubGrupo['message']);
            }
            
            return response()->json(['success' => true, 'data' => $oSubGrupo['data']['orcelemento']], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage()), 'data' => []], 500);
        }
    }
}
