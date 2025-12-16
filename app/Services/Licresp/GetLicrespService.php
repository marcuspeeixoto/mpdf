<?php

namespace App\Services\Licresp;

use App\Repositories\Patrimonial\Licitacao\LicrespRepository;

class GetLicrespService {
    private LicrespRepository $licrespRepository;

    public function __construct() {
        $this->licrespRepository = new LicrespRepository();
    }

    public function execute(object $data) {
        if(empty($data->l228_codigo)) {
            return [
                'status' => 400,
                'message' => 'Por favor, informe o código do responsável!',
                'data' => []
            ];
        }

        $oLicResp = $this->licrespRepository->find($data->l228_codigo);

        if(empty($oLicResp)) {
            return [
                'status' => 400,
                'message' => 'Responsável informado não foi encontrado!',
                'data' => []
            ];
        }

        return [
            'status' => 200,
            'message' => 'Responsável encontrado com sucesso!',
            'data' => [
                'licresp' => $oLicResp->toArray()
            ]
        ];
    }
}