<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documento_linhas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('documento_id')->constrained('documentos')->cascadeOnDelete();
            $table->foreignId('produto_id')->nullable()->constrained('produtos');
            $table->string('descricao', 255);
            $table->decimal('quantidade', 12, 4);
            $table->decimal('preco_unitario', 14, 4);
            $table->decimal('desconto_percentual', 6, 2)->default(0);
            $table->decimal('taxa_percentual', 6, 2)->default(0);
            $table->decimal('imposto_valor', 14, 2)->default(0);
            $table->decimal('total_linha', 14, 2)->default(0);
            $table->string('motivo_isencao', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documento_linhas');
    }
};