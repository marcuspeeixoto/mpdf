<?php

namespace App\Models\Patrimonial\Compras;

use App\Models\LegacyModel;
use App\Traits\LegacyAccount;

class TramiteCgm extends LegacyModel
{
    use LegacyAccount;

    public $timestamps = false;

    protected $table = 'compras.tramitecgm';

    protected $primaryKey = 'l103_codigo';

    protected string $sequenceName = 'tramitecgm_l103_codigo_seq';

    public $incrementing = false;

    protected $fillable = [
        'l103_codigo',
        'l103_numcgm',
        'l103_codtramiteperfil'
    ];
}
