<?php

namespace App\Enums;

/**
 * Status layout profil. Layout buatan designer baru bisa dipakai mentor
 * setelah ditinjau admin dan berstatus Terbit.
 */
enum LayoutStatus: string
{
    case Draf = 'draf';
    case Ditinjau = 'ditinjau';
    case Terbit = 'terbit';

    public function label(): string
    {
        return match ($this) {
            self::Draf => 'Draf',
            self::Ditinjau => 'Sedang ditinjau admin',
            self::Terbit => 'Terbit',
        };
    }
}
