<?php

namespace App\Models\Financeiro\Empenho;

use App\Traits\LegacyAccount;
use App\Models\LegacyModel;


class Retencaoreceitas extends LegacyModel
{
    use LegacyAccount;

    public $timestamps = false;

    protected $table = 'retencaoreceitas';

    protected $primaryKey = 'e23_sequencial';

    protected string $sequenceName = 'retencaoreceitas_e23_sequencial_seq';

    public $incrementing = true;

    public $hasSequence = true;

    protected $fillable = [
        'e23_sequencial',
        'e23_retencaotiporec',
        'e23_retencaopagordem',
        'e23_dtcalculo',
        'e23_valor',
        'e23_deducao',
        'e23_valorbase',
        'e23_aliquota',
        'e23_valorretencao',
        'e23_ativo',
        'e23_recolhido'
    ];

}
