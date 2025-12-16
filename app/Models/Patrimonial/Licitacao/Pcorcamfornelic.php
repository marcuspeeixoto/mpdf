<?php

namespace App\Models\Patrimonial\Licitacao;
use App\Models\LegacyModel;
use App\Traits\LegacyAccount;
use Illuminate\Database\Query\Expression;

class Pcorcamfornelic extends LegacyModel
{
    use LegacyAccount;

    public $timestamps = false;

    protected $table = 'licitacao.pcorcamfornelic';

    protected $primaryKey = 'pc31_orcamforne';

    public $incrementing = false;

    protected $fillable = [
        'pc31_orcamforne',
        'pc31_nomeretira',
        'pc31_dtretira',
        'pc31_horaretira',
        'pc31_liclicitatipoempresa',
        'pc31_regata',
        'pc31_renunrecurso',
        'pc31_liclicita',
        'pc31_representante',
        'pc31_cpf'
    ];


}