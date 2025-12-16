<?php

namespace App\Models\Financeiro\Empenho;

use App\Traits\LegacyAccount;
use App\Models\LegacyModel;


class Empagemovconta extends LegacyModel
{
    use LegacyAccount;

    public $timestamps = false;

    protected $table = 'empagemovconta';

    protected $primaryKey = 'e98_codmov';

    public $incrementing = false;

    public $hasSequence = false;

    protected $fillable = [
        'e98_codmov',
        'e98_contabanco'
    ];

}
