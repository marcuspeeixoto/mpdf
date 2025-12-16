<?php

namespace App\Models\Patrimonial\Licitacao;

use App\Models\LegacyModel;
use App\Traits\LegacyAccount;

class Licresp extends LegacyModel
{
    use LegacyAccount;

    public $timestamps = false;

    protected $table = 'licitacao.licresp';

    protected $primaryKey = 'l228_codigo';

    public $incrementing = false;

    protected string $sequenceName = 'licresp_l228_codigo_seq';

    protected $fillable = [
        'l228_codigo',
        'l228_numcgm',
        'l228_tipo',
        'l228_datainicio',
        'l228_datafim',
        'l228_instit'
    ];
}
