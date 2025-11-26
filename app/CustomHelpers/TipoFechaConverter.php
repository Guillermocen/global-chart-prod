<?php

namespace App\CustomHelpers;

class TipoFechaConverter
{
    static function getPeriod(string $value): int
    {
        return match ($value) {
            '7d', '15d' => (int) str_replace('d', '', $value),
            '4sem', '8sem', '12sem' => (int) str_replace('sem', '', $value),
            '6m', '9m', '12m' => (int) str_replace('m', '', $value),
        };
    }
}
