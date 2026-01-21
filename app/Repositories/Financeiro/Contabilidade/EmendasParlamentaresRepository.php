<?php
namespace App\Repositories\Financeiro\Contabilidade;

use App\Models\Contabilidade\EmendaParlamentar;
use Illuminate\Support\Facades\DB;

class EmendasParlamentaresRepository
{
    public function create($dados)
    {
        $create = [
            'c04_anoemenda'              => $dados->c04_anoemenda,
            'c04_parlamentarproponente'  => !empty($dados->c04_parlamentarproponente)
                                            ? utf8_decode($dados->c04_parlamentarproponente)
                                            : null,
            'c04_identificacaoemenda'    => !empty($dados->c04_identificacaoemenda)
                                            ? utf8_decode($dados->c04_identificacaoemenda)
                                            : null,
            'c04_esfera'                 => $dados->c04_esfera,
            'c04_tipoemenda'             => $dados->c04_tipoemenda,
            'c04_formarepasse'           => $dados->c04_formarepasse,
            'c04_funcao'                 => !empty($dados->c04_funcao) ? (int) $dados->c04_funcao : null,
            'c04_subfuncao'              => !empty($dados->c04_subfuncao) ? (int) $dados->c04_subfuncao : null,
            'c04_gruponatdespesa'        => $dados->c04_gruponatdespesa,
            'c04_objetodespesa'          => !empty($dados->c04_objetodespesa)
                                            ? utf8_decode($dados->c04_objetodespesa)
                                            : null,
            'c04_valoralocado'           => $dados->c04_valoralocado,
            'c04_datadisrecurso'         => !empty($dados->c04_datadisrecurso) ? $dados->c04_datadisrecurso : null,
            'c04_contabancaria'          => !empty($dados->c04_contabancaria) ? (int) $dados->c04_contabancaria : null,
            'c04_cronograma_inicio'      => $dados->c04_cronograma_inicio,
            'c04_cronograma_fim'         => $dados->c04_cronograma_fim,
            'c04_orgaoentidadeexecutora' => !empty($dados->c04_orgaoentidadeexecutora)
                                            ? utf8_decode($dados->c04_orgaoentidadeexecutora)
                                            : null,
            'c04_localidadebeneficiada'  => !empty($dados->c04_localidadebeneficiada)
                                            ? utf8_decode($dados->c04_localidadebeneficiada)
                                            : null,
            'c04_recebedor'              => $dados->c04_recebedor,
            'c04_gestorresponsavel'      => $dados->c04_gestorresponsavel,
            'c04_anuenciaprevsus'        => $dados->c04_anuenciaprevsus,
            'c04_calamidadepublica'      => $dados->c04_calamidadepublica,
            'c04_convenio'               => !empty($dados->c04_convenio) ? (int) $dados->c04_convenio : null,
            'c04_planotrabalho'          => $dados->c04_planotrabalho ?? null,
            'c04_planotrabalho_nome'     => !empty($dados->c04_planotrabalho_nome)
                                            ? utf8_decode($dados->c04_planotrabalho_nome)
                                            : null,
            'c04_relatoriogestaorecursos' => $dados->c04_relatoriogestaorecursos ?? null,
            'c04_relatoriogestaorecursos_nome' => !empty($dados->c04_relatoriogestaorecursos_nome)
                                            ? utf8_decode($dados->c04_relatoriogestaorecursos_nome)
                                            : null,
            'c04_instit'                 => $dados->c04_instit,
        ];

        $emenda = EmendaParlamentar::create($create);
        
        $emendaArray = array_map(function ($value) {
            return is_string($value) ? utf8_encode($value) : $value;
        }, $emenda->toArray());

        return response()->json([$emendaArray]);
    }


