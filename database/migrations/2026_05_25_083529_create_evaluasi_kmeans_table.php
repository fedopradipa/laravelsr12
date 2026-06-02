<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluasi_kmeans', function (Blueprint $table) {
            $table->id('id_evaluasi_kmeans');

            $table->foreignId('id_hasil_kmeans')
                ->constrained('hasil_kmeans', 'id_hasil_kmeans')
                ->cascadeOnDelete();

            $table->integer('jumlah_cluster');
            $table->decimal('nilai_dbi', 12, 6);
            $table->integer('jumlah_iterasi')->default(0);
            $table->boolean('is_terpilih')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluasi_kmeans');
    }
};