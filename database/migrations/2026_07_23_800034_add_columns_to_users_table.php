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
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('role_id')->constrained('role')->restrictOnDelete();
            $table->foreignId('id_outlet')->nullable()->constrained('outlet')->restrictOnDelete();
            $table->string('photo_url')->nullable();
            $table->dateTime('last_login')->nullable();
            $table->dateTime('last_logout')->nullable();
            $table->boolean('is_active')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
            $table->dropForeign(['id_outlet']);

            $table->dropColumn([
                'role_id',
                'id_outlet',
                'photo_url',
                'last_login',
                'last_logout',
                'is_active',
            ]);
        });
    }
};
