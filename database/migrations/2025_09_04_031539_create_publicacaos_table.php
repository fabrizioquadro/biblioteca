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
        Schema::create('publicacaos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tipo_id');
            $table->unsignedBigInteger('emissor_id');
            $table->unsignedBigInteger('situacao_id');
            $table->text('titulo');
            $table->longText('ementa');
            $table->date('dt_emissao');
            $table->date('dt_publicacao');
            $table->string('numero');
            $table->foreign('tipo_id')->references('id')->on('tipos');
            $table->foreign('emissor_id')->references('id')->on('emissors');
            $table->foreign('situacao_id')->references('id')->on('situacaos');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('publicacaos');
    }
};
