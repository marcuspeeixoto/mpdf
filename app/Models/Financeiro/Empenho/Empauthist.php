<?php

namespace App\Models\Financeiro\Empenho;

use App\Traits\LegacyAccount;
use App\Models\LegacyModel;


class Empauthist extends LegacyModel
{
    use LegacyAccount;

    protected $table = 'empenho.empauthist';

    protected $primaryKey = 'e57_autori';

    public $incrementing = false;

    public $timestamps = false;

    public $hasSequence = false;

    protected $fillable = [
        'e57_autori',
        'e57_codhist',
    ];

}
