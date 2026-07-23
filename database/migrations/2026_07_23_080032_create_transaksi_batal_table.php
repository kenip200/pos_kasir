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
        Schema::create('transaksi_batal', function (Blueprint $table) {

            $table->id();
            $table->foreignId('id_detail_transaksi')->constrained('detail_transaksi')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('id_barang')->constrained('barang')->restrictOnDelete()->cascadeOnUpdate();
            $table->unsignedInteger('jumlah_awal');
            $table->unsignedInteger('jumlah_batal');
            $table->unsignedInteger('jumlah_akhir');
            $table->foreignId('id_opsi')->constrained('opsi')->restrictOnDelete()->cascadeOnUpdate();
            $table->string('keterangan', 255)->nullable();
            $table->string('password', 255); // hash password otorisasi supervisor
            $table->foreignId('id_user_otorisasi')->constrained('users')->restrictOnDelete()->cascadeOnUpdate();
            $table->timestamp('created_at')->useCurrent();
        });

        DB::statement('ALTER TABLE transaksi_batal ADD CONSTRAINT chk_tb_batal_le_awal CHECK (jumlah_batal <= jumlah_awal)');
        DB::statement('ALTER TABLE transaksi_batal ADD CONSTRAINT chk_tb_akhir_konsisten CHECK (jumlah_akhir = jumlah_awal - jumlah_batal)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi_batal');
    }
};
