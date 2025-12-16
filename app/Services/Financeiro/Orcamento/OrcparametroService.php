<?php

namespace App\Services\Financeiro\Orcamento;

use App\Repositories\Financeiro\Orcamento\OrcparametroRepository;

class OrcparametroService
{
    protected OrcparametroRepository $orcparametroRepository;

    public function __construct()
    {
        $this->orcparametroRepository = new OrcparametroRepository;
    }

    public function criar(array $dados): array
    {
        try {
            $result = $this->orcparametroRepository->insert($dados);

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
            $result = $this->orcparametroRepository->update($sequencial, $dados);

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
            $result = $this->orcparametroRepository->delete($sequencial);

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
            
            $result = $this->orcparametroRepository->find($sequencial, $campos, $joins, $filtros, $ordenacao);

            return ['status' => true, 'dados' => $result];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }
}
