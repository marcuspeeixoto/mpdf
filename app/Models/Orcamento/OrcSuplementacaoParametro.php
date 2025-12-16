<?php

namespace App\Models\Orcamento;

use App\Models\LegacyModel;

class OrcSuplementacaoParametro extends LegacyModel
{
    /**
     * @var string
     */
    protected $table = 'orcamento.orcsuplementacaoparametro';

    /**
     * @var string
     */
    protected $primaryKey = 'o134_anousu';

    public $incrementing = false;

    public $timestamps = false;

    /**
     * @var array
     */
    protected $fillable = [
        'o134_anousu',
        'o134_percentuallimiteloa',
        'o134_orcamentoaprovado',
        'o134_superavitloa',
        'o134_excessoarrecad',
        'o134_percentuallimitesuperavit',
        'o134_percentuallimiteexcesso',
    ];
}
