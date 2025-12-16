<?php

namespace App\Models\Sicom;

use App\Traits\LegacyAccount;
use App\Models\LegacyModel;


class Infocomplementaresinstit extends LegacyModel
{
    use LegacyAccount;

    protected $table = 'infocomplementaresinstit';

    protected $primaryKey = 'si09_sequencial';

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'si09_sequencial',
        'si09_tipoinstit',
        'si09_codorgaotce',
        'si09_opcaosemestralidade',
        'si09_gestor',
        'si09_cnpjprefeitura',
        'si09_instit',
        'si09_assessoriacontabil',
        'si09_cgmassessoriacontabil',
        'si09_codunidadesubunidade',
        'si09_instsiconfi',
        'si09_nroleicute',
        'si09_dataleicute',
        'si09_contaunicatesoumunicipal',
        'si09_codfundotcemg',
    ];

}
