<?php
namespace App\Repositories\Patrimonial\Compras;

use App\Helpers\MontarJoins;
use App\Models\PcMater;
use App\Repositories\Contracts\Patrimonial\Compras\PcMaterRepositoryInterface;
use Illuminate\Database\Query\Builder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Facades\DB;

class PcMaterRepository implements PcMaterRepositoryInterface{
    private PcMater $model;

    private MontarJoins $montaJoins;

    public function __construct()
    {
        $this->model = new PcMater();
        $this->montaJoins = new MontarJoins;
    }

    public function search(?string $search, int $anousu)
    {

        $result = $this->model
            ->select(
                'pc01_codmater as cod',
                DB::raw('pc01_descrmater || case when pc01_complmater <> \'\' then \' - \' || pc01_complmater else \'\' end as label')
            )
            ->join(
                'pcsubgrupo',
                'pcsubgrupo.pc04_codsubgrupo',
                '=',
                'pcmater.pc01_codsubgrupo'
            )
            ->join(
                'pcgrupo',
                'pcgrupo.pc03_codgrupo',
                '=',
                'pcsubgrupo.pc04_codgrupo'
            )
            ->join(
                'pctipo',
                'pctipo.pc05_codtipo',
                '=',
                'pcsubgrupo.pc04_codtipo'
            )
            ->join(
                'pcmaterele',
                'pcmaterele.pc07_codmater',
                '=',
                'pcmater.pc01_codmater'
            )
            ->join(
                'orcelemento',
                function($join) use ($anousu){
                    $join->on(
                        'orcelemento.o56_codele',
                        '=',
                        'pcmaterele.pc07_codele'
                    )
                    ->where('orcelemento.o56_anousu', '=', $anousu);
                }
            )
            ->leftJoin(
                'db_usuarios',
                'db_usuarios.id_usuario',
                '=',
                'pcmater.pc01_id_usuario'
            )
            ->whereRaw('pc01_descrmater ILIKE ?', [$search.'%'])
            ->whereNotNull('pc07_codele')
            ->where('pc01_ativo', '=', 'false')
            ->get();

        return $result->toArray();
    }

    public function salvarPcmater(array $pcMater)
    {
        return $this->model->insert($pcMater);
    }

    public function getNextval(): int
    {
        return $this->model->getNextval();
    }

    public function getPcmaterAnterior($pc01_codmaterant)
    {
        $sql = "select * from pcmater where pc01_codmaterant = $pc01_codmaterant and pc01_instit = ".db_getsession('DB_instit');
        return DB::select($sql);
    }

    public function getByCodRegistro($codRegistro)
    {
        return $this->model
            ->select(
                'pc01_servico',
                DB::raw('pc01_descrmater || case when pc01_complmater <> \'\' then \' - \' || pc01_complmater else \'\' end as pc01_descrmater')
            )
            ->where('pc01_codmater', $codRegistro)
            ->first();
    }

    public function getUnidadeMedida(int $pc01CodMater): ?object
    {
        $result = $this->model
            ->select('pcmater.pc01_unid', 'matunid.m61_descr')
            ->join(
                'matunid', 
                'pcmater.pc01_unid', 
                '=', 
                'matunid.m61_codmatunid'
            )
            ->where('pcmater.pc01_codmater', $pc01CodMater)
            ->first();

        return $result;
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
    function buscar(array $aCampos = [], array $aWhere = [], array $aOrdem = [], array $aJoins = [], ?bool $isDistinct = false, ?int $iSequencial = null): Builder
    {
        $query = DB::table('pcmater');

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
            $query->where('pcmater.pc01_codmater', $iSequencial);
        }

        if (!empty($aOrdem)) {           
            foreach ($aOrdem as $campo) {
                $query->orderBy(...$campo);
            }
        }

        return $query;
    }

    public function buscarItemERecurso(int $iCodigoItem, int $iExercicio)
    {

        $aCampos = [
            'pc07_codele as elemento',
            'pc01_unid as unidade',
            'pc01_servico as servico',
            'o56_codele as elemento', 
            'o56_elemento as estrutural',
            'o56_descr as descr'
        ];

        $this->montaJoins->cleanJoins();

        $this->montaJoins->addJoin(
            'pcmaterele', 
            [
                ['pc01_codmater', '=', 'pc07_codmater'],
            ],
        );

        $this->montaJoins->addJoin(
            'orcelemento', 
            [
                ['o56_codele', '=', 'pc07_codele'],
                ['o56_anousu', '=', DB::raw($iExercicio)],
            ],
        );

        $aJoins = $this->montaJoins->getJoins();

        $aWhere =  [
            ['pc07_codmater', '=', $iCodigoItem],
            ['raw', "pc01_ativo is false"],
            ['raw', "pc01_conversao is false"]
        ];

        return $this->buscar($aCampos, $aWhere, [], $aJoins)->get()->toArray();
    }

    public function buscarElementoPorItem(int $iCodigoItem, int $iExercicio)
    {

        $aCampos = [
            'o56_codele as elemento', 
            'o56_element as estrutural',
            'o56_descr as descr'
        ];

        $this->montaJoins->cleanJoins();

        $this->montaJoins->addJoin(
            'pcmaterele', 
            [
                ['pc01_codmater', '=', 'pc07_codmater'],
            ],
        );

        $this->montaJoins->addJoin(
            'orcelemento', 
            [
                ['o56_codele', '=', 'pc07_codele'],
                ['o56_anousu', '=', DB::raw($iExercicio)],
            ],
        );

        $aJoins = $this->montaJoins->getJoins();

        $aWhere =  [
            ['pc07_codmater', '=', $iCodigoItem],
            ['raw', "pc01_ativo is false"],
            ['raw', "pc01_conversao is false"]
        ];

        return $this->buscar($aCampos, $aWhere, [], $aJoins)->get()->toArray();
    }

    public function searchByTerm(?string $search, int $anousu)
    {
        $result = $this->model
            ->select(
                'pc01_codmater as id',
                DB::raw('pc01_descrmater || case when pc01_complmater <> \'\' then \' - \' || pc01_complmater else \'\' end as name')
            )
            ->join(
                'pcsubgrupo',
                'pcsubgrupo.pc04_codsubgrupo',
                '=',
                'pcmater.pc01_codsubgrupo'
            )
            ->join(
                'pcgrupo',
                'pcgrupo.pc03_codgrupo',
                '=',
                'pcsubgrupo.pc04_codgrupo'
            )
            ->join(
                'pctipo',
                'pctipo.pc05_codtipo',
                '=',
                'pcsubgrupo.pc04_codtipo'
            )
            ->join(
                'pcmaterele',
                'pcmaterele.pc07_codmater',
                '=',
                'pcmater.pc01_codmater'
            )
            ->join(
                'orcelemento',
                function($join) use ($anousu){
                    $join->on(
                        'orcelemento.o56_codele',
                        '=',
                        'pcmaterele.pc07_codele'
                    )
                    ->where('orcelemento.o56_anousu', '=', $anousu);
                }
            )
            ->leftJoin(
                'db_usuarios',
                'db_usuarios.id_usuario',
                '=',
                'pcmater.pc01_id_usuario'
            )
            ->whereRaw('pc01_descrmater ILIKE ?', [$search.'%'])
            ->whereNotNull('pc07_codele')
            ->where('pc01_ativo', '=', 'false')
            ->limit(100)
            ->get();

        return $result->toArray();
    }
}
