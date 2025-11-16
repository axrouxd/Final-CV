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
        Schema::create('actividades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('matching_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Usuario que realiza la acción
            $table->string('tipo'); // 'contactado', 'rechazado', 'aceptado', 'revisado', etc.
            $table->text('descripcion')->nullable();
            $table->json('metadata')->nullable(); // Datos adicionales
            $table->timestamps();
            
            $table->index(['matching_id', 'tipo']);
            $table->index('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('actividades');
    }
};
