<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporans', function (Blueprint $table) {
            if (!Schema::hasColumn('laporans', 'bukti_klarifikasi_pt')) {
                $table->string('bukti_klarifikasi_pt')->nullable()->after('klarifikasi_pt');
            }
        });
    }

    public function down(): void
    {
        Schema::table('laporans', function (Blueprint $table) {
            if (Schema::hasColumn('laporans', 'bukti_klarifikasi_pt')) {
                $table->dropColumn('bukti_klarifikasi_pt');
            }
        });
    }
};
