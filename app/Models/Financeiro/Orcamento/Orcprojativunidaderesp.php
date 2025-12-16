<?php

namespace App\Models\Financeiro\Orcamento;

use App\Traits\LegacyAccount;
use App\Models\LegacyModel;


class Orcprojativunidaderesp extends LegacyModel
{
    use LegacyAccount;

    protected $table = 'orcprojativunidaderesp';

    protected $primaryKey = 'e68_sequencial';

    public $incrementing = true;

    public $timestamps = false;

    protected string $sequenceName = 'orcprojativunidaderesp_o13_sequencial_seq';

    public $hasSequence = true;

    protected $fillable = [
        'o13_sequencial',
        'o13_orcprojativ',
        'o13_unidaderesp',
        'o13_anousu'
    ];

}
