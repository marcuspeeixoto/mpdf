<?php

namespace App\Services\PcPlanoContratacao;

use App\Repositories\Patrimonial\PlanoContratacao\PcPlanoContratacaoRepository;

class GetGraficoPlanoContratacaoService{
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

        $data = $this->pcPlanoContratacaoRepository->getGrafico($data->mpc01_codigo);
        $dados = [];

        foreach($data?:[] as $value){
            $dados[$value->mpc03_pcdesc] = ['total' => $value->total, 'qtd' => $value->qtd];
        }

        return [
            'status' => 200,
            'message' => 'Sucesso',
            'data' => [
                'dadosGrafico' => !empty($dados)? $dados : []
            ]
        ];        
    }
}