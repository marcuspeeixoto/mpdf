<?php

namespace App\Repositories\RH\Pessoal;

use Illuminate\Database\Query\Builder;

interface InssirfRepositoryInterface
{
    public function inserir(array $dados): object;

    public function inserirEmTransaction(array $dados): object;

    public function editar(int $sequencial, array $dados): bool;

    public function excluir(int $sequencial): bool;

    public function excluirPorRegistro(array $dados): int;

    public function buscarPorPeriodo(int $iExercicio, int $iMes, int $iInstituicao, string $sPrevidencias) : array;
}