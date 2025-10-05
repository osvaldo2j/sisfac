<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('certificados', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 150);
            $table->string('numero_serie')->unique();
            $table->string('emissor', 150);
            $table->date('valido_de');
            $table->date('valido_ate');
            $table->string('algoritmo', 50)->default('RSA-2048');
            $table->string('armazenamento', 50)->default('HSM');
            $table->json('metadados')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certificados');
    }
};