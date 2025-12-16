<?php

namespace App\Repositories\Patrimonial\Licitacao;

use App\Models\Patrimonial\Licitacao\Julgfornelicstatus;

class JulgForneLicStatusRepository
{
    /**
     * Retorna todos os registros da tabela JulgForneLicStatus.
     * 
     * @return \Illuminate\Database\Eloquent\Collection Retorna todos os registros encontrados.
     */
    public function all()
    {
        return Julgfornelicstatus::all();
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
        return Julgfornelicstatus::where($column, $conditions)->get();
    }

    /**
     * Encontra um registro pelo ID ou gera uma exceção se não encontrado.
     * 
     * @param int $id Identificador único do registro.
     * @return JulgForneLicStatus Retorna o registro encontrado.
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException Se o registro não for encontrado.
     */
    public function findId($id)
    {
        return Julgfornelicstatus::findOrFail($id);
    }

    /**
     * Cria um novo status de fornecedor para licitação.
     *
     * @param array $dados
     * @return JulgForneLicStatus
     */
    public function create(array $dados)
    {
        return Julgfornelicstatus::create($dados);
    }

    /**
     * Atualiza um status de fornecedor para licitação existente pelo ID.
     *
     * @param int $id
     * @param array $dados
     * @return JulgForneLicStatus
     */
    public function update($id, array $dados)
    {
        $julgForneLicStatus = Julgfornelicstatus::findOrFail($id);
        $julgForneLicStatus->update($dados);
        return $julgForneLicStatus;
    }

    /**
     * Exclui registros da tabela JulgForneLicStatus com base na condição fornecida.
     * 
     * @param string $column Nome da coluna para aplicar a condição de exclusão.
     * @param mixed $conditions Valor da condição para identificar os registros a serem excluídos.
     * @return bool Retorna verdadeiro se a exclusão for bem-sucedida.
     */
    public function delete($column, $conditions)
    {
        $julgForneLicStatus = Julgfornelicstatus::where($column, $conditions);
        return $julgForneLicStatus->delete();
    }

    /**
     * Busca um status de fornecedor para licitação pelo rotulo.
     *
     * @param string $rotulo
     * @return JulgForneLicStatus|null
     */
    public function findLabel($rotulo)
    {
        return Julgfornelicstatus::where('l37_label', $rotulo)->first();
    }
}