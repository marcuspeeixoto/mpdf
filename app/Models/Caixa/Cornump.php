<?php

namespace App\Models\Caixa;

use App\Traits\LegacyAccount;
use App\Models\LegacyModel;


class Cornump extends LegacyModel
{
    use LegacyAccount;

    protected $table = 'caixa.cornump';

    protected $primaryKey = 'k12_id';

    public $incrementing = true;

    public $timestamps = false;

    protected $fillable = [
        'k12_id',
        'k12_data',
        'k12_autent',
        'k12_numpre',
        'k12_numpar',
        'k12_numtot',
        'k12_numdig',
        'k12_receit',
        'k12_valor',
        'k12_nummov'
    ];
}