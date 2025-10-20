<?php

namespace App\Model\Shared;

class StringConverter
{
    public static function toFloat(string $number): ?float
    {
        $formattedNumber = str_replace(',', '.', $number);
        return is_numeric($formattedNumber) ? \floatval($formattedNumber) : null;
    }

    public static function toInt(string $number): ?int
    {
        return is_numeric($number) ? \intval($number) : null;
    }
}
