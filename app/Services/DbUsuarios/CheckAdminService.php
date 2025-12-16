<?php

namespace App\Services\DbUsuarios;

use App\Repositories\Configuracoes\DbUsuariosRepository;

class CheckAdminService{
    private DbUsuariosRepository $dbUsuariosRepository;

    public function __construct()
    {
        $this->dbUsuariosRepository = new DbUsuariosRepository();
    }

    public function execute(object $data){
        $isAdm = $this->dbUsuariosRepository->isAdmin($data->id_usuario);

        return [
            'status' => 200,
            'message' => 'Sucesso',
            'data' => [
                'is_admin' => !empty($isAdm)
            ]
        ];
    }
}