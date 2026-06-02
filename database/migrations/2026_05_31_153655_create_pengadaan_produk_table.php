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
        Schema::create('pengadaan_produk', function (Blueprint $table) {
    $table->id('id_pengadaan_produk');
    $table->string('no_pengadaan')->unique();
    $table->date('tanggal_pengadaan');
    $table->decimal('total_pengadaan', 15, 2)->default(0);
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengadaan_produk');
    }
};
