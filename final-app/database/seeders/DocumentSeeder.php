<?php

namespace Database\Seeders;

use App\Models\Document;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DocumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::transaction(function () {
            // Obtener todos los usuarios (ciudadanos y reclutadores pueden tener documentos)
            $users = User::whereIn('role', ['ciudadano', 'reclutador'])->get();

            if ($users->isEmpty()) {
                $this->command->warn('⚠️ No se encontraron usuarios. Ejecuta UsuariosPruebaSeeder primero.');
                return;
            }

            $documentTypes = [
                'ciudadano' => ['DNI', 'Certificado de Estudios', 'Constancia de Trabajo', 'Certificado de Capacitación'],
                'reclutador' => ['RUC', 'Constancia de Representante Legal', 'Documento de Identidad'],
            ];

            foreach ($users as $user) {
                $role = $user->role;
                $types = $documentTypes[$role] ?? ['Documento General'];

                // Crear 1-2 documentos por usuario
                $numDocs = rand(1, 2);
                
                for ($i = 0; $i < $numDocs; $i++) {
                    $documentType = $types[array_rand($types)];
                    $title = "{$documentType} - {$user->name}";
                    
                    Document::firstOrCreate(
                        [
                            'user_id' => $user->id,
                            'title' => $title,
                        ],
                        [
                            'original_filename' => strtolower(str_replace(' ', '_', $documentType)) . '.pdf',
                            'stored_filename' => strtolower(str_replace(' ', '_', $documentType)) . '_' . $user->id . '_' . time() . '.pdf',
                            'file_path' => 'documents/' . strtolower(str_replace(' ', '_', $documentType)) . '_' . $user->id . '.pdf',
                            'mime_type' => 'application/pdf',
                            'file_size' => rand(50000, 500000), // 50KB - 500KB
                            'document_type' => strtolower(str_replace(' ', '_', $documentType)),
                            'description' => "Documento tipo {$documentType} del usuario {$user->name}",
                            'metadata' => [
                                'uploaded_at' => now()->toDateTimeString(),
                                'user_role' => $role,
                            ],
                            'is_processed' => true, // Todos procesados para que DocumentAnalysisSeeder pueda trabajar
                        ]
                    );
                }
            }

            $this->command->info('✅ Documentos creados exitosamente!');
        });
    }
}
