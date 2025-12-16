<?php

namespace App\Models\Financeiro\Empenho;

use App\Traits\LegacyAccount;
use App\Models\LegacyModel;


class Empautidot extends LegacyModel
{
    use LegacyAccount;

    protected $table = 'empenho.empautidot';

    protected $primaryKey = 'e56_autori';

    public $incrementing = false;

    public $timestamps = false;

    public $hasSequence = false;

    protected $fillable = [
        'e56_autori',
        'e56_anousu',
        'e56_coddot',
        'e56_orctiporec',
    ];

}
