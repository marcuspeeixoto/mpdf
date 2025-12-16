<?php

namespace App\Repositories\Financeiro\Empenho;

use App\Models\Empenho\EmpAgeNotasOrdem;
use Illuminate\Support\Facades\DB;

class EmpAgeNotasOrdemRepository
{
    private EmpAgeNotasOrdem $model;

    public function __construct()
    {
        $this->model = new EmpAgeNotasOrdem;
    }

    public function buscaPorOpAuxiliar(int $iOrdemAuxiliar)
    {
        return DB::table('empagenotasordem')
            ->select(DB::raw("e50_obs,
                k17_hist,
                e81_numdoc,
                (
                    e60_vlremp - coalesce(
                    (
                        select
                        sum(saldo) as outrasordens
                        from
                        (
                            select
                            *,
                            e53_valor - e53_vlranu as saldo
                            from
                            pagordemele
                            inner join pagordem po on po.e50_codord = pagordemele.e53_codord
                            inner join empempenho on empempenho.e60_numemp = po.e50_numemp
                            inner join orcelemento on orcelemento.o56_codele = pagordemele.e53_codele
                            and orcelemento.o56_anousu = empempenho.e60_anousu
                            inner join empelemento on empelemento.e64_numemp = empempenho.e60_numemp
                            and orcelemento.o56_codele = empelemento.e64_codele
                            where
                            po.e50_codord <> pagordem.e50_codord
                            and po.e50_numemp = pagordem.e50_numemp
                        ) as x
                    ),
                    0
                    ) - e53_valor + (e53_vlranu - e60_vlranu)
                ) as valorrestante,
                e60_codemp || '/' || e60_anousu as e60_codemp,
                e69_numero,
                e83_conta,
                e83_descr,
                e50_codord,
                e96_descr,
                case
                    when e49_numcgm is null then cgmemp.z01_nome
                    else cgmordem.z01_nome
                end as z01_nome,
                case
                    when e49_numcgm is null then cgmemp.z01_cgccpf
                    else cgmordem.z01_cgccpf
                end as z01_cgccpf,
                e50_data,
                fc_valorretencaomov (e81_codmov, false) as vlrretencao,
                e43_valor,
                e53_valor - e53_vlranu as e53_valor,
                k17_valor,
                slip.k17_codigo,
                cgmslip.z01_nome as nomeslip,
                slipnum.k17_numcgm,
                cgmslip.z01_cgccpf as cgccpfslip,
                k17_texto,
                k17_data"))
            ->join('empagemov', 'empagemov.e81_codmov', '=', 'empagenotasordem.e43_empagemov')
            ->join('empageordem', 'empageordem.e42_sequencial', '=', 'empagenotasordem.e43_ordempagamento')
            ->join('empage', 'empage.e80_codage', '=', 'empagemov.e81_codage')
            ->leftJoin('empord', 'empagemov.e81_codmov', '=', 'e82_codmov')
            ->leftJoin('pagordem', 'e82_codord', '=', 'e50_codord')
            ->leftJoin('pagordemnota', 'e50_codord', '=', 'e71_codord')
            ->leftJoin('empnota', 'e71_codnota', '=', 'e69_codnota')
            ->leftJoin('pagordemele', 'e53_codord', '=', 'e50_codord')
            ->leftJoin('empempenho', 'e50_numemp', '=', 'e60_numemp')
            ->leftJoin('cgm as cgmemp', 'e60_numcgm', '=', 'cgmemp.z01_numcgm')
            ->leftJoin('empagepag', 'e85_codmov', '=', 'e81_codmov')
            ->leftJoin('empagemovforma', 'e97_codmov', '=', 'e81_codmov')
            ->leftJoin('empageforma', 'e97_codforma', '=', 'e96_codigo')
            ->leftJoin('empagetipo', 'e83_codtipo', '=', 'e85_codtipo')
            ->leftJoin('pagordemconta', 'e49_codord', '=', 'e50_codord')
            ->leftJoin('cgm as cgmordem', 'e49_numcgm', '=', 'cgmordem.z01_numcgm')
            ->leftJoin('empageslip', 'e81_codmov', '=', 'e89_codmov')
            ->leftJoin('slip', 'e89_codigo', '=', 'slip.k17_codigo')
            ->leftJoin('slipnum', 'slip.k17_codigo', '=', 'slipnum.k17_codigo')
            ->leftJoin('cgm as cgmslip', 'slipnum.k17_numcgm', '=', 'cgmslip.z01_numcgm')
            ->leftJoin('orcelemento', function($join) {
                $join->on('e53_codele', '=', 'o56_codele')
                    ->whereColumn('e50_anousu', 'o56_anousu');
            })
            ->where('e43_ordempagamento', $iOrdemAuxiliar)
            ->orderBy('e50_codord')
            ->orderBy('slip.k17_codigo')
            ->get();
    }
}