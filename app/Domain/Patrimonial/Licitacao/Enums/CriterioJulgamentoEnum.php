<?php

namespace App\Domain\Patrimonial\Licitacao\Enums;

class CriterioJulgamentoEnum
{
    const CRITERIO_JULGAMENTO = [
        1 => 'lowestPrice',
        2 => 'biggestPrice',
        5 => 'biggestPrice',
        8 => 'bestTechnique',
        4 => 'techniqueAndPrice',
        6 => 'greaterEconomicReturn',
        7 => 'notApply',
    ];

    public static function getCriterioJulgamento($key)
    {
        return self::CRITERIO_JULGAMENTO[$key] ?? null;
    }
}
