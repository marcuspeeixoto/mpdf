<?php

namespace App\Models\Financeiro\Empenho;

use App\Traits\LegacyAccount;
use App\Models\LegacyModel;


class Pagordem extends LegacyModel
{
    use LegacyAccount;

    public $timestamps = false;

    protected $table = 'pagordem';

    protected $primaryKey = 'e50_codord';

    protected string $sequenceName = 'pagordem_e50_codord_seq';

    public $incrementing = false;

    public $hasSequence = true;

    protected $fillable = [
        'e50_codord',
        'e50_numemp',
        'e50_data',
        'e50_obs',
        'e50_id_usuario',
        'e50_hora',
        'e50_anousu',
        'e50_compdesp',
        'e50_contapag',
        'e50_cattrabalhador',
        'e50_empresadesconto',
        'e50_contribuicaoprev',
        'e50_valorremuneracao',
        'e50_valordesconto',
        'e50_datacompetencia',
        'e50_cattrabalhadorremurenacao',
        'e50_retencaoir',
        'e50_naturezabemservico',
        'e50_dtvencimento',
        'e50_numliquidacao',
        'e50_numcgmordenador',
        'e50_contafornecedor'
    ];

}
