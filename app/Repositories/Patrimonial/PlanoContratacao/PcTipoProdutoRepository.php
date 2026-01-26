<?php
namespace App\Repositories\Patrimonial\PlanoContratacao;

use App\Models\Patrimonial\Compras\PcTipoProduto;
use App\Repositories\Contracts\Patrimonial\PlanoDeContratacao\PcTipoProdutoRepositoryInterface;

class PcTipoProdutoRepository implements PcTipoProdutoRepositoryInterface{
    private PcTipoProduto $model;

    public function __construct()
    {
        $this->model = new PcTipoProduto();
    }

    public function getDados()
    {
        $result = $this->model
            ->orderby('mpc05_pcdesc', 'asc')
            ->get()
            ->toArray();

        return $result;
    }

    public function getTipos(){
        return $this->model
            ->select('mpc05_codigo', 'mpc05_pcdesc')
            ->orderby('mpc05_codigo', 'asc')
            ->pluck('mpc05_pcdesc', 'mpc05_codigo')
            ->toArray();
    }

}
