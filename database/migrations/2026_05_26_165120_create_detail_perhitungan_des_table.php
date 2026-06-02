<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_perhitungan_des', function (Blueprint $table) {
            $table->id('id_detail_perhitungan_des');

            $table->foreignId('id_hasil_des')
                ->constrained('hasil_des', 'id_hasil_des')
                ->cascadeOnDelete();

            $table->integer('periode_ke');
            $table->date('periode');

            $table->decimal('aktual', 12, 4)->default(0);
            $table->decimal('smoothing_pertama', 12, 4)->default(0);
            $table->decimal('smoothing_kedua', 12, 4)->default(0);
            $table->decimal('nilai_at', 12, 4)->default(0);
            $table->decimal('nilai_bt', 12, 4)->default(0);

            $table->decimal('ramalan_historis', 12, 4)->nullable();
            $table->decimal('error', 12, 4)->nullable();
            $table->decimal('absolute_error', 12, 4)->nullable();
            $table->decimal('percentage_error', 12, 4)->nullable();

            $table->timestamps();

            $table->unique(['id_hasil_des', 'periode_ke']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_perhitungan_des');
    }
};