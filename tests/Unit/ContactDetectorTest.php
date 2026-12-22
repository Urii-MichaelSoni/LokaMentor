<?php

use App\Support\ContactDetector;

test('clean text is allowed', function (string $text) {
    expect(ContactDetector::find($text))->toBeNull();
})->with([
    'tahun berurutan' => 'Mengajar pemrograman sejak 2012 2016 2018.',
    'rentang tahun' => 'Pengalaman 2015-2020 di perusahaan teknologi.',
    'istilah teknologi' => 'Mahir ASP.NET, Node.js, Vue.js dan Socket.io untuk pengembangan web.',
    'tarif dan nomor sertifikat' => 'Tarif Rp 150.000 per sesi, sertifikasi nomor 12345.',
    'kalimat biasa' => 'Saya mengajar akuntansi dasar dengan metode studi kasus.',
    'kosong' => '',
]);

test('contact details are detected', function (string $text) {
    expect(ContactDetector::find($text))->not->toBeNull();
})->with([
    'nomor seluler' => 'Hubungi saya di 0812-3456-7890',
    'nomor internasional' => 'telepon +62 812 3456 7890',
    'nomor tanpa plus' => 'kontak 6281234567890',
    'telepon rumah' => 'kantor 021 1234567',
    'email' => 'email saya budi@gmail.com',
    'email disamarkan' => 'budi (at) gmail (dot) com',
    'tautan web' => 'lihat www.contohku.com',
    'tautan wa.me' => 'chat wa.me/6281234567890',
    'akun media sosial' => 'ikuti @budi_mengajar',
    'ajakan DM' => 'DM saja ya',
    'ajakan WhatsApp' => 'hubungi via WhatsApp',
    'karakter tak terlihat' => "08\u{200B}12 3456 7890",
]);
