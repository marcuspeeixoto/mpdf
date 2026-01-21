<?php
namespace App\Repositories\Patrimonial\Orcamento;

use App\Models\Patrimonial\Orcamento\OrcElemento;
use App\Models\Patrimonial\Orcamento\OrcParametro;
use App\Repositories\Contracts\Patrimonial\Orcamento\OrcElementoRepositoryInterface;
use Illuminate\Database\Capsule\Manager as DB;

class OrcElementoRepository implements OrcElementoRepositoryInterface{
    private OrcElemento $model;

    public function __construct()
    {
        $this->model = new OrcElemento();
    }

    public function getDadosElemento(?int $o56_codele, string $anousu):?object
    {
        return $this->model
            ->where('o56_codele', $o56_codele)
            ->where('o56_anousu', $anousu)
            ->first();
    }

    public function searchByTerm($term, $anousu){
        return $this->model
                ->select(
                    'o56_codele as id',
                    DB::raw("CONCAT(o56_codele , ' - ', substring(o56_elemento, 2,8), ' - ', o56_descr) as name")
                )
                ->where('o56_anousu', $anousu)
                ->where(function($q) use($term){
                    $q->whereRaw('o56_codele::TEXT ILIKE ?', [$term.'%'])
                        ->orWhereRaw('substring(o56_elemento, 2,8) ILIKE ?', [$term.'%'])
                        ->orWhereRaw('o56_descr::TEXT ILIKE ?', [$term.'%']);
                })
                ->limit(100)
                ->get()
                ->toArray();
    }
}
