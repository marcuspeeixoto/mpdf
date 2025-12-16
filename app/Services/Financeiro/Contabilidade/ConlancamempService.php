<?php

namespace App\Services\Financeiro\Contabilidade;

use App\Repositories\Contabilidade\CondataconfRepository;
use App\Repositories\Financeiro\Contabilidade\ConlancamempRepository;
use cl_scripts;

class ConlancamempService
{
    protected ConlancamempRepository $conlancamempRepository;

    protected CondataconfRepository $condataconfRepository;

    public function __construct()
    {
        $this->conlancamempRepository = new ConlancamempRepository;
        $this->condataconfRepository = new CondataconfRepository;
    }

    public function criar(array $dados): array
    {
        try {
            $result = $this->conlancamempRepository->insert($dados);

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
            $result = $this->conlancamempRepository->update($sequencial, $dados);

            if (!$result) {
                throw new \Exception("Não foi possivel alterar dados.");
            }

            return ['status' => true];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function deletar(int $sequencial): array
    {     
        try {
            $result = $this->conlancamempRepository->delete($sequencial);

            if (!$result) {
                throw new \Exception("Não foi possivel deletar dados.");
            }

            return ['status' => true];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function buscar(
        ?int $sequencial = null,
        array $campos = [],
        array $joins = [],
        array $filtros = [],
        array $ordenacao = []
    ): array 
    {
        try {

            $result = $this->conlancamempRepository->find($sequencial, $campos, $joins, $filtros, $ordenacao);

            return ['status' => true, 'dados' => $result];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function buscarDadosDeDescontos(
        ?int $iOrdemInicio,
        ?int $iOrdemFim,
        ?string $sEmpenho,
        ?string $dataordeminicial,
        ?string $dataordemfinal,
        ?int $iCredor,
        ?int $iRecurso
    ): array 
    {
        try {
            $aDados = $this->conlancamempRepository->consultaDadosDeDescontos(
                $iOrdemInicio,
                $iOrdemFim,
                $sEmpenho,
                $dataordeminicial,
                $dataordemfinal,
                $iCredor,
                $iRecurso
            );

            $aRetorno = [];

            foreach ($aDados as $item) {
                $item->e60_codemp = $item->e60_codemp . "/" . $item->e60_anousu ?? "Sem dados!";
                $aRetorno[] = $item;
            }

            return ['status' => true, 'dados' => $aRetorno];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function excluirDescontos(
        int $iOrdem,
        int $iAnulacao
    ): array 
    {
        try {            
            $parametros = $this->conlancamempRepository->consultaDescontosParaExclusao($iOrdem, $iAnulacao);
            
            $dataPeriodoContabil = $this->condataconfRepository->getEncerramentoPatrimonial(db_getsession('DB_anousu'), db_getsession('DB_instit'), ['c99_data'])->c99_data;
            
            if ($dataPeriodoContabil >= $parametros[0]->data) {
                throw new \Exception('Erro ao remover desconto: Periodo Contabil Encerrado!');
            }

            if ($parametros) {
                $script = new cl_scripts();

                foreach ($parametros as $parametro) {
                    
                    $aRetorno[] = $parametro;

                    $lStatus = $script->excluiDescontoLiq(
                        db_getsession("DB_instit"),
                        $parametro->anousu,
                        $parametro->codlan,
                        $parametro->c80_codord,
                        $parametro->c75_numemp,
                        $parametro->c66_codnota,
                        $parametro->e72_empempitem,
                        $parametro->e72_vlranu,
                        $parametro->e95_codanu,
                        $parametro->e82_codmov,
                        $parametro->c53_tipo
                    );

                    if (!$lStatus) {                            
                        throw new \Exception('Erro ao remover desconto: Falha na exclusao de dados. Verifique!');
                    }
                }                
            } else {
                throw new \Exception('Erro ao remover desconto: Parametros invalidos!');
            }

            return ['status' => true, 'message' => 'Desconto removido com sucesso!'];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }
}
