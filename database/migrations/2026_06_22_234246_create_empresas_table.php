<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('empresas', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('nif')->unique();
            $table->string('inss')->nullable();
            $table->string('telefone');
            $table->string('email')->unique();
            $table->string('localizacao');
            $table->string('representante');
            $table->enum('regime', ['simplificado', 'geral']);
            $table->string('logo')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('empresas');
    }
};