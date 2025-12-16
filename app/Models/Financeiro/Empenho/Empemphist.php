<?php

namespace App\Models\Financeiro\Empenho;

use App\Traits\LegacyAccount;
use App\Models\LegacyModel;


class Empemphist extends LegacyModel
{
    use LegacyAccount;

    protected $table = 'empenho.empemphist';

    protected $primaryKey = 'e63_numemp';

    public $incrementing = false;

    public $timestamps = false;

    public $hasSequence = false;

    protected $fillable = [
        'e63_numemp',
        'e63_codhist',
    ];

}
