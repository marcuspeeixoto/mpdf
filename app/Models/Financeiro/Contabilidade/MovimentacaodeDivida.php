<?php

namespace App\Models\Financeiro\Contabilidade;

use App\Traits\LegacyAccount;
use App\Models\LegacyModel;


class MovimentacaodeDivida extends LegacyModel
{
    use LegacyAccount;

    public $timestamps = false;

    protected $table = 'public.movimentacaodedivida';

    protected $primaryKey = 'op02_sequencial';

    public $incrementing = false;

    protected $fillable = [
        'op02_sequencial',
        'op02_operacaodecredito',
        'op02_movimentacao',
        'op02_tipo',
        'op02_data',
        'op02_justificativa',
        'op02_valor',
        'op02_movautomatica',
        'op02_codigoplanilha'
    ];

}
