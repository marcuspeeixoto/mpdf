<?php

namespace App\Services\PcMater;

use App\Repositories\Patrimonial\Compras\PcMaterRepository;

class SearchPcMaterService{
    private PcMaterRepository $pcMaterRepository;

    public function __construct()
    {
        $this->pcMaterRepository = new PcMaterRepository();
    }

    public function execute(object $data){
        if(empty($data->q)){
            return [
                'status'  => 400,
                'message' => 'Por favor, informe o filtro',
                'data'    => []
            ];
        }

        $pcMater = $this->pcMaterRepository->searchByTerm($data->q, $data->anousu);
        
        if(empty($pcMater)){
            return [
                'status'  => 400,
                'message' => 'PcMaters não foi encontrado!',
                'data'    => []
            ];
        }

        return [
            'status' => 200,
            'message' => 'PcMaters encontrado com sucesso!',
            'data' => [
                'pcMater' => $pcMater
            ]
        ];
    }

}