    public function update($dados)
    {
  
        $update = [
            'c04_anoemenda'              => $dados->c04_anoemenda,
            'c04_parlamentarproponente'  => utf8_decode($dados->c04_parlamentarproponente),
            'c04_identificacaoemenda'    => utf8_decode($dados->c04_identificacaoemenda),
            'c04_esfera'                 => $dados->c04_esfera,
            'c04_tipoemenda'             => $dados->c04_tipoemenda,
            'c04_formarepasse'           => $dados->c04_formarepasse,
            'c04_funcao'               => !empty($dados->c04_funcao)
                                        ? (int) $dados->c04_funcao
                                        : null,
            'c04_subfuncao'               => !empty($dados->c04_subfuncao)
                                        ? (int) $dados->c04_subfuncao
                                        : null,
            'c04_gruponatdespesa'        => $dados->c04_gruponatdespesa,
            'c04_objetodespesa'          => utf8_decode($dados->c04_objetodespesa),
            'c04_valoralocado'           => $this->normalizarValor($dados->c04_valoralocado),
            'c04_datadisrecurso'         => !empty($dados->c04_datadisrecurso)
                                        ? $dados->c04_datadisrecurso
                                        : null,
            'c04_contabancaria'          => !empty($dados->c04_contabancaria)
                                        ? (int) $dados->c04_contabancaria
                                        : null,
            'c04_cronograma_inicio'      => $dados->c04_cronograma_inicio,
            'c04_cronograma_fim'         => $dados->c04_cronograma_fim,
            'c04_orgaoentidadeexecutora' => utf8_decode($dados->c04_orgaoentidadeexecutora),
            'c04_localidadebeneficiada'  => utf8_decode($dados->c04_localidadebeneficiada),
            'c04_recebedor'              => $dados->c04_recebedor,
            'c04_gestorresponsavel'      => $dados->c04_gestorresponsavel,
            'c04_anuenciaprevsus'        => $dados->c04_anuenciaprevsus,
            'c04_calamidadepublica'      => $dados->c04_calamidadepublica,
            'c04_convenio'               => !empty($dados->c04_convenio)
                                        ? (int) $dados->c04_convenio
                                        : null,
            'updated_at'                 => date('Y-m-d H:i:s'),
        ];

        if (isset($dados->c04_planotrabalho_nome) &&!empty($dados->c04_planotrabalho_nome)) {
            $update['c04_planotrabalho']      = $dados->c04_planotrabalho;
            $update['c04_planotrabalho_nome'] = utf8_decode($dados->c04_planotrabalho_nome);
        }

        if (isset($dados->c04_relatoriogestaorecursos_nome) && !empty($dados->c04_relatoriogestaorecursos_nome)) {
            $update['c04_relatoriogestaorecursos']      = $dados->c04_relatoriogestaorecursos;
            $update['c04_relatoriogestaorecursos_nome'] = utf8_decode($dados->c04_relatoriogestaorecursos_nome);
        }
            
        if (!empty($dados->remover_plano) && $dados->remover_plano == 1) {

            $update['c04_planotrabalho']      = null;
            $update['c04_planotrabalho_nome'] = null;
        }

        if (!empty($dados->remover_relatorio) && $dados->remover_relatorio == 1) {

            $update['c04_relatoriogestaorecursos']      = null;
            $update['c04_relatoriogestaorecursos_nome'] = null;
        }
        
        return EmendaParlamentar::where('c04_codigo', $dados->codigo)
            ->update($update);
    }

    public function delete($codigo)
    {
        return  EmendaParlamentar::where('c04_codigo', $codigo)->delete();
    }


    private function normalizarValor($valor)
    {
        if ($valor === null || $valor === '') {
            return null;
        }

        $valor = trim($valor);

        if (strpos($valor, ',') !== false) {
            $valor = str_replace('.', '', $valor);
            $valor = str_replace(',', '.', $valor);
        }

        return $valor;
    }

