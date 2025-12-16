<?php

namespace App\Models\Financeiro\Empenho;

use App\Traits\LegacyAccount;
use App\Models\LegacyModel;

class Operacaodecredito extends LegacyModel
{
    use LegacyAccount;

    public $timestamps = false;

    protected $table = 'db_operacaodecredito';

    protected $primaryKey = 'op01_sequencial';

    protected string $sequenceName = 'db_operacaodecredito_op01_sequencial_seq';

    public $incrementing = true;

    public $hasSequence = true;

    protected $fillable = [
        'op01_sequencial',
        'op01_numerocontratoopc',
        'op01_dataassinaturacop',
        'op01_numeroleiautorizacao',
        'op01_dataleiautorizacao',
        'op01_valorautorizadoporlei',
        'op01_credor',
        'op01_tipocredor',
        'op01_tipolancamento',
        'op01_detalhamentodivida',
        'op01_subtipolancamento',
        'op01_objetocontrato',
        'op01_descricaodividaconsolidada',
        'op01_descricaocontapcasp',
        'op01_moedacontratacao',
        'op01_taxajurosdemaisencargos',
        'op01_valorcontratacao',
        'op01_dataquitacao',
        'op01_instituicao',
        'op01_datadepublicacaodalei',
        'op01_datadecadastro'
    ];
}