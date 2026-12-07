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
            $table->enum('kategori_usaha', ['pt_cv', 'umkm'])->default('pt_cv')->after('domisili');
            $table->string('nama_pic')->nullable()->after('kategori_usaha');
            $table->string('jabatan_pic')->nullable()->after('nama_pic');
            $table->string('nib', 50)->nullable()->after('jabatan_pic');
            $table->string('alamat_lengkap')->nullable()->after('nib');
            $table->string('website_sosmed')->nullable()->after('alamat_lengkap');
            $table->string('dokumen_legalitas')->nullable()->after('website_sosmed');
            $table->string('dokumen_pic')->nullable()->after('dokumen_legalitas');
            $table->text('alasan_penolakan_pt')->nullable()->after('status_verifikasi_pt');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'kategori_usaha',
                'nama_pic',
                'jabatan_pic',
                'nib',
                'alamat_lengkap',
                'website_sosmed',
                'dokumen_legalitas',
                'dokumen_pic',
                'alasan_penolakan_pt',
            ]);
        });
    }
};
