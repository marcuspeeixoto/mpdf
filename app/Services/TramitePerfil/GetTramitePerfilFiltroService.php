<?php

namespace App\Services\TramitePerfil;

use App\Repositories\Patrimonial\Compras\TramiteCgmRepository;
use App\Repositories\Patrimonial\Compras\TramitePerfilRepository;
use App\Services\DbUsuarios\CheckAdminService;

class GetTramitePerfilFiltroService{

    private TramitePerfilRepository $tramitePerfilRepository;
    private TramiteCgmRepository $tramiteCgmRepository;
    private CheckAdminService $checkAdminService;

    public function __construct(){
        $this->tramitePerfilRepository = new TramitePerfilRepository();
        $this->tramiteCgmRepository = new TramiteCgmRepository();
        $this->checkAdminService = new CheckAdminService();
    }

    public function execute(object $data){
        
        if(empty($data->id_usuario)){
            return [
                'status' => 400,
                'message' => 'Por favor informe o usuário',
                'data' => [
                    'perfis' => []
                ]
            ];
        }

        if(empty($data->instit)){
            return [
                'status' => 400,
                'message' => 'Por favor informe a instituição',
                'data' => [
                    'perfis' => []
                ]
            ];
        }

        if(!empty($data->isAdmin)){
            $aData = $this->tramitePerfilRepository->getAllPerfisInstit($data->instit);
        } else {
            $aData = $this->tramiteCgmRepository->getPerfisByUsuarioInstit($data->id_usuario, $data->instit);
        }

        return [
            'status' => 200,
            'message' => 'Sucesso',
            'data' => [
                'perfis' => $aData
            ]
        ];
    }
}
