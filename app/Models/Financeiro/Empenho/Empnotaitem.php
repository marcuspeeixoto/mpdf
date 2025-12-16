<?php

namespace App\Models\Financeiro\Empenho;

use App\Traits\LegacyAccount;
use App\Models\LegacyModel;


class Empnotaitem extends LegacyModel
{
    use LegacyAccount;

    public $timestamps = false;

    protected $table = 'empnotaitem';

    protected $primaryKey = 'e72_sequencial';

    protected string $sequenceName = 'empnotaitem_e72_sequencial_seq';

    public $incrementing = true;

    protected $fillable = [
        'e72_sequencial',
        'e72_codnota',
        'e72_empempitem',
        'e72_qtd',
        'e72_valor',
        'e72_vlrliq',
        'e72_vlranu'
    ];

}
