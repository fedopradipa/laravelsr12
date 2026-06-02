<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_hasil_des', function (Blueprint $table) {
            $table->id('id_detail_des');

            $table->foreignId('id_hasil_des')
                ->constrained('hasil_des', 'id_hasil_des')
                ->cascadeOnDelete();

            $table->foreignId('id_produk')
                ->constrained('produk', 'id_produk')
                ->restrictOnDelete();

            $table->integer('periode_ke');
            $table->decimal('nilai_peramalan', 12, 4)->default(0);

            $table->decimal('alpha', 8, 6)->default(0);
            $table->decimal('beta', 8, 6)->default(0);

            $table->decimal('mae', 12, 6)->default(0);
            $table->decimal('mape', 12, 6)->default(0);

            $table->timestamps();

            $table->unique(['id_hasil_des', 'id_produk', 'periode_ke']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_hasil_des');
    }
};