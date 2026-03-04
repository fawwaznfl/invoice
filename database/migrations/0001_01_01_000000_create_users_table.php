<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('company_id')->nullable();
            $table->unsignedBigInteger('divisi_id')->nullable();

            // DATA AKUN 
            $table->string('name');
            $table->string('username')->unique();
            $table->string('email')->unique();
            $table->string('telepon')->nullable();
            $table->string('password');
            $table->rememberToken();

            $table->enum('gender', ['Laki-laki', 'Perempuan'])->nullable();
            $table->text('alamat')->nullable();

            $table->enum('dashboard_type', ['superadmin', 'admin', 'pegawai'])->default('pegawai');

            $table->timestamps();

            // INDEX 
            $table->index('company_id');
            $table->index('divisi_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
