<?php

namespace App\Repositories\Financeiro\Contabilidade;

use App\Models\Financeiro\Contabilidade\MovimentacaodeDivida;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

use App\Repositories\BaseRepository;


class MovimentacaodeDividaRepository  extends BaseRepository
{

    public function __construct()
    {
        $this->model = new MovimentacaodeDivida();
    }

    public function getBuscarMovimentacoes($operacaodecredito, $datainicio,$datafim,$dividaconsolidada,$instituicao)
    {
        
        $query = DB::table('movimentacaodedivida')
            ->leftJoin('movimentacaodetalhe', 'movimentacaodedivida.op02_movimentacao', '=', 'movimentacaodetalhe.op03_sequencial')
            ->leftJoin('dv_dividaconsolidadapcasp', 'movimentacaodedivida.op02_operacaodecredito', '=', 'dv_dividaconsolidadapcasp.dv01_codoperacaocredito')
            ->leftJoin('db_operacaodecredito', 'db_operacaodecredito.op01_sequencial', '=', 'dv_dividaconsolidadapcasp.dv01_codoperacaocredito') 
            ->select('*');
                  
            if (!empty($operacaodecredito)) {
                $query->where('dv_dividaconsolidadapcasp.dv01_principaldividalongoprazop', $operacaodecredito);
            }

            if (!empty($dividaconsolidada)) {
                $query->where('movimentacaodedivida.op02_operacaodecredito', $dividaconsolidada);
            }

            if(!empty($datainicio) && !empty($datafim)) {
                $query->whereBetween('movimentacaodedivida.op02_data', ["$datainicio", "$datafim"]);
            }

            if(!empty($datafim) && empty($datainicio)) {
                $query->where('movimentacaodedivida.op02_data', '<=' , $datafim);
            }

            if(!empty($instituicao)) {
                $query->where('db_operacaodecredito.op01_instituicao', $instituicao);
            }
            
        return $query->get();

    }

    public function getDividaConsolidadaPcasp($contacontabil, $anousu, $instituicao)
    {
        
        $query = DB::table('contabilidade.conplano AS cp')
                ->join('conplanoreduz AS cpr', function ($join) use ($instituicao) {
                    $join->on('cpr.c61_codcon', '=', 'cp.c60_codcon')
                        ->on('cpr.c61_anousu', '=', 'cp.c60_anousu')
                        ->where('cpr.c61_instit', '=', $instituicao);
                })
                ->leftJoin('vinculopcasptce AS vpt', function ($join) {
                    $join->on(DB::raw('SUBSTRING(cp.c60_estrut,1,9)'), '=', 'vpt.c209_pcaspestrut');
                })
                ->join('dv_dividaconsolidadapcasp AS dvc', 'dvc.dv01_principaldividalongoprazop', '=', 'cpr.c61_reduz') 
                ->leftJoin('db_operacaodecredito AS dop', 'dop.op01_sequencial', '=', 'dvc.dv01_codoperacaocredito') 
                
                ->where(function ($q) use ($contacontabil) {
                    $q->where('vpt.c209_tceestrut', $contacontabil)
                      ->orWhere(DB::raw('SUBSTRING(cp.c60_estrut, 1, 9)'), $contacontabil);
                })
                ->where('cp.c60_anousu', '=', $anousu)

                ->where('cpr.c61_instit', '=', $instituicao)
                ->select('cp.*', 'cpr.*', 'vpt.*','dvc.*','dop.*') ;
                
        return $query->get();

    }

    public function getBuscarDividas($datainicio,$datafim,$instituicao)
    {
        
        $query = DB::table('movimentacaodedivida')
            ->leftJoin('movimentacaodetalhe', 'movimentacaodedivida.op02_movimentacao', '=', 'movimentacaodetalhe.op03_sequencial')
            ->leftJoin('dv_dividaconsolidadapcasp', 'movimentacaodedivida.op02_operacaodecredito', '=', 'dv_dividaconsolidadapcasp.dv01_codoperacaocredito')
            ->leftJoin('db_operacaodecredito', 'db_operacaodecredito.op01_sequencial', '=', 'dv_dividaconsolidadapcasp.dv01_codoperacaocredito') 
            ->leftJoin('cgm','cgm.z01_numcgm', '=','db_operacaodecredito.op01_credor')	
            ->select([
                'movimentacaodetalhe.op03_sequencial',
                'movimentacaodedivida.op02_operacaodecredito',
                'dv_dividaconsolidadapcasp.dv01_principaldividalongoprazop',
                'cgm.z01_nome',
                'db_operacaodecredito.op01_numerocontratoopc',
                'db_operacaodecredito.op01_numeroleiautorizacao',
                'db_operacaodecredito.op01_dataleiautorizacao',
                'db_operacaodecredito.op01_valorcontratacao',
                'db_operacaodecredito.op01_dataassinaturacop',                
                DB::raw('SUM(movimentacaodedivida.op02_valor) as op02_valor')
            ])
            ->groupBy([
                'movimentacaodetalhe.op03_sequencial',
                'movimentacaodedivida.op02_operacaodecredito',
                'dv_dividaconsolidadapcasp.dv01_principaldividalongoprazop',
                'cgm.z01_nome',
                'db_operacaodecredito.op01_numerocontratoopc',
                'db_operacaodecredito.op01_numeroleiautorizacao',
                'db_operacaodecredito.op01_dataleiautorizacao',
                'db_operacaodecredito.op01_valorcontratacao',
                'db_operacaodecredito.op01_dataassinaturacop'
            ])
            ->orderBy('dv_dividaconsolidadapcasp.dv01_principaldividalongoprazop');
                  
            if(!empty($datainicio) && !empty($datafim)) {
                $query->whereBetween('movimentacaodedivida.op02_data', ["$datainicio", "$datafim"]);
            }

            if(!empty($datainicio && empty($datafim))) {
                $query->where('movimentacaodedivida.op02_data', '<' , $datainicio);
            }

            if(!empty($instituicao)) {
                $query->where('db_operacaodecredito.op01_instituicao', $instituicao);
            }

            if (!empty($datainicio)) {
                $query->where(function ($q) use ($datainicio) {
                    $q->where('db_operacaodecredito.op01_dataquitacao', '>=', $datainicio)
                      ->orWhereNull('db_operacaodecredito.op01_dataquitacao');
                });
            }
            
        return $query->get();

    }

