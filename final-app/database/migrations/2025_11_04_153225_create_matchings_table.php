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
        Schema::create('matchings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resume_id')->constrained()->onDelete('cascade');
            $table->foreignId('job_posting_id')->constrained()->onDelete('cascade');
            
            // Scores
            $table->decimal('similarity_score', 5, 4)->default(0); // 0.0000 a 1.0000 (similitud coseno)
            $table->decimal('ml_score', 5, 4)->nullable(); // Score del modelo XGBoost (probabilidad de contratación)
            $table->decimal('final_score', 5, 4)->default(0); // Score final: 0.7 * similarity + 0.3 * ml_score
            
            // Estado
            $table->enum('estado', ['pendiente', 'contactado', 'revisado', 'rechazado', 'aceptado'])->default('pendiente');
            
            // Metadatos
            $table->json('filtros_aplicados')->nullable(); // Filtros rígidos que pasó
            $table->json('features')->nullable(); // Features usadas por XGBoost
            $table->json('metadata')->nullable(); // Otros metadatos
            
            $table->timestamps();
            
            // Índices
            $table->index(['job_posting_id', 'final_score']);
            $table->index(['resume_id', 'final_score']);
            $table->index('estado');
            $table->unique(['resume_id', 'job_posting_id']); // Un matching por CV-oferta
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('matchings');
    }
};
