<?php

namespace App\Repositories\Financeiro\Orcamento;

use Illuminate\Support\Facades\DB;

class OrcSubFuncaoRepository  
{

    function listar(): array
    {
       return DB::table('orcamento.orcsubfuncao')
        ->select('o53_subfuncao', 'o53_descr')
        ->orderBy('o53_subfuncao', 'asc')
        ->get()
        ->toArray();
    }
}
