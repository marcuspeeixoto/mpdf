<?php

namespace App\Services\TipoAnexo;

use App\Repositories\Patrimonial\Compras\TramiteCgmRepository;
use App\Repositories\Patrimonial\Compras\TramitePerfilRepository;
use App\Repositories\Patrimonial\Licitacao\TipoAnexoRepository;
use App\Services\DbUsuarios\CheckAdminService;

class GetTipoAnexoByTermo{

    private TipoAnexoRepository $tipoAnexoRepository;

    public function __construct(){
        $this->tipoAnexoRepository = new TipoAnexoRepository();
    }

    public function execute(object $data){
        
        $term = $data->term ?? '';

        $tipos = $this->tipoAnexoRepository->getByTermo($term);
        
        if(empty($tipos)){
            return [
            'status' => 200,
            'message' => 'Sucesso',
            'data' => [
                'tipoanexos' => []
            ]
        ];
        }

        return [
            'status' => 200,
            'message' => 'Sucesso',
            'data' => [
                'tipoanexos' => $tipos->toArray()
            ]
        ];
    }
}
