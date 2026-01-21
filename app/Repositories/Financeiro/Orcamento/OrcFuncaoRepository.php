<?php

namespace App\Repositories\Financeiro\Orcamento;

use Illuminate\Support\Facades\DB;

class OrcFuncaoRepository  
{

    function listar(): array
    {
       return DB::table('orcamento.orcfuncao')
        ->select('o52_funcao', 'o52_descr')
        ->orderBy('o52_funcao', 'asc')
        ->get()
        ->toArray();
    }
}
