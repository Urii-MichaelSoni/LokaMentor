<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Batas waktu respons pengajuan sesi
    |--------------------------------------------------------------------------
    |
    | Mentor wajib mengevaluasi pengajuan dalam batas waktu ini. Setelah mentor
    | merespons, murid punya batas waktu sendiri untuk menyetujui. Jika lewat,
    | pengajuan kedaluwarsa dan jadwal terbuka kembali.
    |
    */

    'mentor_response_hours' => (int) env('LOKAMENTOR_MENTOR_RESPONSE_HOURS', 24),

    'murid_confirmation_hours' => (int) env('LOKAMENTOR_MURID_CONFIRMATION_HOURS', 24),

];
