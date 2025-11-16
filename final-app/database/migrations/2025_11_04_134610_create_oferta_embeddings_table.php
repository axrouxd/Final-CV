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
        Schema::create('oferta_embeddings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_posting_id')->constrained()->onDelete('cascade');
            
            // Vector embedding (usando pgvector si PostgreSQL, o JSON si MySQL)
            // Para PostgreSQL con pgvector: usar ->vector('embedding', 384) o similar
            // Para MySQL: usar JSON
            $table->json('embedding'); // 384 dimensiones (Sentence-BERT)
            
            // Modelo usado para generar el embedding
            $table->string('model')->default('sentence-transformers/all-MiniLM-L6-v2');
            
            // Versión del embedding (por si cambia el modelo)
            $table->string('version')->default('1.0');
            
            $table->timestamps();
            
            $table->index('job_posting_id');
            
            // Si usas PostgreSQL con pgvector, descomenta esto y comenta el json('embedding')
            // $table->vector('embedding', 384);
        });
        
        // Si usas PostgreSQL, ejecutar esto para crear el índice vectorial:
        // DB::statement('CREATE INDEX ON oferta_embeddings USING ivfflat (embedding vector_cosine_ops)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('oferta_embeddings');
    }
};
