<?php

namespace App\Repositories\Financeiro\Contabilidade;

use App\Models\Financeiro\Contabilidade\Conlancamemp;
use App\Repositories\Financeiro\Contabilidade\ConlancamempRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Database\QueryException;

class ConlancamempRepository implements ConlancamempRepositoryInterface
{
    private Conlancamemp $model;

    public function __construct()
    {
        $this->model = new Conlancamemp;
    }

    public function insert(array $dados): array
    {
        return $this->model->create($dados)->toArray();
    }

    public function update(int $sequencial, array $dados): bool
    {

        return DB::table('conlancamemp')->where('c75_codlan',$sequencial)->update($dados);
    }

    public function delete(int $sequencial): bool
    {

        return DB::table('conlancamemp')->where('c75_codlan',$sequencial)->delete();

    }

    /**
     * Método para procurar registros na tabela a partir de parametros:
     * Sequencial - Coluna sequencial da tabela
     * $aCampos - Array de campos de select. Ex: ['coluna1', 'coluna2']
     * $aJoins - Array com joins a serem realizados na consulta gerados com o Helper MontaJoins.
     * $aWhere  - Array de condições. Ex: [['coluna1', '=', valor1], ['coluna2', '=', valor2]]
     * $aOrdem  - Array para Ordenação. Ex: ['coluna1', 'coluna2']
     */
     function find(?int $sequencial = null, array $aCampos = [], array $aJoins = [], array $aWhere = [], array $aOrdem = []): array
     {
         $query = DB::table('conlancamemp');
 
         if (!empty($aCampos)) {
             $query->select($aCampos);
         } else {
             $query->select('*');
         }
 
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
         } elseif ($sequencial !== null) {
             $query->where('conlancamemp.c75_codlan', $sequencial);
         }
 
         if (!empty($aOrdem)) {           
             foreach ($aOrdem as $campo) {
                 $query->orderBy(...$campo);
             }
         }
         
