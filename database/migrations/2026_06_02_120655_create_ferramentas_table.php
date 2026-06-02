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
    Schema::create('ferramentas', function (Blueprint $table) {
        $table->id();

        $table->string('nome');
        $table->string('material');
        $table->string('tensao');
        $table->string('setor');
        $table->integer('quantidade');
        $table->exif_image('image')->nullable();
        $table->foreignId('categoria_id')
              ->nullable()
              ->constrained('categorias')
              ->onDelete('cascade');

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ferramentas');
    }
};