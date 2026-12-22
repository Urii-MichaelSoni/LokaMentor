<?php

namespace App\Enums;

/**
 * Alur pengajuan sesi:
 *
 *   Diajukan  -> mentor wajib mengevaluasi: Diterima / Ditawar / Ditolak
 *   Diterima  -> murid menyetujui (Disetujui) atau menarik (Ditarik)
 *   Ditawar   -> murid menyetujui jadwal baru (Disetujui) atau menarik (Ditarik)
 *   Disetujui -> murid masih bisa menarik jadwal (Ditarik); tahap pembayaran menyusul
 *
 * Pengajuan yang tidak direspons sampai batas waktu menjadi Kedaluwarsa.
 */
enum SessionRequestStatus: string
{
    case Diajukan = 'diajukan';
    case Diterima = 'diterima';
    case Ditawar = 'ditawar';
    case Ditolak = 'ditolak';
    case Disetujui = 'disetujui';
    case Ditarik = 'ditarik';
    case Kedaluwarsa = 'kedaluwarsa';

    public function label(): string
    {
        return match ($this) {
            self::Diajukan => 'Menunggu respons mentor',
            self::Diterima => 'Diterima mentor, menunggu persetujuan murid',
            self::Ditawar => 'Mentor menawarkan jadwal lain',
            self::Ditolak => 'Ditolak mentor',
            self::Disetujui => 'Disetujui',
            self::Ditarik => 'Ditarik oleh murid',
            self::Kedaluwarsa => 'Kedaluwarsa',
        };
    }

    /**
     * @return array<int, self>
     */
    public function allowedNext(): array
    {
        return match ($this) {
            self::Diajukan => [self::Diterima, self::Ditawar, self::Ditolak, self::Ditarik, self::Kedaluwarsa],
            self::Diterima, self::Ditawar => [self::Disetujui, self::Ditarik, self::Kedaluwarsa],
            self::Disetujui => [self::Ditarik],
            self::Ditolak, self::Ditarik, self::Kedaluwarsa => [],
        };
    }

    public function canTransitionTo(self $next): bool
    {
        return in_array($next, $this->allowedNext(), true);
    }

    /**
     * Status yang masih menahan jadwal dan menunggu keputusan.
     *
     * @return array<int, self>
     */
    public static function pending(): array
    {
        return [self::Diajukan, self::Diterima, self::Ditawar];
    }
}
