<?php

namespace App\Repositories\Patrimonial\Compras;

use App\Models\Patrimonial\Compras\Solicita;
use App\Models\Patrimonial\Compras\SolicitacaoStatus;
use cl_solicita;
use Illuminate\Support\Facades\DB;

class SolicitaRepository
{
    private Solicita $model;

    public function __construct()
    {
        $this->model = new Solicita();
    }

    function getNextVal(){
        return $this->model->getNextval();
    }

    function save(Solicita $data){
        $data->save();
        return $data;
    }

    function find(int $pc10_numero){
        return $this->model
            ->where('pc10_numero', $pc10_numero)
            ->get()
            ->first();
    }

    function delete(Solicita $aData){
        $aData->delete();
    }

    public function update(int $pc10_numero, array $data){
        $oSolicitacaoStatus = $this->model->findOrFail($pc10_numero);
        $oSolicitacaoStatus->update($data);

        return $oSolicitacaoStatus;
    }

    public function getSolicitacoesListagem(
        $pc10_solicitacaostatus,
        $offset = 1,
        $limit = 10,
        $instit = null,
        $pc10_numero = null,
        $dataInicial = null,
        $dataFim = null,
        $resumo = null,
        $departamento = null,
        $isGestor = false
    ){
        $sub = DB::table('solicitacaocompraslog')
            ->select('solicitacaocompraslog.*')
            ->join(DB::raw('(SELECT MAX(pc99_codigo) as pc99_codigo
                            FROM solicitacaocompraslog
                            GROUP BY pc99_solicita) as solicitacaolog'),
                'solicitacaolog.pc99_codigo', '=', 'solicitacaocompraslog.pc99_codigo'
            );

        $query = $this->model
            ->select([
                'pc10_numero',
                'pc10_data',
                'pc10_resumo',
                'coddepto',
                'descrdepto',
                'pc98_codigo',
                'pc98_desc',
                'db_config.codigo',
                'db_config.nomeinst',
                DB::raw('COALESCE(SUM(pc11_quant * pc11_vlrun), 0) as vlrestimado'),
                'solicitalog.pc99_codigo',
                'solicitalog.pc99_solicita',
                'solicitalog.pc99_justificativa',
            ])
            ->leftJoin('db_depart', 'db_depart.coddepto', '=', 'solicita.pc10_depto')
            ->leftJoin('db_config', 'db_config.codigo', '=', 'solicita.pc10_instit')
            ->leftJoin('solicitacaostatus', 'solicitacaostatus.pc98_codigo', '=', 'solicita.pc10_solicitacaostatus')
            ->leftJoin('solicitem', 'solicitem.pc11_numero', '=', 'solicita.pc10_numero')
            ->leftJoinSub($sub, 'solicitalog', function ($join) {
                $join->on('solicitalog.pc99_solicita', '=', 'solicita.pc10_numero');
            })
            ->leftJoin('solicitaanulada', 'solicitaanulada.pc67_solicita', '=', 'solicita.pc10_numero')
            ->groupBy(
                'solicita.pc10_numero',
                'pc10_numero',
                'pc10_data',
                'pc10_resumo',
                'coddepto',
                'descrdepto',
                'pc98_codigo',
                'pc98_desc',
                'db_config.codigo',
                'db_config.nomeinst',
                'solicitalog.pc99_codigo',
                'solicitalog.pc99_solicita',
                'solicitalog.pc99_justificativa',
            );
            
            $query->whereNull('solicitaanulada.pc67_sequencial');

            if(!empty($instit)){
                $query->where('solicita.pc10_instit', $instit);
            }

            if(!empty($pc10_numero)){
                $query->where('solicita.pc10_numero', $pc10_numero);
            }

            if(!empty($resumo)){
                $query->where('solicita.pc10_resumo', 'like', "%$resumo%");
            }

            if (!empty($dataInicial) && !empty($dataFim)) {
                $query->whereBetween('pc10_data', [$dataInicial, $dataFim]);
            } elseif (!empty($dataInicial)) {
                $query->where('pc10_data', '>=', $dataInicial);
            } elseif (!empty($dataFim)) {
                $query->where('pc10_data', '<=', $dataFim);
            }

            if(!empty($departamento)){
                $query->where('coddepto', $departamento);
            }

            if(is_array($pc10_solicitacaostatus)){
                $query->whereIn('solicita.pc10_solicitacaostatus', $pc10_solicitacaostatus);
            } else {
                $query->where('solicita.pc10_solicitacaostatus', $pc10_solicitacaostatus);
            }

            if($isGestor && in_array(2, $pc10_solicitacaostatus)){
                $subLiberado = DB::table('solicitem')
                    ->select(
                        'pc11_numero',
                        DB::raw('bool_or(pc11_liberado) as liberado')
                    )
                    ->groupBy('pc11_numero');

                $query->leftJoinSub($subLiberado, 'solicitemliberado', function ($join) {
                    $join->on('solicitemliberado.pc11_numero', '=', 'solicita.pc10_numero');
                });

                $query->where(function($q) {
                    $q->whereNull('solicitemliberado.liberado')
                      ->orWhere('solicitemliberado.liberado', true);
                });
            }

        return $query
                ->offset($offset)
                ->limit($limit)
                ->get()
                ->toArray();
    }

