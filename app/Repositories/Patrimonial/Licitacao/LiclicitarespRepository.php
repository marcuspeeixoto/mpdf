<?php

namespace App\Repositories\Patrimonial\Licitacao;

use App\Models\Patrimonial\Licitacao\Liclicitaresp;
use Illuminate\Support\Facades\DB;

class LiclicitarespRepository
{
    private Liclicitaresp $model;

    public function __construct()
    {
        $this->model = new Liclicitaresp();
    }

    function getNextVal(){
        return $this->model->getNextval();
    }

    function save(Liclicitaresp $data){
        $data->save();
        return $data;
    }

    function find(int $l229_codigo){ 
        return $this->model
            ->where('l229_codigo', $l229_codigo)
            ->get()
            ->first();
    }

    function delete(Liclicitaresp $aData){
        $aData->delete();
    }

    function update(int $l228_codigo, array $data){
        $oData = $this->model->findOrFail($l228_codigo);
        $oData->update($data);
        return $oData;
    }

    function removeByCodigo(int $l228_codigo){
        $liclicitaResp = $this->model->findOrFail($l228_codigo);
        $liclicitaResp->delete();
    }

    function getLicLicitaRespByParams(int $l229_liclicita, int $l229_tipo, int $l229_numcgm){
        return $this->model
            ->where('l229_numcgm', $l229_numcgm)
            ->where('l229_liclicita', $l229_liclicita)
            ->where('l229_tipo', DB::raw("'$l229_tipo'"))
            ->get()
            ->first();
    }

    function getLicLicitaRespByLicLicitaTipo(int $l229_liclicita, int $l229_tipo){
        return $this->model
            ->where('l229_liclicita', $l229_liclicita)
            ->where('l229_tipo', DB::raw("'$l229_tipo'"))
            ->get()
            ->first();
    }

    function checkVinculoLiclicita($l229_numcgm){
        return $this->model
            ->where('l229_numcgm', $l229_numcgm)
            ->exists();
    }
}
