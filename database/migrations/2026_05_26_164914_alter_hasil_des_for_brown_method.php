<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hasil_des', function (Blueprint $table) {
            $table->foreignId('id_produk')
                ->nullable()
                ->after('id_hasil_kmeans')
                ->constrained('produk', 'id_produk')
                ->restrictOnDelete();

            $table->date('periode_awal_des')->nullable()->after('label_cluster');
            $table->date('periode_akhir_des')->nullable()->after('periode_awal_des');

            $table->decimal('alpha_terbaik', 5, 2)->default(0)->after('jumlah_periode_prediksi');
            $table->decimal('mae_historis', 12, 6)->default(0)->after('alpha_terbaik');
            $table->decimal('mape_historis', 12, 6)->default(0)->after('mae_historis');
        });
    }

    public function down(): void
    {
        Schema::table('hasil_des', function (Blueprint $table) {
            $table->dropForeign(['id_produk']);
            $table->dropColumn([
                'id_produk',
                'periode_awal_des',
                'periode_akhir_des',
                'alpha_terbaik',
                'mae_historis',
                'mape_historis',
            ]);
        });
    }
};