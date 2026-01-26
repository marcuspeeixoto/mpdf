<?php

namespace App\Services\MatUnid;

use App\Repositories\Patrimonial\Materiais\MatUnidRepository;

class GetUnidadesService{
    private MatUnidRepository $matUnidRepository;

    public function __construct()
    {
        $this->matUnidRepository = new MatUnidRepository();
    }

    public function execute(object $data){

        $unidades = $this->matUnidRepository->getUnidades();

        return [
            'status' => 200,
            'message' => 'Sucesso',
            'data' => [
                'unidades' => $unidades ?? []
            ]
        ];        
    }
}