<?php

namespace App\Models\Financeiro\Orcamento;

use App\Traits\LegacyAccount;
use App\Models\LegacyModel;


class Orcprogramahorizontetemp extends LegacyModel
{
    use LegacyAccount;

    protected $table = 'orcamento.orcprogramahorizontetemp';

    protected $primaryKey = 'o17_sequencial';

    protected string $sequenceName = 'orcprogramahorizontetemp_o17_sequencial_seq';

    public $incrementing = true;

    public $timestamps = false;

    protected $fillable = [
        'o17_programa',
        'o17_anousu',
        'o17_dataini',
        'o17_datafin',
        'o17_valor'
    ];

}
