<?php

namespace App\Models\RH\Pessoal;

use App\Traits\LegacyAccount;
use App\Models\LegacyModel;

class Inssirf extends LegacyModel
{
    use LegacyAccount;

    public $timestamps = false;

    protected $table = 'inssirf';

    protected $primaryKey = 'r33_codigo';

    protected string $sequenceName = 'inssirf_r33_codigo_seq';

    public $incrementing = true;

    public $hasSequence = true;

    protected $fillable = [
        'r33_codigo',
        'r33_anousu',
        'r33_mesusu',
        'r33_codtab',
        'r33_inic',
        'r33_fim',
        'r33_perc',
        'r33_deduzi',
        'r33_nome',
        'r33_tipo',
        'r33_rubmat',
        'r33_ppatro',
        'r33_rubsau',
        'r33_basfer',
        'r33_basfet',
        'r33_rubaci',
        'r33_tinati',
        'r33_instit',
        'r33_codele',
        'r33_tipoafastamentosicom',
        'r33_novocalculo',
        'r33_rubmat13',
        'r33_tiporegime',
    ];
}