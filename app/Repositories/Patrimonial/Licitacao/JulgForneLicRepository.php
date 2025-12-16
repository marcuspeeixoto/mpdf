<?php

namespace App\Repositories\Patrimonial\Licitacao;

use App\Models\Patrimonial\Licitacao\Julgfornelic;

class JulgForneLicRepository
{
    /**
     * Retorna todos os registros da tabela JulgForneLic.
     * 
     * @return \Illuminate\Database\Eloquent\Collection Retorna todos os registros encontrados.
     */
    public function all()
    {
        return Julgfornelic::all();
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
        return Julgfornelic::where($column, $conditions)->get();
    }

    /**
     * Encontra um registro pelo ID ou gera uma exceção se não encontrado.
     * 
     * @param int $id Identificador único do registro.
     * @return JulgForneLic Retorna o registro encontrado.
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException Se o registro não for encontrado.
     */
    public function findId($id)
    {
        return Julgfornelic::findOrFail($id);
    }

    /**
     * Cria um novo julgamento de fornecedor para licitação.
     *
     * @param array $dados
     * @return JulgForneLic
     */
    public function create(array $dados)
    {
        return Julgfornelic::create($dados);
    }

    /**
     * Atualiza um julgamento de fornecedor para licitação existente pelo ID.
     *
     * @param int $id
     * @param array $dados
     * @return JulgForneLic
     */
    public function update($id, array $dados)
    {
        $julgForneLic = Julgfornelic::findOrFail($id);
        $julgForneLic->update($dados);
        return $julgForneLic;
    }

    /**
     * Exclui registros da tabela JulgForneLic com base na condição fornecida.
     * 
     * @param string $column Nome da coluna para aplicar a condição de exclusão.
     * @param mixed $conditions Valor da condição para identificar os registros a serem excluídos.
     * @return bool Retorna verdadeiro se a exclusão for bem-sucedida.
     */
    public function delete($column, $conditions)
    {
        $julgForneLic = Julgfornelic::where($column, $conditions);
        return $julgForneLic->delete();
    }

    /**
     * Busca julgamentos de fornecedor por ID da licitação.
     *
     * @param int $licLicitaId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function findByLicLicita($licLicitaId)
    {
        return Julgfornelic::where('l38_liclicita', $licLicitaId)->get();
    }

    /**
     * Busca julgamentos de fornecedor por ID da licitação.
     *
     * @param int $licLicitaId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function findByLicLicitaSupplier($liclicita, $pcorcamforne)
    {
        return Julgfornelic::where(['l38_liclicita' => $liclicita, 'l38_orcamforne' => $pcorcamforne])->first();
    }

    /**
     * Busca julgamentos de fornecedor por status.
     *
     * @param int $statusId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function findByStatus($statusId)
    {
        return Julgfornelic::where('l38_julgfornelicstatus', $statusId)->get();
    }
}