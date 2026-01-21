<?php

namespace App\Services\PcPlanoContratacao;

use App\Events\PlanoContratacao\PlanoContratacaoDownload;
use App\Repositories\Patrimonial\PlanoContratacao\PcPlanoContratacaoRepository;
use App\Support\EventManager;

class GetArquivosPontratacaoService{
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
                    'planoContratacao' => [],
                    'arquivos' => null,
                    'name' => null
                ]
            ];
        }

        $planoContratacao = $this->pcPlanoContratacaoRepository->getPlanoContratacaoByCodigo($data->mpc01_codigo);
        $response = EventManager::dispatch(new PlanoContratacaoDownload($planoContratacao));

        $return = null;
        for ($i = 0; $i < count($response); $i++) {
            if(strpos($response[$i]['listener'], 'GetPlanoContratacaoDownload') !== false) {
                $return = $response[$i]['response'];
                break;
            }
        }

        if(empty($return)){
            return [
                'status' => 403,
                'message' => 'Erro ao realizar o download.',
                'data' => [
                    'planoContratacao' => [],
                    'arquivos' => null,
                    'name' => null
                ]
            ];
        }

        return [
            'status' => 200,
            'message' => 'Sucesso',
            'data' => [
                'planoContratacao' => $planoContratacao,
                'arquivo' => $return['arquivo'],
                'name' => $return['name']
            ]
        ];        
    }
}