<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('productos', function (Blueprint $table) {
        $table->id();
        $table->string('inventario_id', 10);
        $table->foreign('inventario_id')->references('id')->on('inventarios')->onDelete('cascade');
        $table->string('ubicacion')->nullable();
        $table->string('equipo')->nullable();
        $table->string('marca')->nullable();
        $table->string('modelo')->nullable();
        $table->string('serie')->nullable();
        $table->string('correlativo')->nullable();
        $table->string('activo')->nullable();
        $table->string('uso')->nullable();
        $table->string('condicion')->nullable();
        $table->string('usuario')->nullable();
        $table->string('notas')->nullable();
        $table->dateTime('fecha_verificacion')->nullable();
        $table->timestamps();
    });
}



    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
