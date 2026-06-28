<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmailLogsTable extends Migration
{
    public function up(): void
    {
        Schema::create('email_logs', function (Blueprint $table) {
            $table->id();

            // Tipo de email enviado
            $table->enum('tipo', ['recibo', 'folha_salario', 'fatura', 'outro'])->default('outro');

            // Destinatário
            $table->string('destinatario_nome')->nullable();
            $table->string('destinatario_email');

            // Assunto e corpo
            $table->string('assunto');
            $table->longText('corpo')->nullable();

            // Anexo
            $table->string('nome_anexo')->nullable();
            $table->string('caminho_anexo')->nullable();

            // Referências polimórficas (pode apontar para Recibo, FolhaSalario, etc.)
            $table->nullableMorphs('referencia');

            // Status do envio
            $table->enum('status', ['enviado', 'falhou', 'pendente'])->default('pendente');
            $table->text('erro')->nullable(); // Mensagem de erro, se falhou

            // Quem disparou o envio
            $table->unsignedBigInteger('enviado_por')->nullable();
            $table->foreign('enviado_por')->references('id')->on('users')->nullOnDelete();

            $table->timestamp('enviado_em')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('email_logs');
    }
}
