<?php

namespace App\Repositories\Financeiro\Contabilidade;

use App\Models\Contabilidade\EmendaParlamentarRecebimento;
use Illuminate\Support\Facades\DB;

class EmendasParlamentaresRecebimentosRepository
{
    /**
     * Exclui todos os recebimentos da emenda
     */
    public function excluirPorEmenda(int $codigoEmenda): void
    {
        EmendaParlamentarRecebimento::where(
            'c05_codigoemenda',
            $codigoEmenda
        )->delete();
    }

    /**
     * Insere ou altera recebimentos da emenda
     * (estratégia: delete + insert)
     */
    public function salvarOuAtualizar(
    int $codigoEmenda,
    array $recebimentos,
    int $instit
    ): void {

        // Remove os recebimentos antigos
        $this->excluirPorEmenda($codigoEmenda);

        if (
            empty($recebimentos['valor']) ||
            !is_array($recebimentos['valor'])
        ) {
            return;
        }

        foreach ($recebimentos['valor'] as $index => $valor) {

            if (empty($valor)) {
                continue;
            }

            EmendaParlamentarRecebimento::create([
                'c05_codigoemenda'         => $codigoEmenda,
                'c05_valorrecebido'        => $this->normalizarValor($valor),
                'c05_datadisponibilizacao' => $recebimentos['data'][$index] ?? null,
                'c05_instit'               => $instit,
            ]);
        }
    }

    /**
     * Busca recebimentos por emenda
     */
    public function buscarPorEmenda(int $codigoEmenda)
    {
      
        $data = DB::table('emendasparlamentaresrecebimentos as e')
                  ->where('c05_codigoemenda',$codigoEmenda)
                  ->get();
        return [
            'recebimentos'  => $data
        ];
    }

    /**
     * Normaliza valor monetário pt-BR ? decimal
     */
    private function normalizarValor($valor): float
    {
        return (float) str_replace(
            ['.', ','],
            ['', '.'],
            $valor
        );
    }
}
