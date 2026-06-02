<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('centroid_kmeans', function (Blueprint $table) {
            $table->id('id_centroid_kmeans');

            $table->foreignId('id_hasil_kmeans')
                ->constrained('hasil_kmeans', 'id_hasil_kmeans')
                ->cascadeOnDelete();

            $table->integer('iterasi');
            $table->integer('cluster');
            $table->string('keterangan', 100);

            // Nilai centroid hasil normalisasi, ini yang dipakai algoritma K-Means
            $table->decimal('mean_sales_normalized', 12, 6)->default(0);
            $table->decimal('mean_revenue_normalized', 12, 6)->default(0);
            $table->decimal('zero_ratio_normalized', 12, 6)->default(0);
            $table->decimal('trend_slope_normalized', 12, 6)->default(0);

            // Nilai centroid skala asli, lebih mudah dibaca manusia
            $table->decimal('mean_sales', 12, 4)->default(0);
            $table->decimal('mean_revenue', 18, 4)->default(0);
            $table->decimal('zero_ratio', 12, 4)->default(0);
            $table->decimal('trend_slope', 12, 4)->default(0);

            $table->timestamps();

            $table->unique(['id_hasil_kmeans', 'iterasi', 'cluster']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('centroid_kmeans');
    }
};