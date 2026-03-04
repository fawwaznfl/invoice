<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_statuses', function (Blueprint $table) {
            $table->id();

            $table->foreignId('company_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->string('progres_pertama');
            $table->string('progres_kedua')->nullable();
            $table->string('progres_ketiga')->nullable();
            $table->string('progres_keempat')->nullable();
            $table->string('progres_kelima')->nullable();
            $table->string('progres_keenam')->nullable();
            $table->string('progres_ketujuh')->nullable();
            $table->string('progres_kedelapan')->nullable();
            $table->string('progres_kesembilan')->nullable();
            $table->string('progres_kesepuluh')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_statuses');
    }
};