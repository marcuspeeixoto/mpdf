<?php

namespace App\Services\SubGrupo;

use App\Repositories\Patrimonial\Compras\PcSubGrupoRepository;

class SearchSubGrupoService{
    private PcSubGrupoRepository $pcSubGrupoRepository;

    public function __construct()
    {
        $this->pcSubGrupoRepository = new PcSubGrupoRepository();
    }

    public function execute(object $data){
        if(empty($data->q)){
            return [
                'status'  => 400,
                'message' => 'Por favor, informe o filtro',
                'data'    => []
            ];
        }

        $oSubGrupo = $this->pcSubGrupoRepository->searchByTerm($data->q, $data->instit);
        
        if(empty($oSubGrupo)){
            return [
                'status'  => 400,
                'message' => 'Sub Grupo não foi encontrado!',
                'data'    => []
            ];
        }

        return [
            'status' => 200,
            'message' => 'Sub Grupo encontrado com sucesso!',
            'data' => [
                'subGrupo' => $oSubGrupo
            ]
        ];
    }

}