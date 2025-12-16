<?php

namespace App\Models\Financeiro\Contabilidade;

use App\Traits\LegacyAccount;
use App\Models\LegacyModel;


class Despesaexercicioanterior extends LegacyModel
{
    use LegacyAccount;

    protected $table = 'contabilidade.despesaexercicioanterior';

    protected $primaryKey = 'c233_sequencial';

    public $incrementing = true;

    public $timestamps = false;

    protected $fillable = [
        'c233_sequencial',
        'c233_orgao',
        'c233_mes',
        'c233_ano',
        'c233_elemento',
        'c233_fonte',
        'c233_valorempenhado',
        'c233_tipodespesarpps',
        'c233_competencia',
        'c233_valorliquidado',
        'c233_valorpago',
    ];

}
