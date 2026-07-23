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
        Schema::create('barang', function (Blueprint $table) {

            $table->id();
            $table->string('nama', 150);
            $table->string('satuan', 30);
            $table->unsignedInteger('harga');
            $table->foreignId('id_group')->nullable()
                ->constrained('group')->nullOnDelete()->cascadeOnUpdate();
            $table->foreignId('id_stock_rak')->nullable()
                ->constrained('stock_rak')->nullOnDelete()->cascadeOnUpdate();
            $table->foreignId('id_ppn')->nullable()
                ->constrained('ppn')->nullOnDelete()->cascadeOnUpdate();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index('nama', 'idx_barang_nama');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barang');
    }
};
