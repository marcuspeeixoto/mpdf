<?php

namespace App\Services\Solicita;

use App\Repositories\Patrimonial\Compras\SolicitaRepository;
use Illuminate\Database\Capsule\Manager as DB;

class GetSolicitaByIdService{
    private SolicitaRepository $solicitaRepository;

    public function __construct()
    {
        $this->solicitaRepository = new SolicitaRepository();
    }

    public function execute(object $data){
        if(empty($data->pc10_numero)){
            return [
                'status' => 400,
                'message' => 'Por favor o identificador da solicitação.',
                'data' => [
                    'solicitacao' => []
                ]
            ];
        }

        $oSolicitacao = $this->solicitaRepository->find($data->pc10_numero);

        return [
            'status'  => 200,
            'message' => 'Status Solicitação',
            'data'    => [
              'solicitacao' => $oSolicitacao
            ]
        ];
    }
}
