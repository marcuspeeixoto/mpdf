<?php

namespace App\Repositories\Patrimonial\Licitacao;

use App\Models\CredenciamentoTermo;
use Illuminate\Support\Facades\DB;

class CredenciamentoTermoRepository
{
    public function __construct()
    {
        $this->model = new CredenciamentoTermo();
    }

    public function getAccreditationTermsBySupplierAndPeriod($numcgm, $datainicial, $datafim, $orderColumn, $instit = 1)
    {
        return $this->model::select(
            DB::raw("CONCAT(l212_numerotermo, '/', l20_anousu) as numerotermo"),
            'z01_numcgm',
            'z01_nome as fornecedor',
            DB::raw("CONCAT(TO_CHAR(l212_dtinicio, 'DD/MM/YYYY'), ' até ', TO_CHAR(l212_dtfim, 'DD/MM/YYYY')) as vigencia"),
            DB::raw("CONCAT(l20_edital, '/', l20_anousu) as processo"),
            'l20_objeto as objeto'
        )
        ->join('liclicita', 'l20_codigo', '=', 'l212_licitacao')
        ->join('cgm', 'z01_numcgm', '=', 'l212_fornecedor')
        ->when($numcgm, function ($query) use ($numcgm) {
            $query->where('z01_numcgm', $numcgm);
        })
        ->when($datainicial && $datafim, function ($query) use ($datainicial, $datafim) {
            $query->whereBetween('l212_dtfim', [$datainicial, $datafim]);
        })
        ->when($datainicial && !$datafim, function ($query) use ($datainicial) {
            $query->where('l212_dtfim', '>=', $datainicial);
        })
        ->when(!$datainicial && $datafim, function ($query) use ($datafim) {
            $query->where('l212_dtfim', '<=', $datafim);
        })
        ->when($instit, function ($query) use ($instit) {
            $query->where('l212_instit', $instit);
        })
        ->orderBy($orderColumn, 'asc')
        ->get();
    }

    public function getCgmsByFilter($q, $instit = 1)
    {
        return $this->model::select(
            'cgm.z01_numcgm as id',
            'cgm.z01_nome as name'
        )
        ->join('cgm', 'cgm.z01_numcgm', '=', 'credenciamentotermo.l212_fornecedor')
        ->where(function ($query) use ($q) {
            $query->whereRaw('LOWER(cgm.z01_nome) LIKE ?', ['%' . strtolower($q) . '%'])
                ->orWhereRaw('LOWER(cgm.z01_cgccpf) LIKE ?', ['%' . strtolower($q) . '%']);
        })
        ->where('l212_instit', $instit)
        ->orderBy('cgm.z01_nome', 'asc')
        ->limit(20)
        ->get()
        ->toArray();
    }
}
