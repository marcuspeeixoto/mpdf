<?php

namespace App\Services\PcPlanoContratacao;

use App\Events\PlanoContratacao\PlanoContratacaoCreated;
use App\Events\PlanoContratacao\PlanoContratacaoItemCreated;
use App\Events\PlanoContratacao\PlanoContratacaoRemoved;
use App\Repositories\Patrimonial\PlanoContratacao\PcPlanoContratacaoRepository;
use App\Repositories\Patrimonial\PlanoContratacao\PlanoContratacaoPcPcItemRepository;
use App\Support\EventManager;
use Illuminate\Support\Facades\DB;

class UnpublishPlanoContratacaoService{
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

        if(empty($data->justificativa)){
            return [
                'status' => 500,
                'message' => 'Por favor, informe a justificativa para a exclusão',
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

            if(empty($planoContratacao->mpc01_is_send_pncp)){
                return [
                    'status' => 400, 
                    'message' => 'Plano de contratação não está publicado!',
                    'data' => [
                        'planoContratacao' => []
                    ]
                ];
            }

            $response = EventManager::dispatch(new PlanoContratacaoRemoved(
                $planoContratacao,
                $data->justificativa,
                $data->anousu,
                $data->instit,
                $data->id_usuario,
                $data->datausu
            ));

            $return = null;
            for ($i = 0; $i < count($response); $i++) {
                if(strpos($response[$i]['listener'], 'SendPlanoContratacaoDeleted') !== false) {
                    $return = $response[$i]['response'];
                    break;
                }
            }

            if(!empty($return) && in_array($return['status'], [200, 201, 404])){
                $items = $this->pcPlanoContratacaoPcItemRepository->findByPlanoContratacao($planoContratacao->mpc01_codigo);
                foreach ($items as $key => $value) {
                    $this->pcPlanoContratacaoPcItemRepository->update(
                        $value['mpcpc01_codigo'],
                        [
                            'mpcpc01_is_send_pncp' => 0,
                            'mpcpc01_numero_item' => null
                        ]
                    );
                }

                $this->pcPlanoContratacaoRepository->update(
                    $planoContratacao->mpc01_codigo,
                    [
                        'mpc01_is_send_pncp' => 0,
                        'mpc01_sequencial' => null,
                        'mpc01_data' => null
                    ]
                );

                DB::commit();
                return ['status' => 200, 'message' => 'Plano removido com sucesso.'];
            }
            return [
                'status' => 403,
                'message' => 'Erro ao remover publicação!',
                'data' => [
                    'planoContratacao' => []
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