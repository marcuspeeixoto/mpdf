<?php
namespace App\Services\Regulacao;

use DB;

class AutocompleteService
{
    public static function buscar($tabela, $campoId, $campoDescr, $query)
    {
        $q = trim($query);

        return DB::table($tabela)
            ->select("$campoId as id", "$campoDescr as descr")
            ->when($q, function ($queryBuilder) use ($campoId, $campoDescr, $q) {
                if (is_numeric($q)) {
                    $queryBuilder->where($campoId, $q);
                } else {
                    $queryBuilder->where($campoDescr, 'ILIKE', "%{$q}%"); // use LIKE se MySQL
                }
            })
            ->limit(10)
            ->get();
    }
}
