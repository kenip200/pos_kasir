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
        Schema::create('master_penomoran', function (Blueprint $table) {

            $table->id();
            $table->unsignedInteger('no_berjalan')->default(0);
            $table->string('format_penuh', 50);
            $table->unsignedTinyInteger('periode_atur_ulang'); // 0=tidak reset,1=harian,2=bulanan,3=tahunan
            $table->string('periode_berjalan', 20);
            $table->foreignId('id_outlet')->constrained('outlet')->restrictOnDelete()->cascadeOnUpdate();
            $table->unique(['id_outlet', 'periode_berjalan'], 'uq_penomoran_outlet_periode');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_penomoran');
    }
};
