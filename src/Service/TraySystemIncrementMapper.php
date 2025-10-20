<?php

namespace App\Service;

class TraySystemIncrementMapper
{
    function getFlangeIncrementBySystem(int $traySystemId): int
    {
        return match ($traySystemId) {
            1 => 10, // rejiband
            2 => 0, // inducanal
            3 => 0, // pemsaband
            4 => 0, // pemsaband
            5 => 0, // pemsaband
            7 => 23, // megaband
            default => 0
        };
    }

    function getWidthIncrementBySystem(int $traySystemId): int
    {
        return match ($traySystemId) {
            1 => 20, // rejiband
            2 => 0, // inducanal
            3 => 4, // pemsaband
            4 => 4, // pemsaband
            5 => 4, // pemsaband
            7 => 4, // megaband
            default => 0
        };
    }
}
