<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recibos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empresa_id')->constrained('empresas')->cascadeOnDelete();
            $table->foreignId('funcionario_id')->constrained('funcionarios')->cascadeOnDelete();
            $table->foreignId('folha_salario_item_id')->nullable()->constrained('folha_salario_itens')->nullOnDelete();
            $table->date('mes');                       // primeiro dia do mês  ex: 2026-06-01
            $table->date('fecho_ponto')->nullable();   // data de fecho de ponto
            $table->string('modo_pagamento')->default('Transferência Bancária');
            $table->string('conta_bancaria')->nullable();

            // Remunerações
            $table->decimal('salario_base',       15, 2)->default(0);
            $table->decimal('horas_extras',       15, 2)->default(0);
            $table->decimal('sub_transporte',     15, 2)->default(0);
            $table->decimal('sub_alimentacao',    15, 2)->default(0);
            $table->decimal('premio_assiduidade', 15, 2)->default(0);
            $table->decimal('premio_produtividade',15,2)->default(0);
            $table->decimal('abono_familia',      15, 2)->default(0);
            $table->decimal('total_remuneracoes', 15, 2)->default(0);

            // Descontos
            $table->decimal('vales',              15, 2)->default(0);
            $table->decimal('faltas',             15, 2)->default(0);   // valor monetário
            $table->decimal('dias_nao_trabalhados',15,2)->default(0);
            $table->decimal('irt',                15, 2)->default(0);
            $table->decimal('inss_3',             15, 2)->default(0);
            $table->decimal('outros_descontos',   15, 2)->default(0);
            $table->decimal('total_descontos',    15, 2)->default(0);

            // Resultado
            $table->decimal('liquido',            15, 2)->default(0);

            $table->timestamp('gerado_em')->nullable();
            $table->timestamps();

            $table->unique(['empresa_id', 'funcionario_id', 'mes']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recibos');
    }
};