<?php

namespace App\Services\Financeiro\Empenho;

use App\Repositories\Financeiro\Empenho\EmpagemovRepository;

class EmpagemovService
{
    protected EmpagemovRepository $repositorioPrincipal;

    public function __construct()
    {
        $this->repositorioPrincipal = new EmpagemovRepository;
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

    public function excluirPorRegistro(array $aRegistro): array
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

    public function excluiMovimentoTodasTabelas(?int $iMovimento = null, ?int $iConta = null, ?int $iEmpenho = null, ?string $sDataCancelamento = null, ?int $iCodord = null, ?float $fValor = null): array
    {
        try {
            $result = $this->repositorioPrincipal->excluiMovimentoTodasTabelas($iMovimento, $iConta, $iEmpenho, $sDataCancelamento, $iCodord, $fValor);

            if (!$result) {
                throw new \Exception("Houve um erro.");
            }

            return ['status' => true];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function buscarConsemp(int $iCodord): array
    {
        try {
            $result = $this->repositorioPrincipal->buscarConsemp($iCodord);

            if ($result === null) {
                throw new \Exception("Não foi encontrado dados.");
            }

            return ['status' => true, 'dados' => $result];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }
}
