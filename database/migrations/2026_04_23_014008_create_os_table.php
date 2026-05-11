<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('os', function (Blueprint $table) {
            $table->id();
            $table->foreignId('veiculo_id')->constrained('veiculos');
            $table->foreignId('funcionario_id')->constrained('funcionarios');
            $table->dateTime('data_hora_entrada');
            $table->dateTime('data_hora_saida')->nullable();
            $table->string('status', 20);
            $table->string('descricao', 500);
            $table->string('realizado',500)->nullable();
            $table->decimal('vlr_mao_obra', 10,2)->nullable();
            $table->decimal('vlr_total_pecas', 10,2)->nullable();
            $table->decimal('valor_total', 10,2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('os');
    }
};
