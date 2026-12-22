<?php

namespace App\Enums;

enum UserRole: string
{
    case Guru = 'guru';
    case Murid = 'murid';
    case Admin = 'admin';

    /**
     * Peran yang boleh dipilih sendiri oleh pengunjung saat mendaftar.
     * Admin sengaja tidak masuk daftar ini.
     *
     * @return array<int, string>
     */
    public static function registrable(): array
    {
        return [self::Guru->value, self::Murid->value];
    }

    public function label(): string
    {
        return match ($this) {
            self::Guru => 'Guru / Mentor',
            self::Murid => 'Murid / Orang Tua',
            self::Admin => 'Admin',
        };
    }
}
