<?php

namespace App\Repositories\Patrimonial\Compras;

use App\Models\Patrimonial\Compras\TramiteCgm;
use Illuminate\Support\Facades\DB;

class TramiteCgmRepository
{
    private TramiteCgm $model;

    public function __construct()
    {
        $this->model = new TramiteCgm();
    }

    function getNextVal(){
        return $this->model->getNextval();
    }

    function save(TramiteCgm $data){
        $data->save();
        return $data;
    }

    function find(int $l103_codigo){ 
        return $this->model
            ->where('l103_codigo', $l103_codigo)
            ->get()
            ->first();
    }

    function delete(TramiteCgm $aData){
        $aData->delete();
    }

    public function update(int $l103_codigo, array $data){
        $oLicResp = $this->model->findOrFail($l103_codigo);
        $oLicResp->update($data);

        return $oLicResp;
    }

    public function findByParams(int $l103_codtramiteperfil, int $l103_numcgm)
    {
        return $this->model
            ->where('l103_codtramiteperfil', $l103_codtramiteperfil)
            ->where('l103_numcgm', $l103_numcgm)
            ->get()
            ->first();
    }

    public function checkCgmByTramitePerfil(int $l102_codigo)
    {
        return $this->model
            ->where('l103_codtramiteperfil', $l102_codigo)
            ->exists();
    }

    public function removeByIds(array $ids)
    {
        return $this->model
            ->whereIn('l103_codigo', $ids)
            ->delete();
    }

    public function removeByCodTramitePerfil($l103_codtramiteperfil){
        return $this->model
            ->where('l103_codtramiteperfil', $l103_codtramiteperfil)
            ->delete();
    }

    
    function getPerfisByUsuarioInstit(int $id_usuario, int $l102_instit){
        return $this->model
            ->select(
                'pc101_codigo',
                'pc101_desc'
            )
            ->join('tramiteperfil', 'tramiteperfil.l102_codigo', '=', 'tramitecgm.l103_codtramiteperfil')
            ->join('tramitetipoperfil', 'tramitetipoperfil.pc101_codigo', '=', 'tramiteperfil.l102_codtramitetipoperfil')
            ->join('cgm', 'cgm.z01_numcgm', '=', 'tramitecgm.l103_numcgm')
            ->join('db_usuacgm', 'db_usuacgm.cgmlogin', '=', 'cgm.z01_numcgm')
            ->join('db_usuarios', 'db_usuarios.id_usuario', '=', 'db_usuacgm.id_usuario')
            ->where('db_usuarios.id_usuario', $id_usuario)
            ->where('l102_instit', $l102_instit)
            ->groupBy(
                'pc101_codigo',
                'pc101_desc'
            )
            ->pluck('pc101_desc', 'pc101_codigo')
            ->toArray();
    }
}
