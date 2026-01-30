<?php

namespace App\Repositories\Saude\TFD;

use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;

class RegulacaoRepository
{

    public function __construct()
    {
    }

    public function getListaProcedimentosRealizados(int $mes, int $ano)
    {

        $procediemntos = DB::table('tfd.tfd_pedidotfd as ped')
            ->join('pessoal.rhcbo as cbo', 'ped.tf01_i_rhcbo', '=', 'cbo.rh70_sequencial')
            ->join('tfd.tfd_procpedidotfd as pproc', 'pproc.tf23_i_pedidotfd', '=', 'ped.tf01_i_codigo')
            ->join('ambulatorial.sau_procedimento as proc', 'proc.sd63_i_codigo', '=', 'pproc.tf23_i_procedimento')
            ->leftJoin('tfd.tfd_agendamentoprestadora as ag', 'ag.tf16_i_pedidotfd', '=', 'ped.tf01_i_codigo')
//            ->whereYear('tf16_d_dataagendamento', '=', $ano)
//            ->whereMonth('tf16_d_dataagendamento','>=' , $mes)
            ->selectRaw('
                        proc.sd63_c_nome AS procedimento,
                        cbo.rh70_descr AS especialidade,
                        COUNT(DISTINCT ped.tf01_i_codigo) AS total_pedidos,
                        COUNT(DISTINCT ag.tf16_i_pedidotfd) FILTER (WHERE ag.tf16_i_pedidotfd IS NOT NULL) AS agendados,
                        COUNT(DISTINCT ag.tf16_i_pedidotfd) FILTER (
                            WHERE ag.tf16_i_pedidotfd IS NOT NULL
                              AND ag.tf16_d_dataagendamento < CURRENT_DATE
                        ) AS realizados
                    ')
            ->groupBy('proc.sd63_c_nome', 'cbo.rh70_descr')
            ->paginate(10);
       return $procediemntos;
    }

    public function consultaPedido(string $cpf, string $data_nacimento)
    {
        $cpfNumeros = preg_replace('/\D/', '', $cpf);
        $procediemntos =
            DB::table('tfd.tfd_pedidotfd')
            ->select([
                'tf01_i_codigo as dl_pedido',
                'tf01_d_datapedido as dl_data',
                'z01_nome as dl_prestadora',
                'tf16_d_dataagendamento',
                'tf16_c_local',
                'tf16_c_medico',
                'tf03_c_descr as dl_cidade',
                'sd63_c_nome AS procedimento',
                'rh70_descr AS especialidade'
            ])
            ->join('configuracoes.db_usuarios', 'db_usuarios.id_usuario', '=', 'tfd.tfd_pedidotfd.tf01_i_login')
            ->join('configuracoes.db_depart', 'db_depart.coddepto', '=', 'tfd.tfd_pedidotfd.tf01_i_depto')
            ->join('pessoal.rhcbo', 'rhcbo.rh70_sequencial', '=', 'tfd.tfd_pedidotfd.tf01_i_rhcbo')
            ->join('tfd.tfd_tipotratamento', 'tfd_tipotratamento.tf04_i_codigo', '=', 'tfd.tfd_pedidotfd.tf01_i_tipotratamento')
            ->join('tfd.tfd_situacaotfd', 'tfd_situacaotfd.tf26_i_codigo', '=', 'tfd.tfd_pedidotfd.tf01_i_situacao')
            ->join('tfd.tfd_tipotransporte', 'tfd_tipotransporte.tf27_i_codigo', '=', 'tfd.tfd_pedidotfd.tf01_i_tipotransporte')
            ->join('ambulatorial.cgs_und', 'cgs_und.z01_i_cgsund', '=', 'tfd.tfd_pedidotfd.tf01_i_cgsund')
            ->join('tfd.tfd_procpedidotfd', 'tf23_i_pedidotfd', '=', 'tf01_i_codigo')
            ->join('ambulatorial.sau_procedimento', 'sd63_i_codigo', '=', 'tf23_i_procedimento')
            ->leftJoin('tfd.tfd_agendamentoprestadora', 'tfd.tfd_agendamentoprestadora.tf16_i_pedidotfd', '=', 'tfd.tfd_pedidotfd.tf01_i_codigo')
            ->leftJoin('tfd.tfd_prestadoracentralagend', 'tfd.tfd_prestadoracentralagend.tf10_i_codigo', '=', 'tfd.tfd_agendamentoprestadora.tf16_i_prestcentralagend')
            ->leftJoin('tfd.tfd_prestadora', 'tfd.tfd_prestadora.tf25_i_codigo', '=', 'tfd.tfd_prestadoracentralagend.tf10_i_prestadora')
            ->leftJoin('protocolo.cgm', 'cgm.z01_numcgm', '=', 'tfd.tfd_prestadora.tf25_i_cgm')
            ->leftJoin('tfd.tfd_destino', 'tfd.tfd_destino.tf03_i_codigo', '=', 'tfd.tfd_prestadora.tf25_i_destino')
            ->leftJoin('tfd.tfd_agendasaida', 'tfd.tfd_agendasaida.tf17_i_pedidotfd', '=', 'tfd.tfd_pedidotfd.tf01_i_codigo')
            ->where('z01_v_cgccpf', '=', $cpfNumeros)
            ->where('z01_d_nasc','=' , $data_nacimento)
            ->paginate(10);

        return $procediemntos;
    }

    public function emitirPedido(int $numPedido)
    {
        $pedido = DB::table('tfd.tfd_pedidotfd')
            ->select([
                'tfd_pedidotfd.*',
                'tfd_agendamentoprestadora.*',
                'cgs_und.*',
                'medicos.sd03_i_crm',
                'db_usuarios.nome',
                'rhcbo.rh70_estrutural',
                'rhcbo.rh70_descr',
                'db_depart.descrdepto',
                's115_c_cartaosus',
                DB::raw("
            CASE
                WHEN ambulatorial.medicos.sd03_i_tipo = 1 THEN cgmmedico.z01_nome
                ELSE ambulatorial.sau_medicosforarede.s154_c_nome
            END as nomemedico
        "),
                DB::raw("
            CASE
                WHEN ambulatorial.medicos.sd03_i_tipo = 1 THEN cgmdoc.z02_i_cns
                ELSE ambulatorial.sau_medicosforarede.s154_c_cns
            END as cnsmedico
        "),
                'cgm.z01_nome as nomeprest',
                'cgm.z01_munic as municprest',
                'cgm.z01_bairro as bairroprest',
                'cgm.z01_compl as complprest',
                'cgm.z01_uf as ufprest',
                'cgm.z01_numero as numprest',
                'cgm.z01_ender as enderprest',
                DB::raw("(
            SELECT array_to_string(array(
                SELECT sd63_c_nome
                FROM ambulatorial.sau_procedimento
                JOIN tfd.tfd_procpedidotfd ON tfd_procpedidotfd.tf23_i_procedimento = sau_procedimento.sd63_i_codigo
                WHERE tfd_procpedidotfd.tf23_i_pedidotfd = tfd_pedidotfd.tf01_i_codigo
            ), '\\n')
        ) as sd63_c_nome"),
            ])
            ->join('configuracoes.db_usuarios', 'configuracoes.db_usuarios.id_usuario', '=', 'tfd.tfd_pedidotfd.tf01_i_login')
            ->join('configuracoes.db_depart', 'db_depart.coddepto', '=', 'tfd.tfd_pedidotfd.tf01_i_depto')
            ->join('pessoal.rhcbo', 'rhcbo.rh70_sequencial', '=', 'tfd.tfd_pedidotfd.tf01_i_rhcbo')
            ->join('tfd.tfd_tipotratamento', 'tfd.tfd_tipotratamento.tf04_i_codigo', '=', 'tfd.tfd_pedidotfd.tf01_i_tipotratamento')
            ->join('tfd.tfd_situacaotfd', 'tfd.tfd_situacaotfd.tf26_i_codigo', '=', 'tfd.tfd_pedidotfd.tf01_i_situacao')
            ->join('tfd.tfd_tipotransporte', 'tfd.tfd_tipotransporte.tf27_i_codigo', '=', 'tfd.tfd_pedidotfd.tf01_i_tipotransporte')
            ->leftJoin('tfd.tfd_agendamentoprestadora', 'tfd.tfd_agendamentoprestadora.tf16_i_pedidotfd', '=', 'tfd.tfd_pedidotfd.tf01_i_codigo')
            ->leftJoin('tfd.tfd_prestadoracentralagend', 'tfd.tfd_prestadoracentralagend.tf10_i_codigo', '=', 'tfd.tfd_agendamentoprestadora.tf16_i_prestcentralagend')
            ->leftJoin('tfd.tfd_prestadora', 'tfd_prestadora.tf25_i_codigo', '=', 'tfd.tfd_prestadoracentralagend.tf10_i_prestadora')
            ->leftJoin('protocolo.cgm', 'cgm.z01_numcgm', '=', 'tfd.tfd_prestadora.tf25_i_cgm')
            ->join('ambulatorial.cgs_und', 'cgs_und.z01_i_cgsund', '=', 'tfd.tfd_pedidotfd.tf01_i_cgsund')
            ->leftJoin('ambulatorial.medicos', 'ambulatorial.medicos.sd03_i_codigo', '=', 'tfd.tfd_pedidotfd.tf01_i_profissionalsolic')
            ->leftJoin('protocolo.cgm as cgmmedico', 'cgmmedico.z01_numcgm', '=', 'medicos.sd03_i_cgm')
            ->leftJoin('protocolo.cgmdoc', 'cgmdoc.z02_i_cgm', '=', 'cgmmedico.z01_numcgm')
            ->leftJoin('ambulatorial.sau_medicosforarede', 'sau_medicosforarede.s154_i_medico', '=', 'medicos.sd03_i_codigo')
            ->leftJoin('ambulatorial.cgs_cartaosus', 'cgs_cartaosus.s115_i_cgs', '=', 'cgs_und.z01_i_cgsund')
            ->where('tfd.tfd_pedidotfd.tf01_i_codigo', 46)
            ->first();
        return $pedido;
    }

    public function getProcedimento()
    {
        return DB::table('ambulatorial.sau_procedimento')
            ->select('sd63_c_nome', 'sd63_i_codigo', 'sd63_c_procedimento')
            ->get();
    }


    public function getProcedimentoBucar($query)
    {
        // Se for apenas números, considera ID
        if (ctype_digit($query)) {

            $procedimento = DB::table('ambulatorial.sau_procedimento')
                ->select('sd63_c_nome', 'sd63_i_codigo', 'sd63_c_procedimento')
                ->where('sd63_i_codigo', '=', $query)
                ->first();

            if ($procedimento) {
                return [
                    'id' => $procedimento->sd63_i_codigo,
                    'descr' => $procedimento->sd63_c_nome,
                    'sd63_c_procedimento' => $procedimento->sd63_c_procedimento
                ];
            } else {
                return [];
            }
        }

        $query = strtolower(trim($query));

        return DB::table('ambulatorial.sau_procedimento')
            ->select('sd63_c_nome as descr', 'sd63_i_codigo as id', 'sd63_c_procedimento')
            ->whereRaw("unaccent(lower(sd63_c_nome)) LIKE unaccent(lower(?))", ["%{$query}%"])
            ->orderBy('sd63_c_nome')
            ->get();
    }

    public function getEspecialidadeBucar($query)
    {
        // Se for apenas números, considera ID
        if (ctype_digit($query)) {

            $procedimento = DB::table('pessoal.rhcbo')
                ->select('rh70_descr', 'rh70_sequencial')
                ->where('rh70_sequencial', '=', $query)
                ->first();

            if ($procedimento) {
                return [
                    'id' => $procedimento->rh70_sequencial,
                    'descr' => $procedimento->rh70_descr,
                ];
            } else {
                return [];
            }
        }

        $query = strtolower(trim($query));

        return DB::table('pessoal.rhcbo')
            ->select('rh70_descr as descr', 'rh70_sequencial as id')
            ->whereRaw("unaccent(lower(rh70_descr)) LIKE unaccent(lower(?))", ["%{$query}%"])
            ->orderBy('rh70_descr')
            ->get();
    }

    public function getEspecialidade()
    {
        return DB::table('pessoal.rhcbo')
            ->select('rh70_descr')->get();
    }

    public function getSituacaoPedido()
    {
        return DB::table('tfd.tfd_situacaotfd')
            ->select('tf26_i_codigo as codigo', 'tf26_c_descr as descr')->get();
    }

    public function getPrestadoras($query)
    {

        // Se for apenas números, considera ID
        if (ctype_digit($query)) {

            $procedimento = DB::table('tfd.tfd_prestadora')
                ->select('tf25_i_codigo as codigo', 'z01_nome as nome')
                ->join('cgm', 'tf25_i_cgm', '=', 'z01_numcgm')
                ->where('tf25_i_codigo', '=', $query)
                ->first();

            if ($procedimento) {
                return [
                    'id' => $procedimento->codigo,
                    'descr' => $procedimento->nome,
                ];
            } else {
                return [];
            }
        }

        $query = strtolower(trim($query));

        return DB::table('tfd.tfd_prestadora')
            ->select('z01_nome as descr', 'tf25_i_codigo as id')
            ->join('cgm', 'tf25_i_cgm', '=', 'z01_numcgm')
            ->whereRaw("unaccent(lower(z01_nome)) LIKE unaccent(lower(?))", ["%{$query}%"])
            ->orderBy('z01_nome')
            ->get();
    }

    public function getTipoTratamento()
    {
        return DB::table('tfd.tfd_tipotratamento')
            ->select('tf04_c_descr as descr', 'tf04_i_codigo as codigo')->get();
    }

    public function getListaProcedimentos(?string $dataInicial = null, ?string $dataFinal = null,
                                          $procedimentos_id,
                                          $tipoprocedimento,
                                          $prestadoras_id,
                                          $status_pedido,
                                          ?string $dataAgendamentoInicial = null,
                                          ?string $dataAgendamentoFinal = null,
                                          ?string $cgs_id = null,
                                          $especialidades_id,
                                          $situacao_pedido_id)
    {

        return  DB::table('tfd.tfd_pedidotfd as ped')
            ->leftJoin('pessoal.rhcbo as cbo', 'ped.tf01_i_rhcbo', '=', 'cbo.rh70_sequencial')
            ->leftJoin('tfd.tfd_procpedidotfd as pproc', 'pproc.tf23_i_pedidotfd', '=', 'ped.tf01_i_codigo')
            ->leftJoin('ambulatorial.sau_procedimento as proc', 'proc.sd63_i_codigo', '=', 'pproc.tf23_i_procedimento')
            ->leftJoin('ambulatorial.cgs_und', 'z01_i_cgsund', '=', 'tf01_i_cgsund')
            ->leftJoin('tfd.tfd_agendamentoprestadora as ag', 'ag.tf16_i_pedidotfd', '=', 'ped.tf01_i_codigo')
            ->leftJoin('tfd.tfd_prestadoracentralagend', 'tf16_i_prestcentralagend', '=', 'tf10_i_codigo')
            ->leftJoin('tfd.tfd_prestadora', 'tfd_prestadora.tf25_i_codigo', '=', 'tfd.tfd_prestadoracentralagend.tf10_i_prestadora')
            ->leftJoin('protocolo.cgm', 'cgm.z01_numcgm', '=', 'tfd.tfd_prestadora.tf25_i_cgm')
            ->leftjoin('tfd.tfd_situacaopedidotfd', 'ped.tf01_i_codigo', '=', 'tfd.tfd_situacaopedidotfd.tf28_i_pedidotfd')
            ->when($dataInicial && $dataFinal, function ($q) use ($dataInicial, $dataFinal) {
                $q->whereBetween('tf01_d_datapedido', [$dataInicial, $dataFinal]);
            })
            ->when($dataAgendamentoInicial && $dataAgendamentoFinal, function ($q) use ($dataAgendamentoInicial, $dataAgendamentoFinal) {
                $q->whereBetween('tf16_d_dataagendamento', [$dataAgendamentoInicial, $dataAgendamentoFinal]);
            })
            ->when($cgs_id, fn($q) => $q->where('ped.tf01_i_cgsund', $cgs_id))
            ->when($procedimentos_id, fn($q) => $q->where('tf23_i_procedimento', $procedimentos_id))
            ->when($tipoprocedimento, fn($q) => $q->where('tf01_i_tipotratamento', $tipoprocedimento))
            ->when($prestadoras_id, fn($q) => $q->where('tf10_i_prestadora', $prestadoras_id))
            ->when($status_pedido == 3, fn($q) => $q->whereNotNull('tf16_d_dataagendamento'))
            ->when($status_pedido == 2, fn($q) => $q->whereNull('tf16_d_dataagendamento'))
            ->when($especialidades_id, fn($q) => $q->where('rh70_sequencial', $especialidades_id))
            ->when($situacao_pedido_id, fn($q) => $q->where('tf28_i_situacao', $situacao_pedido_id))
            ->select('proc.sd63_c_nome AS procedimento', 'cbo.rh70_descr AS especialidade', 'tf01_i_codigo as codigo', 'tf01_i_cgsund as cgs',
                'z01_v_nome as nomepaciente', 'tf01_d_datapedido as datapedido',
                'tf01_t_obs as obs', 'tf01_i_emergencia as emergencia' , 'cgm.z01_nome as nomeprest', 'tf16_d_dataagendamento as data_agendamento',
                'cgs_und.z01_v_telcel as celular', 'cgs_und.z01_v_telef as telefone')->get()->toArray();
    }


    public function getMotoristas($query)
    {

        // Se for apenas números, considera ID
        if (ctype_digit($query)) {
            $motors = DB::table('veiculos.veicmotoristas')
                ->distinct()
                ->select([
                    'veicmotoristas.ve05_codigo as codigo',
                    'veicmotoristas.ve05_numcgm',
                    'cgm.z01_cgccpf',
                    'cgm.z01_nome as nome',
                    'veicmotoristas.ve05_habilitacao',
                    'veicmotoristas.ve05_veiccadcategcnh',
                    'veicmotoristas.ve05_dtvenc',
                    'veicmotoristas.ve05_dtprimcnh',
                    'veicmotoristas.ve05_veiccadmotoristasit',
                ])
                ->join('protocolo.cgm', 'cgm.z01_numcgm', '=', 'veiculos.veicmotoristas.ve05_numcgm')
                ->join('veiculos.veiccadcategcnh', 'veiculos.veiccadcategcnh.ve30_codigo', '=', 'veiculos.veicmotoristas.ve05_veiccadcategcnh')
                ->join('veiculos.veiccadmotoristasit', 'veiculos.veiccadmotoristasit.ve33_codigo', '=', 'veiculos.veicmotoristas.ve05_veiccadmotoristasit')
                ->leftJoin('veiculos.veicmotoristascentral', 'veiculos.veicmotoristascentral.ve41_veicmotoristas', '=', 'veiculos.veicmotoristas.ve05_codigo')
                ->join('veiculos.veiccadcentral', 'veiculos.veiccadcentral.ve36_sequencial', '=', 'veiculos.veicmotoristascentral.ve41_veiccadcentral')
                ->leftJoin('veiculos.veiccadcentraldepart', 'veiculos.veiccadcentraldepart.ve37_veiccadcentral', '=', 'veiculos.veiccadcentral.ve36_sequencial')
                ->leftJoin('pessoal.rhpessoal', 'cgm.z01_numcgm', '=', 'rhpessoal.rh01_numcgm')
                ->where('veiculos.veicmotoristas.ve05_codigo', $query)
                ->orderBy('cgm.z01_nome')
                ->first();

            if ($motors) {
                return [
                    'id' => $motors->codigo,
                    'descr' => $motors->nome,
                ];
            } else {
                return [];
            }
        }

        $query = strtolower(trim($query));
        return DB::table('veiculos.veicmotoristas')
            ->distinct()
            ->select([
                'veicmotoristas.ve05_codigo as id',
                'veicmotoristas.ve05_numcgm',
                'cgm.z01_cgccpf',
                'cgm.z01_nome as descr',
                'veicmotoristas.ve05_habilitacao',
                'veicmotoristas.ve05_veiccadcategcnh',
                'veicmotoristas.ve05_dtvenc',
                'veicmotoristas.ve05_dtprimcnh',
                'veicmotoristas.ve05_veiccadmotoristasit',
            ])
            ->join('protocolo.cgm', 'cgm.z01_numcgm', '=', 'veiculos.veicmotoristas.ve05_numcgm')
            ->join('veiculos.veiccadcategcnh', 'veiculos.veiccadcategcnh.ve30_codigo', '=', 'veiculos.veicmotoristas.ve05_veiccadcategcnh')
            ->join('veiculos.veiccadmotoristasit', 'veiculos.veiccadmotoristasit.ve33_codigo', '=', 'veiculos.veicmotoristas.ve05_veiccadmotoristasit')
            ->leftJoin('veiculos.veicmotoristascentral', 'veiculos.veicmotoristascentral.ve41_veicmotoristas', '=', 'veiculos.veicmotoristas.ve05_codigo')
            ->join('veiculos.veiccadcentral', 'veiculos.veiccadcentral.ve36_sequencial', '=', 'veiculos.veicmotoristascentral.ve41_veiccadcentral')
            ->leftJoin('veiculos.veiccadcentraldepart', 'veiculos.veiccadcentraldepart.ve37_veiccadcentral', '=', 'veiculos.veiccadcentral.ve36_sequencial')
            ->leftJoin('pessoal.rhpessoal', 'cgm.z01_numcgm', '=', 'rhpessoal.rh01_numcgm')
            ->whereRaw("unaccent(lower(cgm.z01_nome)) LIKE unaccent(lower(?))", ["%{$query}%"])
            ->orderBy('cgm.z01_nome')
            ->get();
    }
}
