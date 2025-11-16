<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Asegura que el enum 'role' tenga todos los valores necesarios:
     * ciudadano, operador, admin, reclutador
     */
    public function up(): void
    {
        // SQLite no soporta MODIFY COLUMN ni ENUM
        // En SQLite, las columnas son TEXT y no necesitan modificación
        // Solo verificamos que la columna existe (ya debería existir de migraciones anteriores)
        if (DB::getDriverName() !== 'sqlite') {
            // Para MySQL/MariaDB
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('ciudadano', 'operador', 'admin', 'reclutador') DEFAULT 'ciudadano'");
        }
        // Para SQLite, no hacemos nada ya que usa TEXT y acepta cualquier valor
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // SQLite no necesita reversión
        if (DB::getDriverName() !== 'sqlite') {
            // Revertir al enum original (sin reclutador)
            // Nota: Solo si no hay usuarios con role 'reclutador'
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('ciudadano', 'operador', 'admin') DEFAULT 'ciudadano'");
        }
    }
};
