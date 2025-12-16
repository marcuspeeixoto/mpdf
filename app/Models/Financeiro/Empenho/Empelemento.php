<?php

namespace App\Models\Financeiro\Empenho;

use App\Traits\LegacyAccount;
use App\Models\LegacyModel;


class Empelemento extends LegacyModel
{
    use LegacyAccount;

    protected $table = 'empenho.empelemento';

    protected $primaryKey = 'e64_numemp';

    public $incrementing = false;

    public $timestamps = false;

    public $hasSequence = false;

    protected $fillable = [
        'e64_numemp',
        'e64_codele',
        'e64_vlremp',
        'e64_vlrliq',
        'e64_vlranu',
        'e64_vlrpag',
    ];

}
