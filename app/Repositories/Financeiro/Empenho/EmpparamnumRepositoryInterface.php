<?php

namespace App\Repositories\Financeiro\Empenho;

use Illuminate\Database\Query\Builder;

interface EmpparamnumRepositoryInterface
{

    public function inserir(array $dados): object;

    public function editar(int $iExercicio, int $iInstituicao, array $dados): bool;

    public function excluir(int $iExercicio, int $iInstituicao): bool;

    public function excluirPorRegistro(array $dados): int;
    
    public function buscarPorExercicio(int $iExercicio, int $iInstituicao): array;
}
