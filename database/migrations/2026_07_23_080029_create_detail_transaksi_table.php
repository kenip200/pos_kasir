<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('detail_transaksi', function (Blueprint $table) {

            $table->id();
            $table->foreignId('id_transaksi')->constrained('transaksi')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('id_barang')->constrained('barang')->restrictOnDelete()->cascadeOnUpdate();
            $table->unsignedInteger('jumlah');
            $table->unsignedInteger('total_harga_item');
            $table->unsignedInteger('total_ppn')->default(0);
            $table->unsignedInteger('total_charge')->default(0);
            $table->index(['id_transaksi', 'id_barang'], 'idx_dt_transaksi_barang');
        });

        DB::statement('ALTER TABLE detail_transaksi ADD CONSTRAINT chk_dt_jumlah_positif CHECK (jumlah > 0)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_transaksi');
    }
};
