<?php

namespace App\Enums;

enum UserRole: string
{
    case Mentor = 'mentor';
    case Murid = 'murid';
    case Admin = 'admin';
    case Designer = 'designer';

    /**
     * Peran yang boleh dipilih sendiri oleh pengunjung saat mendaftar.
     * Admin sengaja tidak masuk daftar ini.
     *
     * @return array<int, string>
     */
    public static function registrable(): array
    {
        return [self::Mentor->value, self::Murid->value];
    }

    public function label(): string
    {
        return match ($this) {
            self::Mentor => 'Mentor',
            self::Murid => 'Murid',
            self::Admin => 'Admin',
            self::Designer => 'Designer',
        };
    }
}