    public function getAgruparDividas($dividaMovimentacoes,$nomecampo) 
    {
        if ($dividaMovimentacoes->isEmpty()) {
            echo "Nenhum dado encontrado para os critérios especificados.";
            return;
        }
            
        $grupos = [];
        
        foreach ($dividaMovimentacoes as $item) {
  
            $chave = $item->op02_operacaodecredito . '_' . $item->dv01_principaldividalongoprazop;
            
            if (!isset($grupos[$chave])) {
                              
                $grupos[$chave] = [
                    'op03_sequencial'                 => $item->op03_sequencial,
                    'op02_operacaodecredito'          => $item->op02_operacaodecredito,
                    'dv01_principaldividalongoprazop' => $item->dv01_principaldividalongoprazop,
                    'z01_nome'                        => $item->z01_nome,
                    'op01_numeroleiautorizacao'       => $item->op01_numeroleiautorizacao,
                    'op01_dataleiautorizacao'         => $item->op01_dataleiautorizacao,
                    'op01_numerocontratoopc'          => $item->op01_numerocontratoopc,
                    'op01_dataassinaturacop'          => $item->op01_dataassinaturacop,
                    'op01_valorcontratacao'           => $item->op01_valorcontratacao

                ];
                $grupos[$chave][$nomecampo] = 0;

            }
               
            if ($nomecampo == 'saldoanterior') {
                if ($item->op03_sequencial == 1 || $item->op03_sequencial == 5) {
                    $grupos[$chave][$nomecampo] += $item->op02_valor;
                } elseif ($item->op03_sequencial == 4 || $item->op03_sequencial == 3 || $item->op03_sequencial == 2 ) {
                    $grupos[$chave][$nomecampo] -= $item->op02_valor; 
                }
                
            } elseif($nomecampo == 'saldoemissao') {
                if ($item->op03_sequencial == 1 || $item->op03_sequencial == 5) {
                    $grupos[$chave][$nomecampo] += $item->op02_valor;
                   
                    
                }
            } elseif($nomecampo == 'saldoresgate') { 
                if ($item->op03_sequencial == 2 || $item->op03_sequencial == 3 || $item->op03_sequencial == 4) {
                    $grupos[$chave][$nomecampo] += $item->op02_valor;
                    
                }
            }
          
        }

        return $grupos;
        
    }

    public function getAgrupar($array1,$array2,$array3) 
    {
        $resultado = [];
        $arrays = [];
        
        if (!empty($array1)) $arrays[] = $array1;
        if (!empty($array2)) $arrays[] = $array2;
        if (!empty($array3)) $arrays[] = $array3;
        
        if (empty($arrays)) {
            return $resultado;
        }
        
        $chaves = array_unique(call_user_func_array('array_merge', array_map('array_keys', $arrays)));
        
        foreach ($chaves as $chave) {
            $resultado[$chave] = [];
            
            if (!empty($array1) && isset($array1[$chave])) {
                $resultado[$chave] = array_merge($resultado[$chave], $array1[$chave]);
            }

            if (!empty($array2) && isset($array2[$chave])) {
                $resultado[$chave] = array_merge($resultado[$chave], $array2[$chave]);
            }

            if (!empty($array3) && isset($array3[$chave])) {
                $resultado[$chave] = array_merge($resultado[$chave], $array3[$chave]);
            }
        }

        return $resultado;
    }

    public function obterPrimeiroEUltimoDia($mes, $ano) 
    {
        $primeiroDia = Carbon::create($ano, $mes, 1)->startOfMonth();
        $ultimoDia = Carbon::create($ano, $mes, 1)->endOfMonth();
        $ultimoDiaMesAnterior = Carbon::create($ano, $mes-1, 1)->endOfMonth();
    
        return [
            'primeiro_dia' => $primeiroDia->format('Y-m-d'),
            'ultimo_dia' => $ultimoDia->format('Y-m-d'),
            'ultimo_dia_mes_anterior' => $ultimoDiaMesAnterior->format('Y-m-d'),
        ];
    }
}
