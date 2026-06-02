<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hasil_des', function (Blueprint $table) {
            $table->id('id_hasil_des');

            $table->foreignId('id_hasil_kmeans')
                ->constrained('hasil_kmeans', 'id_hasil_kmeans')
                ->cascadeOnDelete();

            $table->integer('cluster_dipilih');
            $table->string('label_cluster', 100);

            $table->date('tanggal_peramalan');
            $table->integer('jumlah_periode_prediksi')->default(1);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_des');
    }
};