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
        Schema::table('job_postings', function (Blueprint $table) {
            // Estado: borrador, publicada, cerrada
            $table->enum('status', ['borrador', 'publicada', 'cerrada'])->default('borrador')->after('is_active');
            
            // Modalidad: remoto, presencial, híbrido
            $table->enum('modalidad', ['remoto', 'presencial', 'hibrido'])->nullable()->after('location');
            
            // Ciudad (para ubicación presencial/híbrido)
            $table->string('ciudad')->nullable()->after('modalidad');
            
            // Campos extraídos por NLP
            $table->enum('nivel', ['junior', 'mid', 'senior'])->nullable()->after('min_experience_years');
            $table->json('soft_skills')->nullable()->after('preferred_skills');
            
            // Categorización ONET/ESCO
            $table->string('onet_code')->nullable()->after('soft_skills');
            $table->string('esco_code')->nullable()->after('onet_code');
            
            // Metadata estructurada del ML
            $table->json('ml_metadata')->nullable()->after('esco_code');
            
            // Índices
            $table->index('status');
            $table->index(['user_id', 'title']); // Para validar título único por empresa
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('job_postings', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'title']);
            $table->dropIndex(['status']);
            $table->dropColumn([
                'status',
                'modalidad',
                'ciudad',
                'nivel',
                'soft_skills',
                'onet_code',
                'esco_code',
                'ml_metadata',
            ]);
        });
    }
};
