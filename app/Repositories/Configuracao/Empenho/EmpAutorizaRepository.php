<?php

namespace App\Repositories\Configuracao\Empenho;

use App\Models\Empenho\EmpAutoriza;
use Illuminate\Support\Facades\DB;
use App\DTOs\Empenho\EmpautorizaDTO;

class EmpAutorizaRepository
{
    private EmpAutoriza $model;

    public function __construct()
    {
        $this->model = new EmpAutoriza();
    }
    public function inserirEmTransaction(array $dados)
    {
        $dto = EmpautorizaDTO::fromArray($dados);
        $sTabela = $this->model->getTable();
        
        if($this->model->hasSequence){
            $dto->setSequencial($this->model->getNextVal());            
        }

        $lInsert = DB::table($sTabela)->insert($dto->toArray());

        if ($lInsert) {
            $retorno = DB::table($sTabela)->where($dto->toArray())->get()->toArray();
        } else {
            throw new \Exception("Erro ao inserir registro.");
        }
        
        return EmpautorizaDTO::retorno((array)$retorno[0]);
    }

    public function excluirPorRegistro(array $dados): int
    {
        $dto = EmpautorizaDTO::fromArray((array) $dados);        
        
        return DB::table($this->model->getTable())->where($dto->toArray())->delete();
    }

    public function getByPrimaryKeyRange($iCodigoEmpenhoInicial, $iCodigoEmpenhoFinal)
    {
        return $this->model->whereBetween('e54_autori', [$iCodigoEmpenhoInicial, $iCodigoEmpenhoFinal])->get()->toArray();
    }

    public function updateDateByIds(array $dados)
    {
        foreach ($dados as $id => $novaDataEmissao) {
            DB::table('empenho.empautoriza')
                ->where('e54_autori', $id)
                ->update(['e54_emiss' => $novaDataEmissao]);
        }
    }

    public function update(int $e54_autori, array $data){
        $oEmpAutoriza = $this->model->findOrFail($e54_autori);
        $oEmpAutoriza->update($data);

        return $oEmpAutoriza;
    }
}
