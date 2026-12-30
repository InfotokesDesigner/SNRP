<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('patrimonios', function (Blueprint $table) {
            $table->string('forma_aquisicao', 50)
                ->nullable()
                ->after('descricao');

            $table->text('descricao_aquisicao')
                ->nullable()
                ->after('forma_aquisicao');
        });
    }

    public function down(): void
    {
        Schema::table('patrimonios', function (Blueprint $table) {
            $table->dropColumn([
                'forma_aquisicao',
                'descricao_aquisicao',
            ]);
        });
    }
};