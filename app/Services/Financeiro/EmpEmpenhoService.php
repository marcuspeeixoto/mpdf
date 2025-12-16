<?php
namespace App\Services\Financeiro;

use App\Repositories\Financeiro\EmpEmpenhoRepository;

class EmpEmpenhoService
{
    private EmpEmpenhoRepository $empempenhoRepository;

    public function __construct()
    {
        $this->empempenhoRepository = new EmpEmpenhoRepository();
    }

    public function inserirEmTransaction(array $dados): array
    {
        try {
            $result = $this->empempenhoRepository->inserirEmTransaction($dados);

            if (!$result) {
                throw new \Exception("Não foi possivel inserir dados.");
            }

            return ['status' => true, 'dados' => $result];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function excluirPorRegistro(array $aRegistro)
    {
        try {
            $result = $this->empempenhoRepository->excluirPorRegistro($aRegistro);

            if (!$result) {
                throw new \Exception("Não foi possivel deletar dados.");
            }

            return ['status' => true];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     *
     * @param float $valor
     * @param string $empenho
     * @return void
     */
    public function alterarSaldoDisponivel(float $valor, string $empenho): void
    {
        $empenho = explode("/", $empenho);
        $empenhoData = $this->empempenhoRepository->getEmpenho($empenho[0],$empenho[1]);

        $saldoUtilizado = (float)$empenhoData->e60_vlrutilizado + $valor;
        $dadosUpdate = ['e60_vlrutilizado' => $saldoUtilizado];
        $result = $this->empempenhoRepository->atualizarEmpenho((int)$empenhoData->e60_numemp, $dadosUpdate);

        if (!$result) {
            throw new \LogicException("Não foi possível atualizar empenho");
        }
    }

    public function verificaLancamento(int $iAutorizacao, string $sData): array
    {
        try {
            $result = $this->empempenhoRepository->verificaLancamento($iAutorizacao, $sData);

            if (!$result) {
                throw new \Exception("Erro ao verificar registros.");
            }

            return ['status' => true];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function buscarPorCodigo(int $iCodemp, int $iExercicio): array
    {
        try {
            $result = $this->empempenhoRepository->getEmpenho($iCodemp, $iExercicio);

            if (!$result) {
                throw new \Exception("Erro ao verificar registros.");
            }

            return ['status' => true, 'dados' => $result];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function buscarCronologiaEmpenho(int $iCodEmp, int $iInstituicao, int $iExercicio): array
    {
        try {
            $result = $this->empempenhoRepository->buscarCronologiaEmpenho($iCodEmp, $iInstituicao, $iExercicio);

            if (!$result) {
                throw new \Exception("Erro ao verificar registros.");
            }

            return ['status' => true, 'dados' => $result];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function buscarEmpenhosPorRangeDeCodemp(int $iInstituicao, int $iExercicio, int $iCodEmpInicial, int $iCodEmpFinal): array
    {
        try {
            $result = $this->empempenhoRepository->buscarEmpenhosPorRangeDeCodemp($iExercicio, $iInstituicao, $iCodEmpInicial, $iCodEmpFinal);

            if (!$result) {
                throw new \Exception("Erro ao verificar registros.");
            }

            return ['status' => true, 'dados' => $result];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }
}
