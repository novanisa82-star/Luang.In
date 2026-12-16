<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'banding_status')) {
                $table->enum('banding_status', ['none', 'menunggu', 'disetujui', 'ditolak'])
                    ->default('none')
                    ->after('alasan_suspend');
            }
            if (!Schema::hasColumn('users', 'alasan_banding')) {
                $table->text('alasan_banding')->nullable()->after('banding_status');
            }
            if (!Schema::hasColumn('users', 'bukti_banding')) {
                $table->string('bukti_banding')->nullable()->after('alasan_banding');
            }
            if (!Schema::hasColumn('users', 'catatan_banding_admin')) {
                $table->text('catatan_banding_admin')->nullable()->after('bukti_banding');
            }
            if (!Schema::hasColumn('users', 'banding_diajukan_at')) {
                $table->timestamp('banding_diajukan_at')->nullable()->after('catatan_banding_admin');
            }
        });

        Schema::table('laporans', function (Blueprint $table) {
            if (!Schema::hasColumn('laporans', 'klarifikasi_pt')) {
                $table->text('klarifikasi_pt')->nullable();
            }
            if (!Schema::hasColumn('laporans', 'klarifikasi_pt_at')) {
                $table->timestamp('klarifikasi_pt_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $cols = array_filter([
                'banding_status',
                'alasan_banding',
                'bukti_banding',
                'catatan_banding_admin',
                'banding_diajukan_at',
            ], fn ($c) => Schema::hasColumn('users', $c));
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });

        Schema::table('laporans', function (Blueprint $table) {
            $cols = array_filter([
                'klarifikasi_pt',
                'klarifikasi_pt_at',
            ], fn ($c) => Schema::hasColumn('laporans', $c));
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
