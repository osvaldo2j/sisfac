<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('serie_id')->constrained('series');
            $table->unsignedBigInteger('numero')->default(0);
            $table->string('tipo', 40);
            $table->dateTime('data');
            $table->string('moeda', 3)->default('AOA');
            $table->foreignId('cliente_id')->constrained('clientes');
            $table->string('local_prestacao', 255);
            $table->dateTime('data_disponibilizacao')->nullable();
            $table->decimal('total_base', 14, 2)->default(0);
            $table->decimal('total_imposto', 14, 2)->default(0);
            $table->decimal('total', 14, 2)->default(0);
            $table->string('hash_atual', 128)->nullable();
            $table->string('hash_anterior', 128)->nullable();
            $table->string('estado', 20);
            $table->boolean('proforma')->default(false);
            $table->boolean('extrato')->default(false);
            $table->dateTime('periodo_inicio')->nullable();
            $table->dateTime('periodo_fim')->nullable();
            $table->decimal('recibo_valor', 14, 2)->nullable();
            $table->string('recibo_meio', 120)->nullable();
            $table->foreignId('origem_documento_id')->nullable()->constrained('documentos');
            $table->string('motivo_rjf', 255)->nullable();
            $table->json('metadados')->nullable();
            $table->timestamps();
            $table->index(['serie_id', 'numero']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documentos');
    }
};