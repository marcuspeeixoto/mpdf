<?php

namespace App\Services\PcPlanoContratacao;

use App\Repositories\Patrimonial\PlanoContratacao\PcPlanoContratacaoRepository;

class GetPcPlanoContratacaoService{
    private PcPlanoContratacaoRepository $pcPlanoContratacaoRepository;

    public function __construct()
    {
        $this->pcPlanoContratacaoRepository = new PcPlanoContratacaoRepository();
    }

    public function execute(object $data){

        if(empty($data->mpc01_codigo)){
            return [
                'status' => 500,
                'message' => 'Por favor, informe o código do plano de contratação',
                'data' => [
                    'planoContratacao' => []
                ]
            ];
        }

        $planoContratacao = $this->pcPlanoContratacaoRepository->getPlanoContratacaoByCodigo($data->mpc01_codigo);

        return [
            'status' => 200,
            'message' => 'Sucesso',
            'data' => [
                'planoContratacao' => !empty($planoContratacao)? $planoContratacao->toArray() : []
            ]
        ];        
    }
}