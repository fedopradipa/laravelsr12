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
        Schema::table('produk', function (Blueprint $table) {
    $table->string('satuan')->default('pcs')->after('nama_produk');
    $table->decimal('harga_beli', 15, 2)->default(0)->after('harga');
    $table->integer('stok_awal')->default(0)->after('harga_beli');
    $table->integer('stok')->default(0)->after('stok_awal');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('produk', function (Blueprint $table) {
            //
        });
    }
};
