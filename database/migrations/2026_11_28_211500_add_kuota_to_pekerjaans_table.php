<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('pekerjaans', 'kuota')) {
            Schema::table('pekerjaans', function (Blueprint $table) {
                $table->unsignedInteger('kuota')->default(1)->after('durasi');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('pekerjaans', 'kuota')) {
            Schema::table('pekerjaans', function (Blueprint $table) {
                $table->dropColumn('kuota');
            });
        }
    }
};
