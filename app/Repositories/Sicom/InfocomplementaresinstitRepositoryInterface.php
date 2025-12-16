<?php

namespace App\Repositories\Sicom;

use Illuminate\Database\Query\Builder;

interface InfocomplementaresinstitRepositoryInterface
{

    public function inserir(array $dados): object;

    public function editar(int $sequencial, array $dados): bool;

    public function excluir(int $sequencial): bool;
    
    public function buscarPorInstituicao(int $iInstituicao): array;
}
