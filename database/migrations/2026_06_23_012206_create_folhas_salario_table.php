<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('folhas_salario', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empresa_id')->constrained('empresas')->cascadeOnDelete();
            $table->date('mes');
            $table->timestamp('gerado_em')->nullable();
            $table->timestamps();

            $table->unique(['empresa_id', 'mes']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('folhas_salario');
    }
};