<?php

namespace App\Repositories\Patrimonial\Licitacao;
use cl_liclicita;
use App\Models\Patrimonial\Licitacao\LogEnvioApi;
use Illuminate\Support\Facades\DB;

class LogEnvioApiRepository
{
    private LogEnvioApi $model;

    public function __construct()
    {
        $this->model = new LogEnvioApi();
    }

    function getNextVal(){
        return $this->model->getNextval();
    }

    function save(LogEnvioApi $data){
        $data->save();
        return $data;
    }

    function find(int $l211_codigo){ 
        return $this->model
            ->where('l211_codigo', $l211_codigo)
            ->get()
            ->first();
    }

    function delete(LogEnvioApi $aData){
        $aData->delete();
    }

    public function update(int $l211_codigo, array $data){
        $oDispensa = $this->model->findOrFail($l211_codigo);
        $oDispensa->update($data);

        return $oDispensa;
    }
}
