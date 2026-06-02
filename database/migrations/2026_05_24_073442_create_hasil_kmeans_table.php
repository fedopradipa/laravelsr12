<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hasil_kmeans', function (Blueprint $table) {
            $table->id('id_hasil_kmeans');
            $table->date('tanggal_analisis');
            $table->date('periode_awal');
            $table->date('periode_akhir');
            $table->integer('k_terbaik');
            $table->decimal('nilai_dbi_terbaik', 12, 6);
            $table->integer('jumlah_iterasi')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_kmeans');
    }
};