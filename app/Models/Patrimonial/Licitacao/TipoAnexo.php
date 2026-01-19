<?php

namespace App\Models\Patrimonial\Licitacao;

use App\Models\LegacyModel;
use App\Traits\LegacyAccount;

class TipoAnexo extends LegacyModel
{
    use LegacyAccount;

    public $timestamps = false;

    protected $table = 'public.tipoanexo';

    protected $primaryKey = 'l213_sequencial';

    public $incrementing = false;

    protected string $sequenceName = '';

    protected $fillable = [
        'l213_sequencial',
        'l213_descricao'
    ];

}
