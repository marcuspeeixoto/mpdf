<?php

namespace App\Repositories\Financeiro\Empenho;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Repositories\BaseRepository;
use App\Models\Empenho\Empempenho;
use App\Support\String\StringHelper;

class EmpenhoRepository extends BaseRepository
{
    public function __construct()
    {
        $this->model = new Empempenho();
    }

    public function getpesquisarEmpenhos(string $anousu,string $codigoitem,string $dotacao,string $instituicao)
    {

        $query = DB::table('empempenho')
            ->select([
                'empempenho.e60_numemp',
                'empempenho.e60_emiss',
                'empempenho.e60_codemp',
                'empempenho.e60_anousu',
                'empempaut.e61_autori',
                'empempenho.e60_numcgm',
                DB::raw("case when ac16_numeroacordo is null then si172_nrocontrato::varchar else (ac16_numeroacordo || '/' || ac16_anousu)::varchar end as si172_nrocontrato"),
                DB::raw("CASE WHEN ac16_vigenciaindeterminada='t' then null else (select ac18_datafim from acordovigencia where ac18_acordoposicao in (select min(ac26_sequencial) from acordoposicao where ac26_acordo = acordo.ac16_sequencial) and ac18_ativo = true) end as si172_datafinalvigencia"),
                DB::raw("case when ac16_datafim is null then si174_novadatatermino when ac16_vigenciaindeterminada='t' then null else ac16_datafim end as si174_novadatatermino"),
                'empempenho.e60_emiss as DB_e60_emiss',
                'cgm.z01_numcgm',
                'cgm.z01_nome',
                'cgm.z01_cgccpf',
                'empempenho.e60_coddot',
                'e60_vlremp',
                'e60_vlrutilizado',
                'e60_vlrliq',
                'e60_vlrpag',
                'e60_vlranu',
                'e62_vltot',
                DB::raw("RPAD(SUBSTR(convconvenios.c206_objetoconvenio,0,47),50,'...') AS c206_objetoconvenio")
            ])
            ->join('cgm', 'cgm.z01_numcgm', '=', 'empempenho.e60_numcgm')
            ->join('empelemento', 'empempenho.e60_numemp', '=', 'empelemento.e64_numemp')
            ->join('db_config', 'db_config.codigo', '=', 'empempenho.e60_instit')
            ->join('orcdotacao', function($join) {
                $join->on('orcdotacao.o58_anousu', '=', 'empempenho.e60_anousu')
                    ->on('orcdotacao.o58_coddot', '=', 'empempenho.e60_coddot');
            })
            ->join('pctipocompra', 'pctipocompra.pc50_codcom', '=', 'empempenho.e60_codcom')
            ->join('emptipo', 'emptipo.e41_codtipo', '=', 'empempenho.e60_codtipo')
            ->join('concarpeculiar', 'concarpeculiar.c58_sequencial', '=', 'empempenho.e60_concarpeculiar')
            ->join('db_config as a', 'a.codigo', '=', 'orcdotacao.o58_instit')
            ->join('orctiporec', 'orctiporec.o15_codigo', '=', 'orcdotacao.o58_codigo')
            ->join('orcfuncao', 'orcfuncao.o52_funcao', '=', 'orcdotacao.o58_funcao')
            ->join('orcsubfuncao', 'orcsubfuncao.o53_subfuncao', '=', 'orcdotacao.o58_subfuncao')
            ->join('orcprograma', function($join) {
                $join->on('orcprograma.o54_anousu', '=', 'orcdotacao.o58_anousu')
                    ->on('orcprograma.o54_programa', '=', 'orcdotacao.o58_programa');
            })
            ->join('orcelemento', function($join) {
                $join->on('orcelemento.o56_codele', '=', 'orcdotacao.o58_codele')
                    ->on('orcelemento.o56_anousu', '=', 'orcdotacao.o58_anousu');
            })
            ->join('orcprojativ', function($join) {
                $join->on('orcprojativ.o55_anousu', '=', 'orcdotacao.o58_anousu')
                    ->on('orcprojativ.o55_projativ', '=', 'orcdotacao.o58_projativ');
            })
            ->join('orcorgao', function($join) {
                $join->on('orcorgao.o40_anousu', '=', 'orcdotacao.o58_anousu')
                    ->on('orcorgao.o40_orgao', '=', 'orcdotacao.o58_orgao');
            })
            ->join('orcunidade', function($join) {
                $join->on('orcunidade.o41_anousu', '=', 'orcdotacao.o58_anousu')
                    ->on('orcunidade.o41_orgao', '=', 'orcdotacao.o58_orgao')
                    ->on('orcunidade.o41_unidade', '=', 'orcdotacao.o58_unidade');
            })
            ->leftJoin('empcontratos', function($join) {
                $join->on(DB::raw('si173_empenho::varchar'), '=', 'empempenho.e60_codemp')
                    ->on('e60_anousu', '=', 'si173_anoempenho');
            })
            ->leftJoin('contratos', 'si173_codcontrato', '=', 'si172_sequencial')
            ->leftJoin('aditivoscontratos', function($join) {
                $join->on(DB::raw('extract(year from si174_dataassinaturacontoriginal)'), '=', 'si172_exerciciocontrato')
                    ->on('si174_nrocontrato', '=', 'si172_nrocontrato');
            })
            ->leftJoin('empempaut', 'empempenho.e60_numemp', '=', 'empempaut.e61_numemp')
            ->leftJoin('empautoriza', 'empempaut.e61_autori', '=', 'empautoriza.e54_autori')
            ->leftJoin('db_depart', 'empautoriza.e54_autori', '=', 'db_depart.coddepto')
            ->leftJoin('empempenhocontrato', 'empempenho.e60_numemp', '=', 'empempenhocontrato.e100_numemp')
            ->leftJoin('acordo', 'empempenhocontrato.e100_acordo', '=', 'acordo.ac16_sequencial')
            ->leftJoin('convconvenios', 'convconvenios.c206_sequencial', '=', 'empempenho.e60_numconvenio')
            ->leftJoin('empresto', 'e91_numemp', '=', 'e60_numemp')
            ->Join('empempitem', 'e62_numemp', '=', 'e60_numemp')
            
            ->where('e60_instit', $instituicao)
            ->where('e62_item', $codigoitem)
            ->whereRaw('COALESCE((e62_vltot - COALESCE(e60_vlranu, 0)) - COALESCE(e60_vlrliq, 0), 0) > 0')
            ->when(!empty($dotacao), function ($query) use ($dotacao) {
                return $query->where('e60_coddot', $dotacao);
            })
            
            ->distinct()
            ->orderBy('empempenho.e60_numemp', 'asc')
            ->orderBy('empempenho.e60_anousu', 'asc')
            ->get();
            
            foreach ($query as $item) {

                $item->z01_cgccpf = StringHelper::formatCnpjCpf($item->z01_cgccpf);
                $vlremp = floatval($item->e62_vltot ?? 0);
                $vlranu = floatval($item->e60_vlranu ?? 0);
                $vrlriq = floatval($item->e60_vlrliq ?? 0);

                $saldo = $vlremp - $vlranu - $vrlriq;

                $item->saldodisponivel = round($saldo, 2);

                if (abs($item->saldodisponivel) < 0.01) { 
                    $item->saldodisponivel = 0.0;
                }

                if ($item->saldodisponivel > 0) {
                    $item->contafornecedor = [];
                    
                    $item->contafornecedor[] = [
                        'text' => "Sem conta definida.",
                        'value' => 0
                    ];
                    
                    $contas = $this->getContaFornecedor($item->z01_numcgm);
                    if (!empty($contas)) {
                        foreach ($contas as $contaunitario) {
                            $textoConta = $contaunitario->conta.' - '.$contaunitario->tipoconta;
                            
                            if ($contaunitario->tipo == 1) {
                                $textoConta .= ' (Padrão)';
                            }
                            
                            $item->contafornecedor[] = [
                                'text' => $textoConta,
                                'value' => $contaunitario->pc63_contabanco,
                                'tipo' => $contaunitario->tipo
                            ];
                        }
                    }
                }
                
            }   
            
        return $query;

    }

