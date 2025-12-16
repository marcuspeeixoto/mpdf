<?php

namespace App\Models\Regulacao;
use App\Models\LegacyModel;
use App\Traits\LegacyAccount;

class RegulacaoDestino extends LegacyModel
{
    use LegacyAccount;

    protected $table = 'tfd.tfd_destino';
    protected $primaryKey = 'tf03_i_codigo';
    public $timestamps = false;


}