         return $query->get()->toArray();
     }

    public function consultaDadosDeDescontos(
        ?int $e82_codord,
        ?int $e82_codord2,
        ?string $e60_codemp,
        ?string $dataordeminicial,
        ?string $dataordemfinal,
        ?int $z01_numcgm,
        ?int $o15_codigo
    ): array
    {
    
        $lanEstornoQuery = DB::table('conlancamemp')
        ->select([
            'c75_codlan as lancamento_estorno',
            'e60_numemp as empenho',
            'e94_codanu as anulacao'
        ])
        ->join('empempenho', 'e60_numemp', '=', 'c75_numemp')
        ->join('conlancam', 'c70_codlan', '=', 'c75_codlan')
        ->join('conlancamdoc', 'c75_codlan', '=', 'c71_codlan')
        ->join('conlancamcompl', 'c72_codlan', '=', 'c75_codlan')
        ->join('empanulado', function ($join) {
            $join->on('e94_numemp', '=', 'c75_numemp')
                 ->on('e94_motivo', '=', 'c72_complem')
                 ->on('e94_valor', '=', 'c70_valor');
        })
        ->where('c71_coddoc', 2);
    
        $query = DB::table('conlancamemp')
            ->join('empempenho', 'e60_numemp', '=', 'c75_numemp')
            ->join('orcdotacao', function ($join) {
                $join->on('o58_coddot', '=', 'e60_coddot')
                    ->on('o58_anousu', '=', 'e60_anousu');
            })
            ->join('cgm', 'z01_numcgm', '=', 'e60_numcgm')
            ->join('orctiporec', 'o58_codigo', '=', 'o15_codigo')
            ->join('conlancamdoc', 'c75_codlan', '=', 'c71_codlan')
            ->join('conlancamnota', 'c66_codlan', '=', 'c71_codlan')
            ->join('empnota', 'c66_codnota', '=', 'e69_codnota')
            ->join('pagordemnota', 'e71_codnota', '=', 'e69_codnota')
            ->join('pagordemdesconto', 'e34_codord', '=', 'e71_codord')
            ->join('pagordemele', 'e53_codord', '=', 'e71_codord')
            ->join('conlancam', 'c70_codlan', '=', 'c75_codlan')
            ->leftJoin('empresto', function ($join) {
                $join->on('e91_numemp', '=', 'e60_numemp');
            })
            ->join('contabilidade.conlancamcompl', 'c72_codlan', '=', 'c75_codlan')
            ->join('empenho.empanulado', function ($join){
                $join->on('e94_numemp', '=', 'c75_numemp')
                    ->on('e94_motivo', '=', 'c72_complem')
                    ->on('e94_valor', '=', 'c70_valor');
            })
            ->leftJoinSub($lanEstornoQuery, 'x', function ($join){
                $join->on('e60_numemp', 'x.empenho')
                 ->on('e94_codanu', 'x.anulacao');
            })
            ->selectRaw("
                 c75_codlan,
                 lancamento_estorno,
                 e60_numemp,
                 e60_codemp,
                 e60_anousu,
                 e94_codanu,
                 o15_codigo AS o15_codigo,
                 e71_codord AS e82_codord,
                 z01_nome AS z01_numcgm,
                 round(e53_valor, 2) AS e50_valor,
                 round(e53_valor, 2) AS e50_valor_aut,
                 round(e53_valor, 2) AS e50_valor_mov,
                 round(e34_valordesconto, 2) AS e50_valor_desc,
                 round(SUM(e53_valor - e34_valordesconto), 2) AS e50_valor_liq
             ")
            ->whereRaw("c71_coddoc = 25 AND round(c70_valor, 2) = round(e34_valordesconto, 2)")
            ->whereRaw("case when e60_anousu < " . db_getsession("DB_anousu") . " then e91_numemp is not null else true end");
    
        if (isset($e82_codord) && isset($e82_codord2)) {
            $query->whereBetween('e71_codord', [$e82_codord, $e82_codord2]);
        } elseif (isset($e82_codord)) {
            $query->where('e71_codord', $e82_codord);
        } elseif (isset($e82_codord2)) {
            $query->where('e71_codord', $e82_codord2);
        }
    
        if (isset($e60_codemp)) {
            if (strpos($e60_codemp, "/")) {
                [$e60_codemp, $e60_anousu] = explode("/", $e60_codemp);
                $query->where('e60_codemp', $e60_codemp)
                    ->where('e60_anousu', $e60_anousu);
            } else {
                $query->where('e60_codemp', $e60_codemp)
                    ->where('e60_anousu', db_getsession("DB_anousu"));
            }
        }
    
        if (isset($dataordeminicial) && isset($dataordemfinal)) {
            $dataordeminicial = Carbon::createFromFormat('d/m/Y', $dataordeminicial)->format('Y-m-d');
            $dataordemfinal = Carbon::createFromFormat('d/m/Y', $dataordemfinal)->format('Y-m-d');
            $query->whereBetween('c71_data', [$dataordeminicial, $dataordemfinal]);
        } elseif (isset($dataordeminicial)) {
            $dataordeminicial = Carbon::createFromFormat('d/m/Y', $dataordeminicial)->format('Y-m-d');
            $query->where('c71_data', '>=', $dataordeminicial);
        } elseif (isset($dataordemfinal)) {
            $dataordemfinal = Carbon::createFromFormat('d/m/Y', $dataordemfinal)->format('Y-m-d');
            $query->where('c71_data', '<=', $dataordemfinal);
        }
    
        if (isset($z01_numcgm)) {
            $query->where('z01_numcgm', $z01_numcgm);
        }
    
        if (isset($o15_codigo)) {
            $query->where('o15_codigo', $o15_codigo);
        }
    
        $query->groupBy([
            'conlancamemp.c75_codlan',
            'lancamento_estorno',
            'empempenho.e60_numemp',
            'empempenho.e60_codemp',
            'empanulado.e94_codanu',
            'empempenho.e60_anousu',
            'orctiporec.o15_codigo',
            'pagordemnota.e71_codord',
            'cgm.z01_nome',
            'pagordemele.e53_valor',
            'pagordemdesconto.e34_valordesconto',
        ]);

        return $query->get()->toArray();
    }

    public function consultaDescontosParaExclusao(int $e82_codord, int $e94_codanu): array
    {
        $columnsToSelect = "
        c53_tipo, c66_codnota, c75_numemp, c80_codord, 
        date_part('year', c80_data) AS anousu, c80_data AS data, 
        c80_codlan AS codlan, c70_valor AS e72_vlranu, 
        e95_codanu, e82_codmov";

        $query = DB::table('contabilidade.conlancamemp')
            ->selectRaw($columnsToSelect)
            ->join('contabilidade.conlancamdoc', 'c71_codlan', '=', 'c75_codlan')
            ->join('contabilidade.conhistdoc', 'c71_coddoc', '=', 'c53_coddoc')
            ->join('contabilidade.conlancamord', 'c80_codlan', '=', 'c75_codlan')
            ->join('contabilidade.conlancam', 'c70_codlan', '=', 'c75_codlan')
            ->join('contabilidade.conlancamnota', 'c66_codlan', '=', 'c75_codlan')
            ->join('contabilidade.conlancamcompl', 'c72_codlan', '=', 'c75_codlan')
            ->join('empenho.empord', 'e82_codord', '=', 'c80_codord')
            ->join('empenho.empanulado', function ($join){
                $join->on('e94_numemp', '=', 'c75_numemp')
                    ->on('e94_motivo', '=', 'c72_complem')
                    ->on('e94_valor', '=', 'c70_valor');
            })
            ->join('empenho.empanuladoele', function ($join){
                $join->on('e95_codanu', '=', 'e94_codanu')
                    ->on('e95_valor', '=', 'e94_valor');
            })
            ->join('empenho.empagemov', function ($join){
                $join->on('e81_codmov', 'e82_codmov')
                    ->whereNull('e81_cancelado');
            })
            ->leftJoin('empenho.empagepag', 'e85_codmov', 'e81_codmov')
            ->where('c80_codord', $e82_codord)
            ->where('e94_codanu', $e94_codanu)
            ->whereNull('e85_codmov')
            ->whereRaw('c53_tipo IN (11, 21)')
            ->orderByDesc('c80_codlan');

        return $query->get()->toArray();
    }
}
