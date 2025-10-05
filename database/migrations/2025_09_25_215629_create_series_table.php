<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('series', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 20);
            $table->year('ano');
            $table->foreignId('estabelecimento_id')->constrained('estabelecimentos');
            $table->string('tipo_documento', 40);
            $table->unsignedBigInteger('prox_numero')->default(1);
            $table->boolean('fechado_dia')->default(false);
            $table->string('hash_ultimo', 128)->nullable();
            $table->foreignId('certificado_id')->nullable()->constrained('certificados');
            $table->timestamps();
            $table->unique(['codigo', 'ano', 'estabelecimento_id', 'tipo_documento']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('series');
    }
};