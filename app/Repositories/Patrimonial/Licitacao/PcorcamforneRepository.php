<?php

namespace App\Repositories\Patrimonial\Licitacao;
use cl_pcorcamforne;
use App\Models\Patrimonial\Licitacao\Pcorcamforne;
use Illuminate\Support\Facades\DB;

class PcorcamforneRepository
{
    private Pcorcamforne $model;

    public function __construct()
    {
        $this->model = new Pcorcamforne();
    }

    /**
     * Retorna todos os registros da tabela Pcorcamforne.
     * 
     * @return \Illuminate\Database\Eloquent\Collection Retorna todos os registros encontrados.
     */
    public function all()
    {
        return Pcorcamforne::all();
    }

    /**
     * Encontra registros no banco de dados com base em uma coluna e condição fornecidas.
     *
     * @param string $column Nome da coluna para aplicar a condição de pesquisa.
     * @param mixed $conditions Valor da condição para a busca.
     * @return Pcorcamforne
     */
    public function find($column, $conditions)
    {
        return Pcorcamforne::where($column, $conditions)->get();
    }

    /**
     * Encontra um registro pelo ID ou gera uma exceção se não encontrado.
     * 
     * @param int $id Identificador único do registro.
     * @return Pcorcamforne Retorna o registro encontrado.
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException Se o registro não for encontrado.
     */
    public function findId($id)
    {
        return Pcorcamforne::findOrFail($id);
    }

    public function getfornecedoreslicitacao($l20_codigo)
    {
        $clpcorcamforne = new cl_pcorcamforne();
        $sql = $clpcorcamforne->queryfornecedores($l20_codigo);
        return DB::select($sql);
    }

    public function getSupplierAndTheirDataFromCgm($orcamforne)
    {
        return Pcorcamforne::where('pc21_orcamforne', $orcamforne)
            ->join('protocolo.cgm', 'protocolo.cgm.z01_numcgm', '=', 'compras.pcorcamforne.pc21_numcgm')
            ->first();
    }

    public function getSupplierAndTheirDataFromCgmAndStatus($numeroLote)
    {
        return Pcorcamforne::select(
            'compras.pcorcamforne.pc21_orcamforne',
            'licitacao.julgforne.l34_julgfornestatus',
            'licitacao.julgfornelic.l38_julgfornelicstatus',
            'protocolo.cgm.z01_cgccpf',
            'protocolo.cgm.z01_nome',
            'julglances.l32_lance'
        )
        ->join('protocolo.cgm', 'protocolo.cgm.z01_numcgm', '=', 'compras.pcorcamforne.pc21_numcgm')
        ->join('licitacao.julgitem', function($join) use ($numeroLote) {
            $join->where('licitacao.julgitem.l30_numerolote', '=', $numeroLote);
        })
        ->join('licitacao.julgforne', function($join) {
            $join->on('licitacao.julgforne.l34_orcamforne', '=', 'compras.pcorcamforne.pc21_orcamforne');
        })
        ->leftJoin('licitacao.julgfornelic', function($join) {
            $join->on('licitacao.julgfornelic.l38_orcamforne', '=', 'compras.pcorcamforne.pc21_orcamforne');
        })
        ->join('licitacao.julglances', function($join) {
            $join->on('licitacao.julglances.l32_julgitem', '=', 'licitacao.julgitem.l30_codigo')
                ->on('licitacao.julglances.l32_julgforne', '=', 'licitacao.julgforne.l34_codigo');
        })
        ->where('licitacao.julgforne.l34_numerolote', '=', $numeroLote)
        ->where(function($query) {
            $query->whereNotIn('licitacao.julgforne.l34_julgfornestatus', [4, 5])
                  ->orWhereNull('licitacao.julgforne.l34_julgfornestatus');
        })
        ->where(function($query) {
            $query->whereNotIn('licitacao.julgfornelic.l38_julgfornelicstatus', [2, 3])
                  ->orWhereNull('licitacao.julgfornelic.l38_julgfornelicstatus');
        })
        ->orderBy('julglances.l32_lance', 'asc')
        ->first();
    }
}

