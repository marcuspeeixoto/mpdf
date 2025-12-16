<?php

namespace App\Repositories\Financeiro\Empenho;

use Illuminate\Database\Eloquent\Collection;

interface EmpnotaitemRepositoryInterface
{
    public function delete(int $sequencial): bool;
    
    public function insert(array $dados);
    
    public function update(int $sequencial, array $dados) : bool;

    public function find(?int $sequencial = null, array $aCampos = [], array $aJoins = [], array $aWhere = [], array $aOrdem = []): array;

}
