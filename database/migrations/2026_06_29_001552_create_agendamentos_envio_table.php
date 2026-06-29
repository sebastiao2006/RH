<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAgendamentosEnvioTable extends Migration
{
    public function up()
    {
        Schema::create('agendamentos_envio', function (Blueprint $table) {
            $table->id();

            $table->foreignId('empresa_id')
                  ->constrained('empresas')
                  ->onDelete('cascade');

            // 'folha' ou 'recibo'
            $table->enum('tipo', ['folha', 'recibo']);

            // Dia do mês para envio automático (1 a 28)
            $table->unsignedTinyInteger('dia_envio');

            // Email(s) destinatário(s) — separados por vírgula se múltiplos
            $table->string('email_destino');

            // Formato do anexo quando tipo = 'folha'
            $table->enum('formato', ['pdf', 'excel', 'word'])->default('pdf');

            // Ativo ou não
            $table->boolean('ativo')->default(true);

            // Última vez que foi executado com sucesso
            $table->timestamp('ultimo_envio')->nullable();

            // Último erro, se ocorreu
            $table->text('ultimo_erro')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('agendamentos_envio');
    }
}