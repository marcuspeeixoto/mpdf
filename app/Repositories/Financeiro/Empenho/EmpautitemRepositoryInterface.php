<?php

namespace App\Repositories\Financeiro\Empenho;

use Illuminate\Database\Query\Builder;

interface EmpautitemRepositoryInterface
{

    public function inserir(array $dados): object;

    public function inserirEmTransaction(array $dados): object;

    public function editar(int $sequencial, int $sequen, array $dados): bool;

    public function excluir(int $sequencial, int $sequen): bool;

    public function excluirPorRegistro(array $dados): int;

    function buscar(array $aCampos = [], array $aWhere = [], array $aOrdem = [], array $aJoins = [], ?bool $isDistinct = false, ?int $iSequencial = null): Builder;
    
}
