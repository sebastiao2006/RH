<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAtivoToFuncionariosTable extends Migration
{
    public function up(): void
{
    Schema::table('funcionarios', function (Blueprint $table) {
        $table->boolean('ativo')->default(true)->after('tipo_contrato');
    });
}

public function down(): void
{
    Schema::table('funcionarios', function (Blueprint $table) {
        $table->dropColumn('ativo');
    });
}
}
