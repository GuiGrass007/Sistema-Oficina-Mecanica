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
        Schema::create('pecas_prods', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 50);
            $table->string('codigo',50)->unique();
            $table->decimal('preco_custo', 10,2);
            $table->decimal('preco_venda',10,2);
            $table->integer('quantidade');
            $table->foreignId('fornecedor_id')->constrained('fornecedores');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pecas_prods');
    }
};
