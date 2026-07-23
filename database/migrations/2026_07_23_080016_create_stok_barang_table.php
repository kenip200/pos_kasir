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
        Schema::create('stok_barang', function (Blueprint $table) {

            $table->id();
            $table->foreignId('id_barang')->constrained('barang')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('id_outlet')->constrained('outlet')->cascadeOnDelete()->cascadeOnUpdate();
            $table->integer('jumlah_stok')->default(0);
            $table->timestamp('updated_at')->nullable();
            $table->unique(['id_barang', 'id_outlet'], 'uq_stok_barang_outlet');
        });

        DB::statement('ALTER TABLE stok_barang ADD CONSTRAINT chk_stok_non_negatif CHECK (jumlah_stok >= 0)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stok_barang');
    }
};
