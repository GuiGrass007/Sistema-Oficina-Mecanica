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
        Schema::create('funcionarios', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 50);
            $table->string('sobrenome',100);
            $table->string('telefone', 18);
            $table->string('cpf', 18)->unique();
            $table->string('cargo', 50);
            $table->decimal('salario', 10,2);
            $table->string('cep', 50);
            $table->string('estado', 50);
            $table->string('cidade', 50);
            $table->string('rua', 50);
            $table->string('bairro', 50);
            $table->integer('numero');
            $table->boolean('ativo')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('funcionarios');
    }
};
