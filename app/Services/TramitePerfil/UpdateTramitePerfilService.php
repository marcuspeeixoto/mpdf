<?php

namespace App\Services\TramitePerfil;

use App\Repositories\Patrimonial\Compras\TramitePerfilRepository;
use Illuminate\Support\Facades\DB;

class UpdateTramitePerfilService{

    private TramitePerfilRepository $tramitePerfilRepository;

    public function __construct(){
        $this->tramitePerfilRepository = new TramitePerfilRepository();
    }

    public function execute(object $data){
        if(empty($data->l102_codigo)){
            return [
                'status' => 400,
                'message' => 'Por favor, informe o identificador do perfil!',
                'data' => []
            ];
        }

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
            $oTramitePerfil = $this->tramitePerfilRepository->find($data->l102_codigo);

            if(empty($oTramitePerfil)){
                throw new \Exception("Perfil não encontrado!");
            }

            $oTramitePerfil = $this->tramitePerfilRepository->update($data->l102_codigo, [
                'l102_codtramitetipoperfil' => $data->l102_codtramitetipoperfil,
                'l102_desc'                 => $data->l102_desc
            ]);

            DB::commit();
            return [
                'status' => 200,
                'message' => 'Perfil salvo com sucesso!',
                'data' => [
                    'tramite_perfil' => $oTramitePerfil->toArray()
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
