<?php

namespace App\Services\LicLicita;

use App\Repositories\Patrimonial\Licitacao\LiclicitaRepository;
use Illuminate\Database\Capsule\Manager as DB;

class UpdateSituacaoLicLicitaService{

    private LiclicitaRepository $liclicitaRepository;

    public function __construct(){
        $this->liclicitaRepository = new LiclicitaRepository();
    }

    public function execute(object $data){

        if(empty($data->l20_codigo)){
            return [
                'status' => 400,
                'message' => 'Por favor, informe o código da licitação',
                'data' => []
            ];
        }

        $oLiclicita = $this->liclicitaRepository->find((int)$data->l20_codigo);
        if(empty($oLiclicita)){
            return [
                'status' => 404,
                'message' => 'Licitação não encontrada',
                'data' => []
            ];
        }

        DB::beginTransaction();
        try{
            $licitacao = $this->liclicitaRepository->update($oLiclicita->l20_codigo, [
                'l20_licsituacao' => $data->l20_licsituacao
            ]);

            DB::commit();
            return [
                'status' => 200,
                'message' => 'Sucesso',
                'data' => [
                    'licitacao' => $licitacao
                ]
            ];
        } catch(\Throwable $e){
            DB::rollBack();
            return [
                'status' => 500,
                'message' => $e->getMessage(),
                'data' => []
            ];
        }
    }
}
