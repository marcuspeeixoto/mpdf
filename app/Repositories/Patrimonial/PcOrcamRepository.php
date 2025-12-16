<?php

namespace App\Repositories\Patrimonial;

use App\Models\PcOrcam;
use Illuminate\Support\Facades\DB;
use cl_pcorcam;
use db_stdClass;

class PcOrcamRepository
{

    /**
     *
     * @var PcOrcam
     */
    private PcOrcam $model;

    public function __construct()
    {
        $this->model = new PcOrcam();
    }

    /**
     *
     * @param array $orcamento - dados do orçamento
     * @return bool
     */
    public function update($orcamento)
    {
       $pcOrcam = $this->model->find($orcamento->pc20_codorc);
       $pcOrcam->pc20_dtate = $orcamento->pc20_dtate;
       $pcOrcam->pc20_hrate = $orcamento->pc20_hrate;
       $pcOrcam->pc20_prazoentrega = $orcamento->pc20_prazoentrega;
       $pcOrcam->pc20_validadeorcamento = $orcamento->pc20_validadeorcamento;
       $pcOrcam->pc20_cotacaoprevia = $orcamento->pc20_cotacaoprevia;
       $pcOrcam->pc20_obs = utf8_decode(db_stdClass::db_stripTagsJsonSemEscape($orcamento->pc20_obs));

       return $pcOrcam->save();
    }

    /**
     *
     * @param int $sequencial - Sequencial do Orçamento/Licitação/Processo de Compra
     * @param string $origem - Origem do Orçamento
     * @return array
     */
    public function getDadosManutencaoOrcamento($sequencial,$origem)
    {
        $clPcOrcam = new cl_pcorcam();
        $sql = $clPcOrcam->getManutencaoOrcamento($sequencial,$origem);
        return DB::select($sql);
    }

    public function getByLicitacao($l20_codigo){
        return $this->model
        ->join('pcorcamitem', 'pcorcamitem.pc22_codorc', '=', 'pcorcam.pc20_codorc')
        ->join('pcorcamitemlic', 'pcorcamitemlic.pc26_orcamitem', '=', 'pcorcamitem.pc22_orcamitem')
        ->join('liclicitem', 'liclicitem.l21_codigo', '=', 'pcorcamitemlic.pc26_liclicitem')
        ->where('liclicitem.l21_codliclicita', $l20_codigo)
        ->select('pcorcam.pc20_codorc')
        ->first();
    }
}
