<?php

namespace App\Models\Financeiro\Contabilidade;

use App\Traits\LegacyAccount;
use App\Models\LegacyModel;


class Conlancamemp extends LegacyModel
{
    use LegacyAccount;

    protected $table = 'contabilidade.conlancamemp';

    protected $primaryKey = 'c75_codlan';

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'c75_codlan',
        'c75_numemp',
        'c75_data'
    ];

}
