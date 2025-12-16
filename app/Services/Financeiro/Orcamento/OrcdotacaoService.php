<?php

namespace App\Services\Financeiro\Orcamento;

use App\Repositories\Financeiro\Orcamento\OrcdotacaoRepository;

class OrcdotacaoService
{
    protected OrcdotacaoRepository $repositorioPrincipal;

    public function __construct()
    {
        $this->repositorioPrincipal = new OrcdotacaoRepository;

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

    public function atualizar(int $sequencial, int $ano, array $dados): array
    {       
        try {
            $result = $this->repositorioPrincipal->editar($sequencial, $ano, $dados);

            if (!$result) {
                throw new \Exception("Não foi possivel alterar dados.");
            }

            return ['status' => true];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function excluir(int $sequencial, int $ano): array
    {     
        try {
            $result = $this->repositorioPrincipal->excluir($sequencial, $ano);

            if (!$result) {
                throw new \Exception("Não foi possivel deletar dados.");
            }

            return ['status' => true];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function buscarDotacaoAno(int $iDotacao, int $iAno)
    {
        try {

            $result = $this->repositorioPrincipal->buscarDotacaoAno($iDotacao, $iAno);

            if (!$result || count($result) === 0) {
                throw new \Exception("Não foi possivel encontrar dados.");
            }

            return ['status' => true, 'dados' => $result];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }
}
