<?php

namespace App\Services\Patrimonial\Fornecedores;

use App\Repositories\Patrimonial\Fornecedores\PcforneconRepository;

class PcforneconService
{
    protected PcforneconRepository $repositorioPrincipal;

    public function __construct()
    {
        $this->repositorioPrincipal = new PcforneconRepository;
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

    public function buscarPorEmpenho(int $iEmpenho): array
    {
        try {
            $result = $this->repositorioPrincipal->buscarPorEmpenho($iEmpenho);

            if ($result === null) {
                throw new \Exception("Não foi possivel encontrar dados.");
            }

            return ['status' => true, 'dados' => $result];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }
}
