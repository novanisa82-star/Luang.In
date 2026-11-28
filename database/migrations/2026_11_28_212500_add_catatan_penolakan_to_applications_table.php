<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('applications', 'catatan_penolakan')) {
            Schema::table('applications', function (Blueprint $table) {
                $table->text('catatan_penolakan')->nullable()->after('catatan');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('applications', 'catatan_penolakan')) {
            Schema::table('applications', function (Blueprint $table) {
                $table->dropColumn('catatan_penolakan');
            });
        }
    }
};
