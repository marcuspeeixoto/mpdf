<?php

namespace App\Services\Cgm;

use App\Repositories\Patrimonial\Protocolo\CgmRepository;

class GetCgmService{
    private CgmRepository $cgmRepository;

    public function __construct()
    {
        $this->cgmRepository = new CgmRepository();
    }

    public function execute(object $data){
        if(empty($data->z01_numcgm)){
            return [
                'status'  => 400,
                'message' => 'Por favor, infore o código do CGM',
                'data'    => []
            ];
        }

        $bIsOnlyLogin = !empty($data->isOnlyLogin);

        $oCgm = $this->cgmRepository->getCgm($data->z01_numcgm, ['*'], $bIsOnlyLogin);
        
        if(empty($oCgm)){
            return [
                'status'  => 400,
                'message' => 'CGM informado não foi encontrado!',
                'data'    => []
            ];
        }

        return [
            'status' => 200,
            'message' => 'CGM encontrado com sucesso!',
            'data' => [
                'cgm' => $oCgm->toArray()
            ]
        ];
    }

}