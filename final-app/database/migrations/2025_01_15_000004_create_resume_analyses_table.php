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
        Schema::create('resume_analyses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resume_id')->constrained()->onDelete('cascade');
            $table->foreignId('job_posting_id')->nullable()->constrained()->onDelete('set null');
            $table->decimal('overall_score', 5, 2); // puntuación general
            $table->decimal('skills_match_score', 5, 2)->nullable(); // match de habilidades
            $table->decimal('experience_score', 5, 2)->nullable(); // score de experiencia
            $table->decimal('education_score', 5, 2)->nullable(); // score de educación
            $table->json('skill_matches')->nullable(); // habilidades que coinciden
            $table->json('missing_skills')->nullable(); // habilidades faltantes
            $table->json('strengths')->nullable(); // fortalezas identificadas
            $table->json('weaknesses')->nullable(); // debilidades identificadas
            $table->text('recommendation')->nullable(); // recomendación del ML
            $table->string('processing_status')->default('pending'); // 'pending', 'processing', 'completed', 'failed'
            $table->text('error_message')->nullable();
            $table->timestamps();
            
            $table->index(['resume_id', 'job_posting_id']);
            $table->index('overall_score');
            $table->index('processing_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resume_analyses');
    }
};

