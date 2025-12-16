<?php

namespace App\Models\Financeiro\Orcamento;

use App\Traits\LegacyAccount;
use App\Models\LegacyModel;


class Ppalei extends LegacyModel
{
    use LegacyAccount;

    protected $table = 'orcamento.ppalei';

    protected $primaryKey = 'o01_sequencial';

    public $incrementing = true;

    public $timestamps = false;

    protected $fillable = [
        'o01_anoinicio',
        'o01_anofinal',
        'o01_descricao',
        'o01_numerolei',
        'o01_instit',
        'o01_numeroleiano2',
        'o01_numeroleiano3',
        'o01_numeroleiano4',
    ];

}