    public function findByCancelar($pc10_numero){
        return $this->model
            ->select(
                'pc10_numero',
                'pc10_solicitacaostatus',
                'pc98_desc',
                'pc99_solicitacaostatus_anterior',
                'pc99_solicitacaostatus_atual',
                'pc10_instit',
                'pc10_depto'
            )
            ->leftJoin('solicitacaostatus', 'solicitacaostatus.pc98_codigo', '=', 'solicita.pc10_solicitacaostatus')
            ->leftJoinSub(
                DB::table('solicitacaocompraslog')
                    ->where('pc99_solicita', $pc10_numero)
                    ->orderByDesc('pc99_codigo')
                    ->limit(1),
                'solicitalog',
                'solicitalog.pc99_solicita',
                '=',
                'solicita.pc10_numero'
            )
            ->where('pc10_numero', $pc10_numero)
            ->first();
    }

    public function getSolicitacoesListagemDotacoes(
        $pc10_solicitacaostatus,
        $offset = 1,
        $limit = 10,
        $instit = null,
        $pc10_numero = null,
        $dataInicial = null,
        $dataFim = null,
        $resumo = null,
        $departamento = null
    ){
        $sub = DB::table('solicitacaocompraslog')
            ->select('solicitacaocompraslog.*')
            ->join(DB::raw('(SELECT MAX(pc99_codigo) as pc99_codigo
                            FROM solicitacaocompraslog
                            GROUP BY pc99_solicita) as solicitacaolog'),
                'solicitacaolog.pc99_codigo', '=', 'solicitacaocompraslog.pc99_codigo'
            );

        $query = $this->model
            ->select([
                'pc10_numero',
                'pc10_data',
                'pc10_resumo',
                'coddepto',
                'descrdepto',
                'pc98_codigo',
                'pc98_desc',
                'db_config.codigo',
                'db_config.nomeinst',
                DB::raw('COALESCE(SUM(pc13_valor), 0) as vlrestimado'),
                'solicitalog.pc99_codigo',
                'solicitalog.pc99_solicita',
                'solicitalog.pc99_justificativa'
            ])
            ->leftJoin('db_depart', 'db_depart.coddepto', '=', 'solicita.pc10_depto')
            ->leftJoin('db_config', 'db_config.codigo', '=', 'solicita.pc10_instit')
            ->leftJoin('solicitacaostatus', 'solicitacaostatus.pc98_codigo', '=', 'solicita.pc10_solicitacaostatus')
            ->leftJoin('solicitem', 'solicitem.pc11_numero', '=', 'solicita.pc10_numero')
            ->leftJoin('solicitemele', 'pc18_solicitem', '=', 'pc11_codigo')
            ->leftJoin('pcdotac', 'pc13_codigo', '=', 'pc11_codigo')
            ->leftJoin('orcdotacao', function($join){
                $join->on('o58_anousu', '=', 'pc13_anousu')
                    ->on('o58_coddot', '=', 'pc13_coddot');
            })
            ->leftJoin('orcelemento', function($join){
                $join->on('o56_codele', '=', 'o58_codele')
                    ->on('o56_anousu', '=', 'o58_anousu');
            })
            ->leftJoin('orcprojativ', function($join){
                $join->on('o55_anousu', '=', 'o58_anousu')
                    ->on('o55_projativ', '=', 'o58_projativ');
            })
            ->leftJoinSub($sub, 'solicitalog', function ($join) {
                $join->on('solicitalog.pc99_solicita', '=', 'solicita.pc10_numero');
            })
            ->leftJoin('solicitaanulada', 'solicitaanulada.pc67_solicita', '=', 'solicita.pc10_numero')
            ->groupBy(
                'solicita.pc10_numero',
                'pc10_numero',
                'pc10_data',
                'pc10_resumo',
                'coddepto',
                'descrdepto',
                'pc98_codigo',
                'pc98_desc',
                'db_config.codigo',
                'db_config.nomeinst',
                'solicitalog.pc99_codigo',
                'solicitalog.pc99_solicita',
                'solicitalog.pc99_justificativa'
            );
            
            $query->whereNull('solicitaanulada.pc67_sequencial');

            if(!empty($instit)){
                $query->where('solicita.pc10_instit', $instit);
            }

            if(!empty($pc10_numero)){
                $query->where('solicita.pc10_numero', $pc10_numero);
            }

            if(!empty($resumo)){
                $query->where('solicita.pc10_resumo', 'like', "%$resumo%");
            }

            if (!empty($dataInicial) && !empty($dataFim)) {
                $query->whereBetween('pc10_data', [$dataInicial, $dataFim]);
            } elseif (!empty($dataInicial)) {
                $query->where('pc10_data', '>=', $dataInicial);
            } elseif (!empty($dataFim)) {
                $query->where('pc10_data', '<=', $dataFim);
            }

            if(!empty($departamento)){
                $query->where('coddepto', $departamento);
            }

            if(is_array($pc10_solicitacaostatus)){
                $query->whereIn('solicita.pc10_solicitacaostatus', $pc10_solicitacaostatus);
            } else {
                $query->where('solicita.pc10_solicitacaostatus', $pc10_solicitacaostatus);
            }

        return $query
                ->offset($offset)
                ->limit($limit)
                ->get()
                ->toArray();
    }

