<?php

namespace App\Repositories\Patrimonial\Compras;

use App\Models\Patrimonial\Compras\SolicitacaoStatus;
use Illuminate\Support\Facades\DB;

class SolicitacaoStatusRepository
{
    private SolicitacaoStatus $model;

    public function __construct()
    {
        $this->model = new SolicitacaoStatus();
    }

    function getNextVal(){
        return $this->model->getNextval();
    }

    function save(SolicitacaoStatus $data){
        $data->save();
        return $data;
    }

    function find(int $pc98_codigo){ 
        return $this->model
            ->where('pc98_codigo', $pc98_codigo)
            ->get()
            ->first();
    }

    function delete(SolicitacaoStatus $aData){
        $aData->delete();
    }

    public function update(int $pc98_codigo, array $data){
        $oSolicitacaoStatus = $this->model->findOrFail($pc98_codigo);
        $oSolicitacaoStatus->update($data);

        return $oSolicitacaoStatus;
    }

    function getAllSelect(){
        return $this->model->select(
            'pc98_desc', 
            'pc98_codigo'
        )
        ->pluck('pc98_desc', 'pc98_codigo')
        ->toArray();
    }

    function getByIds($ids){
        return $this->model->select(
            'pc98_codigo',
            'pc98_desc'
        )
        ->whereIn('pc98_codigo', $ids)
        ->pluck('pc98_desc', 'pc98_codigo')
        ->toArray();
    }

}
