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
        Schema::create('history_edit_stok', function (Blueprint $table) {

            $table->id();
            $table->foreignId('id_stok_barang')->constrained('stok_barang')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('id_user')->constrained('users')->restrictOnDelete()->cascadeOnUpdate();
            $table->string('keterangan', 255)->nullable();
            $table->dateTime('tanggal')->useCurrent();
            $table->integer('stok_awal');
            $table->integer('stok_akhir');
            $table->index('tanggal', 'idx_hes_tanggal');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('history_edit_stok');
    }
};
