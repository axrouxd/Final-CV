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
        Schema::create('empresas', function (Blueprint $table) {
            $table->id();
            $table->string('ruc', 11)->unique();
            $table->string('razon_social', 200);
            $table->string('nombre_comercial', 200)->nullable();
            $table->string('email_corporativo', 255)->unique();
            $table->string('telefono_fijo', 20)->nullable();
            $table->string('telefono_movil', 20)->nullable();
            $table->enum('sector', [
                'TI', 'Salud', 'Educación', 'Finanzas', 'Retail', 
                'Manufactura', 'Servicios', 'Construcción', 'Transporte', 
                'Turismo', 'Agropecuario', 'Otro'
            ])->default('Otro');
            $table->enum('tamano_empresa', [
                'Micro', 'Pequeña', 'Mediana', 'Grande'
            ])->default('Pequeña');
            $table->text('direccion')->nullable();
            $table->string('email_verification_token')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->enum('plan', ['gratuito', 'basico', 'premium'])->default('gratuito');
            $table->integer('ofertas_disponibles')->default(3); // Plan gratuito: 3 ofertas/mes
            $table->boolean('activa')->default(true);
            $table->timestamps();
            
            $table->index('ruc');
            $table->index('email_corporativo');
            $table->index('sector');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('empresas');
    }
};
