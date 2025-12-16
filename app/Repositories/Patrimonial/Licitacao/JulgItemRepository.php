<?php

namespace App\Repositories\Patrimonial\Licitacao;

use App\Models\Patrimonial\Licitacao\Julgitem;

class JulgItemRepository
{
    /**
     * Retorna todos os registros da tabela JulgItem.
     * 
     * @return \Illuminate\Database\Eloquent\Collection Retorna todos os registros encontrados.
     */
    public function all()
    {
        return JulgItem::all();
    }

    /**
     * Encontra registros no banco de dados com base em uma coluna e condição fornecidas.
     *
     * @param string $column Nome da coluna para aplicar a condição de pesquisa.
     * @param mixed $conditions Valor da condição para a busca.
     * @return JulgItem
     */
    public function find($column, $conditions)
    {
        return JulgItem::where($column, $conditions)->get();
    }

    /**
     * Encontra um registro pelo ID ou gera uma exceção se não encontrado.
     * 
     * @param int $id Identificador único do registro.
     * @return JulgItem Retorna o registro encontrado.
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException Se o registro não for encontrado.
     */
    public function findId($id)
    {
        return JulgItem::findOrFail($id);
    }

    /**
     * Cria um novo item no banco de dados.
     *
     * @param array $dados
     * @return JulgItem
     */
    public function create(array $dados)
    {
        return JulgItem::create($dados);
    }

    /**
     * Atualiza os dados de um item existente pelo ID.
     *
     * @param int $id
     * @param array $dados
     * @return JulgItem
     */
    public function update($id, array $dados)
    {
        $julgItem = JulgItem::findOrFail($id);
        $julgItem->update($dados);
        return $julgItem;
    }

    /**
     * Exclui registros da tabela JulgItem com base na condição fornecida.
     * 
     * @param string $column Nome da coluna para aplicar a condição de exclusão.
     * @param mixed $conditions Valor da condição para identificar os registros a serem excluídos.
     * @return bool Retorna verdadeiro se a exclusão for bem-sucedida.
     */
    public function delete($column, $conditions)
    {
        $julgItem = JulgItem::where($column, $conditions);
        $julgItem->delete();
        return $julgItem;
    }

    /**
     * Busca um item de orçamento específico pelo código do item.
     *
     * @param string $codigoItemOrcamento
     * @return JulgItem|null
     */
    public function findItemBudget($codigoItemOrcamento)
    {
        return JulgItem::where('l30_orcamitem', $codigoItemOrcamento)
            ->orderBy('l30_codigo', 'desc')
            ->first();
    }

    /**
     * Busca um lote de orçamento específico pelo código do item.
     *
     * @param string $numeroloteCodigo
     * @return JulgItem|null
     */
    public function findLotBudget($numeroloteCodigo)
    {
        return JulgItem::where('l30_numerolote', $numeroloteCodigo)
            ->orderBy('l30_codigo', 'desc')
            ->first();
    }

    /**
    * Verifica se um item de orçamento recebeu lances na licitação com left join.
    * 
    * Esta função consulta o banco de dados para determinar se um item específico de orçamento
    * 
    * A consulta une três tabelas:
    *   - licitacao.julgitem: Contém informações do item de julgamento
    *   - licitacao.julgforne: Contém informações de avaliação de fornecedores
    *   - licitacao.julglances: Contém os registros de lances propriamente ditos
    * 
    * @param mixed $orcamitem Código do item de orçamento a ser verificado
    * @return \App\Models\Patrimonial\Licitacao\Julgitem|null Retorna o primeiro registro encontrado ou null se nenhum registro existir
    */
    public function hasReceivedLeftBids($orcamitem)
    {
        return JulgItem::select(
            'licitacao.julgitem.l30_codigo',
            'licitacao.julgforne.l34_codigo',
            'licitacao.julglances.l32_codigo'
        )
        ->leftJoin('licitacao.julgforne', 'licitacao.julgforne.l34_orcamitem', '=', 'licitacao.julgitem.l30_orcamitem')
        ->leftJoin('licitacao.julglances', function($join) {
            $join->on('licitacao.julglances.l32_julgitem', '=', 'licitacao.julgitem.l30_codigo')
                ->on('licitacao.julglances.l32_julgforne', '=', 'licitacao.julgforne.l34_codigo');
        })
        ->where('licitacao.julgitem.l30_orcamitem', $orcamitem)
        ->whereNotNull('licitacao.julglances.l32_lance')
        ->first();
    }

