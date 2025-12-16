<?php

namespace App\Models\Patrimonial\Fornecedores;

use App\Traits\LegacyAccount;
use App\Models\LegacyModel;


class Pcfornecon extends LegacyModel
{
    use LegacyAccount;

    public $timestamps = false;

    public $incrementing = false;

    protected $table = 'pcfornecon';

    protected $primaryKey = 'pc63_contabanco';

    public $hasSequence = false;

    protected $fillable = [
        'pc63_contabanco',
        'pc63_numcgm',
        'pc63_banco',
        'pc63_agencia',
        'pc63_conta',
        'pc63_id_usuario',
        'pc63_cnpjcpf',
        'pc63_agencia_dig',
        'pc63_conta_dig',
        'pc63_dataconf',
        'pc63_identcli',
        'pc63_codigooperacao',
        'pc63_tipoconta',
    ];

}
