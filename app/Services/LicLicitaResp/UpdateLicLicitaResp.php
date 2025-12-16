<?php

namespace App\Services\LicLicitaResp;

use App\Models\Patrimonial\Licitacao\Liclicitaresp;
use App\Repositories\Patrimonial\Licitacao\LiclicitarespRepository;

class UpdateLicLicitaResp{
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
            $oData = new Liclicitaresp([
                'l229_codigo'      => $this->liclicitarespRepository->getNextVal(),
                'l229_numcgm'      => $data->l229_numcgm,
                'l229_tipo'        => $data->l229_tipo,
                'l229_liclicita'   => $data->l229_liclicita,
            ]);

            $oResponseCgm = $this->liclicitarespRepository->save($oData);
        } else {
            $oResponseCgm = $this->liclicitarespRepository->update($licLicitaResp->l229_codigo, [
                'l229_numcgm' => $data->l229_numcgm
            ]);
        }

        if(empty($oResponseCgm)){
            return [
                'status'  => 400,
                'message' => 'Não foi possivel salvar o Responsável, por favor tente novamente!',
                'data'    => []
            ];
        }

        return [
            'status'  => 200,
            'message' => 'Responsável inserido com sucesso!',
            'data'    => []
        ];
    }
}
