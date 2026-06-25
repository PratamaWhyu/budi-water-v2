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
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->foreignId('produk_id')->constrained('produk')->cascadeOnDelete();
        $table->unsignedInteger('qty');
        $table->unsignedBigInteger('harga_jual');
        $table->unsignedBigInteger('total_harga');
        $table->unsignedBigInteger('total_komisi');
        $table->timestamp('tanggal_transaksi');
        $table->timestamps();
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
