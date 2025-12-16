<?php

namespace App\Services\Sicom;

use App\Repositories\Sicom\InfocomplementaresinstitRepository;

class InfocomplementaresinstitService
{
    protected InfocomplementaresinstitRepository $infocomplementaresinstitRepository;

    public function __construct()
    {
        $this->infocomplementaresinstitRepository = new InfocomplementaresinstitRepository;
    }

    public function inserir(array $dados): array
    {
        try {
            $result = $this->infocomplementaresinstitRepository->inserir($dados);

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
            $result = $this->infocomplementaresinstitRepository->editar($sequencial, $dados);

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
            $result = $this->infocomplementaresinstitRepository->excluir($sequencial);

            if (!$result) {
                throw new \Exception("Não foi possivel deletar dados.");
            }

            return ['status' => true];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function buscarPorInstituicao(int $iInstituicao) : array
    {
        try {
            $result = $this->infocomplementaresinstitRepository->buscarPorInstituicao($iInstituicao);

            if (!$result) {
                throw new \Exception("Não foi possivel deletar dados.");
            }

            return ['status' => true, 'dados' => $result];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }
}
