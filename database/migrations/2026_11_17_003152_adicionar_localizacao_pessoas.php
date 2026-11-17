<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pessoas', function (Blueprint $table) {
            $table->foreignId('municipio_naturalidade_id')
                ->nullable()
                ->constrained('municipios')
                ->nullOnDelete();

            $table->foreignId('municipio_residencia_id')
                ->nullable()
                ->constrained('municipios')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('pessoas', function (Blueprint $table) {
            $table->dropConstrainedForeignId('municipio_naturalidade_id');
            $table->dropConstrainedForeignId('municipio_residencia_id');
        });
    }
};
