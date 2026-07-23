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
        Schema::create('detail_promo', function (Blueprint $table) {

            $table->id();
            $table->foreignId('id_promo')->constrained('promo')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('id_outlet')->constrained('outlet')->cascadeOnDelete()->cascadeOnUpdate();
            $table->unique(['id_promo', 'id_outlet'], 'uq_promo_outlet');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_promo');
    }
};
