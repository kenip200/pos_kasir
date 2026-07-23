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
        Schema::create('paket_outlet', function (Blueprint $table) {

            $table->id();
            $table->foreignId('id_paket')->constrained('paket')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('id_outlet')->constrained('outlet')->cascadeOnDelete()->cascadeOnUpdate();
            $table->unique(['id_paket', 'id_outlet'], 'uq_paket_outlet');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paket_outlet');
    }
};
