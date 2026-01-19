<?php

namespace App\Services\PcPlanoContratacao;

use App\Repositories\Patrimonial\PlanoContratacao\PcPlanoContratacaoRepository;

class GetValoresPlanoContratacaoService{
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

        $dados = $this->pcPlanoContratacaoRepository->getValores($data->mpc01_codigo)[0] ?? [];

        return [
            'status' => 200,
            'message' => 'Sucesso',
            'data' => [
                'dadosValores' => !empty($dados)? $dados : []
            ]
        ];        
    }
}