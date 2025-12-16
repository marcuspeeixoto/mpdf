<?php

namespace App\Repositories\Financeiro\Empenho;

use App\DTOs\Empenho\EmpparametroDTO;
use App\Models\Financeiro\Empenho\Empparametro;
use App\Repositories\Financeiro\Empenho\EmpparametroRepositoryInterface;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Query\JoinClause;

class EmpparametroRepository implements EmpparametroRepositoryInterface
{
    private Empparametro $model;

    public function __construct()
    {
        $this->model = new Empparametro;
    }

    public function inserir(array $dados): object
    {
        $dto = EmpparametroDTO::fromArray($dados);

        $this->model->saveQuietly($dto->toArray());

        return EmpparametroDTO::retorno($this->model->toArray())->toArray();
    }

    public function inserirEmTransaction(array $dados): object
    {
        $dto = EmpparametroDTO::fromArray($dados);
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
        
        return EmpparametroDTO::retorno((array)$retorno[0]);
    }

    public function editar(int $sequencial, array $dados): bool
    {
        $dto = EmpparametroDTO::fromArray($dados);

        return DB::table('empparametro')->where('e39_anousu',$sequencial)->update($dto->toArray());
    }

    public function excluir(int $sequencial): bool
    {
        return DB::table('empparametro')->where('e39_anousu',$sequencial)->delete();
    }

    public function excluirPorRegistro(array $dados): int
    {
        $dto = EmpparametroDTO::fromArray((array) $dados);        

        return DB::table($this->model->getTable())->where($dto->toArray())->delete();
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
    private function buscar(array $aCampos = [], array $aWhere = [], array $aOrdem = [], array $aJoins = [], ?bool $isDistinct = false, ?int $iSequencial = null): Builder
    {
        $query = DB::table('empparametro');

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
            $query->where('empparametro.e39_anousu', $iSequencial);
        }

        if (!empty($aOrdem)) {           
            foreach ($aOrdem as $campo) {
                $query->orderBy(...$campo);
            }
        }

        return $query;
    }

    public function buscarPorExercicio(int $iExercicio): array
    {

        $aCampos = [
            'e39_anousu as anousu',
            'e30_codemp as codemp',
            'e30_nroviaaut as nroviaaut',
            'e30_nroviaemp as nroviaemp',
            'e30_nroviaord as nroviaord',
            'e30_numdec as numdec',
            'e30_opimportaresumo as opimportaresumo',
            'e30_permconsempger as permconsempger',
            'e30_autimportahist as autimportahist',
            'e30_trazobsultop as trazobsultop',
            'e30_empdataemp as empdataemp',
            'e30_empdataserv as empdataserv',
            'e30_formvisuitemaut as formvisuitemaut',
            'e30_verificarmatordem as verificarmatordem',
            'e30_notaliquidacao as notaliquidacao',
            'e30_agendaautomatico as agendaautomatico',
            'e30_retencaomesanterior as retencaomesanterior',
            'e30_usadataagenda as usadataagenda',
            'e30_impobslicempenho as impobslicempenho',
            'e30_liberaempenho as liberaempenho',
            'e30_dadosbancoempenho as dadosbancoempenho',
            'e30_tipoanulacaopadrao as tipoanulacaopadrao',
            'e30_atestocontinterno as atestocontinterno',
            'e30_prazoentordcompra as prazoentordcompra',
            'e30_lqddataserv as lqddataserv',
            'e30_controleprestacao as controleprestacao',
            'e30_obrigactapagliq as obrigactapagliq',
            'e30_empordemcron as empordemcron',
            'e30_liquidacaodataanterior as liquidacaodataanterior',
            'e30_modeloautempenho as modeloautempenho',
            'e30_obrigadiarias as obrigadiarias',
            'e30_modeloop as modeloop',
            'e30_obrigadivida as obrigadivida',
            'e30_buscarordenadores as buscarordenadores',
            'e30_buscarordenadoresliqui as buscarordenadoresliqui',
            'e30_empsolicitadesdobramento as empsolicitadesdobramento',
            'e30_anularpprocessado as anularpprocessado',
        ];

        return $this->buscar($aCampos, [], [], [], false, $iExercicio)
        ->get()
        ->toArray();
    }
}
