<?php

namespace Database\Seeders;

use App\Models\Resume;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ResumeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::transaction(function () {
            // Obtener ciudadanos existentes
            $ciudadanos = User::where('role', 'ciudadano')->get();
            
            if ($ciudadanos->isEmpty()) {
                if ($this->command) {
                    $this->command->warn('⚠️ No se encontraron ciudadanos. Ejecuta UsuariosPruebaSeeder primero.');
                }
                return;
            }

            $ciudadano1 = $ciudadanos->first();
            $ciudadano2 = $ciudadanos->skip(1)->first();
            $ciudadano3 = $ciudadanos->skip(2)->first();

            // ============================================
            // CV PARA CIUDADANO 1 (Juan Pérez)
            // ============================================

            if ($ciudadano1) {
                Resume::firstOrCreate(
                    [
                        'user_id' => $ciudadano1->id,
                        'candidate_email' => $ciudadano1->email,
                    ],
                    [
                        'candidate_name' => 'Juan Pérez García',
                        'candidate_phone' => '+51 987654321',
                        'original_filename' => 'cv_juan_perez.pdf',
                        'stored_filename' => 'cv_juan_perez_' . time() . '.pdf',
                        'file_path' => 'resumes/cv_juan_perez.pdf',
                        'mime_type' => 'application/pdf',
                        'file_size' => 245678,
                        'skills' => ['JavaScript', 'React', 'Node.js', 'PostgreSQL', 'Git', 'HTML/CSS', 'TypeScript'],
                        'experience' => [
                            [
                                'company' => 'Tech Solutions S.A.',
                                'position' => 'Desarrollador Full Stack',
                                'start_date' => '2020-01-15',
                                'end_date' => null,
                                'description' => 'Desarrollo de aplicaciones web con React y Node.js',
                            ],
                            [
                                'company' => 'StartupXYZ',
                                'position' => 'Desarrollador Frontend',
                                'start_date' => '2018-06-01',
                                'end_date' => '2019-12-31',
                                'description' => 'Desarrollo de interfaces de usuario con React',
                            ],
                        ],
                        'education' => [
                            [
                                'institution' => 'Universidad Nacional de Ingeniería',
                                'degree' => 'Ingeniería de Sistemas',
                                'start_date' => '2014-01-01',
                                'end_date' => '2018-12-31',
                            ],
                        ],
                        'summary' => 'Desarrollador Full Stack con más de 5 años de experiencia en desarrollo web. Especializado en React y Node.js.',
                        'experiencia_laboral' => [
                            [
                                'empresa' => 'Tech Solutions S.A.',
                                'cargo' => 'Desarrollador Full Stack',
                                'periodo' => '2020 - Presente',
                                'descripcion' => 'Desarrollo y mantenimiento de aplicaciones web empresariales',
                            ],
                        ],
                        'idiomas' => [
                            ['idioma' => 'Español', 'nivel' => 'Nativo'],
                            ['idioma' => 'Inglés', 'nivel' => 'Avanzado'],
                        ],
                        'contacto' => [
                            'email' => $ciudadano1->email,
                            'telefono' => '+51 987654321',
                            'linkedin' => 'linkedin.com/in/juanperez',
                        ],
                        'is_processed' => true,
                        'status' => 'procesado',
                        'ml_score' => 0.85,
                    ]
                );
            }

            // ============================================
            // CV PARA CIUDADANO 2 (María López)
            // ============================================

            if ($ciudadano2) {
                Resume::firstOrCreate(
                    [
                        'user_id' => $ciudadano2->id,
                        'candidate_email' => $ciudadano2->email,
                    ],
                    [
                        'candidate_name' => 'María López Rodríguez',
                        'candidate_phone' => '+51 987654322',
                        'original_filename' => 'cv_maria_lopez.pdf',
                        'stored_filename' => 'cv_maria_lopez_' . time() . '.pdf',
                        'file_path' => 'resumes/cv_maria_lopez.pdf',
                        'mime_type' => 'application/pdf',
                        'file_size' => 198765,
                        'skills' => ['Python', 'Pandas', 'Scikit-learn', 'SQL', 'Estadística', 'Tableau', 'Machine Learning'],
                        'experience' => [
                            [
                                'company' => 'Analytics Corp',
                                'position' => 'Data Analyst',
                                'start_date' => '2021-03-01',
                                'end_date' => null,
                                'description' => 'Análisis de datos y creación de modelos predictivos',
                            ],
                            [
                                'company' => 'Data Insights',
                                'position' => 'Junior Data Analyst',
                                'start_date' => '2019-07-01',
                                'end_date' => '2021-02-28',
                                'description' => 'Análisis de datos y reportes para clientes',
                            ],
                        ],
                        'education' => [
                            [
                                'institution' => 'Pontificia Universidad Católica del Perú',
                                'degree' => 'Ingeniería Industrial',
                                'start_date' => '2015-01-01',
                                'end_date' => '2019-12-31',
                            ],
                        ],
                        'summary' => 'Data Analyst con experiencia en análisis de datos y machine learning. Apasionada por encontrar insights en los datos.',
                        'experiencia_laboral' => [
                            [
                                'empresa' => 'Analytics Corp',
                                'cargo' => 'Data Analyst',
                                'periodo' => '2021 - Presente',
                                'descripcion' => 'Análisis de datos empresariales y desarrollo de modelos predictivos',
                            ],
                        ],
                        'idiomas' => [
                            ['idioma' => 'Español', 'nivel' => 'Nativo'],
                            ['idioma' => 'Inglés', 'nivel' => 'Intermedio'],
                        ],
                        'contacto' => [
                            'email' => $ciudadano2->email,
                            'telefono' => '+51 987654322',
                            'linkedin' => 'linkedin.com/in/marialopez',
                        ],
                        'is_processed' => true,
                        'status' => 'procesado',
                        'ml_score' => 0.78,
                    ]
                );
            }

            // ============================================
            // CV PARA CIUDADANO 3 (Carlos Mendoza)
            // ============================================

            if ($ciudadano3) {
                Resume::firstOrCreate(
                    [
                        'user_id' => $ciudadano3->id,
                        'candidate_email' => $ciudadano3->email,
                    ],
                    [
                        'candidate_name' => 'Carlos Mendoza Silva',
                        'candidate_phone' => '+51 987654323',
                        'original_filename' => 'cv_carlos_mendoza.pdf',
                        'stored_filename' => 'cv_carlos_mendoza_' . time() . '.pdf',
                        'file_path' => 'resumes/cv_carlos_mendoza.pdf',
                        'mime_type' => 'application/pdf',
                        'file_size' => 312456,
                        'skills' => ['Kubernetes', 'Docker', 'AWS', 'Linux', 'Terraform', 'CI/CD', 'Jenkins', 'Monitoring'],
                        'experience' => [
                            [
                                'company' => 'Cloud Services Perú',
                                'position' => 'DevOps Engineer',
                                'start_date' => '2019-05-01',
                                'end_date' => null,
                                'description' => 'Gestión de infraestructura en la nube y automatización',
                            ],
                            [
                                'company' => 'IT Solutions',
                                'position' => 'SysAdmin',
                                'start_date' => '2017-01-01',
                                'end_date' => '2019-04-30',
                                'description' => 'Administración de servidores y redes',
                            ],
                        ],
                        'education' => [
                            [
                                'institution' => 'Universidad de Lima',
                                'degree' => 'Ingeniería de Sistemas',
                                'start_date' => '2012-01-01',
                                'end_date' => '2016-12-31',
                            ],
                        ],
                        'summary' => 'DevOps Engineer con más de 6 años de experiencia en infraestructura cloud y automatización. Certificado en AWS.',
                        'experiencia_laboral' => [
                            [
                                'empresa' => 'Cloud Services Perú',
                                'cargo' => 'DevOps Engineer',
                                'periodo' => '2019 - Presente',
                                'descripcion' => 'Gestión de infraestructura cloud y pipelines de CI/CD',
                            ],
                        ],
                        'idiomas' => [
                            ['idioma' => 'Español', 'nivel' => 'Nativo'],
                            ['idioma' => 'Inglés', 'nivel' => 'Avanzado'],
                        ],
                        'contacto' => [
                            'email' => $ciudadano3->email,
                            'telefono' => '+51 987654323',
                            'linkedin' => 'linkedin.com/in/carlosmendoza',
                        ],
                        'is_processed' => true,
                        'status' => 'procesado',
                        'ml_score' => 0.92,
                    ]
                );
            }

            $totalCVs = Resume::count();
            if ($this->command) {
                $this->command->info("✅ CVs creados exitosamente! Total: {$totalCVs}");
            }
        });
    }
}
