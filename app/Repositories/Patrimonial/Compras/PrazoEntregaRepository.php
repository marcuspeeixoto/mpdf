<?php

namespace App\Repositories\Patrimonial\Compras;
use App\Models\Patrimonial\Compras\PrazoEntrega;
use Illuminate\Support\Facades\DB;
use Exception;

class PrazoEntregaRepository
{
    private PrazoEntrega $model;

    public function __construct()
    {
        $this->model = new PrazoEntrega();
    }

    public function insert(array $dados): ?PrazoEntrega
    {

         $pc97_sequencial = $this->model->getNextval();
         $dados['pc97_sequencial'] = $pc97_sequencial;

         return $this->model->create($dados);
    }

    public function getprazoscadastradosAltera($ordem)
{
    $sql = "
    SELECT
        m51_codordem,
        COALESCE(m51_prazoentnovo, pc97_descricao) as pc97_descricao, -- Usa o prazo novo, se houver
        '1' as is_selected
    FROM
        matordem
    LEFT JOIN
        prazoentrega ON pc97_sequencial = m51_sequencial
    WHERE
        m51_codordem = ?

    UNION ALL

    SELECT
        NULL AS m51_codordem,
        pc97_descricao,
        '0' as is_selected
    FROM
        prazoentrega
    WHERE
        pc97_ativo = 't'
        AND pc97_descricao NOT IN (
            SELECT COALESCE(m51_prazoentnovo, pc97_descricao)
            FROM matordem
            LEFT JOIN prazoentrega ON pc97_sequencial = m51_sequencial
            WHERE m51_codordem = ?
        )
    GROUP BY pc97_descricao";

    return DB::select($sql, [$ordem, $ordem]);
}

    public function getprazosfornecedores($pc97_sequencial)
    {
        $sql = "SELECT
                pc97_sequencial,
                pc97_descricao,
                pc97_ativo
                FROM prazoentrega
                WHERE pc97_sequencial = $pc97_sequencial";

        return DB::select($sql);
    }

    public function getprazoscadastrados()
    {
        $sql = "SELECT
                pc97_sequencial,
                pc97_descricao
                FROM prazoentrega
                WHERE pc97_ativo = 't'";
        return DB::select($sql);
    }

    public function getprazosempenho($empenho)
    {
        $sql = "SELECT pc97_sequencial,
                         pc97_descricao
                        FROM empempenho
                        JOIN empempaut ON e61_numemp = e60_numemp
                        JOIN empautoriza ON e54_autori = e61_autori
                        JOIN empautitem ON e55_autori = e54_autori
                        JOIN empautitempcprocitem ON e73_autori = e55_autori
                        JOIN pcprocitem ON pc81_codprocitem = e73_pcprocitem
                        JOIN precoreferencia ON si01_processocompra = pc81_codproc
                        JOIN prazoentrega ON pc97_sequencial = si01_prazodeentrega
                        WHERE e60_numemp = $empenho
                        UNION
                        SELECT pc97_sequencial,
                               pc97_descricao
                        FROM empempenho
                        JOIN empempaut ON e61_numemp = e60_numemp
                        JOIN empautoriza ON e54_autori = e61_autori
                        JOIN liclicita ON l20_codigo = e54_codlicitacao
                        JOIN liclicitem ON l21_codliclicita = l20_codigo
                        JOIN pcprocitem ON pc81_codprocitem = l21_codpcprocitem
                        JOIN precoreferencia ON si01_processocompra = pc81_codproc
                        JOIN prazoentrega ON pc97_sequencial = si01_prazodeentrega
                        WHERE e60_numemp = $empenho
                            AND e54_codlicitacao IS NOT NULL
                        UNION
                        SELECT pc97_sequencial,
                               pc97_descricao
                        FROM empempenho
                        JOIN empempaut ON e61_numemp = e60_numemp
                        JOIN empempenhocontrato ON e100_numemp = e60_numemp
                        JOIN acordo ON ac16_sequencial = e100_acordo
                        JOIN prazoentrega ON pc97_sequencial = ac16_prazoentrega
                        WHERE e60_numemp = $empenho
                        UNION
                        SELECT pc97_sequencial,
                               pc97_descricao
                        FROM empempenho
                        JOIN empempaut ON e61_numemp = e60_numemp
                        JOIN empautoriza ON e54_autori = e61_autori
                        JOIN empautitem ON e55_autori = e54_autori
                        JOIN empautitempcprocitem ON e73_autori = e55_autori
                        JOIN pcprocitem ON pc81_codprocitem = e73_pcprocitem
                        JOIN solicitem on pc11_codigo = pc81_solicitem
                        join solicitavinculo on pc53_solicitafilho = pc11_numero
                        join solicita compilacao on compilacao.pc10_numero = pc53_solicitapai
                        join solicitem itenscompilacao on itenscompilacao.pc11_numero = compilacao.pc10_numero
                        join pcprocitem pcprocitemcompilacao on pcprocitemcompilacao.pc81_solicitem = itenscompilacao.pc11_codigo
                        JOIN precoreferencia ON si01_processocompra = pcprocitemcompilacao.pc81_codproc
                        JOIN prazoentrega ON pc97_sequencial = si01_prazodeentrega
                        WHERE e60_numemp = $empenho";
        return DB::select($sql);
    }

    public function update(array $dados):bool
    {
        return DB::table('prazoentrega')->where('pc97_sequencial',$dados['pc97_sequencial'])->update($dados);
    }

    public function delete($pc97_sequencial)
    {
        // Verifica se há vínculos
        $sqlvinc = "SELECT COUNT(*) as count FROM matordem WHERE m51_sequencial = ?";
        $vinculos = DB::select($sqlvinc, [$pc97_sequencial]);

        if ($vinculos[0]->count > 0) {
            throw new Exception('Usuário: A exclusão não poderá ser efetuada, o tipo de prazo de entrega selecionado está vinculado a ordens de compras.');
        }

        $sql = "DELETE FROM prazoentrega WHERE pc97_sequencial = ?";
        return DB::statement($sql, [$pc97_sequencial]);
    }


}




