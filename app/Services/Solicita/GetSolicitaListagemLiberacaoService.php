<?php

namespace App\Services\Solicita;

use App\Repositories\Patrimonial\Compras\SolicitaRepository;
use Illuminate\Database\Capsule\Manager as DB;

class GetSolicitaListagemLiberacaoService{
    private SolicitaRepository $solicitaRepository;

    public function __construct()
    {
        $this->solicitaRepository = new SolicitaRepository();
    }

    public function execute(object $data){
        if(empty($data->pc10_solicitacaostatus)){
            return [
                'status' => 400,
                'message' => 'Por favor informe o status da solicitação',
                'data' => [
                    'solicitacoes' => []
                ]
            ];
        }
        
        $idStatus = [];
        if(!empty($data->pc101_codigo)){
            switch ($data->pc101_codigo) {
                case 1: // Gestor
                    $idStatus = $data->pc10_solicitacaostatus == 2 ? [2] : [3, 5];
                    break;
                case 2: // Comissão De Análise de Viabilidade Orçamentária
                    $idStatus = $data->pc10_solicitacaostatus == 3 ? [3] : [4, 6];
                    break;
                case 3: // Comissão de Controle de Gastos
                    $idStatus = $data->pc10_solicitacaostatus == 4 ? [4] : [7, 8];
                    break;
            }
        } else {
            $idStatus = [$data->pc10_solicitacaostatus];
        }

        if(!empty($data->pc101_codigo) && $data->pc101_codigo == 2){
            $aSolicitacoes = $this->solicitaRepository->getSolicitacoesListagemDotacoes(
                $idStatus,
                ($data->page - 1) * $data->perPage,
                $data->perPage,
                (!empty($data->pc101_codigo) && $data->pc101_codigo == 1 ? $data->instit : null),
                $data->pc10_numero ?? null,
                $data->dataInicial ?? null,
                $data->dataFim ?? null,
                $data->resumo ?? null,
                $data->departamento ?? null
            );
        } else {
            $aSolicitacoes = $this->solicitaRepository->getSolicitacoesListagem(
                $idStatus,
                ($data->page - 1) * $data->perPage,
                $data->perPage,
                (!empty($data->pc101_codigo) && $data->pc101_codigo == 1 ? $data->instit : null),
                $data->pc10_numero ?? null,
                $data->dataInicial ?? null,
                $data->dataFim ?? null,
                $data->resumo ?? null,
                $data->departamento ?? null,
                $data->pc101_codigo == 1
            );
        }

        return [
            'status'  => 200,
            'message' => 'Status Solicitação',
            'data'    => [
              'solicitacoes' => $aSolicitacoes
            ]
        ];
    }
}
