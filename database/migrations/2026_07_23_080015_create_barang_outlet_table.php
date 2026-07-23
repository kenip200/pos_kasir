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
        Schema::create('barang_outlet', function (Blueprint $table) {

            $table->id();
            $table->foreignId('id_barang')->constrained('barang')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('id_outlet')->constrained('outlet')->cascadeOnDelete()->cascadeOnUpdate();
            $table->unique(['id_barang', 'id_outlet'], 'uq_barang_outlet');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barang_outlet');
    }
};
