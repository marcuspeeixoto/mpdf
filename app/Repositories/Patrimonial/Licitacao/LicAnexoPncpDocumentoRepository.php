<?php

namespace App\Repositories\Patrimonial\Licitacao;

use App\Models\Patrimonial\Licitacao\LicAnexoPncpDocumento;
use Illuminate\Database\Capsule\Manager as DB;

class LicAnexoPncpDocumentoRepository
{
    private LicAnexoPncpDocumento $model;

    public function __construct()
    {
        $this->model = new LicAnexoPncpDocumento();
    }

    public function getDadosByLicAnexoPncp(int $l216_licanexospncp):?array
    {
        $query = $this->model->query();
        $query->where('l216_licanexospncp', $l216_licanexospncp);

        return $query->get()->toArray();
    }

    public function getByCodigo(int $l216_sequencial){
        return $this->model->where('l216_sequencial', $l216_sequencial)->first();
    }

    public function find(int $l216_sequencial){
        return $this->model->where('l216_sequencial', $l216_sequencial)->first();
    }
    

    public function delete(LicAnexoPncpDocumento $aData){
        $aData->delete();
    }
    
    function save(LicAnexoPncpDocumento $data){
        $data->save();
        return $data;
    }
    
    function getByLicitacaoAndTermo($l20_codigo, ?string $term = null){
        $query = $this->model->query();
        $query->select(
            'licanexopncpdocumento.l216_sequencial',
            'licanexopncpdocumento.l216_nomedocumento',
            'tipoanexo.l213_sequencial',
            'tipoanexo.l213_descricao'
        );
        $query->join('licanexopncp', 'licanexopncp.l215_sequencial', '=', 'licanexopncpdocumento.l216_licanexospncp');
        $query->join('tipoanexo', 'tipoanexo.l213_sequencial', '=', 'licanexopncpdocumento.l216_tipoanexo');
        $query->join('liclicita', 'liclicita.l20_codigo', '=', 'licanexopncp.l215_liclicita');
        $query->where('liclicita.l20_codigo', $l20_codigo);

        if(!empty($term)){
            $query->where('tipoanexo.l213_descricao', 'LIKE', "%{$term}%");
        }

        return $query->get();
    }

}
