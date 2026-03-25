<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('zakats', function (Blueprint $table) {
            $table->id();
            $table->integer('no_urut')->nullable();
            $table->decimal('beras_fidyah',13,2)->nullable();
            $table->string('nama');
            $table->integer('jml_keluarga')->default(1);
            $table->decimal('zakat_uang',13,2)->nullable();
            $table->decimal('zakat_beras',13,2)->nullable();
            $table->decimal('infaq_uang',13,2)->nullable();
            $table->decimal('infaq_beras',13,2)->nullable();
            $table->integer('hari_fidyah')->default(0)->nullable();
            $table->decimal('fidyah',13,2)->nullable();
            $table->decimal('total_uang',13,2);
            $table->decimal('total_beras',13,2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('zakats');
    }
};
