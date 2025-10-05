<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produtos', function (Blueprint $table) {
            $table->id();
            $table->string('sku', 60);
            $table->string('gtin', 60)->nullable();
            $table->string('descricao', 255);
            $table->string('tipo', 50)->default('PRODUTO');
            $table->string('unidade', 10)->default('UN');
            $table->decimal('preco_base', 12, 2);
            $table->decimal('iva_padrao', 5, 2)->default(14.00);
            $table->string('codigo_isencao', 20)->nullable();
            $table->decimal('stock_atual', 12, 3)->nullable();
            $table->timestamps();
            $table->unique('sku');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produtos');
    }
};