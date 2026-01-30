<?php
namespace App\Services\Regulacao;

use App\Models\Regulacao\TFDAcompanhante;
use App\Models\Regulacao\TfdAgendasaida;
use App\Models\Regulacao\TfdPedidoTfd;
use App\Models\Regulacao\TfdPrestadoraCentralAgend;
use App\Models\Regulacao\TFDSituacaoPedidoTFD;
use App\Models\Regulacao\VeiculoDestino;
use App\Models\Regulacao\PassageiroVeiculo;
use App\Models\Regulacao\TFDAgendamentoPrestadora;
use Carbon\Carbon;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;

class VeiculoDestinoService
{
    public function listarTodos()
    {
        return VeiculoDestino::with('passageiros')->paginate(10);
    }

    public function listarTodosPassageirosSemVeiculo(): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {

        return DB::table('tfd_veiculodestino')
            ->join('tfd_destino', 'tf03_i_codigo', '=', 'tf18_i_destino')
            ->join('tfd_passageiroveiculo', 'tf19_i_veiculodestino', '=', 'tf18_i_codigo')
            ->join('cgs_und', 'tf19_i_cgsund', '=', 'z01_i_cgsund')
            ->whereNull('tf18_i_veiculo')
            ->orderByDesc('tf19_i_codigo')
            ->paginate(10);
    }


    public function listarTodosPassageirosSemVeiculoFiltro($filters): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        $sqlBuild = DB::table('tfd.tfd_veiculodestino')
            ->join('tfd.tfd_destino', 'tf03_i_codigo', '=', 'tf18_i_destino')
            ->join('tfd.tfd_passageiroveiculo', 'tf19_i_veiculodestino', '=', 'tf18_i_codigo')
            ->join('ambulatorial.cgs_und', 'tf19_i_cgsund', '=', 'z01_i_cgsund')
            ->orderByDesc('tf19_i_codigo');
//            ->whereNull('tf18_i_veiculo');

        // Filtros condicionais
        if (!empty($filters['datasaida'])) {
            // Converter "30/09/2025" para formato do banco (Y-m-d)
            $data = \Carbon\Carbon::createFromFormat('d/m/Y', $filters['datasaida'])->format('Y-m-d');
            $sqlBuild->whereDate('tf18_d_datasaida', $data);
        }

        if (!empty($filters['pacienteid_field'])) {
            $sqlBuild->where('z01_i_cgsund', $filters['pacienteid_field']);
        }

        if (!empty($filters['destinoid_field'])) {
            $sqlBuild->where('tf18_i_destino', $filters['destinoid_field']);
        }

