<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi', function (Blueprint $table) {

            $table->id('id_transaksi');

            $table->foreignId('id_user')
                ->constrained('users')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->dateTime('tanggal_transaksi');

            $table->integer('total_harga');

        });
    }


    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};