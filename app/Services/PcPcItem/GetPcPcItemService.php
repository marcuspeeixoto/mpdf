<?php

namespace App\Services\PcPcItem;

use App\Repositories\Patrimonial\PlanoContratacao\PlanoContratacaoPcPcItemRepository;

class GetPcPcItemService{
    private PlanoContratacaoPcPcItemRepository $pcPlanoContratacaoPcPcItem;

    public function __construct()
    {
        $this->pcPlanoContratacaoPcPcItem = new PlanoContratacaoPcPcItemRepository();
    }

    public function execute(object $data){   
        $pcpcitem = $this->pcPlanoContratacaoPcPcItem->getItemPlanoContratacao(
            $data->mpc02_codigo, 
            $data->mpc01_codigo
        )->toArray();
        
        return [
            'status' => 200,
            'message' => 'Item encontrado!',
            'data' => [
                'pcpcitem' => $pcpcitem
            ]
        ];
    }
}