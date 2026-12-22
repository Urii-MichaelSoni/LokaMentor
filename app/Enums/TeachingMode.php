<?php

namespace App\Enums;

enum TeachingMode: string
{
    case Daring = 'daring';
    case Luring = 'luring';

    public function label(): string
    {
        return match ($this) {
            self::Daring => 'Daring',
            self::Luring => 'Luring (tatap muka)',
        };
    }
}
