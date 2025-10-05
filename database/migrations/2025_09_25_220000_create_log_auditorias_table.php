<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('log_auditorias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users');
            $table->string('acao', 100);
            $table->string('alvo', 100);
            $table->json('payload');
            $table->string('hash', 128);
            $table->string('chain_prev_hash', 128)->nullable();
            $table->dateTime('created_at');
            $table->string('origem_ip', 45)->nullable();
            $table->index('hash');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_auditorias');
    }
};