<?php

namespace App\Services\PcPcItem;

use App\Models\Patrimonial\Compras\PcpcItem;
use App\Models\Patrimonial\Compras\PcPlanoContratacaoPcPcItem;
use App\Repositories\Patrimonial\PlanoContratacao\PcPcItemRepository;
use App\Repositories\Patrimonial\PlanoContratacao\PcPlanoContratacaoRepository;
use App\Repositories\Patrimonial\PlanoContratacao\PlanoContratacaoPcPcItemRepository;
use Illuminate\Support\Facades\DB;

class CreatePcPcItemService{
    private PlanoContratacaoPcPcItemRepository $pcPlanoContratacaoPcPcItem;
    private PcPlanoContratacaoRepository $pcPlanoContratacaoRepository;
    private PcPcItemRepository $pcPcItemRepository;

    public function __construct()
    {
        $this->pcPlanoContratacaoPcPcItem = new PlanoContratacaoPcPcItemRepository();
        $this->pcPlanoContratacaoRepository = new PcPlanoContratacaoRepository();
        $this->pcPcItemRepository = new PcPcItemRepository();
    }

    public function execute(object $data){
        $pcPlanoContratacao = $this->pcPlanoContratacaoRepository->getPlanoContratacaoByCodigo($data->mpc01_codigo);

        $pcPlanoContratacaoPcItem = $this->pcPlanoContratacaoPcPcItem->pcPcItemGetByCodMaterAndUnit(
            $data->mpc02_codmater,
            $data->mpc02_un,
            $pcPlanoContratacao->mpc01_codigo
        );


        if(!empty($pcPlanoContratacaoPcItem)){
            return [
                'status' => 400,
                'message' => 'Item já foi inserido ao PCA',
                'data' => []
            ];
        }

        DB::beginTransaction();
        try{

            $pcPlanoContratacaoItem = $this->pcPcItemRepository->pcPcItemGetByProperties(
                $data->mpc02_codmater,
                $data->mpc02_categoria,
                $data->mpc02_un,
                $data->mpc02_depto,
                $data->mpc02_catalogo,
                $data->mpc02_tproduto,
                $data->mpc02_subgrupo,
            );

            if(empty($pcPlanoContratacaoItem)){
                $pcPlanoContratacaoItem = new PcpcItem(
                    [
                        // 'mpc02_codigo'    => $this->pcPcItemRepository->getCodigo(),
                        'mpc02_codmater'  => $data->mpc02_codmater,
                        'mpc02_categoria' => $data->mpc02_categoria,
                        'mpc02_un'        => $data->mpc02_un,
                        'mpc02_depto'     => $data->mpc02_depto,
                        'mpc02_catalogo'  => $data->mpc02_catalogo,
                        'mpc02_tproduto'  => $data->mpc02_tproduto,
                        'mpc02_subgrupo'  => $data->mpc02_subgrupo
                    ]
                );
                $pcPlanoContratacaoItem = $this->pcPcItemRepository->save($pcPlanoContratacaoItem);
            }

            $pcPlanoContratacaoPcPcItem = new PcPlanoContratacaoPcPcItem([
                'mpcpc01_codigo'                  => $this->pcPlanoContratacaoPcPcItem->getCodigo(),
                'mpc01_pcplanocontratacao_codigo' => $pcPlanoContratacao->mpc01_codigo,
                'mpc02_pcpcitem_codigo'           => $pcPlanoContratacaoItem->mpc02_codigo,
                'mpcpc01_qtdd'                    => !empty($data->mpcpc01_qtdd)? $this->convertFloat($data->mpcpc01_qtdd) : 0.000,
                'mpcpc01_vlrunit'                 => !empty($data->mpcpc01_vlrunit)? $this->convertFloat($data->mpcpc01_vlrunit) : 0.000,
                'mpcpc01_vlrtotal'                => !empty($data->mpcpc01_vlrtotal)? $this->convertFloat($data->mpcpc01_vlrtotal) : 0.000,
                'mpcpc01_datap'                   => !empty($data->mpcpc01_datap) ? $data->mpcpc01_datap : null
            ]);

            $pcPlanoContratacaoPcItem = $this->pcPlanoContratacaoPcPcItem->save($pcPlanoContratacaoPcPcItem);

            $pcpcitem = $this->pcPlanoContratacaoPcPcItem->getItemPlanoContratacao(
                $pcPlanoContratacaoPcItem->mpc02_pcpcitem_codigo,
                $pcPlanoContratacaoPcItem->mpc01_pcplanocontratacao_codigo
            )->toArray();

            DB::commit();
            return [
                'status' => 200,
                'message' => 'Item criado com sucesso!',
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