<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nik', 16)->nullable()->after('foto_profil');
            $table->string('foto_ktp')->nullable()->after('nik');
            $table->enum('status_verifikasi_ktp', ['belum', 'menunggu', 'terverifikasi', 'ditolak'])
                ->default('belum')
                ->after('foto_ktp');
            $table->text('alasan_penolakan_ktp')->nullable()->after('status_verifikasi_ktp');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'nik',
                'foto_ktp',
                'status_verifikasi_ktp',
                'alasan_penolakan_ktp',
            ]);
        });
    }
};
