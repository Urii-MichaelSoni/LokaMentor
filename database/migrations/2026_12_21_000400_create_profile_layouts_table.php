<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Daftar layout profil mentor. Layout premium (is_premium) disiapkan
     * untuk dijual belakangan; harganya diatur di kolom price.
     */
    public function up(): void
    {
        Schema::create('profile_layouts', function (Blueprint $table) {
            $table->id();
            $table->string('key', 40)->unique();
            $table->string('name');
            $table->string('description')->nullable();
            $table->boolean('is_premium')->default(false);
            $table->unsignedInteger('price')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profile_layouts');
    }
};
