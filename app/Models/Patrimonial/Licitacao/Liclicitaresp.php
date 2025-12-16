<?php

namespace App\Models\Patrimonial\Licitacao;

use App\Models\LegacyModel;
use App\Traits\LegacyAccount;

class Liclicitaresp extends LegacyModel
{
    use LegacyAccount;

    public $timestamps = false;

    protected $table = 'licitacao.liclicitaresp';

    protected $primaryKey = 'l229_codigo';

    public $incrementing = false;

    protected string $sequenceName = 'liclicitaresp_l229_codigo_seq';

    protected $fillable = [
        'l229_codigo',
        'l229_numcgm',
        'l229_liclicita',
        'l229_tipo'
    ];
}