    function isSolicitacaoTipoNormal($pc10_numero){
        return $this->model
            ->where('pc10_numero', $pc10_numero)
            ->where('pc10_solicitacaotipo', 1)
            ->exists();
    }

    public function getSolicitaOnPcproc(int $iCodProc)
    {
        $clSolicita = new cl_solicita();
        $sql = $clSolicita->sql_query_processo_orcamento('pc10_numero',null,'pcproc.pc80_codproc = '.$iCodProc);
        $aSolicitacao = DB::select($sql);

        return $aSolicitacao[0];
    }

    public function getSolicitaOnLicitacao(int $iLicitacao)
    {
        $clSolicita = new cl_solicita();
        $sql = $clSolicita->getlicitacao(null,'distinct EXTRACT(YEAR FROM l20_datacria) AS exercicioabertura,EXTRACT(YEAR FROM l20_dataaber) AS exercicioedital, pc10_numero,l03_descr,l20_numero,l20_anousu',null,'liclicita.l20_codigo = '.$iLicitacao);
        $aSolicitacao = DB::select($sql);

        return $aSolicitacao[0];
    }

    public function getSolicitaOnContrato(int $iContrato)
    {
        $clSolicita = new cl_solicita();
        $sql = $clSolicita->getcontrato('ac16_numero,ac16_anousu,pc10_numero',$iContrato);
        $aSolicitacao = DB::select($sql);

        return $aSolicitacao[0];
    }

    public function getSolicitaAllOnContrato(int $iContrato)
    {
        $clSolicita = new cl_solicita();
        $sql = $clSolicita->getcontrato('ac16_numero,ac16_anousu,pc10_numero',$iContrato);
        $aSolicitacao = DB::select($sql);

        return $aSolicitacao;
    }

    public function getSolicitacao($pc10_numero)
    {
        $clSolicita = new cl_solicita();
        $sql = $clSolicita->sql_query($pc10_numero);
        $aSolicitacao = DB::select($sql);

        return $aSolicitacao[0];
    }

    public function getCompilacao($pc10_numero)
    {
        $sql = "SELECT pc10_numero
                    FROM solicitavinculo
                    JOIN solicita ON pc10_numero = pc53_solicitafilho
                    WHERE pc53_solicitapai IN
                            (SELECT pc53_solicitapai
                             FROM solicitavinculo
                             WHERE pc53_solicitafilho = $pc10_numero)
                        AND pc10_solicitacaotipo = 6";
        $aSolicitacao = DB::select($sql);

        return $aSolicitacao[0];
    }

    public function getSolicitaVinculo($pc10_numero)
    {
        $sql = "select pc53_solicitafilho from solicitavinculo where pc53_solicitapai = $pc10_numero";
        $aSolicitacao = DB::select($sql);

        return $aSolicitacao;
    }

}
