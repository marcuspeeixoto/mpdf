<?php

namespace App\Repositories\Patrimonial\Fornecedores;

interface PcforneconRepositoryInterface
{
    public function inserir(array $dados): object;

    public function inserirEmTransaction(array $dados): object;

    public function editar(int $sequencial, array $dados): bool;

    public function excluir(int $sequencial): bool;

    public function excluirPorRegistro(array $dados): int;
    
    public function buscarPorEmpenho(int $iEmpenho): array;
}
