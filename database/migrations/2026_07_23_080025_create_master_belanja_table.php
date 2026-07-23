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
        Schema::create('master_belanja', function (Blueprint $table) {

            $table->id();
            $table->string('nama', 150);
            $table->foreignId('id_stock_rak')->nullable()
                ->constrained('stock_rak')->nullOnDelete()->cascadeOnUpdate();
            $table->foreignId('id_outlet')->constrained('outlet')->restrictOnDelete()->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_belanja');
    }
};
