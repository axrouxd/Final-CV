<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 0. Crear usuarios de prueba con @gmail (para pruebas rápidas)
        $this->call(UsuariosPruebaSeeder::class);

        // 1. Crear usuarios primero (requerido para otros seeders)
        $this->call(UserSeeder::class);

        // 2. Crear ofertas de trabajo
        $this->call(JobPostingSeeder::class);

        // 3. Crear CVs de candidatos
        $this->call(ResumeSeeder::class);

        // 4. Crear documentos
        $this->call(DocumentSeeder::class);

        // 5. Crear análisis de CVs (requiere CVs y ofertas)
        $this->call(ResumeAnalysisSeeder::class);

        // 6. Crear matchings entre CVs y ofertas (requiere análisis de CVs)
        $this->call(MatchingSeeder::class);

        // 7. Crear feedback de reclutadores (requiere matchings)
        $this->call(FeedbackSeeder::class);

        // 8. Crear análisis de documentos (requiere documentos)
        $this->call(DocumentAnalysisSeeder::class);
    }
}
