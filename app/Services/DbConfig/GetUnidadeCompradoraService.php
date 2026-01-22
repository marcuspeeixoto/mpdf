<?php

namespace App\Services\DbConfig;

use App\Repositories\Configuracoes\DbConfigRepository;

class GetUnidadeCompradoraService{
    private DbConfigRepository $dbConfigRepository;

    public function __construct()
    {
        $this->dbConfigRepository = new DbConfigRepository();
    }

    public function execute(object $data)
    {
          if(empty($data->id_usuario)){
            return [
                'status' => 500,
                'message' => 'Por favor, informe a instituição',
                'data' => [
                    'dbdepart' => []
                ]
            ];
        }

        $dbConfig = $this->dbConfigRepository->getDadosUnidadeCompradora($data->id_usuario);

        return [
            'status' => 200,
            'message' => 'Sucesso',
            'data' => [
                'dbdepart' => !empty($dbConfig)? $dbConfig : []
            ]
        ];
    }
}