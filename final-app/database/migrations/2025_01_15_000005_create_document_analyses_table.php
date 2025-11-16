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
        Schema::create('document_analyses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_id')->constrained()->onDelete('cascade');
            $table->string('analysis_type'); // 'ocr', 'classification', 'extraction'
            $table->json('extracted_text')->nullable(); // texto extraído por OCR
            $table->string('document_category')->nullable(); // categoría clasificada
            $table->decimal('classification_confidence', 5, 4)->nullable(); // confianza de clasificación (0-1)
            $table->json('extracted_fields')->nullable(); // campos específicos extraídos
            $table->json('metadata')->nullable(); // metadatos adicionales
            $table->string('processing_status')->default('pending');
            $table->text('error_message')->nullable();
            $table->timestamps();
            
            $table->index(['document_id', 'analysis_type']);
            $table->index('processing_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('document_analyses');
    }
};

