<?php

namespace Database\Seeders;

use App\Models\JobPosting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JobPostingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try {
            // Obtener reclutadores existentes
            $reclutadores = User::where('role', 'reclutador')->get();
            
            if ($reclutadores->isEmpty()) {
                if ($this->command) {
                    $this->command->warn('⚠️ No se encontraron reclutadores. Ejecuta UsuariosPruebaSeeder primero.');
                }
                return;
            }

            $reclutador1 = $reclutadores->first();
            $reclutador2 = $reclutadores->skip(1)->first();
            
            $created = 0;

            // ============================================
            // OFERTAS PARA RECLUTADOR 1 (TechCorp)
            // ============================================

            if ($reclutador1) {
                // Oferta 1: Desarrollador Full Stack
                JobPosting::firstOrCreate(
                    [
                        'user_id' => $reclutador1->id,
                        'title' => 'Desarrollador Full Stack Senior',
                    ],
                    [
                        'description' => 'Buscamos un desarrollador Full Stack con experiencia en React, Node.js y bases de datos. Trabajo remoto con horario flexible.',
                        'department' => 'Tecnología',
                        'location' => 'Lima, Perú',
                        'ciudad' => 'Lima',
                        'employment_type' => 'full-time',
                        'modalidad' => 'remoto',
                        'required_skills' => ['JavaScript', 'React', 'Node.js', 'PostgreSQL', 'Git'],
                        'preferred_skills' => ['TypeScript', 'Docker', 'AWS', 'CI/CD'],
                        'soft_skills' => ['Trabajo en equipo', 'Comunicación', 'Resolución de problemas'],
                        'min_experience_years' => 5,
                        'education_level' => 'Universitario',
                        'nivel' => 'senior',
                        'salary_min' => 5000.00,
                        'salary_max' => 8000.00,
                        'is_active' => true,
                        'status' => 'publicada',
                        'closing_date' => now()->addDays(30),
                    ]
                );

                // Oferta 2: DevOps Engineer
                JobPosting::firstOrCreate(
                    [
                        'user_id' => $reclutador1->id,
                        'title' => 'DevOps Engineer',
                    ],
                    [
                        'description' => 'Buscamos un DevOps Engineer para gestionar nuestra infraestructura en la nube. Experiencia en Kubernetes, Docker y CI/CD requerida.',
                        'department' => 'Tecnología',
                        'location' => 'Lima, Perú',
                        'ciudad' => 'Lima',
                        'employment_type' => 'full-time',
                        'modalidad' => 'hibrido',
                        'required_skills' => ['Kubernetes', 'Docker', 'AWS', 'Terraform', 'Linux'],
                        'preferred_skills' => ['Azure', 'Jenkins', 'GitLab CI', 'Monitoring'],
                        'soft_skills' => ['Autonomía', 'Proactividad', 'Documentación'],
                        'min_experience_years' => 3,
                        'education_level' => 'Técnico',
                        'nivel' => 'mid',
                        'salary_min' => 4000.00,
                        'salary_max' => 6000.00,
                        'is_active' => true,
                        'status' => 'publicada',
                        'closing_date' => now()->addDays(25),
                    ]
                );

                // Oferta 3: Data Scientist
                JobPosting::firstOrCreate(
                    [
                        'user_id' => $reclutador1->id,
                        'title' => 'Data Scientist',
                    ],
                    [
                        'description' => 'Buscamos un Data Scientist para trabajar en proyectos de machine learning y análisis de datos. Experiencia en Python y bibliotecas de ML requerida.',
                        'department' => 'Data & Analytics',
                        'location' => 'Lima, Perú',
                        'ciudad' => 'Lima',
                        'employment_type' => 'full-time',
                        'modalidad' => 'presencial',
                        'required_skills' => ['Python', 'Pandas', 'Scikit-learn', 'SQL', 'Estadística'],
                        'preferred_skills' => ['TensorFlow', 'PyTorch', 'Big Data', 'Tableau'],
                        'soft_skills' => ['Análisis crítico', 'Comunicación de datos', 'Curiosidad'],
                        'min_experience_years' => 2,
                        'education_level' => 'Universitario',
                        'nivel' => 'junior',
                        'salary_min' => 3500.00,
                        'salary_max' => 5000.00,
                        'is_active' => true,
                        'status' => 'publicada',
                        'closing_date' => now()->addDays(20),
                    ]
                );
            }

            // ============================================
            // OFERTAS PARA RECLUTADOR 2 (Innovate Solutions)
            // ============================================

            if ($reclutador2) {
                // Oferta 1: Frontend Developer
                JobPosting::firstOrCreate(
                    [
                        'user_id' => $reclutador2->id,
                        'title' => 'Frontend Developer React',
                    ],
                    [
                        'description' => 'Buscamos un desarrollador Frontend especializado en React para unirse a nuestro equipo de desarrollo. Trabajo en proyectos innovadores.',
                        'department' => 'Desarrollo',
                        'location' => 'Lima, Perú',
                        'ciudad' => 'Lima',
                        'employment_type' => 'full-time',
                        'modalidad' => 'remoto',
                        'required_skills' => ['React', 'JavaScript', 'HTML/CSS', 'Git'],
                        'preferred_skills' => ['TypeScript', 'Next.js', 'Tailwind CSS', 'Testing'],
                        'soft_skills' => ['Creatividad', 'Atención al detalle', 'Colaboración'],
                        'min_experience_years' => 2,
                        'education_level' => 'Técnico',
                        'nivel' => 'junior',
                        'salary_min' => 2500.00,
                        'salary_max' => 4000.00,
                        'is_active' => true,
                        'status' => 'publicada',
                        'closing_date' => now()->addDays(15),
                    ]
                );

                // Oferta 2: Backend Developer
                JobPosting::firstOrCreate(
                    [
                        'user_id' => $reclutador2->id,
                        'title' => 'Backend Developer Node.js',
                    ],
                    [
                        'description' => 'Buscamos un desarrollador Backend con experiencia en Node.js y APIs REST. Trabajo en arquitectura escalable y microservicios.',
                        'department' => 'Desarrollo',
                        'location' => 'Lima, Perú',
                        'ciudad' => 'Lima',
                        'employment_type' => 'full-time',
                        'modalidad' => 'hibrido',
                        'required_skills' => ['Node.js', 'Express', 'MongoDB', 'REST API', 'JavaScript'],
                        'preferred_skills' => ['GraphQL', 'Redis', 'Docker', 'Testing'],
                        'soft_skills' => ['Pensamiento lógico', 'Optimización', 'Documentación'],
                        'min_experience_years' => 3,
                        'education_level' => 'Universitario',
                        'nivel' => 'mid',
                        'salary_min' => 3500.00,
                        'salary_max' => 5500.00,
                        'is_active' => true,
                        'status' => 'publicada',
                        'closing_date' => now()->addDays(22),
                    ]
                );
            }

            $totalOfertas = JobPosting::count();
            if ($this->command) {
                $this->command->info("✅ Ofertas de trabajo creadas exitosamente! Total: {$totalOfertas}");
            }
        } catch (\Exception $e) {
            if ($this->command) {
                $this->command->error("❌ Error al crear ofertas: " . $e->getMessage());
            }
            throw $e;
        }
    }
}
