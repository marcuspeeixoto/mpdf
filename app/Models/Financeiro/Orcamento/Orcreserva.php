<?php

namespace App\Models\Financeiro\Orcamento;

use App\Traits\LegacyAccount;
use App\Models\LegacyModel;

class Orcreserva extends LegacyModel
{
    use LegacyAccount;

    public $timestamps = false;

    protected $table = 'orcamento.orcreserva';

    public $incrementing = false;

    protected $primaryKey = 'o80_codres';

    protected string $sequenceName = 'orcreserva_o80_codres_seq';

    public $hasSequence = true;

    protected $fillable = [
        'o80_anousu',
        'o80_codres',
        'o80_coddot',
        'o80_dtfim',
        'o80_dtini',
        'o80_dtlanc',
        'o80_valor',
        'o80_descr',
        'o80_justificativa',
        'o80_vlranu',
        'o80_dtanu',
    ];
}
?>