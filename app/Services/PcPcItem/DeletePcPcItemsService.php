<?php

namespace App\Services\PcPcItem;

use App\Events\PlanoContratacao\PlanoContratacaoItemRemoved;
use App\Repositories\Patrimonial\PlanoContratacao\PcPlanoContratacaoRepository;
use App\Repositories\Patrimonial\PlanoContratacao\PlanoContratacaoPcPcItemRepository;
use App\Support\EventManager;
use Illuminate\Support\Facades\DB;

class DeletePcPcItemsService{
    private PlanoContratacaoPcPcItemRepository $pcPlanoContratacaoPcPcItem;
    private PcPlanoContratacaoRepository $planoContratacaoRepository;

    public function __construct()
    {
        $this->pcPlanoContratacaoPcPcItem = new PlanoContratacaoPcPcItemRepository();
        $this->planoContratacaoRepository = new PcPlanoContratacaoRepository();
    }

    public function execute(object $data){
        $pcPlanoContratacao = $this->planoContratacaoRepository->getPlanoContratacaoByCodigo($data->mpc01_codigo);
        if(empty($data->itens)){
            return [
                'status' => 400,
                'message' => 'Por favor informes o itens',
                'data' => [
                    'pcpcitem' => []
                ]
            ];
        }

       
        DB::beginTransaction();
        try{
            $aDataRemove = [];
            foreach($data->itens as $value){
                $pcPlanoContratacaoPcItem = $this->pcPlanoContratacaoPcPcItem->getByCodigo(
                    $value['mpcpc01_codigo']
                );
                if(empty($pcPlanoContratacaoPcItem)){
                    continue;
                }

                if(empty($pcPlanoContratacaoPcItem->mpcpc01_is_send_pncp)){
                    $this->pcPlanoContratacaoPcPcItem->delete($pcPlanoContratacaoPcItem);
                    continue;
                }

                $aDataRemove[] = $pcPlanoContratacaoPcItem->toArray();
            }

            if(empty($aDataRemove)){
                DB::commit();
                return [
                    'status' => 200, 
                    'message' => 'Item(s) deletado(s) com sucesso.',
                    'data' => [
                        'pcpcitem' => []
                    ]
                ];
            }

            $response = EventManager::dispatch(new PlanoContratacaoItemRemoved(
                $pcPlanoContratacao,
                $data->justificativa,
                $aDataRemove,
                $data->anousu,
                $data->instit,
                $data->id_usuario,
                $data->datausu
            ));

            $result = null;
            for ($i = 0; $i < count($response); $i++) {
                if(strpos($response[$i]['listener'], 'SendPlanoContratacaoItemRemoved') !== false) {
                    $result = $response[$i]['response'];
                    break;
                }
            }

            if(!empty($result) && in_array($result['status'], [200, 201, 404])){
                foreach($aDataRemove as $key => $value){
                    $this->pcPlanoContratacaoPcPcItem->removeByCodigo($value['mpcpc01_codigo']);
                }

                DB::commit();
                return [
                    'status' => 200, 
                    'message' => 'Item(s) deletado(s) com sucesso.',
                    'data' => [
                        'pcpcitem' => []
                    ]
                ];
            }

            DB::commit();
            return !empty($result) ? [
                'status' => 200,
                'message' => $result['response']['message'],
                'data' => [
                    'pcpcitem' => []
                ]
            ] : [
                'status' => 400,
                'message' => 'Erro ao remover',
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