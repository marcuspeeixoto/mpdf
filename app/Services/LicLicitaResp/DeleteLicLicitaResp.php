<?php

namespace App\Services\LicLicitaResp;

use App\Models\Patrimonial\Licitacao\Liclicitaresp;
use App\Repositories\Patrimonial\Licitacao\LiclicitarespRepository;

class DeleteLicLicitaResp{
    private LiclicitarespRepository $liclicitarespRepository;

    public function __construct()
    {
        $this->liclicitarespRepository = new LiclicitarespRepository();
    }

    public function execute(object $data){

        if(empty($data->l229_numcgm)){
            return [
                'status'  => 400,
                'message' => 'Por favor, informe o numero do CGM',
                'data'    => []
            ];
        }

        if(empty($data->l229_tipo)){
            return [
                'status'  => 400,
                'message' => 'Por favor, informe o tipo',
                'data'    => []
            ];
        }

        if(empty($data->l229_liclicita)){
            return [
                'status'  => 400,
                'message' => 'Por favor informe a licitacação',
                'data'    => []
            ];
        }

        if(!empty($data->l229_numcgm_odd)){
            $licLicitaResp = $this->liclicitarespRepository->getLicLicitaRespByParams(
                $data->l229_liclicita,
                $data->l229_tipo,
                $data->l229_numcgm_odd
            );
        } else {
            $licLicitaResp = $this->liclicitarespRepository->getLicLicitaRespByLicLicitaTipo(
                $data->l229_liclicita,
                $data->l229_tipo
            );
        }

        if(empty($licLicitaResp)){
            return [
                'status'  => 200,
                'message' => 'Não há Responsável para ser removida!',
                'data'    => []
            ];
        }

        $this->liclicitarespRepository->removeByCodigo($licLicitaResp->l229_codigo);

        return [
            'status'  => 200,
            'message' => 'Responsável removida com sucesso!',
            'data'    => []
        ];
    }
}
