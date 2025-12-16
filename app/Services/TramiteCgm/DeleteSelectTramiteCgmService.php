<?php

namespace App\Services\TramiteCgm;

use App\Repositories\Patrimonial\Compras\TramiteCgmRepository;
use Illuminate\Support\Facades\DB;

class DeleteSelectTramiteCgmService{

    private TramiteCgmRepository $tramiteCgmRepository;

    public function __construct(){
        $this->tramiteCgmRepository = new TramiteCgmRepository();
    }

    public function execute(object $data){
        if(empty($data->cgms)){
            return [
                'status' => 400,
                'message' => 'Por favor, informe o(s) CGM(s)!',
                'data' => []
            ];
        }

        DB::beginTransaction();
        try{
            
            $this->tramiteCgmRepository->removeByIds($data->cgms);

            DB::commit();
            return [
                'status' => 200,
                'message' => 'CGM(s) removido(s) com sucesso!',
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
