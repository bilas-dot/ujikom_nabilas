<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('school_profiles', function (Blueprint $table) {
            // Tambah kolom baru
            $table->longText('vision')->nullable()->after('id');
            $table->longText('mission')->nullable()->after('vision');
        });

        // Kalau kamu mau hapus kolom lama (vision_mission), lakukan terpisah
        Schema::table('school_profiles', function (Blueprint $table) {
            if (Schema::hasColumn('school_profiles', 'vision_mission')) {
                $table->dropColumn('vision_mission');
            }
        });
    }

    public function down(): void
    {
        Schema::table('school_profiles', function (Blueprint $table) {
            $table->longText('vision_mission')->nullable();
            $table->dropColumn(['vision', 'mission']);
        });
    }
};
