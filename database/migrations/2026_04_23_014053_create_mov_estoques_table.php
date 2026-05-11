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
        Schema::create('mov_estoques', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produto_id')->constrained('pecas_prods');
            $table->foreignId('os_id')->nullable()->constrained('os');
            $table->string('tipo', 10);
            $table->integer('quantidade');
            $table->dateTime('data');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mov_estoques');
    }
};
