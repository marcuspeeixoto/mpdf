<?php

namespace App\Repositories\Saude\TFD;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use stdClass;

class RegulacaoVeiculoRepository
{

    public function __construct()
    {
    }


    public function getProcedimento()
    {
        return DB::table('ambulatorial.sau_procedimento')
            ->select('sd63_c_nome', 'sd63_i_codigo', 'sd63_c_procedimento')
            ->get();
    }


    public function getEspecialidade()
    {
        return DB::table('pessoal.rhcbo')
            ->select('rh70_descr')->get();
    }

    public function getTipoTratamento()
    {
        return DB::table('tfd.tfd_tipotratamento')
            ->select('tf04_c_descr as descr', 'tf04_i_codigo as codigo')->get();
    }


    public function getListaVeiculos($filters)
    {
        return DB::table('tfd.tfd_veiculodestino')
            ->leftJoin('veiculos.veiculos', 'veiculos.ve01_codigo', '=', 'tfd_veiculodestino.tf18_i_veiculo')
            ->leftJoin('veiculos.veiccadmodelo', 'veiccadmodelo.ve22_codigo', '=', 'veiculos.ve01_veiccadmodelo')
            ->leftJoin('veiculos.veiccadmarca', 'veiccadmarca.ve21_codigo', '=', 'veiculos.ve01_veiccadmarca')
            ->join('tfd.tfd_destino', 'tfd_destino.tf03_i_codigo', '=', 'tfd_veiculodestino.tf18_i_destino')
            ->leftJoin('veiculos.veiccadcor', 'veiccadcor.ve23_codigo', '=', 'veiculos.ve01_veiccadcor')
            ->leftJoin('veiculos.veiculoscomb', function ($join) {
                $join->on('veiculoscomb.ve06_veiculos', '=', 'veiculos.ve01_codigo')
                    ->where('veiculoscomb.ve06_padrao', '=', true);
            })
            ->leftJoin('veiccadcomb', 'veiccadcomb.ve26_codigo', '=', 'veiculoscomb.ve06_veiccadcomb')
            ->leftJoin('tfd.tfd_passageiroveiculo', 'tfd_passageiroveiculo.tf19_i_veiculodestino', '=', 'tfd_veiculodestino.tf18_i_codigo')
            ->select(
                'veiculos.ve01_codigo',
                'veiculos.ve01_placa',
                'veiccadmarca.ve21_descr',
                'veiccadcor.ve23_descr',
                'veiccadcomb.ve26_descr',
                'tf18_d_datasaida',
                've01_quantcapacidad',
                've22_descr',
                'tf03_c_descr as destino',
                DB::raw('COUNT(tfd_passageiroveiculo.tf19_i_codigo) as total_passageiros'),
                DB::raw('(ve01_quantcapacidad - COUNT(tfd_passageiroveiculo.tf19_i_codigo)) as vagas_livres')

            )
            ->where('tf18_d_datasaida', '>=', now())
            ->groupBy(
                'veiculos.ve01_codigo',
                'veiculos.ve01_placa',
                'veiccadmarca.ve21_descr',
                'veiccadcor.ve23_descr',
                'veiccadcomb.ve26_descr',
                'tf18_d_datasaida',
                've01_quantcapacidad',
                've22_descr',
                'tf03_c_descr',
            )
            ->paginate(10)->appends(['abaTabela' => 'abaVeiculos']);
    }

