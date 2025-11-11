<?php

namespace App\Services\PcTipoProduto;

use App\Repositories\Patrimonial\PlanoContratacao\PcTipoProdutoRepository;

class GetTipoProdutosService{
    private PcTipoProdutoRepository $pcTipoProdutoRepository;

    public function __construct()
    {
        $this->pcTipoProdutoRepository = new PcTipoProdutoRepository();
    }

    public function execute(object $data){

        $tipos = $this->pcTipoProdutoRepository->getTipos();

        return [
            'status' => 200,
            'message' => 'Sucesso',
            'data' => [
                'tipos_produtos' => $tipos ?? []
            ]
        ];        
    }
}