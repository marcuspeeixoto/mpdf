<?php

namespace App\Models\Financeiro\Empenho;

use App\Traits\LegacyAccount;
use App\Models\LegacyModel;


class Empagemov extends LegacyModel
{
    use LegacyAccount;

    public $timestamps = false;

    protected $table = 'empagemov';

    protected $primaryKey = 'e81_codmov';

    protected string $sequenceName = 'empagemov_e81_codmov_seq';

    public $incrementing = true;

    public $hasSequence = true;

    protected $fillable = [
        'e81_codmov',
        'e81_codage',
        'e81_numemp',
        'e81_valor',
        'e81_cancelado',
        'e81_numdoc',
    ];

}
