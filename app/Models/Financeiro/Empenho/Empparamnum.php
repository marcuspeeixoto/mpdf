<?php

namespace App\Models\Financeiro\Empenho;

use App\Traits\LegacyAccount;
use App\Models\LegacyModel;


class Empparamnum extends LegacyModel
{
    use LegacyAccount;

    protected $table = 'empenho.empparamnum';

    protected $primaryKey = 'e29_anousu';

    public $incrementing = false;

    public $timestamps = false;

    public $hasSequence = false;

    protected $fillable = [
        'e29_anousu',
        'e29_instit',
        'e29_codemp',
    ];

}
