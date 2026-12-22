<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Pengajuan sesi yang tidak direspons sampai batas waktu ditutup otomatis.
// Di server produksi, jalankan scheduler lewat cron: * * * * * php artisan schedule:run
Schedule::command('sessions:expire-requests')->everyFiveMinutes();
