<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('folha_salario_itens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('folha_salario_id')->constrained('folhas_salario')->cascadeOnDelete();
            $table->foreignId('funcionario_id')->constrained('funcionarios');
            $table->decimal('salario_base',    15, 2)->default(0);
            $table->decimal('sub_transporte',  15, 2)->default(0);
            $table->decimal('sub_alimentacao', 15, 2)->default(0);
            $table->decimal('abono_falta',     15, 2)->default(0);
            $table->decimal('salario_bruto',   15, 2)->default(0);
            $table->decimal('inss_3',          15, 2)->default(0);
            $table->decimal('inss_8',          15, 2)->default(0);
            $table->decimal('irt',             15, 2)->default(0);
            $table->decimal('salario_liquido', 15, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('folha_salario_itens');
    }
};