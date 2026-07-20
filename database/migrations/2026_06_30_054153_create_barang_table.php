<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barang', function (Blueprint $table) {

            $table->id('id_barang');

            $table->foreignId('id_kategori')
                ->constrained('kategori', 'id_kategori')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->string('nama_barang', 100);
            $table->integer('harga');

        });
    }


    public function down(): void
    {
        Schema::dropIfExists('barang');
    }
};