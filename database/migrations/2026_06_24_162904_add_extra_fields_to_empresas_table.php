<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('empresas', function (Blueprint $table) {
            if (!Schema::hasColumn('empresas', 'website')) {
                $table->string('website')->nullable()->after('email');
            }
            if (!Schema::hasColumn('empresas', 'morada')) {
                $table->string('morada')->nullable()->after('localizacao');
            }
            if (!Schema::hasColumn('empresas', 'codigo_postal')) {
                $table->string('codigo_postal', 20)->nullable()->after('morada');
            }
            if (!Schema::hasColumn('empresas', 'observacoes')) {
                $table->text('observacoes')->nullable()->after('regime');
            }
            if (!Schema::hasColumn('empresas', 'logo')) {
                $table->string('logo')->nullable()->after('observacoes');
            }
            if (!Schema::hasColumn('empresas', 'inss')) {
                $table->string('inss', 100)->nullable()->after('nif');
            }
        });
    }

    public function down(): void
    {
        Schema::table('empresas', function (Blueprint $table) {
            $table->dropColumn(['website', 'morada', 'codigo_postal', 'observacoes', 'logo', 'inss']);
        });
    }
};