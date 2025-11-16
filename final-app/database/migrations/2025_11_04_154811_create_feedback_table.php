<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('feedback', function (Blueprint $table) {
            $table->id();
            $table->foreignId('matching_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Usuario que da el feedback (empresa)
            
            // Resultado del feedback
            $table->enum('resultado', ['contratado', 'rechazado', 'entrevistado'])->default('entrevistado');
            
            // Comentarios opcionales
            $table->text('comentarios')->nullable();
            
            // Flag para saber si ya fue procesado para reentrenamiento
            $table->boolean('procesado_para_reentrenamiento')->default(false);
            
            $table->timestamps();
            
            // Índices
            $table->index(['matching_id', 'resultado']);
            $table->index('procesado_para_reentrenamiento');
            $table->index('user_id');
            
            // Un feedback por matching (puede ser actualizado)
            $table->unique('matching_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feedback');
    }
};
