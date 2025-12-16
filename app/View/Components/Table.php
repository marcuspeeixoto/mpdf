<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\Pagination\LengthAwarePaginator;

class Table extends Component
{
    public $headers;
    public $dados;
    public $filters;
    public $actions;
    public $rota;
    public $id;
    public $abaTabela;
    public $linkPaginacao;

    /**
     * @param array $headers Lista de colunas
     * @param LengthAwarePaginator $data Resultado paginado
     * @param array $filters Campos de filtro
     * @param array $actions Ações da tabela (por linha)
     */
    public function __construct($headers, $dados, $filters = [], $actions = [],  $rota, $id = null, $abaTabela, $linkPaginacao)
    {
        $this->headers = $headers;
        $this->dados = $dados;
        $this->filters = $filters;
        $this->actions = $actions;
        $this->rota = $rota;
        $this->id = $id;
        $this->abaTabela = $abaTabela;
        $this->linkPaginacao = $linkPaginacao;
    }

    public function render()
    {
        return view('components.table');
    }
}
