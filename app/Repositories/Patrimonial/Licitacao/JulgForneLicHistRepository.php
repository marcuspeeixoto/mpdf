<?php

namespace App\Repositories\Patrimonial\Licitacao;

use App\Models\Patrimonial\Licitacao\Julgfornelichist;

class JulgForneLicHistRepository
{
    /**
     * Retorna todos os registros da tabela JulgForneLicHist.
     * 
     * @return \Illuminate\Database\Eloquent\Collection Retorna todos os registros encontrados.
     */
    public function all()
    {
        return Julgfornelichist::all();
    }

    /**
     * Encontra registros no banco de dados com base em uma coluna e condição fornecidas.
     *
     * @param string $column Nome da coluna para aplicar a condição de pesquisa.
     * @param mixed $conditions Valor da condição para a busca.
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function find($column, $conditions)
    {
        return Julgfornelichist::where($column, $conditions)->get();
    }

    /**
     * Encontra um registro pelo ID ou gera uma exceção se não encontrado.
     * 
     * @param int $id Identificador único do registro.
     * @return JulgForneLicHist Retorna o registro encontrado.
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException Se o registro não for encontrado.
     */
    public function findId($id)
    {
        return Julgfornelichist::findOrFail($id);
    }

    /**
     * Cria um novo histórico de julgamento de fornecedor para licitação.
     *
     * @param array $dados
     * @return JulgForneLicHist
     */
    public function create(array $dados)
    {
        return Julgfornelichist::create($dados);
    }

    /**
     * Atualiza um histórico de julgamento de fornecedor para licitação existente pelo ID.
     *
     * @param int $id
     * @param array $dados
     * @return JulgForneLicHist
     */
    public function update($id, array $dados)
    {
        $julgForneLicHist = Julgfornelichist::findOrFail($id);
        $julgForneLicHist->update($dados);
        return $julgForneLicHist;
    }

    /**
     * Exclui registros da tabela JulgForneLicHist com base na condição fornecida.
     * 
     * @param string $column Nome da coluna para aplicar a condição de exclusão.
     * @param mixed $conditions Valor da condição para identificar os registros a serem excluídos.
     * @return bool Retorna verdadeiro se a exclusão for bem-sucedida.
     */
    public function delete($column, $conditions)
    {
        $julgForneLicHist = Julgfornelichist::where($column, $conditions);
        return $julgForneLicHist->delete();
    }

    /**
     * Busca históricos por ID do julgamento de fornecedor para licitação.
     *
     * @param int $julgForneLicId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function findByJulgForneLic($julgForneLicId)
    {
        return Julgfornelichist::where('l39_julgfornelic', $julgForneLicId)
            ->orderBy('l39_created_at', 'desc')
            ->get();
    }

    /**
     * Busca históricos por status.
     *
     * @param int $statusId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function findByStatus($statusId)
    {
        return Julgfornelichist::where('l39_julgfornelicstatus', $statusId)->get();
    }
}