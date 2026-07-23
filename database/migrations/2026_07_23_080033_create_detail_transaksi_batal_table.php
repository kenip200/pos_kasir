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
        Schema::create('detail_transaksi_batal', function (Blueprint $table) {

            $table->id();
            $table->foreignId('id_detail_transaksi')->constrained('detail_transaksi')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('id_barang')->constrained('barang')->restrictOnDelete()->cascadeOnUpdate();
            $table->unsignedInteger('jumlah_awal');
            $table->unsignedInteger('jumlah_akhir');
            $table->foreignId('id_opsi')->constrained('opsi')->restrictOnDelete()->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_transaksi_batal');
    }
};
