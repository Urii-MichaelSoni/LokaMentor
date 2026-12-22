<?php

namespace App\Support;

/**
 * Mendeteksi informasi kontak pribadi dalam teks bebas (bio, deskripsi CV,
 * catatan sesi). Dipakai agar komunikasi dan pembayaran tetap lewat platform.
 *
 * Ini penghalang, bukan jaminan: orang yang sengaja menyamarkan kontak
 * (misalnya mengeja angka) masih bisa lolos, jadi dipasangkan dengan
 * aturan di Syarat & Ketentuan dan pemantauan admin.
 */
final class ContactDetector
{
    /**
     * Mengembalikan jenis kontak yang ditemukan, atau null jika bersih.
     */
    public static function find(string $text): ?string
    {
        $text = self::normalize($text);

        if ($text === '') {
            return null;
        }

        if (preg_match(
            '/[a-z0-9._%+\-]+\s*(?:@|\(\s*at\s*\)|\[\s*at\s*\])\s*[a-z0-9\-]+(?:\s*(?:\.|\(\s*dot\s*\)|\[\s*dot\s*\])\s*[a-z0-9\-]+)+/i',
            $text
        )) {
            return 'alamat email';
        }

        if (preg_match('/(?:https?:\/\/|www\.)\S+/i', $text)
            || preg_match('/\b[a-z0-9\-]+\.(?:com|id|org|me|link|ly|gl|xyz|site|online)\b/i', $text)) {
            return 'tautan';
        }

        if (self::hasPhoneNumber($text)) {
            return 'nomor telepon';
        }

        if (preg_match('/(?<![\w@.])@[a-z0-9_.]{3,}/i', $text)) {
            return 'akun media sosial';
        }

        if (preg_match('/\b(?:whats\s?app|telegram|instagram|tiktok|facebook|line\s*id|id\s*line|wa|ig|dm)\b/i', $text)) {
            return 'ajakan menghubungi lewat aplikasi pesan atau media sosial';
        }

        return null;
    }

    public static function contains(string $text): bool
    {
        return self::find($text) !== null;
    }

    private static function normalize(string $text): string
    {
        // Buang karakter tak terlihat yang sering dipakai untuk menyamarkan kontak.
        $text = preg_replace('/[\x{200B}-\x{200D}\x{2060}\x{FEFF}]/u', '', $text) ?? $text;

        // Samakan angka dan huruf lebar penuh (mis. "０８１２") dengan bentuk biasa.
        if (class_exists(\Normalizer::class)) {
            $text = \Normalizer::normalize($text, \Normalizer::FORM_KC) ?: $text;
        }

        return trim($text);
    }

    private static function hasPhoneNumber(string $text): bool
    {
        // Nomor seluler Indonesia: 08xx..., +628xx..., 628xx...
        if (preg_match('/(?<!\d)(?:\+?62|0)[\s.\-]?8\d(?:[\s.\-]?\d){6,11}(?!\d)/', $text)) {
            return true;
        }

        // Nomor telepon rumah: 021 1234567, 0274-123456
        if (preg_match('/(?<!\d)0[1-7]\d{1,2}[\s.\-]?\d{6,8}(?!\d)/', $text)) {
            return true;
        }

        // Deretan 10 angka atau lebih. Tahun (1900-2099) tidak dihitung supaya
        // riwayat seperti "2012 2016 2018" tidak salah terdeteksi.
        $tanpaTahun = preg_replace('/(?<!\d)(?:19|20)\d{2}(?!\d)/', ' ', $text) ?? $text;

        return (bool) preg_match('/\d(?:[\s.\-]?\d){9,}/', $tanpaTahun);
    }
}