        return $sqlBuild->paginate(10);

    }

    public function criarDestinoComPassageiros(array $dados): VeiculoDestino
    {
        try {
            Log::info('Iniciando criarDestinoComPassageiros', $dados);
            // 1. Validar se paciente e acompanhante são iguais
            if (!empty($dados['cgs_id']) && !empty($dados['cgs_id_acompanhante'])
                && $dados['cgs_id'] == $dados['cgs_id_acompanhante']) {
                throw ValidationException::withMessages([
                    'cgs_id_acompanhante' => ['O ACOMPANHANTE não pode ser igual ao PACIENTE.']
                ]);
            }

            return DB::transaction(function () use ($dados) {

                Log::info('Passo 1: verificando destino existente');

                // 2. Verifica se já existe destino igual (mesma data + destino)
//                $destino = VeiculoDestino::where('tf18_i_destino', $dados['tf18_i_destino'])
//                    ->whereDate('tf18_d_datasaida', $dados['tf18_d_datasaida'])
//                    ->first();

                // 3. Se não existe, cria um novo
                //if (!$destino) {
                    Log::info('Criando novo destino');
                    $destino = VeiculoDestino::create([
                        'tf18_i_veiculo'     => $dados['tf18_i_veiculo'] ?? null,
                        'tf18_i_destino'     => $dados['tf18_i_destino'],
                        'tf18_i_motorista'   => $dados['tf18_i_motorista'] ?? null,
                        'tf18_d_datasaida'   => $dados['tf18_d_datasaida'] ?? null,
                        'tf18_c_horasaida'   => $dados['tf18_c_horasaida'] ?? null,
                        'tf18_d_dataretorno' => $dados['tf18_d_dataretorno'] ?? null,
                        'tf18_c_horaretorno' => $dados['tf18_c_horaretorno'] ?? null,
                    ]);
                //}
                Log::info('Passo 2: destino obtido', ['id' => $destino->tf18_i_codigo]);
                // 4. Antes de criar passageiro, valida duplicidade no mesmo destino
                $duplicado = PassageiroVeiculo::where('tf19_i_veiculodestino', $destino->tf18_i_codigo)
                    ->where('tf19_i_fica', $dados['fica'])
                    ->where(function ($q) use ($dados) {
                        if (!empty($dados['cgs_id'])) {
                            $q->orWhere('tf19_i_cgsund', $dados['cgs_id']);
                        }
                        if (!empty($dados['cgs_id_acompanhante'])) {
                            $q->orWhere('tf19_i_cgsund', $dados['cgs_id_acompanhante']);
                        }
                    })
                    ->exists();

                if ($duplicado) {
                    Log::warning('Erro de validação antes de lançar exceção', $dados);
                    throw ValidationException::withMessages([
                        'cgs_id' => ['Esse passageiro ou acompanhante já está vinculado a este destino e data.'],
                    ]);
                }


                // 5. Antes de criar passageiro, valida duplicidade no mesmo destino para mesma data
                $duplicadoDestino = DB::table('tfd_passageiroveiculo')
                    ->join('tfd_veiculodestino', 'tfd_passageiroveiculo.tf19_i_veiculodestino', '=', 'tfd_veiculodestino.tf18_i_codigo')
                    ->whereDate('tfd_veiculodestino.tf18_d_datasaida', '=', $dados['tf18_d_datasaida']) // $data no formato Y-m-d
                    ->where('tf19_i_fica', $dados['fica'])
                    ->where(function ($q) use ($dados) {
                        if (!empty($dados['cgs_id'])) {
                            $q->orWhere('tf19_i_cgsund', $dados['cgs_id']);
                        }
                        if (!empty($dados['cgs_id_acompanhante'])) {
                            $q->orWhere('tf19_i_cgsund', $dados['cgs_id_acompanhante']);
                        }
                    })
                    ->select('tfd_passageiroveiculo.*', 'tfd_veiculodestino.*')
                    ->exists();

                if ($duplicadoDestino) {
                    Log::warning('Erro de validação antes de lançar exceção 2', $dados);
                    throw ValidationException::withMessages([
                        'cgs_id' => ['Esse passageiro ou acompanhante já está vinculado a outro destino com mesma data.'],
                    ]);
                }

                // CRIA PEDIDO TFD
                $pedido = $this->criarPedido(['tf01_i_cgsund' => $dados['cgs_id']]);


                if(!$pedido){
                    Log::warning('Erro de validação antes de lançar exceção 3', $dados);
                    throw ValidationException::withMessages([
                        'cgs_id' => ['Erro ao criar o Pedido.'],
                    ]);
                }
                // 5. Cria os passageiros vinculados ao destino
                if (!empty($dados['cgs_id'])) {
                    $passageiroVeiculo = null;
                    if (!empty($dados['cgs_id_acompanhante'])) {
                        $passageiroVeiculo = PassageiroVeiculo::create([
                            'tf19_i_cgsund'         => $dados['cgs_id_acompanhante'],
                            'tf19_i_veiculodestino' => $destino->tf18_i_codigo,
                            'tf19_i_pedidotfd'      => $pedido->tf01_i_codigo,
                            'tf19_i_valido'         => 1,
                            'tf19_i_tipopassageiro' => 2,
                            'tf19_i_colo'           => 2,
                            'tf19_i_fica'           => $dados['fica'],
                        ]);
                        Log::info('passageiroVeiculoAcompanhante OK', [
                            'passageiroVeiculoAcompanhante' => $passageiroVeiculo->tf19_i_codigo
                        ]);
                        TFDAcompanhante::create([
                            'tf13_i_cgsund'               => $dados['cgs_id_acompanhante'],
                            'tf13_i_motivoacompanhamento' => 1,
                            'tf13_i_pedidotfd'            => $pedido->tf01_i_codigo,
                            'tf13_i_anulado'              => 2,
                        ]);
                        Log::info('TFDAcompanhante OK', [
                            'TFDAcompanhante' => $passageiroVeiculo->tf13_i_codigo
                        ]);
                    }

                    PassageiroVeiculo::create([
                        'tf19_i_cgsund'         => $dados['cgs_id'],
                        'tf19_i_veiculodestino' => $destino->tf18_i_codigo,
                        'tf19_i_pedidotfd'      => $pedido->tf01_i_codigo,
                        'tf19_i_valido'         => 1,
                        'tf19_i_tipopassageiro' => 1,
                        'tf19_i_colo'           => 2,
                        'tf19_i_fica'           => $dados['fica'],
                        'tf19_c_localsaida'     => $dados['tf19_c_localsaida'],
                        'tf19_i_acompanhante'   => $passageiroVeiculo === null ? null : $passageiroVeiculo->tf19_i_codigo,
                    ]);
                    Log::info('PassageiroVeiculo OK', [
                        'TFDAcompanhante' => 10
                    ]);

                    $prestador = null;
                    if($dados['prestadores_id']){
                        $prestador = DB::table('tfd.tfd_prestadoracentralagend')->where('tf10_i_prestadora','=', $dados['prestadores_id'])->first();
                        if(!$prestador){
                            throw new \Exception('Prestador não incluído em uma Central Agendamento.');
                        }
                    }
                    $prestador_nome = " ";
                    if(!isset($dados['prestadores_id'])){
                        $prestador_nome = $dados['prestadores_nome'];
                    }

                    TFDAgendamentoPrestadora::create([
                        'tf16_i_prestcentralagend' => $prestador ? $prestador->tf10_i_codigo : null,
                        'tf16_i_pedidotfd' => $pedido->tf01_i_codigo,
                        'tf16_d_dataagendamento' => $dados['tf18_d_datasaida'],
                        'tf16_c_horaagendamento' => $dados['tf16_c_horaagendamento'],
                        'tf16_c_nomeprestadora' => $prestador_nome,
                    ]);
                    Log::info('TFDAgendamentoPrestadora OK', [
                        'TFDAgendamentoPrestadora' => 11
                    ]);

                }
                Log::info('Finalizando criarDestinoComPassageiros OK', [
                    'destino' => $destino->tf18_i_codigo
                ]);
                return $destino;
            });
        } catch (\Throwable $e) {

            Log::error('Erro em criarDestinoComPassageiros: '.$e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            throw $e; // deixa o Laravel retornar o erro JSON/AJAX
        }
    }



    public function atualizarDestinoPassageiros(VeiculoDestino $destino, array $dados): VeiculoDestino
    {

        return DB::transaction(function () use ($destino, $dados) {
            $destino->update([
                'tf18_i_veiculo'     => $dados['tf18_i_veiculo'] ?? null,
                'tf18_i_destino'     => $dados['tf18_i_destino'],
                'tf18_i_motorista'   => $dados['tf18_i_motorista'] ?? null,
                'tf18_d_datasaida'   => $dados['tf18_d_datasaida'] ?? null,
                'tf18_c_horasaida'   => $dados['tf18_c_horasaida'] ?? null,
                'tf18_d_dataretorno' => $dados['tf18_d_dataretorno'] ?? null,
                'tf18_c_horaretorno' => $dados['tf18_c_horaretorno'] ?? null,
            ]);


            return $destino;
        });
    }

    public function excluirDestino(VeiculoDestino $destino): void
    {
        DB::transaction(function () use ($destino) {
            $destino->passageiros()->delete();
            $destino->delete();
        });
    }

    /**
     * @throws \Throwable
     */
    public function excluirPassageiroDestino(PassageiroVeiculo $passageiroVeiculo): void
    {
        $passageiroVeiculo->delete();
    }

    public function excluirViagem(VeiculoDestino $veiculoDestino): void
    {
        try{
            $viagem = PassageiroVeiculo::where('tf19_i_veiculodestino',$veiculoDestino->tf18_i_codigo)
                ->first();
            if ($viagem) {
                throw new \Exception('Já existe passageiros vinculados a esta  viagem.');
            }
            $veiculoDestino->delete();
        }catch (\Exception $e){
            throw new \Exception($e->getMessage());
        }
    }


    /**
     * Atualiza um registro da tabela VeiculoDestino.
     *
     * @param int $id
     * @param array $dados
     * @return VeiculoDestino
     * @throws Exception
     */
    public function updateViagem(int $id, array $dados): VeiculoDestino
    {
        return DB::transaction(function () use ($id, $dados) {

            $viagem = VeiculoDestino::find($id);

            if (!$viagem) {
                throw new Exception('Registro não encontrado.');
            }
            $this->validarCapacidadeVeiculo($dados['tf18_i_veiculo'], $viagem->tf18_i_codigo, $dados['tf18_d_datasaida']);

            $viagem->update([
                'tf18_i_veiculo'     => $dados['tf18_i_veiculo'],
                'tf18_i_motorista'     => $dados['tf18_i_motorista'],
                'tf18_i_destino'     => $dados['tf18_i_destino'],
                'tf18_d_datasaida'   => $dados['tf18_d_datasaida'],
                'tf18_c_horasaida'   => $dados['tf18_c_horasaida'],
                'tf18_d_dataretorno' => $dados['tf18_d_dataretorno'],
                'tf18_c_horaretorno' => $dados['tf18_c_horaretorno'],
            ]);

            return $viagem;
        });
    }

    /**
     * Atualiza um registro da tabela .
     *
     * @param int $id
     * @param array $dados
     * @return PassageiroVeiculo
     * @throws Exception
     */
    public function updatePassageiroViagem(int $id, array $dados): ?PassageiroVeiculo
    {


        // Loga todas as queries executadas
        DB::listen(function ($query) {
            \Log::debug('SQL', [
                'sql' => $query->sql,
                'bindings' => $query->bindings,
                'time' => $query->time,
            ]);
        });

        try {
            DB::beginTransaction();

            \Log::info("Iniciando atualização do passageiro viagem", compact('id', 'dados'));

            $passageiro = PassageiroVeiculo::with('destino')->find($id);

            if (!$passageiro) {
                throw new \Exception("Passageiro {$id} não encontrado");
            }
            $passageiro->update([
                'tf19_i_fica' => $dados['fica'],
                'tf19_c_localsaida'     => $dados['tf19_c_localsaida'],
            ]);
            // Atualiza acompanhante
            $acompanhante = TFDAcompanhante::where('tf13_i_pedidotfd', $passageiro->tf19_i_pedidotfd)->first();
            if ($acompanhante) {
                $acompanhante->update(['tf13_i_cgsund' => $dados['cgs_acompanhante']]);
            } elseif (!empty($dados['cgs_acompanhante'])) {
                PassageiroVeiculo::create([
                    'tf19_i_cgsund'         => $dados['cgs_acompanhante'],
                    'tf19_i_veiculodestino' => $dados['id_destino'],
                    'tf19_i_pedidotfd'      => $passageiro->tf19_i_pedidotfd,
                    'tf19_i_valido'         => 1,
                    'tf19_i_tipopassageiro' => 2,
                    'tf19_i_colo'           => 2,
                    'tf19_c_localsaida'     => $dados['tf19_c_localsaida'],
                    'tf19_i_fica'           => $dados['fica'],
                ]);

                TFDAcompanhante::create([
                    'tf13_i_cgsund'               => $dados['cgs_acompanhante'],
                    'tf13_i_motivoacompanhamento' => 1,
                    'tf13_i_pedidotfd'            => $passageiro->tf19_i_pedidotfd,
                    'tf13_i_anulado'              => 2,
                ]);
            }

            // Atualiza ou cria agendamento
            $agendamento = TFDAgendamentoPrestadora::where('tf16_i_pedidotfd', $passageiro->tf19_i_pedidotfd)->first();
            $prestador_nome = '';
            $prestador = null;
            if(isset($dados['prestadores_id'])){
                $prestador = DB::table('tfd.tfd_prestadoracentralagend')->where('tf10_i_prestadora','=', $dados['prestadores_id'])->first();
                if(!$prestador){
                    throw new \Exception('Prestador não incluído em uma Central Agendamento.');
                }
            }

            if(!isset($dados['prestadores_id'])){
                $prestador_nome = $dados['prestadores_nome'];
            }
            if ($agendamento) {
                $agendamento->update([
                    'tf16_i_prestcentralagend' => $prestador ? $prestador->tf10_i_codigo : null,
                    'tf16_c_horaagendamento'   => $dados['tf16_c_horaagendamento'] ?? null,
                    'tf16_c_nomeprestadora' => $prestador_nome,
                ]);
            } else {
                TFDAgendamentoPrestadora::create([
                    'tf16_i_prestcentralagend' => $prestador ? $prestador->tf10_i_codigo : null,
                    'tf16_i_pedidotfd'         => $passageiro->tf19_i_pedidotfd,
                    'tf16_d_dataagendamento'   => $passageiro->destino->tf18_d_datasaida ?? null,
                    'tf16_c_horaagendamento'   => $dados['tf16_c_horaagendamento'] ?? null,
                    'tf16_c_nomeprestadora' => $prestador_nome,
                ]);
            }

            DB::commit();

            \Log::info("Transação commitada com sucesso", ['passageiro' => $id]);

            return $passageiro->fresh([
                'destino',
                'cgs',
                'pedido',
                'pedido.agendamentoPrestadora.prestadoraCentralAgend.prestadora.cgm',
                'pedido.acompanhante.cgs'
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            \Log::error("Erro na atualização do passageiro viagem", [
                'id' => $id,
                'erro' => $e->getMessage(),
                'arquivo' => $e->getFile(),
                'linha' => $e->getLine(),
            ]);
            throw $e;
        }
    }


    /**
     * Valida se o veículo escolhido comporta a quantidade de passageiros vinculados.
     *
     * @param int $veiculoId
     * @param int $viagemId
     * @throws Exception
     */
    protected function validarCapacidadeVeiculo(int $veiculoId, int $viagemId, $dataViagem): void
    {
        // Busca capacidade do veículo
        $veiculo = DB::table('veiculos.veiculos')
            ->select('ve01_quantcapacidad as capacidade')
            ->where('ve01_codigo', $veiculoId)
            ->first();

        if (!$veiculo) {
            throw new \Exception('Veículo selecionado não existe.');
        }

        // Conta passageiros vinculados à viagem
        $totalPassageiros = DB::table('tfd_passageiroveiculo')
            ->where('tf19_i_veiculodestino', $viagemId)
            ->count();

        // Validação de capacidade
        if ($totalPassageiros > $veiculo->capacidade) {
            throw new \Exception(sprintf(
                'O veículo suporta no máximo %d passageiros, mas há %d vinculados a esta viagem.',
                $veiculo->capacidade,
                $totalPassageiros
            ));
        }
    }

    public function validarSaidaVeiculo(int $veiculoId, $dataViagem): void
    {
        // vinculados à viagem
        $totalViagens = DB::table('tfd_veiculodestino')
            ->whereDate('tf18_d_datasaida', $dataViagem)
            ->where('tf18_i_veiculo', $veiculoId)
            ->count();

        // Validação de capacidade
        if ($totalViagens > 0) {
            throw new \Exception('O veículo pussui viagem agendada esse ou outro local na mesma data.');
        }
    }

    /**
     * Cria um novo registro na tabela tfd.tfd_pedidotfd
     *
     * @param  array  $dados
     * @return int|false  Retorna o ID inserido ou false em caso de erro
     */
    public function criarPedido(array $dados)
    {
        try {

            // Define a data e hora atuais do sistema
            $dataSistema = Carbon::now()->format('Y-m-d');
            $horaSistema = Carbon::now()->format('H:i');

            // Campos obrigatórios
            $dadosObrigatorios = [
                'tf01_i_cgsund',
            ];

            // Verifica campos obrigatórios ausentes
            foreach ($dadosObrigatorios as $campo) {
                if (!isset($dados[$campo])) {
                    throw new \Exception("O campo obrigatório '{$campo}' não foi informado.");
                }
            }

            $pedido = TfdPedidoTfd::create([
                'tf01_i_cgsund'            => $dados['tf01_i_cgsund'],
                'tf01_i_tipotransporte'    => 1,
                'tf01_i_rhcbo'             => 11893,
                'tf01_d_datapedido'        => $dados['tf01_d_datapedido'] ?? $dataSistema,
                'tf01_d_datapreferencia'   => $dados['tf01_d_datapreferencia'] ?? $dataSistema,
                'tf01_i_depto'             => 1,
                'tf01_i_situacao'          => 5,
                'tf01_i_tipotratamento'    => 1,
                'tf01_i_emergencia'        => $dados['tf01_i_emergencia'] ?? 0,
                'tf01_c_passagemplaca'     => $dados['tf01_c_passagemplaca'] ?? null,
                'tf01_d_datasistema'       => $dataSistema,
                'tf01_c_horasistema'       => $horaSistema,
                'tf01_i_login'             => Auth::user()->id_usuario,
                'tf01_t_obs'               => 'PEDIDO CRIADO PARA CONTROLE DE VIAGENS',
                'tf01_i_profissionalsolic' => $dados['tf01_i_profissionalsolic'] ?? null,
                'tf01_complespec'          => $dados['tf01_complespec'] ?? null,
                'tf01_rhcbosolicitante'    => 11893,
            ]);
            TFDSituacaoPedidoTFD::create([
                'tf28_i_situacao' => 5,
                'tf28_i_pedidotfd' => $pedido->tf01_i_codigo,
                'tf28_d_datasistema' => date('y-m-d'),
                'tf28_c_horasistema' => date('H:i'),
                'tf28_c_obs' => 'Pedido feito pelo modulo de controle de viagens',
                'tf28_i_login' => Auth::user()->id_usuario,
            ]);

            return $pedido;
        } catch (\Exception $e) {
            throw new \Exception($e);
        }
    }

    public function criarSolicitacoesPassageiros(array $dados): VeiculoDestino
    {
        try {

            Log::info('Iniciando criarDestinoComPassageiros', $dados);
            // 1. Validar se paciente e acompanhante são iguais
            if (!empty($dados['cgs_id']) && !empty($dados['cgs_id_acompanhante'])
                && $dados['cgs_id'] == $dados['cgs_id_acompanhante']) {
                throw ValidationException::withMessages([
                    'cgs_id_acompanhante' => ['O ACOMPANHANTE não pode ser igual ao PACIENTE.']
                ]);
            }

            return DB::transaction(function () use ($dados) {

                Log::info('Passo 1: verificando destino existente');

                // 2. Verifica se já existe destino igual (mesma data + destino)
                $destino = VeiculoDestino::where('tf18_i_codigo', $dados['tf18_i_codigo'])
//                    ->whereNull('tf18_i_veiculo')
//                    ->whereDate('tf18_d_datasaida', $dados['tf18_d_datasaida'])
                    ->first();

                // 3. Se não existe, cria um novo
                if (!$destino) {
                    Log::info('Criando novo destino');
                    $destino = VeiculoDestino::create([
                        'tf18_i_veiculo'     => $dados['tf18_i_veiculo'] ?? null,
                        'tf18_i_destino'     => $dados['tf18_i_destino'],
                        'tf18_i_motorista'   => $dados['tf18_i_motorista'] ?? null,
                        'tf18_d_datasaida'   => $dados['tf18_d_datasaida'] ?? null,
                        'tf18_c_horasaida'   => $dados['tf18_c_horasaida'] ?? null,
                        'tf18_d_dataretorno' => $dados['tf18_d_dataretorno'] ?? null,
                        'tf18_c_horaretorno' => $dados['tf18_c_horaretorno'] ?? null,
                    ]);
                }

                Log::info('Passo 2: destino obtido', ['id' => $destino->tf18_i_codigo]);
                // 4. Antes de criar passageiro, valida duplicidade no mesmo destino

                $duplicado = PassageiroVeiculo::where('tf19_i_veiculodestino', $destino->tf18_i_codigo)
                    ->where('tf19_i_fica', $dados['fica'])
                    ->where(function ($q) use ($dados) {
                        if (!empty($dados['cgs_id'])) {
                            $q->orWhere('tf19_i_cgsund', $dados['cgs_id']);
                        }
                        if (!empty($dados['cgs_id_acompanhante'])) {
                            $q->orWhere('tf19_i_cgsund', $dados['cgs_id_acompanhante']);
                        }
                    })
                    ->exists();

                if ($duplicado) {
                    Log::warning('Erro de validação antes de lançar exceção 1', $dados);
                    throw ValidationException::withMessages([
                        'cgs_id' => ['Esse passageiro ou acompanhante já está vinculado a este destino e data.'],
                    ]);
                }

                // 5. Antes de criar passageiro, valida duplicidade no mesmo destino para mesma data
                $duplicadoDestino = DB::table('tfd_passageiroveiculo')
                    ->join('tfd_veiculodestino', 'tfd_passageiroveiculo.tf19_i_veiculodestino', '=', 'tfd_veiculodestino.tf18_i_codigo')
                    ->where('tf19_i_fica', $dados['fica'])
                    ->whereDate('tfd_veiculodestino.tf18_d_datasaida', '=', $dados['tf18_d_datasaida']) // $data no formato Y-m-d

                    ->where(function ($q) use ($dados) {
                        if (!empty($dados['cgs_id'])) {
                            $q->orWhere('tf19_i_cgsund', $dados['cgs_id']);
                        }
                        if (!empty($dados['cgs_id_acompanhante'])) {
                            $q->orWhere('tf19_i_cgsund', $dados['cgs_id_acompanhante']);
                        }
                    })
                    ->select('tfd_passageiroveiculo.*', 'tfd_veiculodestino.*')
                    ->exists();

                if ($duplicadoDestino) {
                    Log::warning('Erro de validação antes de lançar exceção 2', $dados);
                    throw ValidationException::withMessages([
                        'cgs_id' => ['Esse passageiro ou acompanhante já está vinculado a outro destino com mesma data.'],
                    ]);
                }

                // CRIA PEDIDO TFD
                $pedido = $this->criarPedido(['tf01_i_cgsund' => $dados['cgs_id']]);


                if(!$pedido){
                    Log::warning('Erro de validação antes de lançar exceção 3', $dados);
                    throw ValidationException::withMessages([
                        'cgs_id' => ['Erro ao criar o Pedido.'],
                    ]);
                }
                // 5. Cria os passageiros vinculados ao destino
                if (!empty($dados['cgs_id'])) {
                    $passageiroVeiculo = null;
                    if (!empty($dados['cgs_id_acompanhante'])) {
                        $passageiroVeiculo = PassageiroVeiculo::create([
                            'tf19_i_cgsund'         => $dados['cgs_id_acompanhante'],
                            'tf19_i_veiculodestino' => $destino->tf18_i_codigo,
                            'tf19_i_pedidotfd'      => $pedido->tf01_i_codigo,
                            'tf19_i_valido'         => 1,
                            'tf19_i_tipopassageiro' => 2,
                            'tf19_i_colo'           => 2,
                            'tf19_c_localsaida'     => $dados['tf19_c_localsaida'],
                            'tf19_i_fica'           => $dados['fica'],
                        ]);
                        Log::info('passageiroVeiculoAcompanhante OK', [
                            'passageiroVeiculoAcompanhante' => $passageiroVeiculo->tf19_i_codigo
                        ]);
                        TFDAcompanhante::create([
                            'tf13_i_cgsund'               => $dados['cgs_id_acompanhante'],
                            'tf13_i_motivoacompanhamento' => 1,
                            'tf13_i_pedidotfd'            => $pedido->tf01_i_codigo,
                            'tf13_i_anulado'              => 2,
                        ]);
                        Log::info('TFDAcompanhante OK', [
                            'TFDAcompanhante' => $passageiroVeiculo->tf13_i_codigo
                        ]);
                    }

                    PassageiroVeiculo::create([
                        'tf19_i_cgsund'         => $dados['cgs_id'],
                        'tf19_i_veiculodestino' => $destino->tf18_i_codigo,
                        'tf19_i_pedidotfd'      => $pedido->tf01_i_codigo,
                        'tf19_i_valido'         => 1,
                        'tf19_i_tipopassageiro' => 1,
                        'tf19_i_colo'           => 2,
                        'tf19_c_localsaida'     => $dados['tf19_c_localsaida'],
                        'tf19_i_fica'           => $dados['fica'],
                        'tf19_i_acompanhante'   => $passageiroVeiculo === null ? null : $passageiroVeiculo->tf19_i_codigo,
                    ]);
                    Log::info('PassageiroVeiculo OK', [
                        'TFDAcompanhante' => 10
                    ]);

                    $prestador = null;
                    if($dados['prestadores_id']){
                        $prestador = DB::table('tfd.tfd_prestadoracentralagend')->where('tf10_i_prestadora','=', $dados['prestadores_id'])->first();
                        if(!$prestador){
                            throw new \Exception('Prestador não incluído em uma Central Agendamento.');
                        }
                    }
                    $prestador_nome = "";
                    if(!isset($dados['prestadores_id'])){
                        $prestador_nome = $dados['prestadores_nome'];
                    }

                    TFDAgendamentoPrestadora::create([
                        'tf16_i_prestcentralagend' => $prestador ? $prestador->tf10_i_codigo : null,
                        'tf16_i_pedidotfd' => $pedido->tf01_i_codigo,
                        'tf16_d_dataagendamento' => $dados['tf18_d_datasaida'],
                        'tf16_c_horaagendamento' => $dados['tf16_c_horaagendamento'],
                        'tf16_c_nomeprestadora' => $prestador_nome,
                    ]);
                    Log::info('TFDAgendamentoPrestadora OK', [
                        'TFDAgendamentoPrestadora' => 11
                    ]);

                }
                Log::info('Finalizando criarDestinoComPassageiros OK', [
                    'destino' => $destino->tf18_i_codigo
                ]);
                return $destino;
            });
        } catch (\Throwable $e) {

            Log::error('Erro em criarDestinoComPassageiros: '.$e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            throw $e; // deixa o Laravel retornar o erro JSON/AJAX
        }
    }
}



