<?php

namespace App\Models\Patrimonial\Compras;

use App\Models\LegacyModel;
use App\Traits\LegacyAccount;

class RegistroPrecoJulgamento extends LegacyModel
{
    use LegacyAccount;

    public $timestamps = false;

    protected $table = 'compras.registroprecojulgamento';

    protected $primaryKey = 'pc65_sequencial';

    protected $fillable = [
        'pc65_orcamitem',
        'pc65_orcamforne',
        'pc65_pontuacao',
        'pc65_ativo',
        'pc65_orcamjulg',
        'pc65_solicitem',
        'pc65_valorunitario'
    ];
}
