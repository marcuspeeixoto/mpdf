<?php

namespace App\Models\Financeiro\Empenho;

use App\Traits\LegacyAccount;
use App\Models\LegacyModel;


class Empage extends LegacyModel
{
    use LegacyAccount;

    public $timestamps = false;

    protected $table = 'empage';

    protected $primaryKey = 'e80_codage';

    protected string $sequenceName = 'empage_e80_codage_seq';

    public $incrementing = false;

    public $hasSequence = false;

    protected $fillable = [
        'e80_codage',
        'e80_data',
        'e80_cancelado',
        'e80_instit'
    ];

}
