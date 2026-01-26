<?php

namespace App\Services\PcMater;

use App\Repositories\Patrimonial\Compras\PcMaterRepository;

class GetPcMaterService{
    private PcMaterRepository $pcMaterRepository;

    public function __construct()
    {
        $this->pcMaterRepository = new PcMaterRepository();
    }

    public function execute(object $data){
        if(empty($data->pc01_codmater)){
            return [
                'status'  => 400,
                'message' => 'Por favor, infore o código do CGM',
                'data'    => []
            ];
        }

        $oPcMater = $this->pcMaterRepository->getByCodRegistro($data->pc01_codmater);
        
        if(empty($oPcMater)){
            return [
                'status'  => 400,
                'message' => 'PcMater informado não foi encontrado!',
                'data'    => []
            ];
        }

        return [
            'status' => 200,
            'message' => 'PcMater encontrado com sucesso!',
            'data' => [
                'pcMater' => $oPcMater->toArray()
            ]
        ];
    }

}