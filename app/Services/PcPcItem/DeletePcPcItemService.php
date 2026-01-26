<?php

namespace App\Services\PcPcItem;

use App\Events\PlanoContratacao\PlanoContratacaoItemRemoved;
use App\Repositories\Patrimonial\PlanoContratacao\PcPlanoContratacaoRepository;
use App\Repositories\Patrimonial\PlanoContratacao\PlanoContratacaoPcPcItemRepository;
use App\Support\EventManager;
use Illuminate\Support\Facades\DB;

class DeletePcPcItemService{
    private PlanoContratacaoPcPcItemRepository $pcPlanoContratacaoPcPcItem;
    private PcPlanoContratacaoRepository $planoContratacaoRepository;

    public function __construct()
    {
        $this->pcPlanoContratacaoPcPcItem = new PlanoContratacaoPcPcItemRepository();
        $this->planoContratacaoRepository = new PcPlanoContratacaoRepository();
    }

    public function execute(object $data){
        if(!empty($data->mpcpc01_codigo)){
            $pcPlanoContratacaoPcItem = $this->pcPlanoContratacaoPcPcItem->getByCodigo(
                $data->mpcpc01_codigo
            );
        } else {
            $pcPlanoContratacaoPcItem = $this->pcPlanoContratacaoPcPcItem->find(
                $data->mpc01_pcplanocontratacao_codigo,
                $data->mpc02_pcpcitem_codigo
            );
        }

        DB::beginTransaction();
        try{
            if(empty($pcPlanoContratacaoPcItem->mpcpc01_is_send_pncp)){
                $this->pcPlanoContratacaoPcPcItem->delete($pcPlanoContratacaoPcItem);
                DB::commit();
                
                return [
                    'status' => 200, 
                    'message' => 'Item excluído com sucesso',
                    'data' => [
                        'pcpcitem' => []
                    ]
                ];
            }

            $planoContratacao = $this->planoContratacaoRepository->getPlanoContratacaoByCodigo($data->mpc01_pcplanocontratacao_codigo);
            $response = EventManager::dispatch(new PlanoContratacaoItemRemoved(
                $planoContratacao,
                $data->justificativa,
                [$pcPlanoContratacaoPcItem->toArray()],
                $data->anousu,
                $data->instit,
                $data->id_usuario,
                $data->datausu
            ));

            for ($i = 0; $i < count($response); $i++) {
                if(strpos($response[$i]['listener'], 'SendPlanoContratacaoItemRemoved') !== false){
                    DB::commit();
                    return $response[$i]['response'];
                }
            }

            return [
                'status' => 403, 
                'message' => 'Erro ao excluir item.',
                'data' => [
                    'pcpcitem' => []
                ]
            ];

        } catch(\Exception $e){
            DB::rollBack();
            return [
                'status' => 500,
                'message' => $e->getMessage(),
                'data' => [
                    'pcpcitem' => []
                ]
            ];
        }
    }
}