<?php

namespace App\Repositories\Caixa;

use Illuminate\Support\Facades\DB;

class ConciliacaoBancariaRepository 
{ 
    public function verificaFechamento(int $conta, string $data): bool
    {
        return DB::table('caixa.conciliacaobancaria')->where('k171_conta', $conta)->where('k171_data', $data)->whereNotNull('k171_datafechamento')->exists();
    }
}