<?php

namespace App\Services\Financeiro\Empenho;

use App\Repositories\Financeiro\Empenho\EmpelementoRepository;

class EmpelementoService
{
    protected EmpelementoRepository $repositorioPrincipal;

    public function __construct()
    {
        $this->repositorioPrincipal = new EmpelementoRepository;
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

    public function atualizar(int $sequencial, int $codele, array $dados): array
    {       
        try {
            $result = $this->repositorioPrincipal->editar($sequencial, $codele, $dados);

            if (!$result) {
                throw new \Exception("Não foi possivel alterar dados.");
            }

            return ['status' => true];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function excluir(int $sequencial, int $codele): array
    {     
        try {
            $result = $this->repositorioPrincipal->excluir($sequencial, $codele);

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
}
