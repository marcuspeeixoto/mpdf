<?php

namespace App\Models;

use App\Models\LegacyModel;
use App\Traits\LegacyAccount;

class CredenciamentoTermo extends LegacyModel
{
    use LegacyAccount;

    public $timestamps = false;

    protected $table = 'public.credenciamentotermo';

    protected $primaryKey = null;

    public $incrementing = false;

    protected string $sequenceName = '';

    protected $fillable = [
        'l212_sequencial',
        'l212_licitacao',
        'l212_fornecedor',
        'l212_numerotermo',
        'l212_dtinicio',
        'l212_dtfim',
        'l212_dtpublicacao',
        'l212_veiculodepublicacao',
        'l212_anousu',
        'l212_observacao',
        'l212_instit'
    ];

}
