<?php

namespace App\Repositories\Financeiro\Orcamento;

interface PpaversaoRepositoryInterface
{

    public function inserir(array $dados): array;

    public function editar(int $sequencial, array $dados): bool;

    public function excluir(int $sequencial): bool;

    public function buscar(array $aCampos = [], array $aWhere = [], array $aOrdem = [], array $aJoins = [], ?bool $isDistinct = null, ?int $sequencial = null): array;

    public function buscarPorLei(int $iPpaLei) : array;
    
}
