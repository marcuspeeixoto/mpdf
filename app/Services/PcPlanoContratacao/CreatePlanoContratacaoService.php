<?php

namespace App\Services\PcPlanoContratacao;

use App\Models\Patrimonial\Compras\PcPlanoContratacao;
use App\Repositories\Patrimonial\PlanoContratacao\PcPlanoContratacaoRepository;
use Illuminate\Support\Facades\DB;

class CreatePlanoContratacaoService{
    private PcPlanoContratacaoRepository $pcPlanoContratacaoRepository;

    public function __construct()
    {
        $this->pcPlanoContratacaoRepository = new PcPlanoContratacaoRepository();
    }

    public function execute(object $data){

        if(empty($data->mpc01_ano)){
            return [
                'status' => 500,
                'message' => 'Por favor, informe o ano do plano de contratação',
                'data' => [
                    'planoContratacao' => []
                ]
            ];
        }

        if(empty($data->mpc01_uncompradora)){
            return [
                'status' => 500,
                'message' => 'Por favor, informe a unidade compradora do plano de contratação',
                'data' => [
                    'planoContratacao' => []
                ]
            ];
        }

        if(empty($data->mpc01_usuario)){
            return [
                'status' => 500,
                'message' => 'Por favor, informe o usuário do plano de contratação',
                'data' => [
                    'planoContratacao' => []
                ]
            ];
        }

        DB::beginTransaction();
        try{

            $oPlanoContratacao = $this->pcPlanoContratacaoRepository->findByAnoUnidadeCompradora(
                $data->mpc01_ano,
                $data->mpc01_uncompradora
            );

            if(!empty($oPlanoContratacao)){
                throw new \Exception("Plano de contratação já foi inserido!");
            }

            $pcPlanoContratacao = new PcPlanoContratacao(
                [
                    'mpc01_ano'          => $data->mpc01_ano,
                    'mpc01_uncompradora' => $data->mpc01_uncompradora,
                    'mpc01_datacria'     => date('Y-m-d H:i:s'),
                    'mpc01_usuario'      => $data->mpc01_usuario
                ]
            );      

            $oPlanoContratacao = $this->pcPlanoContratacaoRepository->save($pcPlanoContratacao);

            DB::commit();
            return [
                'status' => 200,
                'message' => 'Plano de contratação criado com sucesso!',
                'data' => [
                    'planoContratacao' => $oPlanoContratacao->toArray()
                ]
            ];

        } catch(\Exception $e){
            DB::rollBack();
            return [
                'status' => 500,
                'message' => $e->getMessage(),
                'data' => [
                    'planoContratacao' => []
                ]
            ];
        }
    }
}