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
        Schema::create('diskon', function (Blueprint $table) {

            $table->id();
            $table->foreignId('id_barang')->constrained('barang')->cascadeOnDelete()->cascadeOnUpdate();
            $table->enum('jenis', ['nominal', 'persen']);
            $table->integer('value');
            $table->date('masa_berlaku');
            $table->foreignId('id_outlet')->constrained('outlet')->cascadeOnDelete()->cascadeOnUpdate();
            $table->index('masa_berlaku', 'idx_diskon_masa_berlaku');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('diskon');
    }
};
