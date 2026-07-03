<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabela "singleton" com os dados fixos de quem EMITE a fatura
 * (o teu escritório/empresa - ex: GLOSSARIO FISCAL E CONTAS, LDA).
 * Estes dados aparecem no cabeçalho da fatura em PDF/Word.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('configuracoes_emissores', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('nif')->nullable()->comment('Contribuinte Nº do emissor');
            $table->string('telefone')->nullable();
            $table->string('site')->nullable();
            $table->string('email')->nullable();
            $table->string('endereco')->nullable();
            $table->string('banco')->nullable();
            $table->string('numero_conta')->nullable();
            $table->string('iban')->nullable();
            $table->string('logotipo')->nullable()->comment('path do logotipo em storage');
            $table->string('prefixo_fatura', 20)->default('FAT')->comment('prefixo da numeração, ex: GLOSS');
            $table->decimal('taxa_retencao_padrao', 5, 2)->default(6.5);
            $table->decimal('taxa_iva_padrao', 5, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('configuracoes_emissores');
    }
};
