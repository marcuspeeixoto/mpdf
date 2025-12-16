<?php

namespace App\Repositories\Patrimonial\Compras;

use App\Models\Patrimonial\Compras\Solicitem;
use Illuminate\Support\Facades\DB;
use cl_solicitem;
class SolicitemRepository
{
    private Solicitem $model;

    public function __construct()
    {
        $this->model = new Solicitem();
    }
    public function update(int $pc11_codigo, array $dados): bool
    {
        unset($dados['pc10_solicitacaostatus']);
        return DB::table('solicitem')->where('pc11_codigo',$pc11_codigo)->update($dados);
    }

    public function insert($dados): Solicitem
    {
        $pc11_codigo = $this->model->getNextval();
        $dados['pc11_codigo'] =  $pc11_codigo;
        return $this->model->create($dados);
    }

    public function NextSeqItemSolicitem($pc11_numero)
    {
        $clsolicitem = new cl_solicitem();
        $sql = $clsolicitem->getProximaSequenciaItem($pc11_numero);
        $pc11_seq = DB::select($sql);
        return $pc11_seq[0]->pc11_seq;
    }

    public function getItemCotaSolicitem(int $pc01_codmater, int $pc80_codproc)
    {
        $clsolicitem = new cl_solicitem();
        $sql = $clsolicitem->getItensCotaSolicitem($pc01_codmater,$pc80_codproc);
        return DB::select($sql);
    }

    public function excluir($pc11_codigo)
    {
        $sql = "DELETE FROM solicitem WHERE pc11_codigo IN ($pc11_codigo)";
        return DB::statement($sql);
    }

    public function getItens(string $where): object
    {
        $sql = "SELECT *
                    FROM solicitem
                    INNER JOIN solicitempcmater ON pc16_solicitem=pc11_codigo
                    INNER JOIN solicita ON pc11_numero = pc10_numero
                    WHERE $where";
        $item = DB::select($sql);
        return $item[0];
    }

    public function getAllItens(string $campos,string $where): array
    {
        $sql = "SELECT $campos
                    FROM solicitem
                    INNER JOIN solicitempcmater ON pc16_solicitem=pc11_codigo
                    INNER JOIN solicita ON pc11_numero = pc10_numero
                    WHERE $where";
        return DB::select($sql);
    }

    public function getDadosItens(int $l21_codliclicita, int $pc82_codproc):?array
    {
        return $this->model
            ->whereIn('pc11_codigo', function ($query) use ($l21_codliclicita, $pc82_codproc) {
                $query->select('pc11_codigo')
                    ->from('pcprocitem')
                    ->join('solicitem', 'pc81_solicitem', '=', 'pc11_codigo')
                    ->whereIn('pc81_codprocitem', function ($subquery) use ($l21_codliclicita, $pc82_codproc) {
                        $subquery->select('l21_codpcprocitem')
                            ->from('liclicitem')
                            ->where('l21_codliclicita', $l21_codliclicita)
                            ->where('pc81_codproc', $pc82_codproc);
                    })
                    ->orderBy('pc81_codproc');
            })
            ->get()
            ->toArray();
    }

    public function getByCodRegistro(int $pc11_codigo):?object
    {
        return $this->model
            ->select('pc11_servicoquantidade')
            ->where('pc11_codigo', $pc11_codigo)
            ->first();

    }

    public function getIntesBySolicitacao(int $pc10_numero, $offset = 1, $limit = 10): ?array
    {
        return $this->model
            ->select([
                'pc11_codigo',
                'pc11_seq',
                'pc11_quant',
                'pc11_vlrun',
                'm61_descr',
                'pc01_codmater',
                'pc01_descrmater',
                'pc01_complmater'
            ])
            ->distinct()
            ->leftJoin('solicita', 'solicita.pc10_numero', '=', 'solicitem.pc11_numero')
            ->leftJoin('db_depart', 'db_depart.coddepto', '=', 'solicita.pc10_depto')
            ->leftJoin('solicitemunid', 'solicitemunid.pc17_codigo', '=', 'solicitem.pc11_codigo')
            ->leftJoin('matunid', 'matunid.m61_codmatunid', '=', 'solicitemunid.pc17_unid')
            ->leftJoin('solicitempcmater', 'solicitempcmater.pc16_solicitem', '=', 'solicitem.pc11_codigo')
            ->leftJoin('pcmater', 'pcmater.pc01_codmater', '=', 'solicitempcmater.pc16_codmater')
            ->leftJoin('pcsubgrupo', 'pcsubgrupo.pc04_codsubgrupo', '=', 'pcmater.pc01_codsubgrupo')
            ->leftJoin('pctipo', 'pctipo.pc05_codtipo', '=', 'pcsubgrupo.pc04_codtipo')
            ->leftJoin('solicitemele', 'solicitemele.pc18_solicitem', '=', 'solicitem.pc11_codigo')
            ->leftJoin('pcprocitem', 'pcprocitem.pc81_solicitem', '=', 'solicitem.pc11_codigo')
            ->where('pc11_numero', $pc10_numero)
            ->orderBy('pc11_seq')
            ->offset($offset)
            ->limit($limit)
            ->get()
            ->toArray();
    }

    public function getDotacoesBySolicitacao(int $pc10_numero, $offset = 1, $limit = 10): ?array{
        return $this->model
            ->select([
                'o58_coddot',
                DB::raw("
                    concat_ws(' - ', 
                        concat_ws('.', 
                            lpad(o58_orgao::text, 2, '0'), 
                            lpad(o58_unidade::text, 2, '0'), 
                            lpad(o58_funcao::text, 2, '0'), 
                            lpad(o58_subfuncao::text, 3, '0'), 
                            lpad(o58_programa::text, 4, '0'), 
                            lpad(o58_projativ::text, 4, '0')
                        ), 
                        o55_descr
                    ) as classificacao
                "),
                DB::raw("substring(o56_elemento, 2, 6) as elemento"),
                DB::raw("o58_codigo as fonte"),
                DB::raw("round(pc13_valor, 2) as vlrestimado")
            ])
            ->join('solicitemele', 'pc18_solicitem', '=', 'pc11_codigo')
            ->join('pcdotac', 'pc13_codigo', '=', 'pc11_codigo')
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
            ->where('pc11_numero', $pc10_numero)
            ->offset($offset)
            ->limit($limit)
            ->get()
            ->toArray();
    }

     public function updateBySolicitacao(int $pc10_numero, array $data){
        return $this->model
            ->where('pc11_numero', $pc10_numero)
            ->update($data);
    }
}
