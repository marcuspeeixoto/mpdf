<?php

namespace App\Models\Financeiro\Orcamento;

use App\Traits\LegacyAccount;
use App\Models\LegacyModel;


class Orccenarioeconomicoparam extends LegacyModel
{
    use LegacyAccount;

    protected $table = 'orcamento.orccenarioeconomicoparam';

    protected $primaryKey = 'o03_sequencial';

    public $incrementing = true;

    public $timestamps = false;

    protected $fillable = [
        'o03_sequencial',
        'o03_orccenarioeconomico',
        'o03_anoorcamento',
        'o03_anoreferencia',
        'o03_descricao',
        'o03_tipovalor',
        'o03_valorparam',
        'o03_fonte',
        'o03_instit',
    ];

}
