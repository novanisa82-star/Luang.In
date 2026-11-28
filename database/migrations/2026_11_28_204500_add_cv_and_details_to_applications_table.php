<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->string('cv_path')->nullable()->after('status');
            $table->string('nama_pelamar')->nullable()->after('cv_path');
            $table->string('whatsapp_pelamar')->nullable()->after('nama_pelamar');
            $table->string('domisili_pelamar')->nullable()->after('whatsapp_pelamar');
            $table->text('catatan')->nullable()->after('domisili_pelamar');
        });
    }

    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropColumn([
                'cv_path',
                'nama_pelamar',
                'whatsapp_pelamar',
                'domisili_pelamar',
                'catatan',
            ]);
        });
    }
};
