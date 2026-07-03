<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('faturas', function (Blueprint $table) {
            $table->id();
            $table->string('numero')->unique()->comment('ex: GLOSS2026/18');

            // Empresa CLIENTE (a que já está cadastrada no sistema e recebe a fatura)
            $table->foreignId('empresa_id')->constrained('empresas')->cascadeOnDelete();

            $table->date('data_emissao');
            $table->date('data_vencimento');
            $table->string('data_ref_doc')->nullable()->comment('nº do documento de referência, se houver');

            // Mês de referência do serviço faturado (editável) - guardado como YYYY-MM
            $table->string('mes_referencia', 7)->comment('ex: 2026-05');

            $table->text('observacao')->nullable();
            $table->string('regime')->default('Geral');

            // Percentuais usados no cálculo (podem ser ajustados por fatura)
            $table->decimal('taxa_retencao', 5, 2)->default(6.5);
            $table->decimal('taxa_iva', 5, 2)->default(0);

            // Valores calculados (mas editáveis manualmente se for preciso corrigir)
            $table->decimal('subtotal', 15, 2)->default(0)->comment('soma dos itens sem imposto/desconto aplicado');
            $table->decimal('valor_desconto', 15, 2)->default(0);
            $table->decimal('valor_iva', 15, 2)->default(0);
            $table->decimal('valor_imposto_cativo', 15, 2)->default(0);
            $table->decimal('valor_retencao_fonte', 15, 2)->default(0);
            $table->decimal('total_sem_retencao', 15, 2)->default(0)->comment('valor líquido que o cliente/prestador recebe');
            $table->decimal('total_iliquido', 15, 2)->default(0)->comment('valor bruto faturado');
            $table->decimal('total_kz', 15, 2)->default(0)->comment('total final da fatura (Kz)');

            $table->enum('estado', ['rascunho', 'emitida', 'paga', 'anulada'])->default('emitida');

            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete()
                ->comment('utilizador que emitiu a fatura');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faturas');
    }
};
