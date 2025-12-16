<?php

namespace App\Services\TramiteTipoPerfil;

use App\Repositories\Patrimonial\Compras\TramiteTipoPerfilRepository;

class GetTipoPerfisService{

    private TramiteTipoPerfilRepository $tramiteTipoPerfilRepository;

    public function __construct(){
        $this->tramiteTipoPerfilRepository = new TramiteTipoPerfilRepository();
    }

    public function execute(object $data){
        
        $aData = $this->tramiteTipoPerfilRepository->getAll();

        return [
            'status' => 200,
            'message' => 'Sucesso',
            'data' => [
                'tramite_tipo_perfis' => $aData
            ]
        ];
    }
}
