<?php

namespace App\Models\Patrimonial\Compras;

use App\Models\LegacyModel;
use App\Traits\LegacyAccount;

class TramitePerfil extends LegacyModel
{
    use LegacyAccount;

    public $timestamps = false;

    protected $table = 'compras.tramiteperfil';

    protected $primaryKey = 'l102_codigo';

    protected string $sequenceName = 'tramiteperfil_l102_codigo_seq';

    public $incrementing = false;

    protected $fillable = [
        'l102_codigo',
        'l102_codtramitetipoperfil',
        'l102_desc',
        'l102_instit'
    ];
}
