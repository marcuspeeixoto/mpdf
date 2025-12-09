<?php

namespace App\Repositories\Patrimonial\Licitacao;

use App\Models\Patrimonial\Licitacao\TipoAnexo;
use Illuminate\Database\Capsule\Manager as DB;

class TipoAnexoRepository
{
    private TipoAnexo $model;

    public function __construct()
    {
        $this->model = new TipoAnexo();
    }

    function save(TipoAnexo $data){
        $data->save();
        return $data;
    }
    
    public function getByTermo(string $term){
        $query = $this->model->query();

        if(!empty($term)){
            $query->where('l213_descricao', 'LIKE', "%{$term}%");
        }

        return $query->pluck('l213_descricao', 'l213_sequencial');
    }

}
