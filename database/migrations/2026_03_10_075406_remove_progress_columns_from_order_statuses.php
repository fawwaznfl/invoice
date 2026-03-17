<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('order_statuses', function (Blueprint $table) {

            $table->dropColumn([
                'progres_pertama',
                'progres_kedua',
                'progres_ketiga',
                'progres_keempat',
                'progres_kelima',
                'progres_keenam',
                'progres_ketujuh',
                'progres_kedelapan',
                'progres_kesembilan',
                'progres_kesepuluh'
            ]);

        });
    }

    public function down(): void
    {
        Schema::table('order_statuses', function (Blueprint $table) {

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

        });
    }
};