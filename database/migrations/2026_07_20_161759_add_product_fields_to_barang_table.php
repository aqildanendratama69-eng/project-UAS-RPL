<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('barang', function (Blueprint $table) {
            if (!Schema::hasColumn('barang', 'sku')) {
                $table->string('sku')->unique()->after('id_kategori');
            }
            if (!Schema::hasColumn('barang', 'deskripsi')) {
                $table->text('deskripsi')->nullable()->after('nama_barang');
            }
            if (!Schema::hasColumn('barang', 'harga_beli')) {
                $table->unsignedBigInteger('harga_beli')->default(0)->after('deskripsi');
            }
            if (!Schema::hasColumn('barang', 'min_stok')) {
                $table->unsignedBigInteger('min_stok')->default(5)->after('harga');
            }
        });
    }

    public function down(): void
    {
        Schema::table('barang', function (Blueprint $table) {
            if (Schema::hasColumn('barang', 'min_stok')) {
                $table->dropColumn('min_stok');
            }
            if (Schema::hasColumn('barang', 'harga_beli')) {
                $table->dropColumn('harga_beli');
            }
            if (Schema::hasColumn('barang', 'deskripsi')) {
                $table->dropColumn('deskripsi');
            }
            if (Schema::hasColumn('barang', 'sku')) {
                $table->dropColumn('sku');
            }
        });
    }
};