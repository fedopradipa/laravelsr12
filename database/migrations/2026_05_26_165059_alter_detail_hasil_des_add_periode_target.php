<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('detail_hasil_des', function (Blueprint $table) {
            $table->date('periode_target')->nullable()->after('periode_ke');
        });
    }

    public function down(): void
    {
        Schema::table('detail_hasil_des', function (Blueprint $table) {
            $table->dropColumn('periode_target');
        });
    }
};