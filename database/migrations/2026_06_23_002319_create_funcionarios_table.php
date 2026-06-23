<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('funcionarios', function (Blueprint $table) {
            $table->id();

            // Relação com empresa
            $table->foreignId('empresa_id')
                  ->constrained('empresas')
                  ->onDelete('cascade');

            // Identificação
            $table->string('nome');
            $table->string('bi')->unique();
            $table->string('nif')->nullable();
            $table->date('data_nascimento');
            $table->enum('genero', ['masculino', 'feminino']);
            $table->string('nacionalidade')->default('Angolana');

            // Contacto
            $table->string('email')->nullable();
            $table->string('telefone');
            $table->string('endereco')->nullable();

            // Cargo & Contrato
            $table->string('cargo');
            $table->string('departamento')->nullable();
            $table->date('data_admissao');
            $table->enum('tipo_contrato', ['efetivo', 'a_prazo', 'prestacao', 'estagiario']);
            $table->decimal('salario', 15, 2);
            $table->string('inss')->nullable();

            // Foto
            $table->string('foto')->nullable();

            // Acesso ao sistema (opcional)
            $table->string('password')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('funcionarios');
    }
};