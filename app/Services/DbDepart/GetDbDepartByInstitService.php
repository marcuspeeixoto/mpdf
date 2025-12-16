<?php

namespace App\Services\DbDepart;

use App\Repositories\Configuracoes\DbDepartRepository;

class GetDbDepartByInstitService{
    private DbDepartRepository $dbDepartRepository;

    public function __construct()
    {
        $this->dbDepartRepository = new DbDepartRepository();
    }

    public function execute(object $data){
        if(empty($data->instit)){
            return [
                'status' => 500,
                'message' => 'Por favor, informe a instituição',
                'data' => [
                    'dbdepart' => []
                ]
            ];
        }

        $departamentos = $this->dbDepartRepository->getDbDepartByInstit($data->instit);

        return [
            'status' => 200,
            'message' => 'Sucesso',
            'data' => [
                'dbdepart' => !empty($departamentos)? $departamentos : []
            ]
        ];
    }
}