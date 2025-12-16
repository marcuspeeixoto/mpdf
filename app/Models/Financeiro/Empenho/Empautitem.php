<?php

namespace App\Models\Financeiro\Empenho;

use App\Traits\LegacyAccount;
use App\Models\LegacyModel;


class Empautitem extends LegacyModel
{
    use LegacyAccount;

    protected $table = 'empenho.empautitem';

    protected $primaryKey = 'e55_autori';

    public $incrementing = false;

    public $timestamps = false;

    public $hasSequence = false;

    protected $fillable = [
        'e55_autori',
        'e55_item',
        'e55_sequen',
        'e55_quant',
        'e55_vltot',
        'e55_descr',
        'e55_codele',
        'e55_vlrun',
        'e55_servicoquantidade',
        'e55_unid',
        'e55_marca',
    ];

}
