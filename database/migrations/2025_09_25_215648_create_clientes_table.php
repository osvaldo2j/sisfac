<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clientes', function (Blueprint $table) {
            $table->id();
            $table->string('nif', 32);
            $table->string('nome', 150);
            $table->string('morada', 255);
            $table->string('email', 150)->nullable();
            $table->string('telefone', 50)->nullable();
            $table->string('regime', 50)->nullable();
            $table->decimal('plafond', 12, 2)->nullable();
            $table->enum('estado', ['ATIVO', 'INATIVO'])->default('ATIVO');
            $table->timestamps();
            $table->unique('nif');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};