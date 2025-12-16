<?php

namespace App\Repositories\Financeiro\Empenho;

use Illuminate\Database\Query\Builder;

interface EmpelementoRepositoryInterface
{

    public function inserir(array $dados): object;

    public function inserirEmTransaction(array $dados): object;

    public function editar(int $iEmpenho, int $iCodele, array $dados): bool;

    public function excluir(int $iEmpenho, int $iCodele): bool;

    public function excluirPorRegistro(array $dados): int;

    function buscar(array $aCampos = [], array $aWhere = [], array $aOrdem = [], array $aJoins = [], ?bool $isDistinct = false, ?int $iEmpenho = null): Builder;
    
}
