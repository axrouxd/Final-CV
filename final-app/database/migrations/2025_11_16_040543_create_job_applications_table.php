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
        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Ciudadano que aplica
            $table->foreignId('job_posting_id')->constrained()->onDelete('cascade'); // Oferta de trabajo
            $table->foreignId('resume_id')->nullable()->constrained()->onDelete('set null'); // CV usado para aplicar
            $table->text('cover_letter')->nullable(); // Carta de presentación opcional
            $table->enum('status', ['pendiente', 'en_revision', 'entrevista', 'aceptada', 'rechazada'])->default('pendiente');
            $table->text('notes')->nullable(); // Notas del reclutador
            $table->timestamp('reviewed_at')->nullable(); // Fecha de revisión
            $table->timestamps();
            
            // Índices
            $table->index(['user_id', 'status']);
            $table->index(['job_posting_id', 'status']);
            $table->unique(['user_id', 'job_posting_id']); // Un usuario solo puede aplicar una vez a cada oferta
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_applications');
    }
};
