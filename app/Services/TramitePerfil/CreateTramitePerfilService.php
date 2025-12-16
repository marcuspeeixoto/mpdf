<?php

namespace App\Services\TramitePerfil;

use App\Models\Patrimonial\Compras\TramitePerfil;
use App\Repositories\Patrimonial\Compras\TramitePerfilRepository;
use Illuminate\Support\Facades\DB;

class CreateTramitePerfilService{

    private TramitePerfilRepository $tramitePerfilRepository;

    public function __construct(){
        $this->tramitePerfilRepository = new TramitePerfilRepository();
    }

    public function execute(object $data){
        if(empty($data->l102_desc)){
            return [
                'status' => 400,
                'message' => 'Por favor, informe a descrição do perfil!',
                'data' => []
            ];
        }

        if(empty($data->l102_codtramitetipoperfil)){
            return [
                'status' => 400,
                'message' => 'Por favor, informe o perfil!',
                'data' => []
            ];
        }

        DB::beginTransaction();
        try{
            $oTramitePerfil = $this->tramitePerfilRepository->findByParams(
                $data->l102_codtramitetipoperfil,
                $data->l102_instit,
                $data->l102_desc
            );

            if(!empty($oTramitePerfil)){
                throw new \Exception("Perfil já foi inserido!");
            }

            $oData = new TramitePerfil([
                'l102_codigo'               => $this->tramitePerfilRepository->getNextVal(),
                'l102_codtramitetipoperfil' => $data->l102_codtramitetipoperfil,
                'l102_desc'                 => $data->l102_desc,
                'l102_instit'               => $data->l102_instit
            ]);

            $this->tramitePerfilRepository->save($oData);

            DB::commit();
            return [
                'status' => 200,
                'message' => 'Perfil salvo com sucesso!',
                'data' => [
                    'tramite_perfil' => $oData->toArray()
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
