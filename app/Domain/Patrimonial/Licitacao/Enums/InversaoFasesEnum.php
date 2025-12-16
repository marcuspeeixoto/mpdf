<?php

namespace App\Domain\Patrimonial\Licitacao\Enums;

class InversaoFasesEnum
{
    const INVERSAO_FASES = [
        1 => '0',
        2 => '1',
    ];

    public static function getInversaoFases($key): ?string
    {
        return self::INVERSAO_FASES[$key] ?? null;
    }
}
