<?php

namespace App\Services\TramiteCgm;

use App\Models\Patrimonial\Compras\TramiteCgm;
use App\Repositories\Patrimonial\Compras\TramiteCgmRepository;
use Illuminate\Support\Facades\DB;

class CreateTramiteCgmService{

    private TramiteCgmRepository $tramiteCgmRepository;

    public function __construct(){
        $this->tramiteCgmRepository = new TramiteCgmRepository();
    }

    public function execute(object $data){
        if(empty($data->l103_codtramiteperfil)){
            return [
                'status' => 400,
                'message' => 'Por favor, informe o perfil!',
                'data' => []
            ];
        }

        if(empty($data->l103_numcgm)){
            return [
                'status' => 400,
                'message' => 'Por favor, informe o CGM!',
                'data' => []
            ];
        }

        DB::beginTransaction();
        try{
            $oTramiteCgm = $this->tramiteCgmRepository->findByParams(
                $data->l103_codtramiteperfil,
                $data->l103_numcgm
            );

            if(!empty($oTramiteCgm)){
                throw new \Exception("CGM já foi inserido!");
            }

            $oData = new TramiteCgm([
                'l103_codigo'           => $this->tramiteCgmRepository->getNextVal(),
                'l103_numcgm'           => $data->l103_numcgm,
                'l103_codtramiteperfil' => $data->l103_codtramiteperfil
            ]);

            $this->tramiteCgmRepository->save($oData);

            DB::commit();
            return [
                'status' => 200,
                'message' => 'CGM salvo com sucesso!',
                'data' => [
                    'tramite_cgm' => $oData->toArray()
                ]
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
