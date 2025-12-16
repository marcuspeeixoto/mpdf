<?php

namespace App\Services\Financeiro\Orcamento;

use App\Models\Financeiro\Orcamento\Orcprogramahorizontetemp;
use Illuminate\Support\Facades\DB;
use App\Repositories\Financeiro\Orcamento\OrcprogramaRepository;
use App\Repositories\Financeiro\Orcamento\PpaleiRepository;
use stdClass;

class OrcprogramaService
{
    protected OrcprogramaRepository $orcprogramaRepository;

    protected PpaleiRepository $ppaleiRepository;

    public function __construct()
    {
        $this->orcprogramaRepository = new OrcprogramaRepository;
        $this->ppaleiRepository = new PpaleiRepository;
    }

    public function inserir(array $dados): array
    {
        try {
            $result = $this->orcprogramaRepository->inserir($dados);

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
            $result = $this->orcprogramaRepository->editar($sequencial, $ano, $dados);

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
            $result = $this->orcprogramaRepository->excluir($sequencial, $ano);

            if (!$result) {
                throw new \Exception("Não foi possivel deletar dados.");
            }

            return ['status' => true];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function buscarPorLei(int $iLeiPpa, string $sFiltroCodigo, int $iVersao, ?array $aOrdem = null)
    {
        try {

            $result = $this->orcprogramaRepository->buscarPorLei($iLeiPpa, $sFiltroCodigo, $iVersao, $aOrdem);

            return ['status' => true, 'dados' => $result];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function editarEmLote(int $leiPpa, string $programas, stdClass $dados)
    {
        try {
            $oPpa = $this->ppaleiRepository->find($leiPpa)[0];
            $aProgramas = explode(',', $programas);
            
            $this->orcprogramaRepository->editarProgramasEmLote($oPpa, $aProgramas, $dados);

            return ['status' => true];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function auditoriaPpa(int $iLeiPpa, int $iAno, int $iVersao)
    {
        try {

            $result = $this->orcprogramaRepository->auditoriaPpa($iLeiPpa, $iAno, $iVersao);

            return ['status' => true, 'dados' => $result];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }
}
