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
        Schema::create('menu', function (Blueprint $table) {

            $table->id();
            $table->string('name', 100);
            $table->string('controller', 100);
            $table->string('action', 100);
            $table->string('icon', 100)->nullable();
            $table->integer('order')->default(0);
            $table->foreignId('parent_id')->nullable()
                ->constrained('menu')->nullOnDelete()->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu');
    }
};
