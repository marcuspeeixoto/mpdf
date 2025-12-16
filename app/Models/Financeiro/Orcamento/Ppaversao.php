<?php

namespace App\Models\Financeiro\Orcamento;

use App\Traits\LegacyAccount;
use App\Models\LegacyModel;


class Ppaversao extends LegacyModel
{
    use LegacyAccount;

    protected $table = 'orcamento.ppaversao';

    protected $primaryKey = 'o119_sequencial';

    public $incrementing = true;

    public $timestamps = false;

    protected $fillable = [
        'o119_ppalei',
        'o119_idusuario',
        'o119_versao',
        'o119_finalizada',
        'o119_datainicio',
        'o119_datatermino',
        'o119_versaofinal',
        'o119_ativo',
    ];

}
