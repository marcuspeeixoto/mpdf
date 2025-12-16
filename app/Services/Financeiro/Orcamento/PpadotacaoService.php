<?php

namespace App\Services\Financeiro\Orcamento;

use App\Repositories\Financeiro\Orcamento\PpadotacaoRepository;
use App\Repositories\Financeiro\Orcamento\PpaleiRepository;

class PpadotacaoService
{
    protected PpadotacaoRepository $ppadotacaoRepository;
    
    protected PpaleiRepository $ppaleiRepository;

    public function __construct()
    {
        $this->ppadotacaoRepository = new PpadotacaoRepository;
        $this->ppaleiRepository = new PpaleiRepository;
    }

    public function inserir(array $dados): array
    {
        try {
            $result = $this->ppadotacaoRepository->inserir($dados);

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
            $result = $this->ppadotacaoRepository->editar($sequencial,$dados);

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
            $result = $this->ppadotacaoRepository->excluir($sequencial);

            if (!$result) {
                throw new \Exception("Não foi possivel deletar dados.");
            }

            return ['status' => true];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function buscarPorVersao(int $iLeiPpa, int $iVersao, array $aDados, ?array $aOrdem)
    {
        try {
            $oPpa = $this->ppaleiRepository->find($iLeiPpa)[0];

            if ($aOrdem !== null){
                $aOrdenacao = [];
                foreach($aOrdem as $ordem){
                    $aOrdenacao[] = [
                        $ordem->slug,
                        $ordem->order,
                    ];
                }
            }

            $result = $this->ppadotacaoRepository->buscarPorVersao($iVersao, $oPpa->o01_anoinicio, $aDados, $aOrdenacao);

            return ['status' => true, 'dados' => $result];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function editarEmLote(int $iLeiPpa, array $aDotacoes, array $aDados, int $iVersao)
    {
        try {            
            $oPpa = $this->ppaleiRepository->find($iLeiPpa)[0];
            
            $this->ppadotacaoRepository->editarEmLote($oPpa, $aDotacoes, $aDados, $iVersao);
            
            return ['status' => true];
        } catch(\Exception $e) {            
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function auditoriaPpa(int $iLeiPpa, int $iAno, int $iVersao, ?bool $lSuperavit = false, ?float $fValorMinimo = null)
    {
        try {

            $result = $this->ppadotacaoRepository->auditoriaPpa($iLeiPpa, $iAno, $iVersao, $lSuperavit, $fValorMinimo);

            return ['status' => true, 'dados' => $result];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }
}
