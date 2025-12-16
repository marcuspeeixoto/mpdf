<?php

namespace App\Repositories\Financeiro\Orcamento;

use App\Models\Orcamento\OrcSuplementacaoParametro;
use Illuminate\Support\Facades\DB;

class OrcSuplementacaoParametroRepository
{
    private OrcSuplementacaoParametro $model;

    public function __construct()
    {
        $this->model = new OrcSuplementacaoParametro();
    }

    public function orcamentoAprovado(int $iAno)
    {
        return DB::table('orcamento.orcsuplementacaoparametro')->where('o134_anousu', $iAno)->where('o134_orcamentoaprovado', true)->exists();
    }

    public function pegarOrcamento(int $iAno)
    {
        return DB::table('orcamento.orcsuplementacaoparametro')->where('o134_anousu', $iAno)->get();
    }
}
