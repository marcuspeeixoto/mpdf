<?php

namespace App\Domain\Patrimonial\Licitacao\Models;

use App\Models\LegacyModel;
use App\Traits\LegacyAccount;

class ChavesAcessoApiModel extends LegacyModel
{
    use LegacyAccount;

    protected $table = 'licitacao.chavesacessoapi';

    protected $primaryKey = 'ca01_codigo';

    public $timestamps = false;

    protected $fillable = [
        'ca01_instit',
        'ca01_plataforma',
        'ca01_apikey',
        'ca01_apisecret',
        'ca01_unitid',
        'ca01_datacadastro',
    ];
}
