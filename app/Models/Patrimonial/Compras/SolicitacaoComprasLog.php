<?php

namespace App\Models\Patrimonial\Compras;

use App\Models\LegacyModel;
use App\Traits\LegacyAccount;

class SolicitacaoComprasLog extends LegacyModel
{
    use LegacyAccount;

    public $timestamps = false;

    protected $table = 'compras.solicitacaocompraslog';

    protected $primaryKey = 'pc99_codigo';

    protected string $sequenceName = 'solicitacaocompraslog_pc99_codigo_seq';

    public $incrementing = false;

    protected $fillable = [
        'pc99_codigo',
        'pc99_usuario',
        'pc99_datahora',
        'pc99_solicita',
        'pc99_solicitacaostatus_anterior',
        'pc99_solicitacaostatus_atual',
        'pc99_instit',
        'pc99_depto',
        'pc99_justificativa'
    ];
}
