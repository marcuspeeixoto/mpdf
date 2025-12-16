<?php

namespace App\Domain\Patrimonial\Licitacao\Enums;

class AmparoLegalInex
{
    const AMPARO_LEGAL_DISPENSA = [
        0 => 'Lei 8666/1993',
        18 => 'Lei 14.133/2021, Art. 75, I (Dispensa por valor - Obras e Serviços de Engenharia)',
        19 => 'Lei 14.133/2021, Art. 75, II (Dispensa por valor - Bens e Serviços Comuns)',
        20 => 'Lei 14.133/2021, Art. 75, III, a',
        21 => 'Lei 14.133/2021, Art. 75, III, b',
        22 => 'Lei 14.133/2021, Art. 75, IV, a',
        23 => 'Lei 14.133/2021, Art. 75, IV, b',
        24 => 'Lei 14.133/2021, Art. 75, IV, c',
        25 => 'Lei 14.133/2021, Art. 75, IV, d',
        26 => 'Lei 14.133/2021, Art. 75, IV, e',
        27 => 'Lei 14.133/2021, Art. 75, IV, f',
        28 => 'Lei 14.133/2021, Art. 75, IV, g',
        29 => 'Lei 14.133/2021, Art. 75, IV, h',
        30 => 'Lei 14.133/2021, Art. 75, IV, i',
        31 => 'Lei 14.133/2021, Art. 75, IV, j',
        32 => 'Lei 14.133/2021, Art. 75, IV, k',
        33 => 'Lei 14.133/2021, Art. 75, IV, l',
        34 => 'Lei 14.133/2021, Art. 75, IV, m',
        35 => 'Lei 14.133/2021, Art. 75, V',
        36 => 'Lei 14.133/2021, Art. 75, VI',
        37 => 'Lei 14.133/2021, Art. 75, VII',
        38 => 'Lei 14.133/2021, Art. 75, VIII',
        39 => 'Lei 14.133/2021, Art. 75, IX',
        40 => 'Lei 14.133/2021, Art. 75, X',
        41 => 'Lei 14.133/2021, Art. 75, XI',
        42 => 'Lei 14.133/2021, Art. 75, XII',
        43 => 'Lei 14.133/2021, Art. 75, XIII',
        44 => 'Lei 14.133/2021, Art. 75, XIV',
        45 => 'Lei 14.133/2021, Art. 75, XV',
        46 => 'Lei 14.133/2021, Art. 75, XVI',
        60 => 'Lei 14.133/2021, Art. 75, XVII,',
        6 => 'Lei 14.133/2021, Art. 74, I	Inexigibilidade',
        7 => 'Lei 14.133/2021, Art. 74, II	Inexigibilidade',
        8 => 'Lei 14.133/2021, Art. 74, III, a	Inexigibilidade',
        9 => 'Lei 14.133/2021, Art. 74, III, b	Inexigibilidade',
        10 => 'Lei 14.133/2021, Art. 74, III, c	Inexigibilidade',
        11 => 'Lei 14.133/2021, Art. 74, III, d	Inexigibilidade',
        12 => 'Lei 14.133/2021, Art. 74, III, e	Inexigibilidade',
        13 => 'Lei 14.133/2021, Art. 74, III, f	Inexigibilidade',
        14 => 'Lei 14.133/2021, Art. 74, III, g	Inexigibilidade',
        15 => 'Lei 14.133/2021, Art. 74, III, h	Inexigibilidade',
        16 => 'Lei 14.133/2021, Art. 74, IV	Inexigibilidade',
        17 => 'Lei 14.133/2021, Art. 74, V	Inexigibilidade',
        50 => 'Lei 14.133/2021, Art. 74, caput	Inexigibilidade',
    ];

    public static function getAmparoLegal($key)
    {
        return self::AMPARO_LEGAL_DISPENSA[$key] ?? null;
    }

    public static function getAmparoLegalKey($key)
    {
        if (empty($key) || !key_exists($key, self::AMPARO_LEGAL_DISPENSA)) {
            throw new \Exception(
                'A Lei de Licitação ou o amparo legal informado não é válido para a LicitarDigital, verifique.'
            );
        }

        return self::AMPARO_LEGAL_DISPENSA[$key] ? $key : null;
    }
}
