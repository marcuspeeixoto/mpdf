<?php

namespace App\Services\PcPcItem;

use App\Models\Patrimonial\Compras\PcpcItem;
use App\Models\Patrimonial\Compras\PcPlanoContratacaoPcPcItem;
use App\Repositories\Patrimonial\PlanoContratacao\PcPcItemRepository;
use App\Repositories\Patrimonial\PlanoContratacao\PcPlanoContratacaoRepository;
use App\Repositories\Patrimonial\PlanoContratacao\PlanoContratacaoPcPcItemRepository;
use Illuminate\Support\Facades\DB;

class CreatePcPcItemsService{
    private PlanoContratacaoPcPcItemRepository $pcPlanoContratacaoPcPcItem;
    private PcPlanoContratacaoRepository $planoContratacaoRepository;
    private PcPcItemRepository $pcPcItemRepository;

    public function __construct()
    {
        $this->pcPlanoContratacaoPcPcItem = new PlanoContratacaoPcPcItemRepository();
        $this->planoContratacaoRepository = new PcPlanoContratacaoRepository();
        $this->pcPcItemRepository = new PcPcItemRepository();
    }

    public function execute(object $data){
        $pcPlanoContratacao = $this->planoContratacaoRepository->getPlanoContratacaoByCodigo($data->mpc01_codigo);

        DB::beginTransaction();
        try{
            $return = [];
            foreach($data->itens ?: [] as $value){
                if(!empty($value['mpcpc01_codigo'])){
                    continue;
                }

                if(empty($value['mpc02_codigo'])){
                    $pcPlanoContratacaoItem = $this->pcPcItemRepository->pcPcItemGetByProperties(
                        $value['mpc02_codmater'],
                        $value['mpc02_categoria'],
                        $value['mpc02_un'],
                        $value['mpc02_depto'],
                        $value['mpc02_catalogo'],
                        $value['mpc02_tproduto'],
                        $value['mpc02_subgrupo'],
                        // $value['o56_codele']
                    );

                    if(empty($pcPlanoContratacaoItem)){
                        $pcPlanoContratacaoItem = new PcpcItem(
                            [
                                'mpc02_codmater'  => $value['mpc02_codmater'],
                                'mpc02_categoria' => $value['mpc02_categoria'],
                                'mpc02_un'        => $value['mpc02_un'],
                                'mpc02_depto'     => $value['mpc02_depto'],
                                'mpc02_catalogo'  => $value['mpc02_catalogo'],
                                'mpc02_tproduto'  => $value['mpc02_tproduto'],
                                'mpc02_subgrupo'  => $value['mpc02_subgrupo'],
                                // 'mpc02_codele'    => $value['o56_codele']
                            ]
                        );
                    }

                    $pcPlanoContratacaoItem = $this->pcPcItemRepository->save($pcPlanoContratacaoItem);
                } else {
                    $pcPlanoContratacaoItem = $this->pcPcItemRepository->getByCodigo($value['mpc02_codigo']);
                }

                // if(empty($pcPlanoContratacaoItem->mpc02_codele)){
                //     $this->pcPcItemRepository->update(
                //         $pcPlanoContratacaoItem->mpc02_codigo, 
                //         [
                //             'mpc02_codele' => $value['o56_codele']
                //         ]
                //     );
                //     $pcPlanoContratacaoItem = $this->pcPcItemRepository->getByCodigo($value['mpc02_codigo']);
                // }

                $pcPlanoContratacaoPcItem = $this->pcPlanoContratacaoPcPcItem->find($pcPlanoContratacao->mpc01_codigo, $pcPlanoContratacaoItem->mpc02_codigo);
                if(empty($pcPlanoContratacaoPcItem)){
                    $pcPlanoContratacaoPcPcItem = new PcPlanoContratacaoPcPcItem([
                        'mpcpc01_codigo'                  => $this->pcPlanoContratacaoPcPcItem->getCodigo(),
                        'mpc01_pcplanocontratacao_codigo' => $pcPlanoContratacao->mpc01_codigo,
                        'mpc02_pcpcitem_codigo'           => $pcPlanoContratacaoItem->mpc02_codigo,
                        'mpcpc01_qtdd'                    => !empty($value['mpcpc01_qtdd'])? $this->convertFloat($value['mpcpc01_qtdd']) : 0.000,
                        'mpcpc01_vlrunit'                 => !empty($value['mpcpc01_vlrunit'])? $this->convertFloat($value['mpcpc01_vlrunit']) : 0.000,
                        'mpcpc01_vlrtotal'                => !empty($value['mpcpc01_vlrtotal'])? $this->convertFloat($value['mpcpc01_vlrtotal']) : 0.000,
                        'mpcpc01_datap'                   => !empty($data->mpc02_datap) ? date('Y-m-d', strtotime($data->mpc02_datap)) : null
                    ]);

                    $return[] = $this->pcPlanoContratacaoPcPcItem->save($pcPlanoContratacaoPcPcItem)->toArray();
                    continue;
                }
            }

            DB::commit();
            return [
                'status' => 200,
                'message' => 'Item(s) criado(s) com sucesso!',
                'data' => [
                    'pcpcitem' => $return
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
        $number = trim(str_replace('R$', '', $number));
        $number = str_replace(',', '.', str_replace('.', '', $number));
        return number_format((float)$number, 4, '.', '');
    }
}