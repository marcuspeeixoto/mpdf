<?php

namespace App\Models\Financeiro\Empenho;

use App\Traits\LegacyAccount;
use App\Models\LegacyModel;


class Empempitem extends LegacyModel
{
    use LegacyAccount;

    protected $table = 'empenho.empempitem';

    protected $primaryKey = 'e62_sequencial';

    public $incrementing = false;

    public $timestamps = false;

    protected string $sequenceName = 'empempitem_e62_sequencial_seq';

    public $hasSequence = true;

    protected $fillable = [
        'e62_numemp',
        'e62_item',
        'e62_sequen',
        'e62_quant',
        'e62_vltot',
        'e62_descr',
        'e62_codele',
        'e62_vlrun',
        'e62_sequencial',
        'e62_servicoquantidade',
    ];

}
