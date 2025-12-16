<?php

namespace App\Services\Configuracoes;

use App\Repositories\Configuracoes\DbConfigRepository;

class DbConfigService
{
    protected DbConfigRepository $repository;

    public function __construct()
    {
        $this->repository = new DbConfigRepository();
    }

    public function prefeitura(int $codigo): bool
    {
        return ($this->repository->getByCodigo($codigo))->prefeitura ?? FALSE;
    }

    public function getInstituicoesAtivas(): Array
    {
        return $this->repository->getInstituicoesAtivas();
    } 
}