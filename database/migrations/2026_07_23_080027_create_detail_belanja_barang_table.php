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
        Schema::create('detail_belanja_barang', function (Blueprint $table) {

            $table->id();
            $table->foreignId('id_belanja_barang')->constrained('belanja_barang')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('id_barang')->constrained('barang')->restrictOnDelete()->cascadeOnUpdate();
            $table->unsignedInteger('jumlah');
            $table->unsignedInteger('harga');
            $table->date('tgl_kadaluarsa')->nullable();
            $table->foreignId('id_master_pembayaran')->constrained('master_pembayaran')->restrictOnDelete()->cascadeOnUpdate();
        });

        DB::statement('ALTER TABLE detail_belanja_barang ADD CONSTRAINT chk_dbb_jumlah_positif CHECK (jumlah > 0)');
        DB::statement('ALTER TABLE detail_belanja_barang ADD CONSTRAINT chk_dbb_harga_positif CHECK (harga >= 0)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_belanja_barang');
    }
};
