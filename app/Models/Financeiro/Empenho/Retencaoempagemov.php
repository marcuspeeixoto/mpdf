<?php

namespace App\Models\Financeiro\Empenho;

use App\Traits\LegacyAccount;
use App\Models\LegacyModel;


class Retencaoempagemov extends LegacyModel
{
    use LegacyAccount;

    public $timestamps = false;

    protected $table = 'retencaoempagemov';

    protected $primaryKey = 'e27_sequencial';

    protected string $sequenceName = 'retencaoempagemov_e27_sequencial_seq';

    public $incrementing = true;

    public $hasSequence = true;

    protected $fillable = [
        'e27_sequencial',
        'e27_retencaoreceitas',
        'e27_empagemov',
        'e27_principal',
    ];

}
