<?php

namespace App\Repositories\Patrimonial\Materiais;

use App\Models\Patrimonial\Materiais\HistoricoMaterial;
use Illuminate\Support\Facades\DB;

class HistoricoMaterialRepository{
    private HistoricoMaterial $model;

    public function __construct(){
        $this->model = new HistoricoMaterial();
    }

    public function getDadosFile($instit, $l228_datainicial = null, $l228_datafim = null)
    {
        // Subquery que aplica as 4 regras
        $subquery = DB::table('historicomaterial as h1')
            ->select('h1.db150_sequencial')
            ->join('historicomaterial as h2', 'h1.db150_pcmater', '=', 'h2.db150_pcmater')
            ->where('h1.db150_instit', $instit)
            ->groupBy('h1.db150_sequencial', 'h1.db150_pcmater', 'h1.db150_tipocadastro','h1.db150_status')
            ->havingRaw('
                (COUNT(h2.db150_sequencial) = 1 AND h1.db150_status = false)
                OR
                (
                    COUNT(CASE WHEN h2.db150_tipocadastro = 1 AND h2.db150_status = false THEN 1 END) = 1
                    AND COUNT(CASE WHEN h2.db150_tipocadastro = 2 AND h2.db150_status = false THEN 1 END) = 1
                    AND h1.db150_tipocadastro = 2
                )
                
                OR
                (
                    COUNT(CASE WHEN h2.db150_tipocadastro = 1 AND h2.db150_status = true THEN 1 END) = 1
                    AND COUNT(CASE WHEN h2.db150_tipocadastro = 2 AND h2.db150_status = false THEN 1 END) = 1
                    AND h1.db150_tipocadastro = 2
                )
                
                OR
                (
                    COUNT(CASE WHEN h2.db150_tipocadastro = 2 AND h2.db150_status = false THEN 1 END) >= 2
                    AND h1.db150_tipocadastro = 2
                    AND h1.db150_sequencial = (
                        SELECT MAX(h3.db150_sequencial)
                        FROM historicomaterial h3
                        WHERE h3.db150_pcmater = h1.db150_pcmater
                          AND h3.db150_tipocadastro = 2
                          AND h3.db150_status = false
                    )
                )
            ');
    
        // Consulta principal usando os resultados filtrados pela subquery
        $query = DB::table('historicomaterial as h') // adiciona alias "h"
            ->select(
                DB::raw("
                    CASE
                        WHEN h.db150_tipocadastro = 2
                             AND EXISTS (
                                 SELECT 1
                                 FROM historicomaterial x
                                 WHERE x.db150_pcmater = h.db150_pcmater
                                   AND x.db150_tipocadastro = 1
                                   AND x.db150_status = false
                             )
                        THEN 1
                        ELSE h.db150_tipocadastro
                    END AS tipoCadastro
                "),            
                DB::raw('h.db150_pcmater as codItem'),
                DB::raw('CONCAT(pc.pc01_descrmater, \'. \', pc.pc01_complmater) as dscItem'),
                DB::raw('mu.m61_codsicom as unidadeMedida'),
                DB::raw('h.db150_justificativaalteracao as justificativaAlteracao'),
                DB::raw('mu.m61_descr as dscOutrosUnidMedida')
            )
            ->join('pcmater as pc', 'pc.pc01_codmater', '=', 'h.db150_pcmater')
            ->join('matunid as mu', 'mu.m61_codmatunid', '=', 'h.db150_codunid')
            ->where('h.db150_instit', $instit)
            ->where('h.db150_status', false)
            ->whereIn('h.db150_sequencial', $subquery);
    
        // Filtra por intervalo de datas, se informado
        if (!empty($l228_datainicial) && !empty($l228_datafim)) {
            $query->whereBetween('h.db150_data', [$l228_datainicial, $l228_datafim]);
        }
    
        return $query->get();
    }
    
    
    

    public function updateByConditions($instit, $l228_datainicial, $l228_datafim,$codcontrole){
      $ids = $this->model
        ->join(
          'pcmater',
          'pc01_codmater',
          '=',
          'db150_pcmater'
        )
        ->join(
          'matunid',
          'm61_codmatunid',
          '=',
          'db150_codunid'
        )
        // ->whereBetween('db150_data', [$l228_datainicial, $l228_datafim])
        ->where('db150_instit', $instit)
        ->where('db150_status', false)
        ->select('historicomaterial.db150_sequencial')
        ->pluck('db150_sequencial');

      return DB::table('historicomaterial')
        ->whereIn('db150_sequencial', $ids)
        ->update([
            'db150_status' => true,
            'db150_codcontrole' => $codcontrole
        ]);
    }

}
