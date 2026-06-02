<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_hasil_kmeans', function (Blueprint $table) {
            $table->id('id_detail_kmeans');

            $table->foreignId('id_hasil_kmeans')
                ->constrained('hasil_kmeans', 'id_hasil_kmeans')
                ->cascadeOnDelete();

            $table->foreignId('id_produk')
                ->constrained('produk', 'id_produk')
                ->restrictOnDelete();

            $table->integer('total_terjual')->default(0);
            $table->decimal('total_omzet', 15, 2)->default(0);

            $table->decimal('mean_sales', 12, 4)->default(0);
            $table->decimal('mean_revenue', 15, 4)->default(0);
            $table->decimal('zero_ratio', 12, 4)->default(0);
            $table->decimal('trend_slope', 12, 4)->default(0);

            $table->integer('cluster');
            $table->string('label_cluster', 100);

            $table->timestamps();

            $table->unique(['id_hasil_kmeans', 'id_produk']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_hasil_kmeans');
    }
};