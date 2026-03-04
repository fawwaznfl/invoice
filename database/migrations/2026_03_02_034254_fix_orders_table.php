<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'nama_produk',
                'ukuran',
                'harga_produk',
                'kuantitas',
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('nama_produk');
            $table->string('ukuran')->nullable();
            $table->bigInteger('harga_produk');
            $table->integer('kuantitas');
        });
    }
};