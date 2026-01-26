<?php

namespace App\Repositories\Financeiro\Contabilidade;

use App\DTOs\Financeiro\Contabilidade\ConlancamDTO;
use App\Models\Financeiro\Contabilidade\Conlancam;
use App\Repositories\Financeiro\Contabilidade\ConlancamRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Query\Builder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

class ConlancamRepository implements ConlancamRepositoryInterface
{
    private Conlancam $model;

    public function __construct()
    {
        $this->model = new Conlancam;
    }

    public function inserir(array $dados): object
    {
        $dto = ConlancamDTO::fromArray($dados);

        $this->model->save($dto->toArray());

        return ConlancamDTO::retorno($this->model->toArray())->toArray();
    }

    public function inserirEmTransaction(array $dados): object
    {
        $dto = ConlancamDTO::fromArray($dados);
        $sTabela = $this->model->getTable();
        
        if($this->model->hasSequence){
            $sChave = $this->model->getKeyName();
            $dto->{$sChave} = $this->model->getNextVal();            
        }

        $lInsert = DB::table($sTabela)->insert($dto->toArray());

        if ($lInsert) {
            $retorno = DB::table($sTabela)->where($dto->toArray())->get()->toArray();
        } else {
            throw new \Exception("Erro ao inserir registro.");
        }
        
        return ConlancamDTO::retorno((array)$retorno[0]);
    }

    public function editar(int $sequencial, array $dados): bool
    {
        return DB::table('conlancam')->where('c70_codlan',$sequencial)->update($dados);
    }

    public function excluir(int $sequencial): bool
    {
        return DB::table('conlancam')->where('c70_codlan',$sequencial)->delete();
    }

    public function excluirPorRegistro(array $dados): int
    {
        $dto = ConlancamDTO::fromArray((array) $dados);        

        return DB::table($this->model->getTable())->where($dto->toArray())->delete();
    }

    /**
     * Método para procurar registros na tabela a partir de parametros:
     * aCampos    - Array de campos de select. Ex: ['coluna1', 'coluna2']
     * aWhere     - Array de condições. Ex: [['coluna1', '=', valor1], ['coluna2', '=', valor2]]
     * aOrdem     - Array para Ordenação. Ex: ['coluna1', 'coluna2']
     * aJoins     - Array com joins a serem realizados na consulta gerados com o Helper MontaJoins.
     * isDistinct - Flag para resultados distinct
     * iSequencial - Sequencial do registro para consulta direta 
     */
    private function buscar(array $aCampos = [], array $aWhere = [], array $aOrdem = [], array $aJoins = [], ?bool $isDistinct = false, ?int $iSequencial = null): Builder
    {
        $query = DB::table('conlancam');

        if (!empty($aCampos)) {
            $query->select($aCampos);
        } else {
            $query->select('*');
        }

        if ($isDistinct) $query->distinct(); 

        if (!empty($aJoins)) {            
            foreach ($aJoins as $join) {
                $query->{$join['type'] . 'Join'}($join['table'], function (JoinClause $joinClause) use ($join) {
                    foreach ($join['ons'] as $on) {
                        [$first, $operator, $second] = $on;
                        $joinClause->on($first, $operator, $second);
                    }
                });
            }            
        }

        if (!empty($aWhere)) {
            foreach ($aWhere as $condicao) {
                if (count($condicao) === 2 && in_array('raw', $condicao)) {
                    $query->whereRaw($condicao[1]);
                } else if (count($condicao) === 3){
                    $query->where(...$condicao);
                }
            }
        } elseif ($iSequencial !== null) {
            $query->where('conlancam.c70_codlan', $iSequencial);
        }

        if (!empty($aOrdem)) {           
            foreach ($aOrdem as $campo) {
                $query->orderBy(...$campo);
            }
        }

        return $query;
    }

    public function buscarDataMaisAntigaEntreLancamentos(string $sLancamentos): array
    {
        $aCampos = [
            DB::raw('min(c70_data) as data')
        ];

        $aWhere = [
            ['raw', "c70_codlan in ({$sLancamentos})"]
        ];

        return $this->buscar($aCampos, $aWhere)->get()->toArray();
    }

