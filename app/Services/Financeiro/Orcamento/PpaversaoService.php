<?php

namespace App\Services\Financeiro\Orcamento;

use Illuminate\Support\Facades\DB;
use App\Repositories\Financeiro\Orcamento\PpaversaoRepository;
use stdClass;

class PpaversaoService
{
    protected PpaversaoRepository $ppaversaoRepository;

    public function __construct()
    {
        $this->ppaversaoRepository = new PpaversaoRepository;
    }

    public function inserir(array $dados): array
    {
        try {
            $result = $this->ppaversaoRepository->inserir($dados);

            if (!$result) {
                throw new \Exception("Não foi possivel inserir dados.");
            }

            return ['status' => true, 'dados' => $result];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function editar(int $sequencial, array $dados): array
    {       
        try {
            $result = $this->ppaversaoRepository->editar($sequencial, $dados);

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
            $result = $this->ppaversaoRepository->excluir($sequencial);

            if (!$result) {
                throw new \Exception("Não foi possivel deletar dados.");
            }

            return ['status' => true];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function buscarPorPpalei(int $iPpaLei)
    {
        try {

            $result = $this->ppaversaoRepository->buscarPorLei($iPpaLei);

            return ['status' => true, 'dados' => $result];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }
}
