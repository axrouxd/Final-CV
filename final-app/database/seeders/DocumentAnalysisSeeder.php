<?php

namespace Database\Seeders;

use App\Models\Document;
use App\Models\DocumentAnalysis;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DocumentAnalysisSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::transaction(function () {
            // Obtener documentos procesados
            $documents = Document::where('is_processed', true)->get();

            if ($documents->isEmpty()) {
                $this->command->warn('⚠️ No se encontraron documentos procesados. Ejecuta DocumentSeeder primero.');
                return;
            }

            $count = 0;
            foreach ($documents as $document) {
                // Crear análisis solo para algunos documentos (50% de probabilidad)
                if (rand(1, 2) === 1) {
                    DocumentAnalysis::firstOrCreate(
                        [
                            'document_id' => $document->id,
                            'analysis_type' => 'extraction',
                        ],
                        [
                            'analysis_type' => 'extraction',
                            'extracted_text' => [$this->generateExtractedText($document)],
                            'document_category' => $document->document_type,
                            'classification_confidence' => round(rand(70, 95) / 100, 4),
                            'extracted_fields' => $this->getExtractedFields($document),
                            'metadata' => [
                                'analyzed_at' => now()->toDateTimeString(),
                                'document_type' => $document->document_type,
                                'user_id' => $document->user_id,
                            ],
                            'processing_status' => 'completed',
                        ]
                    );
                    $count++;
                }
            }

            $this->command->info("✅ {$count} análisis de documentos creados exitosamente!");
        });
    }

    /**
     * Generar texto extraído simulado
     */
    private function generateExtractedText(Document $document): string
    {
        $templates = [
            'DNI' => 'DOCUMENTO NACIONAL DE IDENTIDAD - Número: 12345678 - Nombre: ' . $document->user->name,
            'Certificado de Estudios' => 'CERTIFICADO DE ESTUDIOS - Institución: Universidad - Grado: ' . ($document->user->role === 'ciudadano' ? 'Bachiller' : 'Profesional'),
            'Constancia de Trabajo' => 'CONSTANCIA DE TRABAJO - Empleador: Empresa - Período: 2020-2024',
            'RUC' => 'REGISTRO ÚNICO DE CONTRIBUYENTE - RUC: 20123456789',
        ];

        $type = $document->document_type;
        return $templates[$type] ?? 'Texto extraído del documento: ' . $document->title;
    }

    /**
     * Obtener campos extraídos según el tipo de documento
     */
    private function getExtractedFields(Document $document): array
    {
        $type = $document->document_type;

        switch ($type) {
            case 'dni':
                return [
                    'numero' => '12345678',
                    'nombres' => $document->user->name,
                    'fecha_emision' => now()->subYears(5)->format('Y-m-d'),
                ];
            case 'certificado_de_estudios':
                return [
                    'institucion' => 'Universidad',
                    'grado' => 'Bachiller',
                    'fecha_emision' => now()->subYears(2)->format('Y-m-d'),
                ];
            case 'constancia_de_trabajo':
                return [
                    'empleador' => 'Empresa',
                    'periodo' => '2020-2024',
                    'cargo' => 'Desarrollador',
                ];
            case 'ruc':
                return [
                    'numero' => '20123456789',
                    'razon_social' => 'Empresa S.A.C.',
                    'estado' => 'Activo',
                ];
            default:
                return [
                    'tipo' => $type,
                    'fecha' => now()->format('Y-m-d'),
                ];
        }
    }
}
