<?php

namespace App\Models\Financeiro\Orcamento;

use App\Traits\LegacyAccount;
use App\Models\LegacyModel;


class Orcprograma extends LegacyModel
{
    use LegacyAccount;

    protected $table = 'orcamento.orcprograma';

    protected $primaryKey = ['o54_anousu','o54_programa'];

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'o54_anousu',
        'o54_programa',
        'o54_descr',
        'o54_codtri',
        'o54_finali',
        'o54_problema',
        'o54_publicoalvo',
        'o54_justificativa',
        'o54_objsetorassociado',
        'o54_tipoprograma',
        'o54_estrategiaimp',
    ];

}
