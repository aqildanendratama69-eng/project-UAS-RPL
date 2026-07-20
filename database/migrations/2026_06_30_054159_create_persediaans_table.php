<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('persediaan', function (Blueprint $table) {

            $table->id('id_persediaan');

            $table->foreignId('id_barang')
                ->constrained('barang', 'id_barang')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->integer('stok')->default(0);

        });
    }


    public function down(): void
    {
        Schema::dropIfExists('persediaan');
    }
};