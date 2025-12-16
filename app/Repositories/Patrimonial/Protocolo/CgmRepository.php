<?php

namespace App\Repositories\Patrimonial\Protocolo;

use App\Helpers\MontarJoins;
use App\Models\Cgm;
use App\Repositories\Contracts\Patrimonial\Protocolo\CgmRepositoryInterface;
use Illuminate\Database\Query\Builder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Facades\DB;

class CgmRepository implements CgmRepositoryInterface
{
    /**
     *
     * @var AcCgmordo
     */
    private Cgm $model;

    private MontarJoins $montaJoins;

    public function __construct()
    {
        $this->model = new Cgm();
        $this->montaJoins = new MontarJoins();
    }

    /**
     *
     * @param integer $codigoCgm
     * @param array $fields
     * @return Cgm
     */
    public function getCgm(int $codigoCgm, $fields = ['*'], $bIsOnlyLogin = false):?Cgm
    {
       $query = $this->model->where('z01_numcgm', $codigoCgm);

       if(!empty($bIsOnlyLogin)){
            $query->join('db_usuacgm', 'db_usuacgm.cgmlogin', '=', 'cgm.z01_numcgm')
                ->join('db_usuarios', 'db_usuarios.id_usuario', '=', 'db_usuacgm.id_usuario');
       }

       return $query->first($fields);
    }

    public function getDadosFile($instit, $l228_datainicial, $l228_datafim){
        $query = $this->model->select(
            'z01_numcgm',
            DB::raw('10 as tipoRegistro'),
            DB::raw('
                case
                    when LENGTH(regexp_replace(z01_cgccpf, \'[^0-9]\', \'\', \'g\')) > 11 then 2
                    else 1
                end as tipoDocumento
            '),
            DB::raw('z01_cgccpf as nroDocumento')
        )
        // ->join('historicocgm', 'z09_numcgm', '=', 'z01_numcgm')
        // ->whereBetween('z09_datacadastro', [$l228_datainicial, $l228_datafim])
        ->leftJoin(
            'historicocgmenviosicom',
            function($join) use ($instit) {
                $join->on('z18_cgm', '=', 'z01_numcgm')
                     ->where('z18_instit', $instit);
            }
        )
        ->where(function($query) {
            $query->whereNull('z18_sequencial')
                  ->orWhere('z18_statusenvio', false);
        })
        ->groupBy(
            'z01_numcgm',
            DB::raw("
                case
                    when LENGTH(regexp_replace(z01_cgccpf, '[^0-9]', '', 'g')) > 11 then 2
                    else 1
                end
            "),
            'z01_cgccpf'
        );

        return $query->get();
    }

    public function updateByConditions($instit, $l228_datainicial, $l228_datafim, $remessa,$codcontrole){
        $ids = $this->model
            ->join('historicocgmenviosicom', 'historicocgmenviosicom.z18_cgm', '=', 'cgm.z01_numcgm')
            ->select('historicocgmenviosicom.z18_sequencial')
            ->where('historicocgmenviosicom.z18_instit', $instit)
            ->where('z18_statusenvio', false)
            ->pluck('z18_sequencial');

        DB::table('historicocgmenviosicom')
            ->whereIn('z18_sequencial', $ids)
            ->update(['z18_statusenvio' => true, 'z18_seqremessa' => $remessa, 'z18_codcontrole' => $codcontrole]);

    }

    public function getCgmsByFilter($q, $hasOnlyLogin = false){
        $query = $this->model->select(
            DB::raw('cgm.z01_numcgm as id'),
            DB::raw('cgm.z01_nome as name')
        )
        ->join('db_cgmcpf', 'db_cgmcpf.z01_numcgm', '=', 'cgm.z01_numcgm');
            
        if($hasOnlyLogin) {
            $query->join('db_usuacgm', 'db_usuacgm.cgmlogin', '=', 'cgm.z01_numcgm')
                ->join('db_usuarios', 'db_usuarios.id_usuario', '=', 'db_usuacgm.id_usuario');
        }

        return $query->where(function ($query) use ($q) {
            $query->where('z01_nome', 'ILIKE', "%{$q}%")
                ->orWhere('z01_cpf', 'LIKE', "%{$q}%");
        })
        ->orderBy('cgm.z01_nome')
        ->limit(20)
        ->get()
        ->toArray();
    }

    public function verificaDebito(int $iNumeroCgm, string $sData) : array
    {
        return DB::select(
            "select 
                * 
            from 
                fc_tipocertidao({$iNumeroCgm},'c','{$sData}','') as status
            "
        );
    }

    function buscar(array $aCampos = [], array $aWhere = [], array $aOrdem = [], array $aJoins = [], ?int $iNumeroCgm = null, ?bool $isDistinct = false): Builder
    {
        $query = DB::table('cgm');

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
        } elseif ($iNumeroCgm !== null) {
            $query->where('cgm.z01_numcgm', $iNumeroCgm);           
        }

        if (!empty($aOrdem)) {           
            foreach ($aOrdem as $campo) {
                $query->orderBy(...$campo);
            }
        }

        return $query;
    }

    public function buscarDataHistoricoCgm(int $iNumeroCgm) : array
    {
        $aCampos = [
            DB::raw('max(z09_datacadastro) as datacadastro'),
        ];

        $this->montaJoins->cleanJoins();

        $this->montaJoins->addJoin('historicocgm', [
            ['z01_numcgm', '=' , 'z09_numcgm'],
        ], '');

        $aJoins = $this->montaJoins->getJoins();

        return 
        $this->buscar($aCampos, [], [], $aJoins, $iNumeroCgm)
        ->get()
        ->toArray();
    }

    public function buscarOrdenadorDespesaPorDotacao(int $iDotacao, int $iInstit, int $iExercicio) : array
    {
        $aCampos = [
            'orcunidade.o41_orddespesa as cgm',
            'cgm.z01_nome as ordenador',
            'cgm.z01_cgccpf as cpf',
        ];

        $this->montaJoins->cleanJoins();

        $this->montaJoins->addJoin('orcunidade', [
            ['z01_numcgm', '=' , 'o41_orddespesa'],
        ], '');

        $this->montaJoins->addJoin('orcdotacao', [
            ['o41_unidade', '=' , 'o58_unidade'],
            ['o41_orgao', '=' , 'o58_orgao'],
            ['o41_instit', '=' , 'o58_instit'],
            ['o41_anousu', '=' , 'o58_anousu'],
        ], '');

        $aJoins = $this->montaJoins->getJoins();

        $aWhere = [
            ['o58_coddot', '=', $iDotacao],
            ['o58_instit', '=', $iInstit],
            ['o58_anousu', '=', $iExercicio],
        ];

        return 
        $this->buscar($aCampos, $aWhere, [], $aJoins)
        ->get()
        ->toArray();
    }
}
