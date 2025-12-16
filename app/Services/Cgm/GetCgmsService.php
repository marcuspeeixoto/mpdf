<?php

namespace App\Services\Cgm;

use App\Repositories\Patrimonial\Protocolo\CgmRepository;

class GetCgmsService{
    private CgmRepository $cgmRepository;

    public function __construct()
    {
        $this->cgmRepository = new CgmRepository();
    }

    public function execute(object $data){
        if(empty($data->q)){
            return [
                'status'  => 400,
                'message' => 'Por favor, infore o filtro',
                'data'    => []
            ];
        }

        $hasOnlyLogin = !empty($data->isOnlyLogin);

        $oCgm = $this->cgmRepository->getCgmsByFilter($data->q, $hasOnlyLogin);
        
        if(empty($oCgm)){
            return [
                'status'  => 400,
                'message' => 'CGMs não foi encontrado!',
                'data'    => []
            ];
        }

        return [
            'status' => 200,
            'message' => 'CGMs encontrado com sucesso!',
            'data' => [
                'cgm' => $oCgm
            ]
        ];
    }

}