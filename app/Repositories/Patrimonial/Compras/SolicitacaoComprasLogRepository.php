<?php

namespace App\Repositories\Patrimonial\Compras;

use App\Models\Patrimonial\Compras\SolicitacaoComprasLog;
use Illuminate\Support\Facades\DB;

class SolicitacaoComprasLogRepository
{
    private SolicitacaoComprasLog $model;

    public function __construct()
    {
        $this->model = new SolicitacaoComprasLog();
    }

    function getNextVal(){
        return $this->model->getNextval();
    }

    function save(SolicitacaoComprasLog $data){
        $data->save();
        return $data;
    }

    function find(int $pc99_codigo){ 
        return $this->model
            ->where('pc99_codigo', $pc99_codigo)
            ->get()
            ->first();
    }

    function delete(SolicitacaoComprasLog $aData){
        $aData->delete();
    }

    public function update(int $pc99_codigo, array $data){
        $oSolicitacaoComprasLog = $this->model->findOrFail($pc99_codigo);
        $oSolicitacaoComprasLog->update($data);

        return $oSolicitacaoComprasLog;
    }
}