    public function getSaidasVeiculosAtivas($filters): LengthAwarePaginator
    {
        // Remove campos vazios (null, '', false etc)
        $filters = array_filter($filters);

        $query = DB::table('tfd.tfd_veiculodestino')
            ->leftJoin('veiculos.veiculos', 'veiculos.ve01_codigo', '=', 'tfd_veiculodestino.tf18_i_veiculo')
            ->leftJoin('veiculos.veiccadmodelo', 'veiccadmodelo.ve22_codigo', '=', 'veiculos.ve01_veiccadmodelo')
            ->leftJoin('veiculos.veiccadmarca', 'veiccadmarca.ve21_codigo', '=', 'veiculos.ve01_veiccadmarca')
            ->join('tfd.tfd_destino', 'tfd_destino.tf03_i_codigo', '=', 'tfd_veiculodestino.tf18_i_destino')
            ->leftJoin('veiculos.veiccadcor', 'veiccadcor.ve23_codigo', '=', 'veiculos.ve01_veiccadcor')
            ->leftJoin('veiculos.veiculoscomb', function ($join) {
                $join->on('veiculoscomb.ve06_veiculos', '=', 'veiculos.ve01_codigo')
                    ->where('veiculoscomb.ve06_padrao', '=', true);
            })
            ->leftJoin('veiculos.veiccadcomb', 'veiccadcomb.ve26_codigo', '=', 'veiculoscomb.ve06_veiccadcomb')
            ->leftJoin('tfd.tfd_passageiroveiculo', 'tfd_passageiroveiculo.tf19_i_veiculodestino', '=', 'tfd_veiculodestino.tf18_i_codigo')
            ->select(
                'tf18_i_codigo',
                'veiculos.ve01_codigo',
                'veiculos.ve01_placa',
                'veiccadmarca.ve21_descr',
                'veiccadcor.ve23_descr',
                'veiccadcomb.ve26_descr',
                'tf18_d_datasaida',
                've01_quantcapacidad',
                've22_descr',
                'tf03_c_descr as destino',
                DB::raw('COUNT(tfd_passageiroveiculo.tf19_i_codigo) as total_passageiros'),
                DB::raw('(ve01_quantcapacidad - COUNT(tfd_passageiroveiculo.tf19_i_codigo)) as vagas_livres')
            );

        $query->when(isset($filters['placa']), function ($q) use ($filters) {
            $q->where('veiculos.ve01_placa', 'ilike', "%{$filters['placa']}%");
        });

        $query->when(isset($filters['datasaida']), function ($q) use ($filters) {
            $q->whereDate('tf18_d_datasaida', $filters['datasaida']);
        });

        $query->when(isset($filters['pacienteid_field']), function ($q) use ($filters) {
            $q->where('tfd_passageiroveiculo.tf19_i_cgsund', $filters['pacienteid_field']);
        });

        $query->when(isset($filters['destinoid_field']), function ($q) use ($filters) {
            $q->where('tfd_destino.tf03_i_codigo', $filters['destinoid_field']);
        });
        $query->where('tf18_d_datasaida', '>=', now());
        return $query->groupBy(
            'tf18_i_codigo',
            'veiculos.ve01_codigo',
            'veiculos.ve01_placa',
            'veiccadmarca.ve21_descr',
            'veiccadcor.ve23_descr',
            'veiccadcomb.ve26_descr',
            'tf18_d_datasaida',
            've01_quantcapacidad',
            've22_descr',
            'tf03_c_descr',
        )->orderBy('tf18_d_datasaida')
            ->paginate(200)
            ->appends(['abaTabela' => 'abaVeiculos']);
    }



    public function buscarSaidas($filters)
    {
        $query = DB::table('tfd.tfd_veiculodestino')
            ->join('veiculos', 'veiculos.ve01_codigo', '=', 'tfd_veiculodestino.tf18_i_veiculo')
            ->join('veiccadmodelo', 'veiccadmodelo.ve22_codigo', '=', 'veiculos.ve01_veiccadmodelo')
            ->join('veiccadmarca', 'veiccadmarca.ve21_codigo', '=', 'veiculos.ve01_veiccadmarca')
            ->leftJoin('veiccadcor', 'veiccadcor.ve23_codigo', '=', 'veiculos.ve01_veiccadcor')
            ->leftJoin('veiculoscomb', function ($join) {
                $join->on('veiculoscomb.ve06_veiculos', '=', 'veiculos.ve01_codigo')
                    ->where('veiculoscomb.ve06_padrao', '=', true);
            })
            ->leftJoin('veiccadcomb', 'veiccadcomb.ve26_codigo', '=', 'veiculoscomb.ve06_veiccadcomb')
            ->leftJoin('tfd_passageiroveiculo', 'tfd_passageiroveiculo.tf19_i_veiculodestino', '=', 'tfd_veiculodestino.tf18_i_codigo')
            ->select(
                'veiculos.ve01_codigo',
                'veiculos.ve01_placa',
                'veiccadmarca.ve21_descr',
                'veiccadcor.ve23_descr',
                'veiccadcomb.ve26_descr',
                'tf18_d_datasaida',
                've01_quantcapacidad',
                've22_descr',
                DB::raw('COUNT(tfd_passageiroveiculo.tf19_i_codigo) as total_passageiros'),
                DB::raw('(ve01_quantcapacidad - COUNT(tfd_passageiroveiculo.tf19_i_codigo)) as vagas_livres')
            );
//            ->where('tf18_d_datasaida', '>=', now());

        // Filtros dinâmicos
        if ($filters->filled('placa')) {
            $query->where('veiculos.ve01_placa', 'ilike', "%{$request->placa}%");
        }
        if ($filters->filled('modelo')) {
            $query->where('veiccadmodelo.ve22_descr', 'ilike', "%{$request->modelo}%");
        }

        $veiculos = $query
            ->groupBy(
                'veiculos.ve01_codigo',
                'veiculos.ve01_placa',
                'veiccadmarca.ve21_descr',
                'veiccadcor.ve23_descr',
                'veiccadcomb.ve26_descr',
                'tf18_d_datasaida',
                've01_quantcapacidad',
                've22_descr'
            )
            ->paginate(1000);
        return $veiculos;
    }


