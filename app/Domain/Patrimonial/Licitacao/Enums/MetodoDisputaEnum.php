<?php

namespace App\Domain\Patrimonial\Licitacao\Enums;

class MetodoDisputaEnum
{
    const METODO_DISPUTA = [
        1 => 'open',
        2 => 'close',
        3 => 'openClose',
    ];

    public static function getMetodoDisputa($key)
    {
        return self::METODO_DISPUTA[$key] ?? null;
    }
}
