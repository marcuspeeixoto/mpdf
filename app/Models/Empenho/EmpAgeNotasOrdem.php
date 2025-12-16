<?php

namespace App\Models\Empenho;

use App\Models\LegacyModel;

class EmpAgeNotasOrdem extends LegacyModel
{
    /**
     * @var string
     */
    protected $table = 'empenho.empagenotasordem';

    /**
     * @var string
     */
    protected $primaryKey = 'e43_sequencial';

    public $incrementing = true;

    public $timestamps = false;

    protected string $sequenceName = 'empagenotasordem_sequ_pk';

    /**
     * @var array
     */
    protected $fillable = [
        'e43_sequencial',
        'e43_ordempagamento',
        'e43_empagemov',
        'e43_autorizado',
        'e43_valor'
    ];
}
