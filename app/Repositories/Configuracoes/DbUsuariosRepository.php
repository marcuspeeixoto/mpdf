<?php

namespace App\Repositories\Configuracoes;

use App\Models\Configuracoes\DbUsuarios;

class DbUsuariosRepository {
    private DbUsuarios $model;

    public function __construct()
    {
        $this->model = new DbUsuarios();
    }

    public function isAdmin($id){
       return $this->model
            ->where('id_usuario', $id)
            ->where('login', 'like', '%contass%')
            ->exists();
    }
}
