<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('estabelecimentos', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 150);
            $table->string('nif', 32);
            $table->string('morada', 255);
            $table->string('timezone', 64)->default('Africa/Luanda');
            $table->enum('estado_operacional', ['ATIVO', 'INATIVO'])->default('ATIVO');
            $table->timestamps();
            $table->unique(['nif']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estabelecimentos');
    }
};