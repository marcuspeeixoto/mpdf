<?php

namespace App\Models\Patrimonial\Compras;

use App\Models\LegacyModel;
use App\Traits\LegacyAccount;

class RegistroPrecoValores extends LegacyModel
{
    use LegacyAccount;

    public $timestamps = false;

    protected $table = 'compras.registroprecovalores';

    protected $primaryKey = 'pc56_sequencial';

    protected $fillable = [
        'pc56_sequencial',
        'pc56_orcamforne',
        'pc56_orcamitem',
        'pc56_valorunitario',
        'pc56_ativo',
        'pc56_pcorcamval',
        'pc56_solicitem',
    ];
}
