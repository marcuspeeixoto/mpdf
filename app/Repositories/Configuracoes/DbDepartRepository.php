<?php

namespace App\Repositories\Configuracoes;

use App\Models\Configuracoes\DbDepart;
use Illuminate\Support\Facades\DB;

class DbDepartRepository {
    private DbDepart $model;

    public function __construct()
    {
        $this->model = new DbDepart();
    }

    public function getDbDepart(){
        $result = $this->model
                ->orderby('descrdepto', 'asc')
                ->get()
                ->toArray();

        return $result;
    }

    public function getDbDepartByInstit($instit){
        return $this->model->select(
            'coddepto', 
            'descrdepto'
        )
        ->orderby('coddepto', 'asc')
        ->where('instit', $instit)
        ->whereNull('limite')
        ->pluck('descrdepto', 'coddepto')
        ->toArray();
    }

}
