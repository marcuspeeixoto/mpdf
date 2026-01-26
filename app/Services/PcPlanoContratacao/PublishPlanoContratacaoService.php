<?php

namespace App\Services\PcPlanoContratacao;

use App\Events\PlanoContratacao\PlanoContratacaoCreated;
use App\Events\PlanoContratacao\PlanoContratacaoItemCreated;
use App\Repositories\Patrimonial\PlanoContratacao\PcPlanoContratacaoRepository;
use App\Repositories\Patrimonial\PlanoContratacao\PlanoContratacaoPcPcItemRepository;
use App\Support\EventManager;
use Illuminate\Support\Facades\DB;

class PublishPlanoContratacaoService{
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

            $response = [];

            $iTotalItensPublicacao = $this->pcPlanoContratacaoPcItemRepository->getItemsCreatePlanoTotal($planoContratacao->mpc01_codigo);
            $pages = 0;
            if($iTotalItensPublicacao > 200){
                $pages = ceil($iTotalItensPublicacao / 200 - 1);
            } else {
                $pages = 1;
            }

            if(empty($planoContratacao->mpc01_is_send_pncp)){
                $tentativas = 0;
                do {
                    $response = EventManager::dispatch(new PlanoContratacaoCreated(
                        $planoContratacao,
                        $data->anousu,
                        $data->instit,
                        $data->id_usuario,
                        $data->datausu
                    ));

                    $tentativas++;
                    $planoContratacao = $this->pcPlanoContratacaoRepository->getPlanoContratacaoByCodigo(
                        $planoContratacao->mpc01_codigo
                    );
                    sleep(1);
                } while ($tentativas < 3 && empty($planoContratacao->mpc01_is_send_pncp));

                for ($i = 0; $i < count($response); $i++) {
                    if(strpos($response[$i]['listener'], 'SendPlanoContratacaoCreated') !== false && in_array($response[$i]['response']['status'], [200, 201])) {
                        DB::commit();
                        $response[$i]['response']['status'] = 200;
                        return $response[$i]['response'];
                    } else {
                        DB::rollBack();
                        return $response[$i]['response'];
                    }
                }
            }

            if($pages > 0){
                $tentativas = 0;
                $iTotalItensFaltantes = 0;
                do {
                    for ($i=0; $i < $pages; $i++) { 
                        $pcPlanoContratacaoPcItem = $this->pcPlanoContratacaoPcItemRepository->getItemsCreatePlano($planoContratacao->mpc01_codigo);

                        if(empty($pcPlanoContratacaoPcItem)){
                            continue;
                        }

                        $response = EventManager::dispatch(new PlanoContratacaoItemCreated(
                            $planoContratacao,
                            '',
                            $pcPlanoContratacaoPcItem,
                            $data->anousu,
                            $data->instit,
                            $data->id_usuario,
                            $data->datausu
                        ));

                        $tentativas++;
                        $iTotalItensFaltantes = $this->pcPlanoContratacaoPcItemRepository->getItemsCreatePlanoTotal($planoContratacao->mpc01_codigo) ?? 0;
                        sleep(1);
                    }
                } while ($tentativas < 3 && $iTotalItensFaltantes > 0);
            }

            for ($i = 0; $i < count($response); $i++) {
                if(
                    (strpos($response[$i]['listener'], 'SendPlanoContratacaoCreated') !== false || strpos($response[$i]['listener'], 'SendPlanoContratacaoItemCreated') !== false)
                    && in_array($response[$i]['response']['status'], [200, 201])
                ) {
                    $response[$i]['response']['status'] = 200;
                    $response[$i]['response']['message'] = 'Plano de contratação publicado com sucesso!';
                    DB::commit();
                    return $response[$i]['response'];
                } else {
                    DB::rollBack();
                    return $response[$i]['response'];
                }
            }

            return [
                'status' => 403,
                'message' => 'Erro ao publicar!',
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