<?php

namespace App\Repositories\Patrimonial\Licitacao;
use App\Models\Patrimonial\Licitacao\Licresp;
use Illuminate\Support\Facades\DB;

class LicrespRepository
{
    private Licresp $model;

    public function __construct()
    {
        $this->model = new Licresp();
    }

    function getNextVal(){
        return $this->model->getNextval();
    }

    function save(Licresp $data){
        $data->save();
        return $data;
    }

    function find(int $l228_codigo){ 
        return $this->model
            ->select(
                'l228_codigo',
                'l228_numcgm',
                'l228_tipo',
                'l228_datainicio',
                'l228_datafim',
                'l228_instit',
                'z01_nome'
            )
            ->join('cgm', 'z01_numcgm', '=', 'l228_numcgm')
            ->where('l228_codigo', $l228_codigo)
            ->get()
            ->first();
    }

    function delete(Licresp $aData){
        $aData->delete();
    }

    function findByCgmAndInstit(int $l228_numcgm, int $l228_instit){
        return $this->model
            ->where('l228_numcgm', $l228_numcgm)
            ->where('l228_instit', $l228_instit)
            ->get()
            ->first();
    }

    function findByCgmAndInstitPeriodo(
        int $l228_numcgm, 
        int $l228_instit,
        string $l228_datainicio,
        string $l228_datafim,
        ?int $l228_codigo = null,
        string $l228_tipo
    ){
        $query = $this->model
            ->where('l228_numcgm', $l228_numcgm)
            ->where('l228_instit', $l228_instit)
            ->where('l228_tipo', $l228_tipo)
            ->where(function($query) use ($l228_datainicio, $l228_datafim){
                $query->where('l228_datainicio', '<=', $l228_datafim)
                    ->where('l228_datafim', '>=', $l228_datainicio);
            });

        if(!empty($l228_codigo)){
            $query->where('l228_codigo', '!=', $l228_codigo);
        }

        return $query->exists();
    }

    public function update(int $l228_codigo, array $data){
        $oLicResp = $this->model->findOrFail($l228_codigo);
        $oLicResp->update($data);

        return $oLicResp;
    }

    function validateByCgmAndInstit(int $l228_numcgm, int $l228_instit){
        return $this->model
            ->where('l228_numcgm', $l228_numcgm)
            ->where('l228_instit', $l228_instit)
            ->whereRaw('CURRENT_DATE BETWEEN DATE(l228_datainicio) AND DATE(l228_datafim)')
            ->exists();
    }
}
