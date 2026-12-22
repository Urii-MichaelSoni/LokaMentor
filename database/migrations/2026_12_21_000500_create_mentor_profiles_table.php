<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mentor_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('slug')->unique();

            // Isi profil (terstruktur; tidak ada HTML/CSS bebas)
            $table->string('headline', 160)->nullable();
            $table->text('bio')->nullable();
            $table->string('photo_path')->nullable();

            // Tampilan: mentor hanya boleh memilih layout, warna, dan bagian yang tampil
            $table->foreignId('profile_layout_id')->nullable()->constrained()->nullOnDelete();
            $table->string('accent_color', 20)->default('teal');
            $table->json('visible_sections')->nullable();

            // Wilayah (yang ditampilkan ke publik hanya wilayah, bukan alamat lengkap)
            $table->foreignId('province_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('regency_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('district_id')->nullable()->constrained()->nullOnDelete();

            // Metode dan tarif
            $table->boolean('teaches_online')->default(true);
            $table->boolean('teaches_offline')->default(false);
            $table->unsignedInteger('session_rate')->nullable();
            $table->unsignedSmallInteger('session_duration_minutes')->default(60);

            // Moderasi: profil tampil publik setelah disetujui admin
            $table->string('status', 20)->default('draf')->index();
            $table->timestamp('published_at')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();

            $table->timestamps();

            $table->index('regency_id');
        });

        Schema::create('mentor_profile_subject', function (Blueprint $table) {
            $table->foreignId('mentor_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $table->primary(['mentor_profile_id', 'subject_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mentor_profile_subject');
        Schema::dropIfExists('mentor_profiles');
    }
};
