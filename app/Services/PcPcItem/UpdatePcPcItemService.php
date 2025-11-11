<?php

namespace App\Services\PcPcItem;

use App\Repositories\Patrimonial\PlanoContratacao\PcPcItemRepository;
use App\Repositories\Patrimonial\PlanoContratacao\PlanoContratacaoPcPcItemRepository;
use Illuminate\Support\Facades\DB;

class UpdatePcPcItemService{
    private PlanoContratacaoPcPcItemRepository $pcPlanoContratacaoPcPcItem;
    private PcPcItemRepository $pcPcItemRepository;

    public function __construct()
    {
        $this->pcPlanoContratacaoPcPcItem = new PlanoContratacaoPcPcItemRepository();
        $this->pcPcItemRepository = new PcPcItemRepository();
    }

    public function execute(object $data){   
        $pcPlanoContratacaoPcItem = $this->pcPlanoContratacaoPcPcItem->getByCodigo($data->mpcpc01_codigo);
        $pcPlanoContratacaoItem = $this->pcPcItemRepository->getByCodigo(
            $pcPlanoContratacaoPcItem->mpc02_pcpcitem_codigo
        );

        DB::beginTransaction();
        try{

            $this->pcPcItemRepository->update(
                $pcPlanoContratacaoItem->mpc02_codigo,
                [
                    'mpc02_codmater'  => $data->mpc02_codmater,
                    'mpc02_categoria' => $data->mpc02_categoria,
                    'mpc02_un'        => $data->mpc02_un,
                    'mpc02_depto'     => $data->mpc02_depto,
                    'mpc02_catalogo'  => $data->mpc02_catalogo,
                    'mpc02_tproduto'  => $data->mpc02_tproduto,
                    'mpc02_subgrupo'  => $data->mpc02_subgrupo,
                ]
            );

            $this->pcPlanoContratacaoPcPcItem->update(
                $pcPlanoContratacaoPcItem->mpcpc01_codigo,
                [
                    'mpcpc01_qtdd'     => !empty($data->mpcpc01_qtdd) ? $this->convertFloat($data->mpcpc01_qtdd) : null,
                    'mpcpc01_vlrunit'  => !empty($data->mpcpc01_vlrunit) ? $this->convertFloat($data->mpcpc01_vlrunit) : null,
                    'mpcpc01_vlrtotal' => !empty($data->mpcpc01_vlrtotal) ? $this->convertFloat($data->mpcpc01_vlrtotal) : null,
                    'mpcpc01_datap'    => !empty($data->mpcpc01_datap) ? $data->mpcpc01_datap : null
                ]
            );

            $pcpcitem = $this->pcPlanoContratacaoPcPcItem->getItemPlanoContratacao(
                $pcPlanoContratacaoPcItem->mpc02_pcpcitem_codigo,
                $pcPlanoContratacaoPcItem->mpc01_pcplanocontratacao_codigo
            )->toArray();

            DB::commit();
            return [
                'status' => 200,
                'message' => 'Item atualizado com sucesso!',
                'data' => [
                    'pcpcitem' => $pcpcitem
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

    private function convertFloat($number){
        $number = str_replace(',', '.', str_replace('.', '', $number));
        return number_format((float)$number, 4, '.', '');
    }
}