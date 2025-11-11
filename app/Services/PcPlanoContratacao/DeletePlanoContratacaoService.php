<?php

namespace App\Services\PcPlanoContratacao;

use App\Repositories\Patrimonial\PlanoContratacao\PcPlanoContratacaoRepository;
use App\Repositories\Patrimonial\PlanoContratacao\PlanoContratacaoPcPcItemRepository;
use Illuminate\Support\Facades\DB;

class DeletePlanoContratacaoService{
    private PcPlanoContratacaoRepository $pcPlanoContratacaoRepository;
    private PlanoContratacaoPcPcItemRepository $pcPlanoContratacaoPcItemRepository;

    public function __construct()
    {
        $this->pcPlanoContratacaoRepository = new PcPlanoContratacaoRepository();
        $this->pcPlanoContratacaoPcItemRepository = new PlanoContratacaoPcPcItemRepository();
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

        DB::beginTransaction();
        try{

            $planoContratacao = $this->pcPlanoContratacaoRepository->getPlanoContratacaoByCodigo($data->mpc01_codigo);

            if(empty($planoContratacao->mpc01_codigo)){
                return [
                    'status' => 400, 
                    'message' => 'Plano de contratação não encontrado!',
                    'data' => [
                        'planoContratacao' => []
                    ]
                ];
            }

            if(!empty($planoContratacao->mpc01_is_send_pncp)){
                return [
                    'status' => 400, 
                    'message' => 'Para remover o plano de contratação é necessário realizar a deleção no PNCP!',
                    'data' => [
                        'planoContratacao' => []
                    ]
                ];
            }

            $items = $this->pcPlanoContratacaoPcItemRepository->findByPlanoContratacao($planoContratacao->mpc01_codigo);
            foreach ($items as $key => $value) {
                $this->pcPlanoContratacaoPcItemRepository->removeByCodigo($value['mpcpc01_codigo']);
            }

            $this->pcPlanoContratacaoRepository->deleteByCodigo($planoContratacao->mpc01_codigo);

            DB::commit();
            return [
                'status' => 200,
                'message' => 'Plano de contratação deletado com sucesso!',
                'data' => [
                    'planoContratacao' => $planoContratacao->toArray()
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