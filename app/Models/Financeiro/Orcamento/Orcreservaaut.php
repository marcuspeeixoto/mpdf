<?php

namespace App\Models\Financeiro\Orcamento;

use App\Traits\LegacyAccount;
use App\Models\LegacyModel;

class Orcreservaaut extends LegacyModel
{
    use LegacyAccount;

    public $timestamps = false;

    protected $table = 'orcamento.orcreservaaut';

    public $incrementing = false;

    protected $primaryKey = 'o83_codres';

    protected $fillable = [
        'o83_codres',
        'o83_autori',
    ];
}
