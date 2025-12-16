<?php

namespace App\Models\Configuracoes;

use App\Models\LegacyModel;

class Dbhistandamentosolicitacao extends LegacyModel
{
    public $timestamps = false;

    protected $table = 'configuracoes.db_histandamentosolicitacao';

    protected string $sequenceName = 'configuracoes.db_histandamentosolicitacao_db150_sequencial_seq';

    protected $primaryKey = 'db150_sequencial';

    public $incrementing = false;

    protected $fillable = [

        'db150_sequencial',
        'db150_documento',
        'db150_tipodocumento',
        'db150_descricao',
        'db150_usuario',
        'db150_data',
        'db150_hora',
        'db150_departamento',
        'db150_solicitacaoorigem',
        'db150_ultimoandamento',
    ];
}
