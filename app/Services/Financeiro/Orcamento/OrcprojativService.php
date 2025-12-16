<?php

namespace App\Services\Financeiro\Orcamento;

use App\Models\Financeiro\Orcamento\Orcprojativprogramfisica;
use Illuminate\Support\Facades\DB;
use App\Repositories\Financeiro\Orcamento\OrcprojativRepository;
use App\Repositories\Financeiro\Orcamento\PpaleiRepository;
use stdClass;

class OrcprojativService
{
    protected OrcprojativRepository $orcprojativRepository;

    protected PpaleiRepository $ppaleiRepository;

    protected Orcprojativprogramfisica $orcprojativprogramfisica;

    public function __construct()
    {
        $this->orcprojativRepository = new OrcprojativRepository;
        $this->ppaleiRepository = new PpaleiRepository;
        $this->orcprojativprogramfisica = new Orcprojativprogramfisica;
    }

    public function inserir(array $dados): array
    {
        try {
            $result = $this->orcprojativRepository->inserir($dados);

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
            $result = $this->orcprojativRepository->editar($sequencial, $ano, $dados);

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
            $result = $this->orcprojativRepository->excluir($sequencial, $ano);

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

            $result = $this->orcprojativRepository->buscarPorLei($iLeiPpa, $sFiltroCodigo, $iVersao, $aOrdem);

            return ['status' => true, 'dados' => $result];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function editarEmLote(int $leiPpa, string $projativ, stdClass $dados)
    {
        try {

            $oPpa = $this->ppaleiRepository->find($leiPpa)[0];
            $aProjativ = explode(',', $projativ);

            $this->orcprojativRepository->editarEmLote($oPpa, $aProjativ, $dados);
            
            return ['status' => true];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function auditoriaPpa(int $iLeiPpa, int $iAno, int $iVersao)
    {
        try {

            $result = $this->orcprojativRepository->auditoriaPpa($iLeiPpa, $iAno, $iVersao);

            return ['status' => true, 'dados' => $result];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }
}