    public function getDestinos($query)
    {

        // Se for apenas números, considera ID
        if (ctype_digit($query)) {
            $procedimento = DB::table('tfd.tfd_destino')
                ->select('tf03_i_codigo as codigo', 'tf03_c_descr as nome')
                ->where('tf03_i_codigo', '=', $query)
                ->where(function ($q) {
                    $q->whereNull('tf03_d_validadefim')
                        ->orWhereDate('tf03_d_validadefim', '>=', now());
                })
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

        return DB::table('tfd.tfd_destino')
            ->select('tf03_i_codigo as id', 'tf03_c_descr as descr')
            ->where(function ($q) {
                $q->whereNull('tf03_d_validadefim')
                    ->orWhereDate('tf03_d_validadefim', '>=', now());
            })
            ->whereRaw("unaccent(lower(tf03_c_descr)) LIKE unaccent(lower(?))", ["%{$query}%"])
            ->orderBy('tf03_c_descr')
            ->get();

    }

    public function getCGS($query)
    {

        // Se for apenas números, considera ID
        if (ctype_digit($query)) {

            $procedimento = DB::table('ambulatorial.cgs_und')
                ->select('z01_i_cgsund as codigo', 'z01_v_nome as nome', 'z01_v_telcel')
                ->where('z01_i_cgsund', '=', $query)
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

        return DB::table('ambulatorial.cgs_und')
            ->select('z01_v_nome as descr', 'z01_i_cgsund as id', 'z01_v_telcel')
            ->whereRaw("unaccent(lower(z01_v_nome)) LIKE unaccent(lower(?))", ["%{$query}%"])
            ->orderBy('z01_v_nome')
            ->get();
    }

    public function getVeiculos($filters)
    {
        return DB::table('veiculos.veiculos')
            ->join('veiculos.veiccentral', 've01_codigo', '=' , 've40_veiculos')
            ->join('veiculos.veiccadcentral', 've40_veiccadcentral', '=' , 've36_sequencial')
            ->leftJoin('veiccadmodelo', 'veiccadmodelo.ve22_codigo', '=', 'veiculos.ve01_veiccadmodelo')
            ->leftJoin('veiccadmarca', 'veiccadmarca.ve21_codigo', '=', 'veiculos.ve01_veiccadmarca')
            ->leftJoin('veiccadcor', 'veiccadcor.ve23_codigo', '=', 'veiculos.ve01_veiccadcor')
            ->leftJoin('veiculoscomb', function ($join) {
                $join->on('veiculoscomb.ve06_veiculos', '=', 'veiculos.ve01_codigo')
                    ->where('veiculoscomb.ve06_padrao', '=', true);
            })
            ->leftJoin('veiccadcomb', 'veiccadcomb.ve26_codigo', '=', 'veiculoscomb.ve06_veiccadcomb')
            ->where('veiculos.ve01_ativo', '=', '1')
            ->where('veiccadcentral.ve36_coddepto', '=', 18)
            ->select(
                'veiculos.ve01_codigo',
                'veiculos.ve01_placa as placa',
                'veiccadmarca.ve21_descr as marca',
                'veiccadcor.ve23_descr as cor',
                'veiccadcomb.ve26_descr',
                've22_descr as descricao'
            )->get();
    }

    public function getCapacidadeVeiculo($veiculoId, $destinoId){

        $veiculo = DB::table('veiculos.veiculos')
            ->select('ve01_quantcapacidad as capacidade')
            ->where('ve01_codigo', $veiculoId)
            ->first();

        if (!$veiculo) {
            throw new \Exception('Veículo selecionado não existe.');
        }

        // Conta passageiros vinculados à viagem
        $totalPassageiros = DB::table('tfd_passageiroveiculo')
            ->where('tf19_i_veiculodestino', $destinoId)
            ->count();

        $veiculoCapacidade = new StdClass();
        $veiculoCapacidade->capacidade = $veiculo->capacidade;
        $veiculoCapacidade->ocupacao = $totalPassageiros;
        $veiculoCapacidade->disponiveis = $veiculo->capacidade - $totalPassageiros;

        return $veiculoCapacidade;
    }

    public function getListacgs(?string $cgs_id = null): array
    {
        return  DB::table('ambulatorial.cgs_und')
            ->when($cgs_id, fn($q) => $q->where('z01_i_cgsund', $cgs_id))
            ->select('z01_v_telcel as celular', 'z01_v_telef as telefone','z01_i_cgsund as cgs', 'z01_v_nome as nomepaciente')
            ->get()->toArray();
    }
}
