<?php

namespace App\Repositories\Patrimonial\Licitacao;
use App\Models\Patrimonial\Licitacao\Pcorcamanexos;
use Illuminate\Support\Facades\DB;

class PcorcamanexosRepository
{
    private Pcorcamanexos $model;

    public function __construct()
    {
        $this->model = new Pcorcamanexos();
    }

    public function insert(array $dados_arquivo)
    {
        return $this->model->insert($dados_arquivo);
    }

    public function getDocumentos($codorc)
    {
        $sql = "SELECT * FROM licitacao.pcorcamanexos WHERE pc98_codorc = $codorc";
        return DB::select($sql);
    }

    public function excluir($sequencial)
    {
        $documento = Pcorcamanexos::find($sequencial);
        return $documento->delete();
    }

    public function getOid($sequencial)
    {
        $sql = "SELECT pc98_anexo FROM licitacao.pcorcamanexos WHERE pc98_sequencial = $sequencial";
        return DB::select($sql); 
    }

    public function getnome($sequencial)
    {
        $sql = "SELECT pc98_nomearquivo FROM licitacao.pcorcamanexos WHERE pc98_sequencial = $sequencial";
        return DB::select($sql); 
    }

    public function getAllByFilters($l20_codigo){
        $query = $this->model->query();
    
        $query->select(
          'pc98_sequencial',
          'pc98_nomearquivo'
        );
        
        $query 
            ->join('pcorcam', 'pcorcam.pc20_codorc', '=', 'pcorcamanexos.pc98_codorc')
            ->join('pcorcamitem', 'pcorcamitem.pc22_codorc', '=', 'pcorcam.pc20_codorc')
            ->join('pcorcamitemlic', 'pcorcamitemlic.pc26_orcamitem', '=', 'pcorcamitem.pc22_orcamitem')
            ->join('liclicitem', 'liclicitem.l21_codigo', '=', 'pcorcamitemlic.pc26_liclicitem')
            ->where('liclicitem.l21_codliclicita', $l20_codigo)
            ->groupBy('pc98_sequencial');
        
        $total = $query->count();
    
        $data = $query->get();
    
        return ['total' => $total, 'data' => $data->toArray()];
      }

      public function delete($pc98_sequencial){
        $this->model
            ->where('pc98_sequencial', $pc98_sequencial)
            ->delete();
      }
    
}

