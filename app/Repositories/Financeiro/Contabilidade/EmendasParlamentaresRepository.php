<?php
namespace App\Repositories\Financeiro\Contabilidade;

use App\Models\Contabilidade\EmendaParlamentar;

class EmendasParlamentaresRepository
{
    public function create($dados)
    {
       
        return EmendaParlamentar::create([
            'c04_anoemenda'              => $dados->c04_anoemenda,
            'c04_parlamentarproponente'  => $dados->c04_parlamentarproponente,
            'c04_identificacaoemenda'    => $dados->c04_identificacaoemenda,
            'c04_esfera'                 => $dados->c04_esfera,
            'c04_tipoemenda'             => $dados->c04_tipoemenda,
            'c04_formarepasse'           => $dados->c04_formarepasse,
            'c04_funcao'                 => $dados->c04_funcao,
            'c04_subfuncao'              => $dados->c04_subfuncao,
            'c04_gruponatdespesa'        => $dados->c04_gruponatdespesa,
            'c04_objetodespesa'          => $dados->c04_objetodespesa,
            'c04_valoralocado'           => $dados->c04_valoralocado,
            'c04_datadisrecurso'         => $dados->c04_datadisrecurso,
            'c04_contabancaria'          => $dados->c04_contabancaria,
            'c04_cronograma_inicio'      => $dados->c04_cronograma_inicio,
            'c04_cronograma_fim'         => $dados->c04_cronograma_fim,
            'c04_orgaoentidadeexecutora' => $dados->c04_orgaoentidadeexecutora,
            'c04_localidadebeneficiada'  => $dados->c04_localidadebeneficiada,
            'c04_recebedor'              => $dados->c04_recebedor,
            'c04_gestorresponsavel'      => $dados->c04_gestorresponsavel,
            'c04_anuenciaprevsus'        => $dados->c04_anuenciaprevsus,
            'c04_calamidadepublica'      => $dados->c04_calamidadepublica,
            'c04_convenio'               => $dados->c04_convenio ?? null,
            'c04_planotrabalho'          => $dados->c04_planotrabalho ?? null,
            'c04_relatoriogestaorecursos'=> $dados->c04_relatoriogestaorecursos,
            'c04_instit'                 => $dados->c04_instit,
        ]);
    }

    public function all()
    {
        return EmendaParlamentar::all();
    }

}
?>
