<?php

namespace App\Models\Patrimonial\Compras;

use App\Models\LegacyModel;
use App\Traits\LegacyAccount;

class Solicita extends LegacyModel
{
    use LegacyAccount;

    public $timestamps = false;

    protected $table = 'compras.solicita';

    protected $primaryKey = 'pc10_numero';

    // protected string $sequenceName = 'solicitacaostatus_pc98_codigo_seq';

    public $incrementing = false;

    protected $fillable = [
        'pc10_numero',
        'pc10_data',
        'pc10_resumo',
        'pc10_depto',
        'pc10_log',
        'pc10_instit',
        'pc10_correto',
        'pc10_login',
        'pc10_solicitacaotipo',
        'pc10_solicitacaostatus'
    ];
}
