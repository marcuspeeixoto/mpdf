<?php

namespace App\Repositories\Configuracoes;

use App\Models\Configuracoes\Dbtipodocumentos;

class DbtipodocumentosRepository
{
    private Dbtipodocumentos $model;

    public function __construct()
    {
        $this->model = new Dbtipodocumentos();
    }

    public function getDbtipodocumentos(){
        $result = $this->model
            ->orderby('db151_sequencial', 'desc')
            ->get()
            ->toArray();

        return $result;
    }
}
