<?php

namespace App\Services\Financeiro\Contabilidade;

use App\Repositories\Financeiro\Contabilidade\ConlancamRepository;

class ConlancamService
{
    protected ConlancamRepository $repositorioPrincipal;

    public function __construct()
    {
        $this->repositorioPrincipal = new ConlancamRepository;
    }

    public function inserir(array $dados): array
    {
        try {
            $result = $this->repositorioPrincipal->inserir($dados);

            if (!$result) {
                throw new \Exception("Não foi possivel inserir dados.");
            }

            return ['status' => true, 'dados' => $result];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function inserirEmTransaction(array $dados): array
    {
        try {
            $result = $this->repositorioPrincipal->inserirEmTransaction($dados);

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
            $result = $this->repositorioPrincipal->editar($sequencial, $dados);

            if (!$result) {
                throw new \Exception("Não foi possivel alterar dados.");
            }

            return ['status' => true];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function excluir(int $sequencial): array
    {     
        try {
            $result = $this->repositorioPrincipal->excluir($sequencial);

            if (!$result) {
                throw new \Exception("Não foi possivel deletar dados.");
            }

            return ['status' => true];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function excluirPorRegistro(array $aRegistro)
    {
        try {
            $result = $this->repositorioPrincipal->excluirPorRegistro($aRegistro);

            if (!$result) {
                throw new \Exception("Não foi possivel deletar dados.");
            }

            return ['status' => true];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function buscarDataMaisAntigaEntreLancamentos(string $sLancamentos): array
    {
        try {
            $result = $this->repositorioPrincipal->buscarDataMaisAntigaEntreLancamentos($sLancamentos);

            if (!$result) {
                throw new \Exception("Não foi possivel encontrar dados.");
            }

            return ['status' => true, 'dados' => $result];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function verificarLancamentosParaExclusao(string $sLancamentosPagamento, array $aPagamentos): array
    {
        try {
            $result = $this->repositorioPrincipal->verificarLancamentosParaExclusao($sLancamentosPagamento, $aPagamentos);

            if (count($result) > 0) {
                throw new \Exception("");
            }

            return ['status' => true];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function excluirPagamento(string $sPagamentos, string $sLancamentos, int $iExercicio): array
    {
        try {
            $result = $this->repositorioPrincipal->excluirPagamento($sPagamentos, $sLancamentos, $iExercicio);

            if (!$result) {
                throw new \Exception("Não foi possivel excluir dados.");
            }

            return ['status' => true, 'dados' => $result];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function buscarPagamentosParaExclusao(int $iCodOrdem): array
    {
        try {
            $result = $this->repositorioPrincipal->buscarPagamentosParaExclusao($iCodOrdem);

            if (count($result) === 0) {
                throw new \Exception("Não foi possivel encontrar dados.");
            }

            return ['status' => true, 'dados' => $result];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }
}
