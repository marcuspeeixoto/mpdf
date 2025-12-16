<?php

namespace App\Models\Patrimonial\Compras;

use App\Models\LegacyModel;
use App\Traits\LegacyAccount;

class Pcprocitem extends LegacyModel
{
    use LegacyAccount;

    public $timestamps = false;

    protected $table = 'compras.pcprocitem';

    protected $primaryKey = 'pc81_codprocitem';

    public $incrementing = false;

    protected string $sequenceName = 'pcprocitem_pc81_codprocitem_seq';

    protected $fillable = [
        'pc81_codprocitem',
        'pc81_codproc',
        'pc81_solicitem'
    ];

    public function solicitem()
    {
        return $this->belongsTo(Solicitem::class, 'pc81_solicitem', 'pc11_codigo');
    }

    public function pcorcamitemprocs()
    {
        return $this->hasOne(
            Pcorcamitemproc::class, // Model destino
            'pc31_pcprocitem',      // FK na tabela pcorcamitemproc
            'pc81_codprocitem'      // PK na tabela pcprocitem
        );
    }

    public function precoreferencia()
    {
        return $this->hasOne(
            Precoreferencia::class, // Model destino
            'si01_processocompra',     // FK na tabela precoreferencia
            'pc81_codproc'      // PK na tabela pcprocitem
        );
    }

    public function pcdotac()
    {
        return $this->hasMany(
            PcDotac::class, // Model destino
            'pc13_codigo', // FK na tabela pcdotacao
            'pc81_solicitem'  // PK na tabela pcprocitem
        );
    }
}
