<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pos_eventos', function (Blueprint $table) {
            $table->id();
            $table->string('client_tx_id', 120)->unique();
            $table->json('payload');
            $table->string('assinatura', 255);
            $table->string('hash_local', 128)->nullable();
            $table->enum('estado', ['PENDENTE', 'PROCESSADO', 'FALHOU'])->default('PENDENTE');
            $table->foreignId('documento_id')->nullable()->constrained('documentos');
            $table->dateTime('processado_em')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pos_eventos');
    }
};