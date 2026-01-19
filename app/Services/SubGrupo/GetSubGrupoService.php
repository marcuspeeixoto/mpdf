<?php

namespace App\Services\SubGrupo;

use App\Repositories\Patrimonial\Compras\PcSubGrupoRepository;

class GetSubGrupoService{
    private PcSubGrupoRepository $pcSubGrupoRepository;

    public function __construct()
    {
        $this->pcSubGrupoRepository = new PcSubGrupoRepository();
    }

    public function execute(object $data){
        if(empty($data->pc04_codsubgrupo)){
            return [
                'status'  => 400,
                'message' => 'Por favor, infore o código do Sub Grupo',
                'data'    => []
            ];
        }

        $oSubGrupo = $this->pcSubGrupoRepository->getByCodSubGrupo($data->pc04_codsubgrupo, $data->instit);
        
        if(empty($oSubGrupo)){
            return [
                'status'  => 400,
                'message' => 'Sub Grupo informado não foi encontrado!',
                'data'    => []
            ];
        }

        return [
            'status' => 200,
            'message' => 'Sub Grupo encontrado com sucesso!',
            'data' => [
                'subGrupo' => $oSubGrupo->toArray()
            ]
        ];
    }

}