<?php

namespace App\Services\Orcelemento;

use App\Repositories\Patrimonial\Orcamento\OrcElementoRepository;

class SearchOrcelementoService{
    private OrcElementoRepository $orcElementoRepository;

    public function __construct()
    {
        $this->orcElementoRepository = new OrcElementoRepository();
    }

    public function execute(object $data){
        if(empty($data->q)){
            return [
                'status'  => 400,
                'message' => 'Por favor, informe o filtro',
                'data'    => []
            ];
        }

        $oOrcElemento = $this->orcElementoRepository->searchByTerm($data->q, $data->anousu);
        
        if(empty($oOrcElemento)){
            return [
                'status'  => 400,
                'message' => 'Elemento não foi encontrado!',
                'data'    => []
            ];
        }

        return [
            'status' => 200,
            'message' => 'Elemento encontrado com sucesso!',
            'data' => [
                'orcelemento' => $oOrcElemento
            ]
        ];
    }

}