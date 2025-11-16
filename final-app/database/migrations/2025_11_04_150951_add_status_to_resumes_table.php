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
        Schema::table('resumes', function (Blueprint $table) {
            // Estado del procesamiento: pendiente, procesando, procesado, error
            $table->enum('status', ['pendiente', 'procesando', 'procesado', 'error'])->default('pendiente')->after('is_selected');
            
            // Campos adicionales para el nuevo flujo
            $table->json('experiencia_laboral')->nullable()->after('experience');
            $table->json('idiomas')->nullable()->after('education');
            $table->json('contacto')->nullable()->after('candidate_phone');
            
            // Mensaje de error si falla el procesamiento
            $table->text('error_message')->nullable()->after('status');
            
            $table->index('status');
            $table->index('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('resumes', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
            $table->dropIndex(['status']);
            $table->dropColumn([
                'status',
                'experiencia_laboral',
                'idiomas',
                'contacto',
                'error_message',
            ]);
        });
    }
};
