<?php

namespace App\Models\Caixa;

use App\Models\LegacyModel;
use App\Traits\LegacyAccount;

class ConciliacaoBancaria extends LegacyModel
{
    use LegacyAccount;

    public $timestamps = false;

    protected $table = 'caixa.conciliacaobancaria';

    protected $primaryKey = 'k171_conta , k171_data';

    public $incrementing = false;

    protected $fillable = [
        'k171_conta',
        'k171_saldo',
        'k171_data',
        'k171_dataconciliacao',
        'k171_datafechamento'
    ];
}