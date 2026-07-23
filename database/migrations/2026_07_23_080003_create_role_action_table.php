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
        Schema::create('role_action', function (Blueprint $table) {

            $table->id();
            $table->foreignId('role_id')->constrained('role')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('action_id')->constrained('action')->cascadeOnDelete()->cascadeOnUpdate();
            $table->unique(['role_id', 'action_id'], 'uq_role_action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('role_action');
    }
};
