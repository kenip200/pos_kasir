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
        Schema::create('transaksi', function (Blueprint $table) {

            $table->id();
            $table->foreignId('id_room')->nullable()
                ->constrained('room')->nullOnDelete()->cascadeOnUpdate();
            $table->string('no_nota', 50);
            $table->string('customer', 150)->nullable();
            $table->dateTime('tgl_transaksi')->useCurrent();
            $table->unsignedInteger('total_harga')->default(0);
            $table->foreignId('id_outlet')->constrained('outlet')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('id_user')->constrained('users')->restrictOnDelete()->cascadeOnUpdate();
            $table->string('waiter', 150)->nullable();
            $table->enum('status', ['open', 'paid', 'void'])->default('open');
            $table->unique(['id_outlet', 'no_nota'], 'uq_transaksi_outlet_nota');
            $table->index(['tgl_transaksi', 'id_outlet'], 'idx_transaksi_tgl_outlet');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
