<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // Relasi
            $table->foreignId('company_id')
                  ->constrained()
                  ->onDelete('cascade');

            $table->foreignId('divisi_id')
                  ->constrained('divisis')
                  ->onDelete('cascade');

            // Data Pembeli
            $table->string('nama_pembeli');
            $table->text('alamat');
            $table->string('telepon')->nullable();

            // Data Penjual & Pesanan
            $table->string('nama_penjual');
            $table->string('no_pesanan')->unique();

            // Tanggal transaksi otomatis
            $table->timestamp('tanggal_transaksi')
                  ->useCurrent();

            // Pembayaran
            $table->enum('metode_pembayaran', ['qris', 'tf', 'cash'])
                  ->nullable();

            $table->string('jasa_kirim')->nullable();

            // Produk
            $table->string('nama_produk');
            $table->string('ukuran')->nullable();

            $table->bigInteger('harga_produk');
            $table->integer('kuantitas');

            $table->bigInteger('sub_total');

            // Status
            $table->string('nama_status');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};