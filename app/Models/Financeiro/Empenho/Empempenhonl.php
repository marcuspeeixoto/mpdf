<?php

namespace App\Models\Financeiro\Empenho;

use App\Traits\LegacyAccount;
use App\Models\LegacyModel;


class Empempenhonl extends LegacyModel
{
    use LegacyAccount;

    protected $table = 'empenho.empempenhonl';

    protected $primaryKey = 'e68_sequencial';

    public $incrementing = true;

    public $timestamps = false;

    protected string $sequenceName = 'empempenhonl_e68_sequencial_seq';

    public $hasSequence = true;

    protected $fillable = [
        'e68_sequencial',
        'e68_numemp',
        'e68_data',
    ];

}
