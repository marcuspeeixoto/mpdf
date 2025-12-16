<?php

namespace App\Services\SolicitacaoStatus;

use App\Repositories\Patrimonial\Compras\SolicitacaoStatusRepository;
use App\Support\String\StringHelper;
use Illuminate\Database\Capsule\Manager as DB;

class GetSolicitacaoStatusService{
    private SolicitacaoStatusRepository $solicitacaoStatusRepository;

    public function __construct()
    {
        $this->solicitacaoStatusRepository = new SolicitacaoStatusRepository();
    }

    public function execute(object $data){
        // $idsStatus = [];
        // if(!empty($data->pc101_codigo)){
        //     switch ($data->pc101_codigo) {
        //         case 1:
        //             $idsStatus = [2, 3];
        //             break;
        //         case 2:
        //             $idsStatus = [3, 4];
        //             break;
        //         case 3:
        //             $idsStatus = [4];
        //             break;
        //     }

        //     $aSolicitacaoStatus = $this->solicitacaoStatusRepository->getByIds($idsStatus);
        //     if(empty($aSolicitacaoStatus)){
        //         return [
        //             'status'  => 404,
        //             'message' => 'Status Solicitação não encontrado',
        //             'data'    => []
        //         ];
        //     }
        // } else {
        //     $aSolicitacaoStatus = $this->solicitacaoStatusRepository->getAllSelect();
        // }

        $aSolicitacaoStatus = [];
        switch ($data->pc101_codigo) {
            case 1: //Gestor
                $aSolicitacaoStatus = [
                    2 => StringHelper::convertToUtf8('Pendentes Para Análise'),
                    3 => 'Aprovadas/Reprovada'
                ];
                break;
            case 2: //Comissão De Análise de Viabilidade Orçamentária
                $aSolicitacaoStatus = [
                    3 => StringHelper::convertToUtf8('Pendentes Para Análise'),
                    4 => 'Aprovada/Reprovada'
                ];
                break;
            case 3: // Comissão de Controle de Gastos
                $aSolicitacaoStatus = [
                    4 => StringHelper::convertToUtf8('Pendentes Para Análise'),
                    8 => 'Aprovada/Reprovada'
                ];
                break;
        }

        return [
            'status'  => 200,
            'message' => 'Status Solicitação',
            'data'    => [
              'status' => $aSolicitacaoStatus
            ]
        ];
    }
}
