<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddHoraEnvioToAgendamentoEnviosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('agendamentos_envio', function (Blueprint $table) {
            $table->time('hora_envio')->default('08:00')->after('dia_envio');
        });
    }

    public function down(): void
    {
        Schema::table('agendamentos_envio', function (Blueprint $table) {
            $table->dropColumn('hora_envio');
        });
    }
}
