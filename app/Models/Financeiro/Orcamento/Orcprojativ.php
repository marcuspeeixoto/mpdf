<?php

namespace App\Models\Financeiro\Orcamento;

use App\Traits\LegacyAccount;
use App\Models\LegacyModel;


class Orcprojativ extends LegacyModel
{
    use LegacyAccount;

    protected $table = 'orcamento.orcprojativ';

    protected $primaryKey = ['o55_anousu','o55_projativ'];

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'o55_anousu',
        'o55_tipo',
        'o55_projativ',
        'o55_descr',
        'o55_finali',
        'o55_instit',
        'o55_descrunidade',
        'o55_valorunidade',
        'o55_especproduto',
        'o55_tipoacao',
        'o55_formaimplementacao',
        'o55_detalhamentoimp',
        'o55_origemacao',
        'o55_baselegal',
        'o55_orcproduto',
        'o55_tipoensino',
        'o55_tipopasta',
        'o55_rateio',
    ];

}
