<?php

namespace App\Models\Patrimonial\Compras;

use App\Models\LegacyModel;
use App\Traits\LegacyAccount;

class Pcorcamjulgamentologitem extends LegacyModel
{
    use LegacyAccount;

    public $timestamps = false;

    protected $table = 'compras.pcorcamjulgamentologitem';

    protected $primaryKey = 'pc93_sequencial';

    public $incrementing = false;

    protected string $sequenceName = 'pcorcamjulgamentologitem_pc93_sequencial_seq';

    protected $fillable = [
        'pc93_sequencial',
        'pc93_pcorcamjulgamentolog',
        'pc93_pcorcamitem',
        'pc93_pcorcamforne',
        'pc93_valorunitario',
        'pc93_pontuacao'
    ];
}
