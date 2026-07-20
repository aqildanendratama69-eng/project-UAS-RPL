<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_transaksi', function (Blueprint $table) {

            $table->id('id_detail');

            $table->foreignId('id_transaksi')
                ->constrained('transaksi', 'id_transaksi')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreignId('id_barang')
                ->constrained('barang', 'id_barang')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->integer('jumlah');

            $table->integer('harga');

            $table->integer('subtotal');

        });
    }


    public function down(): void
    {
        Schema::dropIfExists('detail_transaksi');
    }
};