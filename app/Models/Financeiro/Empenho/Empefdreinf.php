<?php

namespace App\Models\Financeiro\Empenho;

use App\Traits\LegacyAccount;
use App\Models\LegacyModel;


class Empefdreinf extends LegacyModel
{
    use LegacyAccount;

    protected $table = 'empefdreinf';

    protected $primaryKey = 'efd60_sequencial';

    public $incrementing = true;

    public $timestamps = false;

    protected string $sequenceName = 'empefdreinf_efd60_sequencial_seq';

    public $hasSequence = true;

    protected $fillable = [
        'efd60_sequencial',
        'efd60_numemp',
        'efd60_codemp',
        'efd60_anousu',
        'efd60_cessaomaoobra',
        'efd60_aquisicaoprodrural',
        'efd60_instit',
        'efd60_possuicno',
        'efd60_numcno',
        'efd60_indprestservico',
        'efd60_prescontricprb',
        'efd60_tiposervico',
        'efd60_prodoptacp',
    ];

}
