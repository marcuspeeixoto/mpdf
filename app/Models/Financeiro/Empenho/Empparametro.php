<?php

namespace App\Models\Financeiro\Empenho;

use App\Traits\LegacyAccount;
use App\Models\LegacyModel;


class Empparametro extends LegacyModel
{
    use LegacyAccount;

    protected $table = 'empenho.empparametro';

    protected $primaryKey = 'e39_anousu';

    public $incrementing = false;

    public $timestamps = false;

    public $hasSequence = false;

    protected $fillable = [
        'e39_anousu',
        'e30_codemp',
        'e30_nroviaaut',
        'e30_nroviaemp',
        'e30_nroviaord',
        'e30_numdec',
        'e30_opimportaresumo',
        'e30_permconsempger',
        'e30_autimportahist',
        'e30_trazobsultop',
        'e30_empdataemp',
        'e30_empdataserv',
        'e30_formvisuitemaut',
        'e30_verificarmatordem',
        'e30_notaliquidacao',
        'e30_agendaautomatico',
        'e30_retencaomesanterior',
        'e30_usadataagenda',
        'e30_impobslicempenho',
        'e30_liberaempenho',
        'e30_dadosbancoempenho',
        'e30_tipoanulacaopadrao',
        'e30_atestocontinterno',
        'e30_prazoentordcompra',
        'e30_lqddataserv',
        'e30_controleprestacao',
        'e30_obrigactapagliq',
        'e30_empordemcron',
        'e30_liquidacaodataanterior',
        'e30_modeloautempenho',
        'e30_obrigadiarias',
        'e30_modeloop',
        'e30_obrigadivida',
        'e30_buscarordenadores',
        'e30_buscarordenadoresliqui',
        'e30_empsolicitadesdobramento',
        'e30_anularpprocessado',
    ];

}