    public function listar($search = null,array $orderable = [],int $limit = 30,int $offset = 1,$codigo = null,$esfera = null,$tipoemenda = null,$parlamentar = null,$identificacao = null)
    {
     
        $query = DB::table('emendasparlamentares as e')
            ->select(
                'e.*',
                DB::raw("case
                    when e.c04_esfera = 'federal' then 'Federal'
                    when e.c04_esfera = 'estadual' then 'Estadual'
                    when e.c04_esfera = 'municipal' then 'Municipal'
                    else ''
                end as esfera"),
                DB::raw("case
                    when e.c04_tipoemenda = 'individual' then 'Individual'
                    when e.c04_tipoemenda = 'bancada' then 'Bancada'
                    when e.c04_tipoemenda = 'comissao' then 'Comissão'
                    when e.c04_tipoemenda = 'relatoria' then 'Relatoria'
                    else ''
                end as tipoemenda"), 
                DB::raw("case
                    when e.c04_formarepasse = 'transferenciaespeciais' then 'Transferências Especiais'
                    when e.c04_formarepasse = 'execucaodireta' then 'Execução Direta'
                    when e.c04_formarepasse = 'convenioparceria' then 'Convênio/Parceria'
                    when e.c04_formarepasse = 'caixaescolar' then 'Caixa Escolar'
                    when e.c04_formarepasse = 'resolucao' then 'Resolução'
                    when e.c04_formarepasse = 'doacaobens' then 'Doação de Bens'
                    else ''
                end as c04_formarepasse"),
                DB::raw("concat(of.o52_funcao, '.', of.o52_descr) as funcao")
            )
            ->leftJoin('orcfuncao as of', 'e.c04_funcao', '=', 'of.o52_funcao');

        if (!empty($search)) {
            $search = mb_strtolower($search);

            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(e.c04_parlamentarproponente) LIKE ?', ["%{$search}%"])
                ->orWhereRaw('LOWER(e.c04_identificacaoemenda) LIKE ?', ["%{$search}%"])
                ->orWhereRaw('LOWER(e.c04_esfera) LIKE ?', ["%{$search}%"])
                ->orWhereRaw('LOWER(e.c04_tipoemenda) LIKE ?', ["%{$search}%"])
                ->orWhereRaw('LOWER(e.c04_objetodespesa) LIKE ?', ["%{$search}%"])
                ->orWhereRaw('LOWER(of.o52_descr) LIKE ?', ["%{$search}%"])
                ->orWhereRaw('of.o52_funcao LIKE ?', ["%{$search}%"])
                ->orWhereRaw('e.c04_codigo LIKE ?', ["%{$search}%"]);
            });
        }

        if (!empty($esfera) && $esfera !== 'todos') {
            $query->where('e.c04_esfera', $esfera);
        }

        if (!empty($tipoemenda) && $tipoemenda !== 'todos') {
            $query->where('e.c04_tipoemenda', $tipoemenda);
        }

        if (!empty($parlamentar)) {
            $query->where('e.c04_parlamentarproponente', 'ILIKE', "%{$parlamentar}%");
        }

        if (!empty($identificacao)) {
            $query->where('e.c04_identificacaoemenda', 'ILIKE', "%{$identificacao}%");
        }

        if (!empty($identificacao)) {
            $query->where('e.c04_identificacaoemenda', 'ILIKE', "%{$identificacao}%");
        }
         
        if (!empty($codigo)) {
            $query->where('e.c04_codigo', $codigo);
        }
            
        $total = (clone $query)->count();

         if (!empty($orderable)) {
          
            foreach ($orderable as $ord) {
                if (!empty($ord->slug)) {
                    $query->orderBy(
                        $ord->slug,
                        $ord->order ?? 'asc'
                    );
                }
            }
        } else {
            $query->orderBy('e.c04_anoemenda', 'desc');
        }  

        $data = $query
            ->offset(($offset - 1) * $limit)
            ->limit($limit)
            ->get();

        return [
            'data'  => $data,
            'total' => $total
        ];

    }

    public function buscar($codigo) 
    {

        $data = DB::table('emendasparlamentares as e')
                  ->where('c04_codigo',$codigo)
                  ->get();
        return [
            'data'  => $data
        ];

    }
}
?>
