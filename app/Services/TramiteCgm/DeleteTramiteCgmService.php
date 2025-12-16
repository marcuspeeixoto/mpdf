<?php

namespace App\Services\TramiteCgm;

use App\Repositories\Patrimonial\Compras\TramiteCgmRepository;
use Illuminate\Support\Facades\DB;

class DeleteTramiteCgmService{

    private TramiteCgmRepository $tramiteCgmRepository;

    public function __construct(){
        $this->tramiteCgmRepository = new TramiteCgmRepository();
    }

    public function execute(object $data){
        if(empty($data->l103_codigo)){
            return [
                'status' => 400,
                'message' => 'Por favor, informe o tramite cgm!',
                'data' => []
            ];
        }

        DB::beginTransaction();
        try{
            $oTramiteCgm = $this->tramiteCgmRepository->find($data->l103_codigo);

            if(empty($oTramiteCgm)){
                throw new \Exception("CGM não encontrado!");
            }

            $this->tramiteCgmRepository->delete($oTramiteCgm);

            DB::commit();
            return [
                'status' => 200,
                'message' => 'CGM removido com sucesso!',
                'data' => []
            ];
        } catch(\Exception $e){
            DB::rollBack();
            return [
                'status' => 500,
                'message' => $e->getMessage(),
                'data' => []
            ];
        }
    }
}
