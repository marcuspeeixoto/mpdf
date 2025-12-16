<?php

namespace App\Models\Configuracoes;

use App\Models\LegacyModel;

class DbUsuarios extends LegacyModel {
    public $timestamps = false;

    protected $table = 'configuracoes.db_usuarios';

    protected $primaryKey = 'id_usuario';

    public $incrementing = false;

    protected $fillable = [
        'id_usuario',
        'nome',
        'login',
        'senha',
        'usuarioativo',
        'email',
        'usuext',
        'administrador',
        'datatoken',
        'remember_token',
    ];
}
