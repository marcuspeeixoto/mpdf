<?php

namespace App\Repositories\Configuracoes;

use App\Models\Configuracoes\Dbhistandamentosolicitacao;
use Illuminate\Support\Facades\DB;

class DbhistandamentosolicitacaoRepository
{
    public function __construct()
    {
        $this->model = new Dbhistandamentosolicitacao();
    }

    public function insert($dados): Dbhistandamentosolicitacao
    {
        $dados['db150_sequencial'] = $this->model->getNextval();
        return $this->model->create($dados);
    }

    public function excluir($db150_sequencial)
    {
        $sql = "DELETE FROM configuracoes.db_histandamentosolicitacao WHERE db150_sequencial IN ($db150_sequencial)";
        return DB::statement($sql);
    }

    public function excluirByDocumento($db150_documento)
    {
        $sql = "DELETE FROM configuracoes.db_histandamentosolicitacao WHERE db150_documento IN ($db150_documento)";
        return DB::statement($sql);
    }

    public function excluirProcessoCompra($db150_documento)
    {
        $sql = "DELETE FROM configuracoes.db_histandamentosolicitacao WHERE db150_documento IN ($db150_documento)";
        return DB::statement($sql);
    }

    public function getDbhistandamentosolicitacao($solicitacoesorigem){
        $sql = "SELECT db_histandamentosolicitacao.db150_sequencial,
                   db_histandamentosolicitacao.db150_documento,
                   db_histandamentosolicitacao.db150_tipodocumento,
                   db_histandamentosolicitacao.db150_descricao,
                   db_histandamentosolicitacao.db150_usuario,
                   db_histandamentosolicitacao.db150_data,
                   db_histandamentosolicitacao.db150_hora,
                   db_histandamentosolicitacao.db150_departamento,
                   db_histandamentosolicitacao.db150_solicitacaoorigem,
                   db_histandamentosolicitacao.db150_ultimoandamento,
                   db_depart.descrdepto,
                   db_usuarios.nome
            FROM configuracoes.db_histandamentosolicitacao
            INNER JOIN solicita ON solicita.pc10_numero = db_histandamentosolicitacao.db150_solicitacaoorigem
            INNER JOIN db_depart ON db_depart.coddepto = db_histandamentosolicitacao.db150_departamento
            INNER JOIN db_usuarios ON db_usuarios.id_usuario = db_histandamentosolicitacao.db150_usuario
            WHERE db_histandamentosolicitacao.db150_solicitacaoorigem in ($solicitacoesorigem)
            ORDER BY db150_sequencial desc";

        $aAndamentos = DB::select($sql);

        return $aAndamentos;
    }

    public function getAndamentoOnDocumento($db150_documento,$db150_tipodocumento)
    {
        $sql = "SELECT *
            FROM configuracoes.db_histandamentosolicitacao
            WHERE db_histandamentosolicitacao.db150_documento = $db150_documento and db150_tipodocumento = $db150_tipodocumento
            ORDER BY db150_sequencial desc";

        $aAndamentos = DB::select($sql);

        return $aAndamentos;
    }

    public function getAndamentoOnSolicitacaoOrigem($db150_solicitacaoorigem,$db150_tipodocumento)
    {
        $sql = "SELECT *
            FROM configuracoes.db_histandamentosolicitacao
            WHERE db_histandamentosolicitacao.db150_solicitacaoorigem = $db150_solicitacaoorigem and db150_tipodocumento = $db150_tipodocumento
            ORDER BY db150_sequencial desc";

        $aAndamentos = DB::select($sql);

        return $aAndamentos;
    }

    function save(Dbhistandamentosolicitacao $data){
        $data->save();
        return $data;
    }
            
    function find(int $db150_sequencial){ 
        return $this->model
            ->where('db150_sequencial', $db150_sequencial)
            ->get()
            ->first();
    }

    function delete(Dbhistandamentosolicitacao $aData){
        $aData->delete();
    }

    public function update(int $db150_sequencial, array $data){
        $oHistorico = $this->model->findOrFail($db150_sequencial);
        $oHistorico->update($data);

        return $oHistorico;
    }

    public function getLastHistorico($pc10_numero, $depto){
        return $this->model
            ->where('db150_documento', $pc10_numero)
            ->where('db150_departamento', $depto)
            ->latest('db150_sequencial')
            ->get()
            ->first();
    }

}
