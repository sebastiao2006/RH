<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('folha_salario_itens', function (Blueprint $table) {
            // Horas extras
            $table->decimal('horas_extras_perc', 8,  2)->default(0)->after('abono_falta');
            $table->decimal('horas_extras_val',  15, 2)->default(0)->after('horas_extras_perc');

            // Descontos por faltas
            $table->unsignedSmallInteger('faltas')->default(0)->after('irt');
            $table->decimal('desc_faltas',      15, 2)->default(0)->after('faltas');

            // Outros descontos manuais
            $table->decimal('outros_descontos', 15, 2)->default(0)->after('desc_faltas');
        });
    }

    public function down(): void
    {
        Schema::table('folha_salario_itens', function (Blueprint $table) {
            $table->dropColumn([
                'horas_extras_perc',
                'horas_extras_val',
                'faltas',
                'desc_faltas',
                'outros_descontos',
            ]);
        });
    }
};