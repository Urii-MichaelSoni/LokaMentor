<?php

namespace App\Enums;

enum CvEntryType: string
{
    case Pendidikan = 'pendidikan';
    case Pengalaman = 'pengalaman';
    case Sertifikasi = 'sertifikasi';
    case Prestasi = 'prestasi';

    public function label(): string
    {
        return match ($this) {
            self::Pendidikan => 'Pendidikan',
            self::Pengalaman => 'Pengalaman',
            self::Sertifikasi => 'Sertifikasi',
            self::Prestasi => 'Prestasi',
        };
    }
}
