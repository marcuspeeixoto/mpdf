<?php

namespace App\Repositories\Configuracoes;

use App\Models\Configuracoes\Dbusuarios;
use Illuminate\Support\Facades\DB;

class DbusuariosRepository
{
    private Dbusuarios $model;

    public function __construct()
    {
        $this->model = new Dbusuarios();
    }

    public function getUsuarioPorId(int $iCodUsuario)
    {
        $sql = "SELECT * FROM db_usuarios WHERE id_usuario = $iCodUsuario";
        $aUsuario = DB::select($sql);

        return $aUsuario[0] ?? null;
    }

    public function loginPossuiContass($login)
    {
        return str_contains($login, '.contass');
    }
}
