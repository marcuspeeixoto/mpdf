<?php

namespace App\Repositories\PrestacaodeContas\STN;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Financeiro\Contabilidade\ConPlano;

use App\Repositories\BaseRepository;

class MscRepository extends BaseRepository
{

    public function __construct()
    {
        $this->model = new ConPlano();
    }

    public function getBuscarContasSemIC($datainicio,$datafim,$instituicao,$ano)
    {
        $results = DB::table(function($query) use ($ano,$datainicio,$datafim,$instituicao) {
            $query->select(
                'estrut as conta',
                DB::raw('round(substr(fc_planosaldonovo,3,14)::float8,2)::float8 AS saldoinicial'),
                DB::raw('round(substr(fc_planosaldonovo,18,14)::float8,2)::float8 AS debito'),
                DB::raw('round(substr(fc_planosaldonovo,31,14)::float8,2)::float8 AS credito'),
                DB::raw('round(substr(fc_planosaldonovo,45,14)::float8,2)::float8 AS saldofinal'),
                'c61_codcon',
                'c60_infcompmsc',
                'c61_reduz'
            )
            ->from(function($subQuery) use ($ano,$datainicio,$datafim,$instituicao) {
                $subQuery->select(
                    DB::raw("case when c210_mscestrut is null then substr(p.c60_estrut,1,9) else c210_mscestrut end as estrut"),
                    'db21_tipoinstit',
                    'c61_reduz',
                    'c61_codcon',
                    'c60_infcompmsc',
                    'c61_codigo',
                    'r.c61_instit',
                    DB::raw("fc_planosaldonovo($ano, c61_reduz, '{$datainicio}','$datafim', false)")
                )
                ->from('conplanoexe as e')
                ->join('conplanoreduz as r', function($join) {
                    $join->on('r.c61_anousu', '=', 'e.c62_anousu')
                         ->on('r.c61_reduz', '=', 'e.c62_reduz');
                })
                ->join('conplano as p', function($join) {
                    $join->on('r.c61_codcon', '=', 'p.c60_codcon')
                         ->on('r.c61_anousu', '=', 'p.c60_anousu');
                })
                ->join('db_config', 'codigo', '=', 'r.c61_instit')
                ->leftJoin('consistema', 'c60_codsis', '=', 'c52_codsis')
                ->leftJoin('vinculopcaspmsc', function($join) {
                    $join->on(DB::raw('(substr(p.c60_estrut,1,9), p.c60_anousu)'), 
                             '=', 
                             DB::raw('(c210_pcaspestrut, c210_anousu)'));
                })
                ->where('e.c62_anousu', $ano)
                ->where('r.c61_instit', $instituicao) 
                ->whereNotNull('r.c61_reduz')
                ->whereNull('c60_infcompmsc')
                ->orderBy('p.c60_estrut');
            }, 'movgeral');
        }, 'movfinal')
        ->where(function($query) {
            $query->where('saldoinicial', '<>', 0)
                  ->orWhere('debito', '<>', 0)
                  ->orWhere('credito', '<>', 0);
        })
        ->get();

        return $results;
    }

    public function obterPrimeiroEUltimoDia($mes, $ano) 
    {
        
        $primeiroDia = Carbon::create($ano, $mes, 1)->startOfMonth();
        $ultimoDia = Carbon::create($ano, $mes, 1)->endOfMonth();

        return [
            'primeiro_dia' => $primeiroDia->format('Y-m-d'),
            'ultimo_dia' => $ultimoDia->format('Y-m-d'),
        ];
    }
}
