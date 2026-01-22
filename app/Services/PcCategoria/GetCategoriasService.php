<?php

namespace App\Services\PcCategoria;

use App\Repositories\Patrimonial\PlanoContratacao\PcCategoriaRepository;

class GetCategoriasService{
    private PcCategoriaRepository $pcCategoriaRepository;

    public function __construct()
    {
        $this->pcCategoriaRepository = new PcCategoriaRepository();
    }

    public function execute(object $data){

        $categorias = $this->pcCategoriaRepository->getCategorias();

        return [
            'status' => 200,
            'message' => 'Sucesso',
            'data' => [
                'categorias' => $categorias ?? []
            ]
        ];        
    }
}