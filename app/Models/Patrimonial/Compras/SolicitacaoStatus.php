<?php

namespace App\Models\Patrimonial\Compras;

use App\Models\LegacyModel;
use App\Traits\LegacyAccount;

class SolicitacaoStatus extends LegacyModel
{
    use LegacyAccount;

    public $timestamps = false;

    protected $table = 'compras.solicitacaostatus';

    protected $primaryKey = 'pc98_codigo';

    protected string $sequenceName = 'solicitacaostatus_pc98_codigo_seq';

    public $incrementing = false;

    protected $fillable = [
        'pc98_codigo',
        'pc98_desc'
    ];
}