    public function verificarLancamentosParaExclusao(string $sLancamentosPagamento, array $aPagamentos): array
    {
        return DB::table('conlancam as cl')
        ->join('conlancampag as clp', 'cl.c70_codlan', '=', 'clp.c82_codlan')
        ->join('conlancamdoc', 'cl.c70_codlan', '=', 'conlancamdoc.c71_codlan')
        ->join('conhistdoc', 'conlancamdoc.c71_coddoc', '=', 'conhistdoc.c53_coddoc')
        ->join(DB::raw("(
            select
                conlancam.c70_valor,
                conlancampag.c82_reduz,
                empagemov.e81_codmov,
                empagemov.e81_valor,
                empagemov.e81_cancelado
            from conlancam
            join conlancampag on conlancam.c70_codlan = conlancampag.c82_codlan
            join conlancamdoc on conlancam.c70_codlan = conlancamdoc.c71_codlan
            join conhistdoc on conlancamdoc.c71_coddoc = conhistdoc.c53_coddoc
            join conlancamcorgrupocorrente on conlancam.c70_codlan = conlancamcorgrupocorrente.c23_conlancam
            join corgrupocorrente on conlancamcorgrupocorrente.c23_corgrupocorrente = corgrupocorrente.k105_sequencial
            left join corempagemov on 
                (corempagemov.k12_id, corempagemov.k12_data, corempagemov.k12_autent) = 
                (corgrupocorrente.k105_id, corgrupocorrente.k105_data, corgrupocorrente.k105_autent)
            left join empagemov on corempagemov.k12_codmov = empagemov.e81_codmov
            where empagemov.e81_codmov is not null
            and conlancam.c70_codlan not in ({$sLancamentosPagamento})
        ) as sub"), function ($join) {
            $join->on('clp.c82_reduz', '=', 'sub.c82_reduz')
                ->whereNotNull('sub.e81_cancelado');
        })
        ->whereIn('cl.c70_codlan', $aPagamentos)
        ->whereRaw('((cl.c70_valor + sub.c70_valor)::numeric = sub.e81_valor)')
        ->select(DB::raw(1))
        ->get()
        ->toArray();
    }

    public function excluirPagamento(string $sPagamentos, string $c80_codlan, int $iAnoUsu): array
    {
        try{
            DB::statement('SELECT fc_startsession()');
            
            // Cria tabela temporária w_chaves_pgto
            DB::statement("
                CREATE TEMPORARY TABLE w_chaves_pgto AS
                SELECT 
                    coremp.k12_id AS id,
                    coremp.k12_data AS data,
                    coremp.k12_autent AS autent,
                    coremp.k12_codord as op,
                    coremp.k12_empen as emp,
                    c82_reduz as conta,
                    c53_tipo as tipo,
                    corempagemov.k12_codmov,
                    c70_valor, c70_codlan, e81_valor, e81_cancelado
                FROM conlancam
                JOIN conlancampag ON c70_codlan = c82_codlan
                JOIN conlancamdoc ON c70_codlan = c71_codlan
                JOIN conhistdoc ON c71_coddoc = c53_coddoc
                JOIN conlancamcorgrupocorrente ON c70_codlan = c23_conlancam
                JOIN corgrupocorrente ON c23_corgrupocorrente = k105_sequencial
                LEFT JOIN corempagemov ON (corempagemov.k12_id, corempagemov.k12_data, corempagemov.k12_autent) = (k105_id, k105_data, k105_autent)
                LEFT JOIN coremp ON (corgrupocorrente.k105_id, corgrupocorrente.k105_data, corgrupocorrente.k105_autent) = (coremp.k12_id, coremp.k12_data, coremp.k12_autent)
                LEFT JOIN empagemov ON k12_codmov = e81_codmov  
                WHERE 
                c70_codlan IN ({$c80_codlan})
            ");  
            
            DB::statement("
                CREATE TEMPORARY TABLE w_lancam_retencao AS
                WITH cte_soma_retencoes AS (
                    SELECT
                        r.e27_empagemov,
                        SUM(r2.e23_valorretencao)::numeric AS soma_retencao
                    FROM
                        empenho.retencaoreceitas r2
                    JOIN empenho.retencaoempagemov r ON
                        r.e27_retencaoreceitas = r2.e23_sequencial
                    WHERE
                        r.e27_empagemov IN (SELECT k12_codmov FROM w_chaves_pgto WHERE k12_codmov IS NOT NULL )
                        and e23_recolhido is true
                    GROUP BY
                        r.e27_empagemov),
                cte_mov_retencao AS (
                        SELECT
                            csr.e27_empagemov
                        FROM
                            cte_soma_retencoes csr
                        JOIN w_chaves_pgto wcp ON csr.e27_empagemov = k12_codmov
                        WHERE
                            csr.soma_retencao = wcp.c70_valor)
                SELECT
                    c1.c86_conlancam as lancam,
                    r.e23_sequencial as retencao,
                    c.k105_id as id,
                    c.k105_autent as autent,
                    c.k105_data as data
                FROM
                    empenho.retencaoreceitas r
                JOIN empenho.retencaoempagemov r2 ON
                    r2.e27_retencaoreceitas = r.e23_sequencial
                JOIN empenho.empagemov e ON e.e81_codmov = r2.e27_empagemov
                JOIN empenho.retencaocorgrupocorrente r3 on r3.e47_retencaoreceita = r.e23_sequencial
                JOIN caixa.corgrupocorrente c on c.k105_sequencial = r3.e47_corgrupocorrente 
                join contabilidade.conlancamcorrente c1 on c1.c86_autent = c.k105_autent and c1.c86_data = c.k105_data and  c1.c86_id = c.k105_id 
                WHERE
                   r2.e27_empagemov IN (SELECT e27_empagemov FROM cte_mov_retencao);
            ");

        $queryRetencoes = DB::table('retencaoempagemov')
            ->leftJoin('retencaoreceitas', 'e27_retencaoreceitas', '=', 'e23_sequencial')
            ->select(
                'e27_empagemov',
                'e23_ativo',
                DB::raw('round(SUM(e23_valorretencao), 2) AS valor_retencao')
            )
            ->groupBy('e27_empagemov', 'e23_ativo');

        $resultadoPagamento = DB::table('w_chaves_pgto')
            ->leftJoinSub($queryRetencoes, 'x', function ($join) {
                $join->on('x.e27_empagemov', '=', 'k12_codmov');
            })
            ->leftJoin('empagemovforma', 'k12_codmov', '=', 'e97_codmov')
            ->select(
                'k12_codmov as movimento',
                'e97_codmov as configurado',
                DB::raw('round(SUM(c70_valor), 2) as valor_excluido'),
                'e81_valor as valor_mov',
                DB::raw('
                    case 
                        when 
                            e81_cancelado is null 
                            and round(SUM(c70_valor), 2) = x.valor_retencao 
                            and e23_ativo is false
                        then now()
                        else e81_cancelado
                    end as estorno
                ')
            )
            ->distinct()
            ->where('tipo', 30)
            ->whereNotNull('k12_codmov')
            ->groupBy(
                'k12_codmov',
                'e81_valor',
                'e81_cancelado',
                'valor_retencao',
                'x.e23_ativo',
                'e97_codmov'
            )
            ->get()->toArray();

            $resultadoEstorno = DB::select("
                WITH base AS (
                  SELECT
                    id,
                    data,
                    autent,
                    op,
                    emp,
                    conta,
                    tipo,
                    k12_codmov,
                    c70_valor,
                    c70_codlan,
                    case 
                        when c.c72_complem like 'Referente a % no valor % da Nota %' then true
                        else false
                    end as retencao
                    from w_chaves_pgto wp
                    left join contabilidade.conlancamcompl c on c.c72_codlan = wp.c70_codlan
                                ),
                pag_principal AS (
                    SELECT
                        conta, emp, data, op,
                        SUM(c70_valor)::numeric AS valor_pag_principal
                    FROM base
                    WHERE tipo = 30
                    AND retencao = false
                    GROUP BY conta, emp, data, op
                ),
                estornos AS (
                    SELECT 
                        conta, emp, data, op,
                        SUM(c70_valor)::numeric AS valor_estornos
                    FROM base
                    WHERE tipo = 31
                    GROUP BY conta, emp, data, op
                ),
                retencao_agregada AS (
                    SELECT
                        e.conta, e.emp, e.data, e.op,
                        GREATEST(e.valor_estornos - p.valor_pag_principal, 0)::numeric AS valor_estorno_retencao
                    FROM estornos e
                    JOIN pag_principal p USING (conta, emp, data, op)
                ),
                principal_restante AS (
                    SELECT
                        e.conta, e.emp, e.data, e.op,
                        LEAST(e.valor_estornos, p.valor_pag_principal) AS valor_estorno_principal
                    FROM estornos e
                    left JOIN pag_principal p USING (conta, emp, data, op)
                )
                SELECT conta, emp, data, op, valor_estorno_retencao AS c70_valor
                FROM retencao_agregada
                WHERE valor_estorno_retencao > 0
                UNION ALL
                SELECT conta, emp, data, op, valor_estorno_principal AS c70_valor
                FROM principal_restante
                WHERE valor_estorno_principal > 0
                ORDER BY conta, emp, data, op, c70_valor;"
            );

            $aMovimentos = array_merge($resultadoPagamento, $resultadoEstorno);

            if ($sPagamentos !== "") {

                DB::statement("
                    CREATE TEMPORARY TABLE w_pgto AS
                    SELECT 
                        coremp.k12_codord as op,
                        coremp.k12_empen as emp,
                        c70_valor
                    FROM conlancam
                    JOIN conlancampag ON c70_codlan = c82_codlan
                    JOIN conlancamdoc ON c70_codlan = c71_codlan
                    JOIN conhistdoc ON c71_coddoc = c53_coddoc
                    JOIN conlancamcorgrupocorrente ON c70_codlan = c23_conlancam
                    JOIN corgrupocorrente ON c23_corgrupocorrente = k105_sequencial
                    LEFT JOIN corempagemov ON (corempagemov.k12_id, corempagemov.k12_data, corempagemov.k12_autent) = (k105_id, k105_data, k105_autent)
                    LEFT JOIN coremp ON (corgrupocorrente.k105_id, corgrupocorrente.k105_data, corgrupocorrente.k105_autent) = (coremp.k12_id, coremp.k12_data, coremp.k12_autent)
                    LEFT JOIN empagemov ON k12_codmov = e81_codmov  
                    WHERE 
                    c70_codlan IN ({$sPagamentos})
                ");

                // Cria saldo_ctas_pgto
                DB::statement("
                    CREATE TEMP TABLE saldo_ctas_pgto ON COMMIT DROP AS
                    SELECT DISTINCT conplanoexesaldo.*, deb.c69_data
                    FROM conplanoexesaldo
                    JOIN conlancamval deb ON (deb.c69_debito, deb.c69_anousu, EXTRACT(MONTH FROM deb.c69_data)::integer) = (c68_reduz, c68_anousu, c68_mes)
                    WHERE deb.c69_codlan IN ({$sPagamentos})
                    UNION ALL
                    SELECT DISTINCT conplanoexesaldo.*, cred.c69_data
                    FROM conplanoexesaldo
                    JOIN conlancamval cred ON (cred.c69_credito, cred.c69_anousu, EXTRACT(MONTH FROM cred.c69_data)::integer) = (c68_reduz, c68_anousu, c68_mes)
                    WHERE cred.c69_codlan IN ({$sPagamentos})
                ");

            }
            // Cria tabela temporária w_lancamento_pgto
            DB::statement("
                CREATE TEMPORARY TABLE w_lancamento_pgto ON COMMIT DROP AS
                SELECT c70_codlan AS lancam
                FROM conlancam
                WHERE c70_codlan IN (SELECT c70_codlan FROM w_chaves_pgto)
            ");
            
            DB::statement("
                INSERT INTO w_lancamento_pgto 
                SELECT c70_codlan AS lancam
                FROM conlancam
                WHERE c70_codlan IN (SELECT lancam FROM w_lancam_retencao)
            ");
            // Array de tabelas a deletar usando whereIn
            $tablesDeleteByLancam = [
                'conlancamemp' => 'c75_codlan',
                'conlancambol' => 'c77_codlan',
                'conlancamcgm' => 'c76_codlan',
                'conlancamdig' => 'c78_codlan',
                'conlancamdoc' => 'c71_codlan',
                'conlancamdot' => 'c73_codlan',
                'conlancamord' => 'c80_codlan',
                'conlancamrec' => 'c74_codlan',
                'conlancamcompl' => 'c72_codlan',
                'conlancamele' => 'c67_codlan',
                'conlancamnota' => 'c66_codlan',
                'conlancampag' => 'c82_codlan',
                'conlancamcorrente' => 'c86_conlancam',
                'conlancamconcarpeculiar' => 'c08_codlan',
                'conlancamcorgrupocorrente' => 'c23_conlancam',
                'pagordemdescontolanc' => 'e33_conlancam',
                'conlancammatestoqueinimei' => 'c103_conlancam',
                'conlancaminstit' => 'c02_codlan',
                'conlancamordem' => 'c03_codlan',
                'conlancambem' => 'c110_codlan',
                'conlancamaberturaexercicioorcamento' => 'c105_codlan',
                'conlancamslip' => 'c84_conlancam',
                'conlancamacordo' => 'c87_codlan',
                'conlancaminscrestosapagaremliquidacao' => 'c210_codlan',
                'conlancaminscrestosapagarnaoprocessados' => 'c108_codlan',
            ];
            
            foreach ($tablesDeleteByLancam as $table => $column) {
                DB::table($table)
                ->whereIn($column, function ($query) {
                    $query->select('lancam')->from('w_lancamento_pgto');
                })
                ->delete();
            }

            //Deletar conlancamlr
            DB::table('conlancamlr')
                ->whereIn('c81_sequen', function ($query) {
                    $query->select('c69_sequen')
                    ->from('conlancamval')
                    ->whereIn('c69_codlan', function ($query) {
                        $query->select('lancam')->from('w_lancamento_pgto');
                    });
                })
                ->delete();

            //Deletar contacorrentedetalheconlancamval
            DB::table('contacorrentedetalheconlancamval')
                ->whereIn('c28_conlancamval', function ($query) {
                    $query->select('c69_sequen')
                    ->from('conlancamval')
                    ->whereIn('c69_codlan', function ($query) {
                        $query->select('lancam')->from('w_lancamento_pgto');
                    });
                })
                ->delete();

            //Deletar conlancamval
            DB::table('conlancamval')
                ->whereIn('c69_codlan', function ($query) {
                    $query->select('lancam')->from('w_lancamento_pgto');
                })
                ->delete();

            // Deletar conlancam
            DB::table('conlancam')
                ->whereIn('c70_codlan', function ($query) {
                    $query->select('lancam')->from('w_lancamento_pgto');
                })
                ->delete();
            
            DB::table('retencaocorgrupocorrente')
                ->whereIn('e47_retencaoreceita', function ($query) {
                    $query->select('retencao')->from('w_lancam_retencao');
                })
                ->delete();

            DB::statement("
                INSERT INTO w_chaves_pgto 
                SELECT id, data::date, autent FROM w_lancam_retencao
            ");

            // Deletar dados usando w_chaves_pgto
            $tablesDeleteByAuth = [
                'corconf' => ['k12_id', 'k12_data', 'k12_autent'],
                'corlanc' => ['k12_id', 'k12_data', 'k12_autent'],
                'corempagemov' => ['k12_id', 'k12_data', 'k12_autent'],
                'coremp' => ['k12_id', 'k12_data', 'k12_autent'],
                'cornump' => ['k12_id', 'k12_data', 'k12_autent'],
                'corgrupocorrente' => ['k105_id', 'k105_data', 'k105_autent'],
                'corautent' => ['k12_id', 'k12_data', 'k12_autent'],
                'corhist' => ['k12_id', 'k12_data', 'k12_autent'],
                'corrente' => ['k12_id', 'k12_data', 'k12_autent'],
            ];
            
            foreach ($tablesDeleteByAuth as $table => $cols) {
                DB::statement("
                    DELETE FROM {$table}
                    USING w_chaves_pgto
                    WHERE $cols[0] = id
                    AND $cols[1] = data
                    AND $cols[2] = autent
                ");
            }
            if ($sPagamentos !== "") {
                // Deletar conplanoexesaldo usando tabela saldo_ctas_pgto
                DB::statement("
                    DELETE FROM conplanoexesaldo
                    USING saldo_ctas_pgto
                    WHERE (saldo_ctas_pgto.c68_reduz, saldo_ctas_pgto.c68_anousu, saldo_ctas_pgto.c68_mes) = (conplanoexesaldo.c68_reduz, conplanoexesaldo.c68_anousu, conplanoexesaldo.c68_mes)
                ");

                // Atualizar saldos de conta
                DB::statement("
                    CREATE TEMP TABLE landeb ON COMMIT DROP AS
                    SELECT 
                        c69_anousu,
                        c69_debito,
                        to_char(conlancamval.c69_data, 'MM')::integer AS mes,
                        SUM(ROUND(c69_valor, 2)) AS debito,
                        0::float8 AS credito
                    FROM conlancamval
                    JOIN saldo_ctas_pgto ON (saldo_ctas_pgto.c68_reduz, saldo_ctas_pgto.c68_anousu, EXTRACT (MONTH FROM saldo_ctas_pgto.c69_data)) = (conlancamval.c69_debito, conlancamval.c69_anousu, EXTRACT (MONTH FROM conlancamval.c69_data))
                    WHERE c69_anousu = ?
                    GROUP BY c69_anousu, c69_debito, to_char(conlancamval.c69_data, 'MM')::integer
                ", [$iAnoUsu]);
                
                DB::statement("
                    CREATE TEMP TABLE lancre ON COMMIT DROP AS
                    SELECT 
                        c69_anousu,
                        c69_credito,
                        to_char(conlancamval.c69_data, 'MM')::integer AS mes,
                        0::float8 AS debito,
                        SUM(ROUND(c69_valor, 2)) AS credito
                    FROM conlancamval
                    JOIN saldo_ctas_pgto ON (saldo_ctas_pgto.c68_reduz, saldo_ctas_pgto.c68_anousu, EXTRACT (MONTH FROM saldo_ctas_pgto.c69_data)) = (conlancamval.c69_credito, conlancamval.c69_anousu, EXTRACT (MONTH FROM conlancamval.c69_data))
                    WHERE c69_anousu = ?
                    GROUP BY c69_anousu, c69_credito, to_char(conlancamval.c69_data, 'MM')::integer
                ", [$iAnoUsu]);
                
                // Insere novos saldos
                DB::statement("
                    INSERT INTO conplanoexesaldo
                    SELECT * FROM landeb
                    WHERE c69_anousu = ?
                ", [$iAnoUsu]);
                
                DB::statement("
                    UPDATE conplanoexesaldo
                    SET c68_credito = lancre.credito
                    FROM lancre
                    WHERE conplanoexesaldo.c68_anousu = lancre.c69_anousu
                    AND conplanoexesaldo.c68_reduz = lancre.c69_credito
                    AND conplanoexesaldo.c68_mes = lancre.mes
                    AND conplanoexesaldo.c68_anousu = ?
                ", [$iAnoUsu]);

                // Atualizar outras tabelas
                DB::statement("
                    UPDATE empelemento
                    SET e64_vlrpag = e64_vlrpag - (SELECT SUM(c70_valor) FROM w_pgto)
                    WHERE e64_numemp = (SELECT DISTINCT emp FROM w_pgto)
                ");
                
                DB::statement("
                    UPDATE empempenho
                    SET e60_vlrpag = e60_vlrpag - (SELECT SUM(c70_valor) FROM w_pgto)
                    WHERE e60_numemp = (SELECT DISTINCT emp FROM w_pgto)
                ");
                
                DB::statement("
                    UPDATE pagordemele
                    SET e53_vlrpag = e53_vlrpag - (SELECT SUM(c70_valor) FROM w_pgto)
                    WHERE e53_codord IN (SELECT DISTINCT op FROM w_pgto)
                ");
            }

        }catch(QueryException $e){
            $erro = $e->getPrevious() ? $e->getPrevious()->getMessage() : $e->getMessage();

            if (preg_match('/ERROR:\s+(.*)/', $erro, $matches)) {
                $sErro = mb_convert_encoding($matches[1], 'UTF-8', 'UTF-8');
                throw new \Exception('Erro: ' . $sErro);
            } else {
                $sErro = mb_convert_encoding($erro, 'UTF-8', 'UTF-8');
                throw new \Exception('Erro: ' . $erro);
            }
        }
            return $aMovimentos;        
    }

    public function buscarPagamentosParaExclusao(int $iCodOrdem): array
    {
        return DB::select("
            WITH RECURSIVE
            todas_linhas AS (
                SELECT
                    cl.c70_codlan::bigint AS c70_codlan,
                    cl.c70_data,
                    saltes.k13_descr,
                    cl.c70_valor::numeric AS c70_valor,
                    clp.c82_reduz,
                    coalesce(e69_numero, '-') AS e69_numero,
                    c53_tipo,
                    e53_valor,
                    pagordem.e50_codord::bigint AS e50_codord,
                    row_number() OVER (
                        PARTITION BY coalesce(clp.c82_reduz, -1), pagordem.e50_codord
                        ORDER BY cl.c70_data, cl.c70_codlan
                    )::bigint AS seq,
                    coalesce(clp.c82_reduz, -1) AS chave_reduz,
                    'GEN' AS tipo_fluxo
                FROM conlancam cl
                JOIN conlancamdoc ON conlancamdoc.c71_codlan = cl.c70_codlan
                JOIN conhistdoc ON conhistdoc.c53_coddoc = conlancamdoc.c71_coddoc
                LEFT JOIN conlancampag clp ON clp.c82_codlan = cl.c70_codlan
                LEFT JOIN conlancamord ON conlancamord.c80_codlan = cl.c70_codlan
                LEFT JOIN pagordem ON pagordem.e50_codord = conlancamord.c80_codord
                LEFT JOIN conlancamnota ON conlancamnota.c66_codlan = cl.c70_codlan
                LEFT JOIN empnota ON empnota.e69_codnota = conlancamnota.c66_codnota
                left join saltes on
                                clp.c82_reduz = saltes.k13_reduz
                            left join pagordemele on
                                pagordemele.e53_codord = pagordem.e50_codord
                WHERE pagordem.e50_codord = ?
                AND conhistdoc.c53_tipo IN (30,31)
            ),
            linhas_ordenadas AS (
                SELECT
                    l.*,
                    row_number() OVER (ORDER BY l.chave_reduz, l.e50_codord, l.tipo_fluxo, l.seq)::bigint AS gseq
                FROM todas_linhas l
            ),
            caminha AS (
                SELECT
                    lo.gseq::bigint,
                    lo.c70_codlan::bigint,
                    lo.c70_data,
                    lo.c70_valor::numeric,
                    lo.c82_reduz,
                    lo.k13_descr,
                    lo.e53_valor,
                    lo.c53_tipo::int,
                    lo.e50_codord::bigint,
                    lo.chave_reduz,
                    lo.tipo_fluxo,
                    CASE WHEN lo.c53_tipo = 30
                        THEN jsonb_build_array(jsonb_build_object('codlan_pag', lo.c70_codlan::bigint, 'restante', (lo.c70_valor::numeric)))
                        ELSE '[]'::jsonb
                    END AS open_payments,
                    CASE WHEN lo.c53_tipo = 30 THEN lo.c70_codlan::bigint ELSE NULL END AS estorno_para_codlan
                FROM linhas_ordenadas lo
                WHERE lo.gseq = 1
                UNION ALL
                SELECT
                    lo.gseq::bigint,
                    lo.c70_codlan::bigint,
                    lo.c70_data,
                    lo.c70_valor::numeric,
                    lo.c82_reduz,
                    lo.k13_descr,
                    lo.e53_valor,
                    lo.c53_tipo::int,
                    lo.e50_codord::bigint,
                    lo.chave_reduz,
                    lo.tipo_fluxo,
                    CASE
                        WHEN (lo.chave_reduz != c.chave_reduz) OR (lo.e50_codord != c.e50_codord) OR (lo.tipo_fluxo != c.tipo_fluxo)
                            THEN (
                                CASE WHEN lo.c53_tipo = 30
                                    THEN jsonb_build_array(jsonb_build_object('codlan_pag', lo.c70_codlan::bigint, 'restante', (lo.c70_valor::numeric)))
                                    ELSE '[]'::jsonb
                                END
                            )
                        ELSE
                            (
                                CASE
                                    WHEN lo.c53_tipo = 30 THEN
                                        c.open_payments || jsonb_build_array(jsonb_build_object('codlan_pag', lo.c70_codlan::bigint, 'restante', (lo.c70_valor::numeric)))
                                    WHEN lo.c53_tipo = 31 THEN
                                        (
                                            SELECT
                                                CASE WHEN found_idx IS NOT NULL THEN
                                                    jsonb_set(
                                                        c.open_payments,
                                                        ARRAY[ (found_idx - 1)::text, 'restante' ],
                                                        to_jsonb( ((c.open_payments -> (found_idx - 1)::int ->> 'restante')::numeric - lo.c70_valor::numeric)::numeric )
                                                    )
                                                ELSE c.open_payments
                                                END
                                            FROM (
                                                SELECT max(elem_idx) AS found_idx FROM (
                                                    SELECT (elem ->> 'codlan_pag')::bigint AS codlan_pag,
                                                        (elem ->> 'restante')::numeric AS restante,
                                                        (ordinality::int) AS elem_idx
                                                    FROM jsonb_array_elements(c.open_payments) WITH ORDINALITY arr(elem, ordinality)
                                                ) t
                                                WHERE t.restante >= lo.c70_valor::numeric
                                            ) s
                                        )
                                    ELSE c.open_payments
                                END
                            )
                    END AS open_payments,
                    CASE
                        WHEN lo.c53_tipo = 30 THEN lo.c70_codlan::bigint
                        WHEN lo.c53_tipo = 31 THEN
                            (
                                SELECT (elem ->> 'codlan_pag')::bigint
                                FROM (
                                    SELECT elem, (ordinality::int) AS ordinality
                                    FROM jsonb_array_elements(c.open_payments) WITH ORDINALITY arr(elem, ordinality)
                                ) t
                                WHERE (t.elem ->> 'restante')::numeric >= lo.c70_valor::numeric
                                ORDER BY t.ordinality DESC
                                LIMIT 1
                            )
                        ELSE NULL
                    END AS estorno_para_codlan
                FROM caminha c
                JOIN linhas_ordenadas lo ON lo.gseq = c.gseq + 1
            )
            SELECT
                gseq,
                c70_codlan,
                c70_data,
                c70_valor,
                c82_reduz,
                k13_descr,
                e53_valor,
                case
                    when c53_tipo = 30 then 'Pagamento'
                    else 'Estorno'
                end as c53_tipo,
                estorno_para_codlan as estorno
            FROM caminha
            ORDER BY gseq;",
            [$iCodOrdem]
        );
    }
}
