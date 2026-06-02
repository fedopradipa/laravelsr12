<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('stok_mutasi', function (Blueprint $table) {
    $table->id('id_stok_mutasi');

    $table->foreignId('id_produk')
        ->constrained('produk', 'id_produk')
        ->cascadeOnDelete();

    $table->date('tanggal_mutasi');

    $table->enum('tipe_mutasi', [
        'masuk',
        'keluar',
        'penyesuaian',
    ]);

    $table->string('referensi_tipe')->nullable();
    $table->unsignedBigInteger('referensi_id')->nullable();

    $table->integer('jumlah');
    $table->integer('stok_sebelum');
    $table->integer('stok_sesudah');

    $table->text('keterangan')->nullable();

    $table->timestamps();

    $table->index(['id_produk', 'tanggal_mutasi']);
    $table->index(['referensi_tipe', 'referensi_id']);
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stok_mutasi');
    }
};
