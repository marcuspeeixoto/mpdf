<?php

namespace App\Services\Financeiro\Contabilidade;

use App\Repositories\Contabilidade\CondataconfRepository;
use App\Repositories\Financeiro\Contabilidade\DespesaexercicioanteriorRepository;

class DespesaexercicioanteriorService
{
    protected DespesaexercicioanteriorRepository $conlancamempRepository;

    protected CondataconfRepository $condataconfRepository;

    public function __construct()
    {
        $this->conlancamempRepository = new DespesaexercicioanteriorRepository;
        $this->condataconfRepository = new CondataconfRepository;
    }

    public function criar(array $dados): array
    {
        try {
            $result = $this->conlancamempRepository->insert($dados);

            if (!$result) {
                throw new \Exception("Não foi possivel inserir dados.");
            }

            return ['status' => true, 'dados' => $result];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function atualizar(int $sequencial, array $dados): array
    {       
        try {
            $result = $this->conlancamempRepository->update($sequencial, $dados);

            if (!$result) {
                throw new \Exception("Não foi possivel alterar dados.");
            }

            return ['status' => true];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function deletar(int $sequencial): array
    {     
        try {
            $result = $this->conlancamempRepository->delete($sequencial);

            if (!$result) {
                throw new \Exception("Não foi possivel deletar dados.");
            }

            return ['status' => true];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function buscar(
        ?int $sequencial = null,
        array $campos = [],
        array $joins = [],
        array $filtros = [],
        array $ordenacao = []
    ): array 
    {
        try {

            $result = $this->conlancamempRepository->find($sequencial, $campos, $joins, $filtros, $ordenacao);

            return ['status' => true, 'dados' => $result];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }
}
