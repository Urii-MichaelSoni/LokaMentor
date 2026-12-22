<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Istilah publik platform adalah "Mentor", bukan "Guru".
     * Migrasi ini hanya memindahkan data lama, jadi aman dijalankan
     * baik ada maupun tidak ada akun dengan peran "guru".
     */
    public function up(): void
    {
        DB::table('users')->where('role', 'guru')->update(['role' => 'mentor']);
    }

    public function down(): void
    {
        DB::table('users')->where('role', 'mentor')->update(['role' => 'guru']);
    }
};
