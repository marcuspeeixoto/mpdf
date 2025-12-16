<?php

namespace App\Models\Patrimonial\Compras;

use App\Models\LegacyModel;
use App\Traits\LegacyAccount;

class TramiteTipoPerfil extends LegacyModel
{
    use LegacyAccount;

    public $timestamps = false;

    protected $table = 'compras.tramitetipoperfil';

    protected $primaryKey = 'pc101_codigo';

    protected string $sequenceName = 'tramitetipoperfil_pc101_codigo_seq';

    public $incrementing = false;

    protected $fillable = [
        'pc101_codigo',
        'pc101_desc'
    ];
}
