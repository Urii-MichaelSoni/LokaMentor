<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Layout bisa dibuat oleh designer mitra (designer_id). Layout bawaan
     * platform tidak punya designer. Layout lama otomatis berstatus terbit.
     */
    public function up(): void
    {
        Schema::table('profile_layouts', function (Blueprint $table) {
            $table->foreignId('designer_id')->nullable()->after('id')->constrained('users')->nullOnDelete();
            $table->string('status', 20)->default('terbit')->after('is_active')->index();
        });
    }

    public function down(): void
    {
        Schema::table('profile_layouts', function (Blueprint $table) {
            $table->dropConstrainedForeignId('designer_id');
            $table->dropIndex(['status']);
            $table->dropColumn('status');
        });
    }
};
