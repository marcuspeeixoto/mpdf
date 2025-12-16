<?php

namespace App\Repositories\Patrimonial\Compras;

use App\Models\Patrimonial\Compras\TramiteTipoPerfil;
use Illuminate\Support\Facades\DB;

class TramiteTipoPerfilRepository
{
    private TramiteTipoPerfil $model;

    public function __construct()
    {
        $this->model = new TramiteTipoPerfil();
    }

    function getNextVal(){
        return $this->model->getNextval();
    }

    function save(TramiteTipoPerfil $data){
        $data->save();
        return $data;
    }

    function find(int $pc101_codigo){ 
        return $this->model
            ->where('pc101_codigo', $pc101_codigo)
            ->get()
            ->first();
    }

    function delete(TramiteTipoPerfil $aData){
        $aData->delete();
    }

    public function update(int $pc101_codigo, array $data){
        $oLicResp = $this->model->findOrFail($pc101_codigo);
        $oLicResp->update($data);

        return $oLicResp;
    }

    public function getAll(){
        return $this->model->pluck('pc101_desc', 'pc101_codigo')->toArray();
    }
}
