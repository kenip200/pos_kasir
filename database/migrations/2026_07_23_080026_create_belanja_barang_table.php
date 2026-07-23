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
        Schema::create('belanja_barang', function (Blueprint $table) {

            $table->id();
            $table->string('no_nota', 50);
            $table->string('pegawai', 150);
            $table->date('tanggal');
            $table->unsignedInteger('total_biaya')->default(0);
            $table->foreignId('id_outlet')->constrained('outlet')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('id_user')->constrained('users')->restrictOnDelete()->cascadeOnUpdate();
            $table->timestamp('created_at')->useCurrent();
            $table->unique(['id_outlet', 'no_nota'], 'uq_belanja_outlet_nota');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('belanja_barang');
    }
};
