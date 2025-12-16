<?php

namespace App\Services\TramitePerfil;

use App\Repositories\Patrimonial\Compras\TramitePerfilRepository;

class GetTramitePerfilService{

    private TramitePerfilRepository $tramitePerfilRepository;

    public function __construct(){
        $this->tramitePerfilRepository = new TramitePerfilRepository();
    }

    public function execute(object $data){

        if(empty($data->l102_codigo)){
            return [
                'status'  => 400,
                'message' => 'Código do tramite do perfil não informado',
                'data'    => []
            ];
        }

        $aData = $this->tramitePerfilRepository->find($data->l102_codigo)->toArray();

        return [
            'status' => 200,
            'message' => 'Sucesso',
            'data' => [
                'tramite_perfil' => $aData
            ]
        ];
    }
}
