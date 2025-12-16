<?php

namespace App\Domain\Patrimonial\Licitacao\Enums;

class TipoCompraTribunalEnum
{
    const TIPO_COMPRA_TRIBUNAL = [
        50 => 'concurrence',
        53 => 'trading',
        100 => 'unenforceability',
        101 => 'dispense'
    ];

    public static function getTipoCompraTribunal($key)
    {
        return self::TIPO_COMPRA_TRIBUNAL[$key] ?? null;
    }
}