    /**	
    * Verifica se um item de orçamento recebeu lances na licitação.
    * 
    * Esta função consulta o banco de dados para determinar se um item específico de orçamento
    * 
    * A consulta une três tabelas:
    *   - licitacao.julgitem: Contém informações do item de julgamento
    *   - licitacao.julgforne: Contém informações de avaliação de fornecedores
    *   - licitacao.julglances: Contém os registros de lances propriamente ditos
    * 
    * @param mixed $orcamitem Código do item de orçamento a ser verificado
    * @return \App\Models\Patrimonial\Licitacao\Julgitem|null Retorna o primeiro registro encontrado ou null se nenhum registro existir
    */
    public function hasReceivedBids($orcamitem)
    {
        return JulgItem::select(
            'licitacao.julgitem.l30_codigo',
            'licitacao.julgforne.l34_codigo',
            'licitacao.julglances.l32_codigo'
        )
        ->join('licitacao.julgforne', 'licitacao.julgforne.l34_orcamitem', '=', 'licitacao.julgitem.l30_orcamitem')
        ->join('licitacao.julglances', function($join) {
            $join->on('licitacao.julglances.l32_julgitem', '=', 'licitacao.julgitem.l30_codigo')
                ->on('licitacao.julglances.l32_julgforne', '=', 'licitacao.julgforne.l34_codigo');
        })
        ->where('licitacao.julgitem.l30_orcamitem', $orcamitem)
        ->whereNotNull('licitacao.julglances.l32_lance')
        ->first();
    }

    /**
    * Verifica se o item de licitação recebeu lances com left join.
    * 
    * Esta função consulta o banco de dados para determinar se um item específico de licitação
    * 
    * A consulta une três tabelas:
    *   - licitacao.julgitem: Contém informações do item de licitação
    *   - licitacao.julgforne: Contém informações de avaliação de fornecedores
    *   - licitacao.julglances: Contém os registros de lances propriamente ditos
    * 
    * @return \Illuminate\Database\Eloquent\Collection Coleção de registros contendo
    */
    public function hasReceivedLeftBidsLots($numerolote)
    {
        return JulgItem::select(
            'licitacao.julgitem.l30_codigo',
            'licitacao.julgforne.l34_codigo',
            'licitacao.julglances.l32_codigo'
        )
        ->leftJoin('licitacao.julgforne', 'licitacao.julgforne.l34_orcamitem', '=', 'licitacao.julgitem.l30_orcamitem')
        ->leftJoin('licitacao.julglances', function($join) {
            $join->on('licitacao.julglances.l32_julgitem', '=', 'licitacao.julgitem.l30_codigo')
                ->on('licitacao.julglances.l32_julgforne', '=', 'licitacao.julgforne.l34_codigo');
        })
        ->where('licitacao.julgitem.l30_numerolote', $numerolote)
        ->first();
    }

    /**
    * Verifica se o item de licitação recebeu lances.
    * 
    * Esta função consulta o banco de dados para determinar se um item específico de licitação
    * 
    * A consulta une três tabelas:
    *   - licitacao.julgitem: Contém informações do item de licitação
    *   - licitacao.julgforne: Contém informações de avaliação de fornecedores
    *   - licitacao.julglances: Contém os registros de lances propriamente ditos
    * 
    * @return \Illuminate\Database\Eloquent\Collection Coleção de registros contendo
    */
    public function hasReceivedBidsLots($numerolote)
    {
        return JulgItem::select(
            'licitacao.julgitem.l30_codigo',
            'licitacao.julgforne.l34_codigo',
            'licitacao.julglances.l32_codigo',
            'licitacao.julglances.l32_lance'
        )
        ->join('licitacao.julgforne', 'licitacao.julgforne.l34_numerolote', '=', 'licitacao.julgitem.l30_numerolote')
        ->join('licitacao.julglances', function($join) {
            $join->on('licitacao.julglances.l32_julgitem', '=', 'licitacao.julgitem.l30_codigo')
                ->on('licitacao.julglances.l32_julgforne', '=', 'licitacao.julgforne.l34_codigo');
        })
        ->where('licitacao.julgitem.l30_numerolote', $numerolote)
        ->whereNotNull('licitacao.julglances.l32_lance')
        ->orderBy('licitacao.julglances.l32_lance', 'desc')
        ->first();
    }
}
