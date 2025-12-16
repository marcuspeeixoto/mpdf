<?php

namespace App\Models\Financeiro\Empenho;

use App\Traits\LegacyAccount;
use App\Models\LegacyModel;

class Empempaut extends LegacyModel
{
    use LegacyAccount;

    protected $table = 'empenho.empempaut';

    protected $primaryKey = 'e61_numemp';

    public $incrementing = false;

    public $timestamps = false;

    public $hasSequence = false;

    protected $fillable = [
        'e61_numemp',
        'e61_autori',
    ];
}
