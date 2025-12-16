<?php


namespace App\Models\Regulacao;

use App\Models\LegacyModel;
use App\Traits\LegacyAccount;

class TFDAcompanhante extends LegacyModel
{
    use LegacyAccount;

    protected $table = 'tfd.tfd_acompanhantes';
    protected $primaryKey = 'tf13_i_codigo';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'tf13_i_cgsund',
        'tf13_i_motivoacompanhamento',
        'tf13_i_pedidotfd',
        'tf13_i_anulado',
    ];

    public function cgs()
    {
        return $this->belongsTo(CgsUnd::class, 'tf13_i_cgsund', 'z01_i_cgsund');
    }

}
