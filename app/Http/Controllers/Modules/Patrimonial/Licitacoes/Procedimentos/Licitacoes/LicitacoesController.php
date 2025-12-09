<?php

namespace App\Http\Controllers\Modules\Patrimonial\Licitacoes\Procedimentos\Licitacoes;

use App\Http\Controllers\DataGridController;
use App\Services\LicLicita\GetLicLicitaService;
use App\Support\String\StringHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\URL;

class LicitacoesController extends DataGridController {

    private GetLicLicitaService $getLicLicitaService;

    public function __construct()
    {
        $this->getLicLicitaService = new GetLicLicitaService();
    }

    public function get(Request $request){
        try{
            $licitacao = $request->query('licitacao');

            if(empty($licitacao)){
                throw new \Exception('Licitação não informada.');
            }

            $oLicitacao = (object)$this->getLicLicitaService->execute((object)[
                'l20_codigo' => $licitacao
            ]);

            if($oLicitacao->status != 200){
                throw new \Exception($oLicitacao->message);
            }

            return response()->json(['success' => true, 'data' => $oLicitacao->data['licitacao']], 200);
        } catch(\Exception $e){
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage())], 500);
        }
    }

}
