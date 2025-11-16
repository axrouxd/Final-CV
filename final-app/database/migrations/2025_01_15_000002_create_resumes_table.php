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
        Schema::create('resumes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null'); // candidato
            $table->string('candidate_name');
            $table->string('candidate_email');
            $table->string('candidate_phone')->nullable();
            $table->string('original_filename');
            $table->string('stored_filename');
            $table->string('file_path');
            $table->string('mime_type');
            $table->unsignedBigInteger('file_size');
            $table->json('extracted_data')->nullable(); // datos extraídos por ML
            $table->json('skills')->nullable(); // habilidades extraídas
            $table->json('experience')->nullable(); // experiencia laboral
            $table->json('education')->nullable(); // educación
            $table->text('summary')->nullable(); // resumen del CV
            $table->decimal('ml_score', 5, 2)->nullable(); // puntuación ML (0-100)
            $table->boolean('is_processed')->default(false);
            $table->boolean('is_selected')->default(false);
            $table->timestamps();
            
            $table->index(['is_processed', 'is_selected']);
            $table->index('ml_score');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resumes');
    }
};

