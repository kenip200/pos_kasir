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
        Schema::create('action', function (Blueprint $table) {

            $table->id();
            $table->string('controller_id', 100);
            $table->string('action_id', 100);
            $table->string('name', 150);
            $table->unique(['controller_id', 'action_id'], 'uq_action_ctrl_act');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('action');
    }
};
