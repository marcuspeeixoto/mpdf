<?php

namespace App\Services\Licresp;

use App\Models\Patrimonial\Licitacao\Licresp;
use App\Repositories\Patrimonial\Licitacao\LicrespRepository;
use Illuminate\Support\Facades\DB;

class CheckLicrespService {
    private LicrespRepository $licrespRepository;

    public function __construct() {
        $this->licrespRepository = new LicrespRepository();
    }

    public function execute(object $data) {
        if(empty($data->cgm)) {
            return [
                'status' => 400,
                'message' => 'Por favor, informe o numero do cgm!',
                'data' => [
                    'validate' => false
                ]
            ];
        }

        try{
            $validate = $this->licrespRepository->validateByCgmAndInstit($data->cgm, $data->instit);
            return [
                'status' => 200,
                'message' => 'Ok',
                'data' => [
                    'validate' => !empty($validate)
                ]
            ];
        } catch(\Throwable $e){
            return [
                'status' => 400,
                'message' => $e->getMessage(),
                'data' => [
                    'validate' => false
                ]
            ];
        }
    }
}