<?php
namespace App\Repositories\Financeiro;

use App\DTOs\Empenho\EmpempenhoDTO;
use App\Models\Empenho\Empempenho;
use Illuminate\Database\Query\Builder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Facades\DB;

class EmpEmpenhoRepository
{
    /**
     * @var EmpEmpenho
     */
    private Empempenho $model;

    public function __construct()
    {
        $this->model = new EmpEmpenho();
    }

    public function inserirEmTransaction(array $dados)
    {
        $dto = EmpempenhoDTO::fromArray($dados);
        $sTabela = $this->model->getTable();
        
        if($this->model->hasSequence){
            $sChave = $this->model->getKeyName();
            $dto->{$sChave} = $this->model->getNextVal();  
        }      

        $lInsert = DB::table($sTabela)->insert($dto->toArray());

        if ($lInsert) {
            $retorno = DB::table($sTabela)->where($dto->toArray())->get()->toArray();
        } else {
            throw new \Exception("Erro ao inserir registro.");
        }

        return EmpempenhoDTO::retorno((array)$retorno[0]);
    }

    public function excluirPorRegistro(array $dados): int
    {
        $dto = EmpempenhoDTO::fromArray((array) $dados);        

        return DB::table($this->model->getTable())->where($dto->toArray())->delete();
    }

    /**
     * @param string $code
     * @param string $ano
     * @return integer
     */
    public function getCodigoEmpenho(string $codemp, string $ano): int
    {
       $empenho = $this->model->where('e60_codemp', $codemp)
            ->where('e60_anousu', $ano)
            ->first(['e60_numemp']);

        if (empty($empenho->e60_numemp)) {
            throw new \Exception('Empenho não encontrado');
        }

        return (int)$empenho->e60_numemp;
    }

    /**
     * @param string $codemp
     * @param string $ano
     * @param array $campos
     * @return EmpEmpenho|null
     */
    public function getEmpenho(string $codemp, string $ano, array $campos = ['*']): ?EmpEmpenho
    {
        return $this->model->where('e60_codemp', $codemp)
            ->where('e60_anousu', $ano)
            ->first($campos);
    }

    /**
     *
     * @param integer $e60NumEmp
     * @param array $data
     * @return boolean
     */
    public function atualizarEmpenho(int $e60NumEmp, array $dados ): bool
    {
        return DB::table('empempenho')->where('e60_numemp',$e60NumEmp)->update($dados);
    }

    
    public function update(int $e60_numemp, array $data){
        $oEmpEmpenho = $this->model->findOrFail($e60_numemp);
        $oEmpEmpenho->update($data);

        return $oEmpEmpenho;
    }

    public function verificaLancamento(int $iAutorizacao, string $sData): array
    {
        return DB::select(
            "select fc_verifica_lancamento({$iAutorizacao},'{$sData}',1,00.00)"
        );
    }

    public function buscarCronologiaEmpenho(int $iCodEmp, int $iInstituicao, int $iExercicio)
    {
        return DB::table('empempenho')
        ->select([
            DB::raw("(
                SELECT e60_emiss
                FROM empempenho
                WHERE 
                    e60_codemp::int8 > {$iCodEmp}
                    AND e60_instit = {$iInstituicao} 
                    AND e60_anousu = {$iExercicio}
                ORDER BY e60_codemp::int8 ASC
                LIMIT 1
            ) as data_maior"),

            DB::raw("(
                SELECT e60_emiss
                FROM empempenho
                WHERE 
                    e60_codemp::int8 < $iCodEmp
                    AND e60_instit = {$iInstituicao} 
                    AND e60_anousu = {$iExercicio}
                ORDER BY e60_codemp::int8 DESC
                LIMIT 1
            ) as data_menor"),
        ])
        ->first();
    }

    /**
     * Método para procurar registros na tabela a partir de parametros:
     * aCampos    - Array de campos de select. Ex: ['coluna1', 'coluna2']
     * aWhere     - Array de condições. Ex: [['coluna1', '=', valor1], ['coluna2', '=', valor2]]
     * aOrdem     - Array para Ordenação. Ex: ['coluna1', 'coluna2']
     * aJoins     - Array com joins a serem realizados na consulta gerados com o Helper MontaJoins.
     * isDistinct - Flag para resultados distinct
     * iSequencial - Sequencial do registro para consulta direta 
     */
    function buscar(array $aCampos = [], array $aWhere = [], array $aOrdem = [], array $aJoins = [], ?bool $isDistinct = false, ?int $iSequencial = null): Builder
    {
        $query = DB::table('empempenho');

        if (!empty($aCampos)) {
            $query->select($aCampos);
        } else {
            $query->select('*');
        }

        if ($isDistinct) $query->distinct(); 

        if (!empty($aJoins)) {            
            foreach ($aJoins as $join) {
                $query->{$join['type'] . 'Join'}($join['table'], function (JoinClause $joinClause) use ($join) {
                    foreach ($join['ons'] as $on) {
                        [$first, $operator, $second] = $on;
                        $joinClause->on($first, $operator, $second);
                    }
                });
            }            
        }

        if (!empty($aWhere)) {
            foreach ($aWhere as $condicao) {
                if (count($condicao) === 2 && in_array('raw', $condicao)) {
                    $query->whereRaw($condicao[1]);
                } else if (count($condicao) === 3){
                    $query->where(...$condicao);
                }
            }
        } elseif ($iSequencial !== null) {
            $query->where('empempenho.e60_numemp', $iSequencial);
        }

        if (!empty($aOrdem)) {           
            foreach ($aOrdem as $campo) {
                $query->orderBy(...$campo);
            }
        }

        return $query;
    }

    public function buscarEmpenhosPorRangeDeCodemp(int $iExercicio, int $iInstituicao, int $iCodEmpInicial, int $iCodEmpFinal)
    {
        $aWhere =  [
            ['e60_anousu', '=', $iExercicio],
            ['e60_instit', '=', $iInstituicao],
            ['raw', "e60_codemp::int between {$iCodEmpInicial} and {$iCodEmpFinal}"]
        ];

        return $this->buscar([], $aWhere)->get()->toArray();
    }
}
