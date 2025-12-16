<?php

namespace App\Models\Financeiro\Orcamento;

use App\Traits\LegacyAccount;
use App\Models\LegacyModel;


class Ppadotacao extends LegacyModel
{
    use LegacyAccount;

    protected $table = 'orcamento.ppaversao';

    protected $primaryKey = 'o08_sequencial';

    public $incrementing = true;

    public $timestamps = false;

    protected $fillable = [
        'o08_ano',
        'o08_orgao',
        'o08_unidade',
        'o08_funcao',
        'o08_subfuncao',
        'o08_programa',
        'o08_projativ',
        'o08_elemento',
        'o08_recurso',
        'o08_instit',
        'o08_localizadorgastos',
        'o08_ppaversao',
        'o08_concarpeculiar',
    ];

}
