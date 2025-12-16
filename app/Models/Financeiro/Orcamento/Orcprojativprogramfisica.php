<?php

namespace App\Models\Financeiro\Orcamento;

use App\Traits\LegacyAccount;
use App\Models\LegacyModel;


class Orcprojativprogramfisica extends LegacyModel
{
    use LegacyAccount;

    protected $table = 'orcamento.orcprojativprogramfisica';

    protected $primaryKey = 'o28_sequencial';

    protected string $sequenceName = 'orcprojativprogramfisica_o28_sequencial_seq';

    public $incrementing = true;

    public $timestamps = false;

    protected $fillable = [
        'o28_orcprojativ',
        'o28_anousu',
        'o28_anoref',
        'o28_valor',
    ];

}
