<?php

namespace App\Repositories\Patrimonial\Compras;

use App\Models\Patrimonial\Compras\TramitePerfil;
use Illuminate\Support\Facades\DB;

class TramitePerfilRepository
{
    private TramitePerfil $model;

    public function __construct()
    {
        $this->model = new TramitePerfil();
    }

    function getNextVal(){
        return $this->model->getNextval();
    }

    function save(TramitePerfil $data){
        $data->save();
        return $data;
    }

    function find(int $l102_codigo){ 
        return $this->model
            ->where('l102_codigo', $l102_codigo)
            ->get()
            ->first();
    }

    function delete(TramitePerfil $aData){
        $aData->delete();
    }

    public function update(int $l102_codigo, array $data){
        $oLicResp = $this->model->findOrFail($l102_codigo);
        $oLicResp->update($data);

        return $oLicResp;
    }

    function findByParams(int $l102_codtramitetipoperfil, int $l102_instit, ?string $l102_desc){
        $query = $this->model
                    ->where('l102_codtramitetipoperfil', $l102_codtramitetipoperfil)
                    ->where('l102_instit', $l102_instit);

        if(!empty($l102_desc)){
            $query->where('l102_desc', $l102_desc);
        }

        return $query->exists();
    }

    
    function getAllPerfisInstit(int $l102_instit){
        return $this->model
            ->select(
                'pc101_codigo',
                'pc101_desc'
            )
            ->join('tramitetipoperfil', 'tramitetipoperfil.pc101_codigo', '=', 'tramiteperfil.l102_codtramitetipoperfil')
            ->where('l102_instit', $l102_instit)
            ->groupBy(
                'pc101_codigo',
                'pc101_desc'
            )
            ->orderBy('pc101_codigo', 'asc')
            ->pluck('pc101_desc', 'pc101_codigo')
            ->toArray();
    }
}
