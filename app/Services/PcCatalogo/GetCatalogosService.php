<?php

namespace App\Services\PcCatalogo;

use App\Repositories\Patrimonial\PlanoContratacao\PcCatalogoRepository;

class GetCatalogosService{
    private PcCatalogoRepository $pcCatalogoRepository;

    public function __construct()
    {
        $this->pcCatalogoRepository = new PcCatalogoRepository();
    }

    public function execute(object $data){

        $catalogos = $this->pcCatalogoRepository->getCatalogos();

        return [
            'status' => 200,
            'message' => 'Sucesso',
            'data' => [
                'catalogos' => $catalogos ?? []
            ]
        ];        
    }
}