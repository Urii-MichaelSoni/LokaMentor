<?php

namespace App\Enums;

enum SlotStatus: string
{
    case Terbuka = 'terbuka';
    case Ditahan = 'ditahan';
    case Terpesan = 'terpesan';
    case Dibatalkan = 'dibatalkan';

    public function label(): string
    {
        return match ($this) {
            self::Terbuka => 'Terbuka',
            self::Ditahan => 'Ditahan (menunggu keputusan)',
            self::Terpesan => 'Terpesan',
            self::Dibatalkan => 'Dibatalkan',
        };
    }
}
