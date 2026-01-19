<?php

namespace App\Services\PcPcItem;

use App\Events\PlanoContratacao\PlanoContratacaoItemCreated;
use App\Events\PlanoContratacao\PlanoContratacaoItemRetificar;
use App\Models\Patrimonial\Compras\PcpcItem;
use App\Models\Patrimonial\Compras\PcPlanoContratacaoPcPcItem;
use App\Repositories\Patrimonial\PlanoContratacao\PcPcItemRepository;
use App\Repositories\Patrimonial\PlanoContratacao\PcPlanoContratacaoRepository;
use App\Repositories\Patrimonial\PlanoContratacao\PlanoContratacaoPcPcItemRepository;
use App\Support\EventManager;
use Illuminate\Support\Facades\DB;

class UpdatePcPcItemsService{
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
        if(empty($data->itens)){
            return [
                'status' => 400,
                'message' => 'Por favor informes o itens',
                'data' => [
                    'pcpcitem' => []
                ]
            ];
        }

        $pcPlanoContratacaoPcItem = $this->pcPlanoContratacaoPcPcItem->getByPlanoContratacaoAndItens(
            $pcPlanoContratacao->mpc01_codigo,
            array_column($data->itens, 'mpc02_codigo')
        );
        
        if(empty($pcPlanoContratacaoPcItem)){
            return [
                'status' => 400,
                'message' => 'Por favor informe itens válidos',
                'data' => [
                    'pcpcitem' => []
                ]
            ];
        }

        $aDataItensRetificar = [];
        $aDataItensInserir = [];
        foreach($pcPlanoContratacaoPcItem ?: [] as $value){
            if(!empty($value['mpcpc01_is_send_pncp'])){
                $aDataItensRetificar[] = $value;
                continue;
            }

            $aDataItensInserir[] = $value;
        }

        DB::beginTransaction();
        try{
            $perPage = 200;
            $result = null;
            if(!empty($aDataItensInserir)){
                $totalItens = count($aDataItensInserir);
                $pages = ceil($totalItens / $perPage);

                for ($page = 1; $page <= $pages; $page++) {
                    $offset = ($page - 1) * $perPage;
                    $itens = array_slice($aDataItensInserir, $offset, $perPage);
                    $tentativas = 0;
                    $isSendSuccessful = false;

                    do{
                        $response = EventManager::dispatch(new PlanoContratacaoItemCreated(
                            $pcPlanoContratacao,
                            $data->justificativa,
                            $itens,
                            $data->anousu,
                            $data->instit,
                            $data->id_usuario,
                            $data->datausu
                        ));

                        $result = array_filter($response, function($item){
                            return strpos($item['listener'], 'SendPlanoContratacaoItemCreated') !== false;
                        })[0];

                        if (in_array($result['response']['status'], [200, 201])) {
                            $isSendSuccessful = true;
                        }

                        $tentativas++;
                        sleep(pow(2, $tentativas - 1));
                    } while($tentativas < 3 && !$isSendSuccessful);

                    $result = array_filter($response, function($item){
                        return strpos($item['listener'], 'SendPlanoContratacaoItemCreated') !== false;
                    })[0];

                    if (!in_array($result['response']['status'], [200, 201])) {
                        return [
                            'status' => 500,
                            'message' => $result['response']['message'],
                            'data' => [
                                'pcpcitem' => []
                            ]
                        ];
                    }
                }
            }

            if(!empty($aDataItensRetificar)){
                $totalItens = count($aDataItensRetificar);
                $pages = ceil($totalItens / $perPage);
                for ($page = 1; $page <= $pages; $page++) {
                    $offset = ($page - 1) * $perPage;
                    $itens = array_slice($aDataItensRetificar, $offset, $perPage);
                    $tentativas = 0;
                    $isSendSuccessful = false;

                    do {
                        $response = EventManager::dispatch(new PlanoContratacaoItemRetificar(
                            $pcPlanoContratacao,
                            $data->justificativa,
                            $itens,
                            $data->anousu,
                            $data->instit,
                            $data->id_usuario,
                            $data->datausu
                        ));

                        $result = array_filter($response, function($item){
                            return strpos($item['listener'], 'SendPlanoContratacaoItemRetificar') !== false;
                        })[0];

                        if (in_array($result['response']['status'], [200, 201])) {
                            $isSendSuccessful = true;
                        }

                        $tentativas++;
                        sleep(pow(2, $tentativas - 1));

                    } while ($tentativas < 3 && !$isSendSuccessful);
                }

                $result = array_filter($response, function($item){
                    return strpos($item['listener'], 'SendPlanoContratacaoItemRetificar') !== false;
                })[0];

                if (!in_array($result['response']['status'], [200, 201])) {
                    return [
                        'status' => 500,
                        'message' => $result['response']['message'],
                        'data' => [
                            'pcpcitem' => []
                        ]
                    ];
                }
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
                'message' => 'Erro ao retificar',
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

    private function convertFloat($number){
        $number = trim(str_replace('R$', '', $number));
        $number = str_replace(',', '.', str_replace('.', '', $number));
        return number_format((float)$number, 4, '.', '');
    }
}