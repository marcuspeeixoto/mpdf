<?php

namespace App\Models\ISSQN;

use App\Models\LegacyModel;

class IssAlvara extends LegacyModel
{
    public $timestamps = false;

    protected $table = 'issqn.issalvara';

    protected $primaryKey = 'q123_sequencial';

    protected string $sequenceName = 'issqn.issalvara_q123_sequencial_seq';

    public const TIPO_ALVARA_PROVISORIO = 2;

    public const SITUACAO_ATIVA = 1;

    protected $fillable = [
        'q123_isstipoalvara',
        'q123_inscr',
        'q123_dtinclusao',
        'q123_situacao',
        'q123_usuario',
        'q123_geradoautomatico',
        'q123_numalvara',
    ];
}
