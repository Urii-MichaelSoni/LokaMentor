<?php

namespace App\Enums;

enum ProfileStatus: string
{
    case Draf = 'draf';
    case Menunggu = 'menunggu';
    case Terbit = 'terbit';
    case Ditangguhkan = 'ditangguhkan';

    public function label(): string
    {
        return match ($this) {
            self::Draf => 'Draf',
            self::Menunggu => 'Menunggu persetujuan admin',
            self::Terbit => 'Terbit',
            self::Ditangguhkan => 'Ditangguhkan',
        };
    }
}