    public function getContaFornecedor(string $numcgm)
    {
        $data = DB::table('pcfornecon')
            ->leftJoin('pcforneconpad', 'pcfornecon.pc63_contabanco', '=', 'pcforneconpad.pc64_contabanco')
            ->select(
                'pcfornecon.pc63_contabanco',
                'pcfornecon.pc63_conta',
                DB::raw("pc63_banco || ' / ' || pc63_agencia || '-' || pc63_agencia_dig || ' / ' || pc63_conta || '-' || pc63_conta_dig as conta"),
                DB::raw("case when pc63_tipoconta = 1 then 'C/C' else 'C/I' end as tipoconta"),
                DB::raw("case when pc64_contabanco is not null then 1 else 0 end as tipo"),
            )
            ->where('pc63_numcgm', $numcgm)
            ->orderBy('pc63_contabanco')
            ->get();
                
        return $data->isNotEmpty() ? $data : null;
    }  
    
    public function getPeridoContabil(string $c99_anousu,string $c99_instit) 
    {
        $data = DB::table('condataconf')
            ->select('c99_data')
            ->where('c99_anousu', $c99_anousu)
            ->where('c99_instit', $c99_instit)
            ->get();

            if ($data->isNotEmpty()) {
                return $data->first()->c99_data;
            }

            return false;
    }

    public function getDataEmpenho(string $numero, string $ano, string $instituicao ) 
    {

        $dtempenho = DB::table('empempenho')
            ->select('e60_emiss as dtempenho','e60_numemp as numeroempenho')
            ->where('e60_codemp', $numero)
            ->where('e60_anousu', $ano)
            ->where('e60_instit', $instituicao)
            ->orderByDesc('dtempenho')
            ->get();

        if ($dtempenho->isNotEmpty()) {
            return $dtempenho->first();
        }

        return false;
    }

    public function getRestoapagar(string $numero, string $ano ,string $instituicao) 
    {
        $resultado = DB::table('empresto')
        ->select([
            'empempenho.e60_codemp',
            DB::raw('(ROUND(empresto.e91_vlremp, 2) - ROUND(empresto.e91_vlranu, 2)) AS SALDO'),
            'empresto.*',
            'orctiporec.*',
            'emprestotipo.*',
            'empempenho.*'
        ])
        ->join('orctiporec', 'orctiporec.o15_codigo', '=', 'empresto.e91_recurso')
        ->join('emprestotipo', 'emprestotipo.e90_codigo', '=', 'empresto.e91_codtipo')
        ->join('empempenho', 'empempenho.e60_numemp', '=', 'empresto.e91_numemp')
        ->where('empresto.e91_numemp', $numero)
        ->where('e60_instit', $instituicao)
        ->where('empresto.e91_anousu', $ano)
        ->get();
          
        if ($resultado->isNotEmpty()) {
            return $resultado->first();
        }
    }

}
