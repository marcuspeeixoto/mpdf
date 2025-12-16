<?php

namespace App\Models\Patrimonial\Compras;

use App\Models\LegacyModel;
use App\Traits\LegacyAccount;

class Pcorcamitem extends LegacyModel
{
    use LegacyAccount;

    public $timestamps = false;

    protected $table = 'compras.pcorcamitem';

    protected $primaryKey = 'pc22_orcamitem';

    protected string $sequenceName = 'pcorcamitem_pc22_orcamitem_seq';

    public $incrementing = false;

    protected $fillable = [
        'pc22_orcamitem',
        'pc22_codorc'
    ];

    public function pcorcamjulg(){
        return $this->hasOne(
            Pcorcamjulg::class, // Model destino
            'pc24_orcamitem',   // FK na tabela pcorcamjulg
            'pc22_orcamitem'    // PK na tabela pcorcamitem
        );
    }

    public function itemprecoreferencia()
    {
        return $this->hasOne(
            Itemprecoreferencia::class, // Model destino
            'si02_itemproccompra',           // FK na tabela itemprecoreferencia
            'pc22_orcamitem'            // PK na tabela pcorcamitem
        );
    }
}
