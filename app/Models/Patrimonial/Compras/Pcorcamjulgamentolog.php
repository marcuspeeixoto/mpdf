<?php

namespace App\Models\Patrimonial\Compras;

use App\Models\LegacyModel;
use App\Traits\LegacyAccount;

class Pcorcamjulgamentolog extends LegacyModel
{
    use LegacyAccount;

    public $timestamps = false;

    protected $table = 'compras.pcorcamjulgamentolog';

    protected $primaryKey = 'pc92_sequencial';

    public $incrementing = false;

    protected string $sequenceName = 'pcorcamjulgamentolog_pc92_sequencial_seq';

    protected $fillable = [
        'pc92_sequencial',
        'pc92_usuario',
        'pc92_datajulgamento',
        'pc92_hora',
        'pc92_ativo'
    ];
}
