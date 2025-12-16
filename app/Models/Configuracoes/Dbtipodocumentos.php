<?php

namespace App\Models\Configuracoes;

use App\Models\LegacyModel;

class Dbtipodocumentos extends LegacyModel
{
    public $timestamps = false;

    protected $table = 'configuracoes.db_tipodocumentos';

    protected $primaryKey = 'db151_sequencial';

    public $incrementing = false;

    protected $fillable = [
        'db151_sequencial',
        'db151_descricao'
    ];
}
