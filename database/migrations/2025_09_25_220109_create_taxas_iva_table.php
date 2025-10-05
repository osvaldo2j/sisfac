<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('taxas_iva', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 10)->unique();
            $table->decimal('percentual', 5, 2);
            $table->string('descricao', 150);
            $table->boolean('padrao')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('taxas_iva');
    }
};