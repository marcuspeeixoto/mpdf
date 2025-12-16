<?php

namespace App\Services\RH\Pessoal;

use App\Repositories\RH\Pessoal\InssirfRepository;

class InssirfService
{
    protected InssirfRepository $repositorioPrincipal;

    public function __construct()
    {
        $this->repositorioPrincipal = new InssirfRepository;
    }

    public function inserir(array $dados): array
    {
        try {
            $result = $this->repositorioPrincipal->inserir($dados);

            if (!$result) {
                throw new \Exception("Não foi possível inserir dados.");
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
                throw new \Exception("Não foi possível inserir dados.");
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
                throw new \Exception("Não foi possível alterar dados.");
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
                throw new \Exception("Não foi possível deletar dados.");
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
                throw new \Exception("Não foi possível deletar dados.");
            }

            return ['status' => true];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function buscarPorPeriodo(int $iExercicio, int $iMes, int $iInstituicao, string $sPrevidencias):array
    {
        try {
            $result = $this->repositorioPrincipal->buscarPorPeriodo($iExercicio, $iMes, $iInstituicao, $sPrevidencias);

            if (!$result) {
                throw new \Exception("Não foi possível encontrar dados.");
            }

            return ['status' => true, 'dados' => $result];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }
}