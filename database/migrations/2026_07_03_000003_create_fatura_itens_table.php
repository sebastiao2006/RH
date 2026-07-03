<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fatura_itens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fatura_id')->constrained('faturas')->cascadeOnDelete();

            $table->string('cod_produto')->nullable();
            $table->string('descricao');
            $table->decimal('preco_unitario', 15, 2);
            $table->string('unidade', 20)->default('UNI');
            $table->decimal('quantidade', 15, 2)->default(1);
            $table->decimal('desconto', 15, 2)->default(0);
            $table->decimal('taxa_iva', 5, 2)->default(0);
            $table->decimal('total_sem_imposto', 15, 2)->default(0)->comment('(preco_unitario*quantidade)-desconto');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fatura_itens');
    }
};
