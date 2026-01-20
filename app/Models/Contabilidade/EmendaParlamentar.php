<?php 

namespace App\Models\Contabilidade;

use App\Models\LegacyModel;

class EmendaParlamentar extends LegacyModel
{
    protected $table = 'emendasparlamentares';
    protected $primaryKey = 'c04_codigo';

    protected $fillable = [
            'c04_anoemenda',
            'c04_parlamentarproponente',
            'c04_identificacaoemenda',
            'c04_esfera',
            'c04_tipoemenda',
            'c04_formarepasse',
            'c04_funcao',
            'c04_subfuncao',
            'c04_gruponatdespesa',
            'c04_objetodespesa',
            'c04_valoralocado',
            'c04_datadisrecurso',
            'c04_contabancaria',
            'c04_cronograma_inicio',
            'c04_cronograma_fim',
            'c04_orgaoentidadeexecutora',
            'c04_localidadebeneficiada',
            'c04_recebedor',
            'c04_gestorresponsavel',
            'c04_anuenciaprevsus',
            'c04_calamidadepublica',
            'c04_convenio',
            'c04_planotrabalho',
            'c04_planotrabalho_nome',
            'c04_relatoriogestaorecursos',
            'c04_relatoriogestaorecursos_nome',
            'c04_instit'
        
    ];

    public $timestamps = true;
}
?>
