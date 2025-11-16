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
        Schema::create('cv_embeddings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resume_id')->constrained()->onDelete('cascade');
            
            // Vector embedding (384 dimensiones - Sentence-BERT)
            $table->json('embedding'); // Para MySQL, usar JSON. Para PostgreSQL con pgvector, usar vector()
            
            // Modelo usado para generar el embedding
            $table->string('model')->default('sentence-transformers/all-MiniLM-L6-v2');
            
            // Versión del embedding
            $table->string('version')->default('1.0');
            
            $table->timestamps();
            
            $table->index('resume_id');
            
            // Si usas PostgreSQL con pgvector, descomenta:
            // $table->vector('embedding', 384);
        });
        
        // Si usas PostgreSQL, ejecutar esto para crear el índice vectorial:
        // DB::statement('CREATE INDEX ON cv_embeddings USING ivfflat (embedding vector_cosine_ops)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cv_embeddings');
    }
};
