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
        Schema::create('inventarios', function (Blueprint $table) {
            $table->string('id', 10)->primary(); // Código como clave primaria
            $table->string('marca');
            $table->string('centro_costo');
            $table->integer('sociedad');
            $table->integer('centro'); // Cambio de `num()` a `integer()`
            $table->string('zona');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventarios');
    }
};
