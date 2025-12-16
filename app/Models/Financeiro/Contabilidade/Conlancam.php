<?php

namespace App\Models\Financeiro\Contabilidade;

use App\Traits\LegacyAccount;
use App\Models\LegacyModel;


class Conlancam extends LegacyModel
{
    use LegacyAccount;

    public $timestamps = false;

    protected $table = 'contabilidade.conlancam';

    protected $primaryKey = 'c70_codlan';

    protected string $sequenceName = 'conlancam_c70_codlan_seq';

    public $incrementing = false;

    public $hasSequence = true;

    protected $fillable = [
        'c70_codlan',
        'c70_anousu',
        'c70_data',
        'c70_valor'
    ];

}
