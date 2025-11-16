<?php

/**
 * Script de prueba para crear una oferta de trabajo
 * 
 * Uso:
 * docker-compose exec laravel php artisan tinker
 * Luego ejecutar el contenido de este archivo
 */

echo "🧪 Creando oferta de prueba...\n\n";

// Obtener un usuario reclutador
$reclutador = \App\Models\User::where('role', 'reclutador')->first();

if (!$reclutador) {
    echo "❌ No hay usuarios reclutadores. Creando uno de prueba...\n";
    
    // Verificar si hay una empresa
    $empresa = \App\Models\Empresa::first();
    if (!$empresa) {
        echo "❌ No hay empresas. Por favor crea una empresa primero.\n";
        exit;
    }
    
    $reclutador = \App\Models\User::create([
        'name' => 'Reclutador Prueba',
        'email' => 'reclutador@test.com',
        'password' => bcrypt('password'),
        'role' => 'reclutador',
        'empresa_id' => $empresa->id,
        'email_verified_at' => now(),
    ]);
    
    echo "✅ Usuario reclutador creado: {$reclutador->email}\n";
}

// Verificar que tenga ofertas disponibles
$empresa = $reclutador->empresa;
if (!$empresa || !$empresa->tieneOfertasDisponibles()) {
    echo "⚠️  No hay ofertas disponibles. Aumentando ofertas...\n";
    $empresa->update(['ofertas_disponibles' => 10]);
}

echo "📝 Empresa: {$empresa->razon_social}\n";
echo "📊 Ofertas disponibles: {$empresa->ofertas_disponibles}\n\n";

// Crear oferta de prueba
$oferta = \App\Models\JobPosting::create([
    'user_id' => $reclutador->id,
    'title' => 'Desarrollador Full Stack Senior - ' . now()->format('Y-m-d H:i:s'),
    'description' => 'Buscamos un desarrollador Full Stack Senior con experiencia en React, Node.js y bases de datos. Debe tener al menos 5 años de experiencia trabajando en proyectos de gran escala. Responsabilidades incluyen desarrollo de nuevas features, mantenimiento de código existente y colaboración con equipos multidisciplinarios.',
    'required_skills' => ['Python', 'React', 'AWS', 'Docker', 'PostgreSQL'],
    'preferred_skills' => ['Kubernetes', 'GraphQL', 'TypeScript'],
    'min_experience_years' => 5,
    'max_experience_years' => 10,
    'employment_type' => 'full-time',
    'modalidad' => 'remoto',
    'ciudad' => null,
    'location' => 'Remoto',
    'salary_min' => 5000,
    'salary_max' => 8000,
    'closing_date' => now()->addDays(30),
    'department' => 'Tecnología',
    'education_level' => 'Universitario',
    'status' => 'publicada',
    'is_active' => true,
]);

echo "✅ Oferta creada:\n";
echo "   ID: {$oferta->id}\n";
echo "   Título: {$oferta->title}\n";
echo "   Estado: {$oferta->status}\n\n";

// Consumir oferta
$empresa->consumirOferta();
echo "📊 Ofertas disponibles después: {$empresa->fresh()->ofertas_disponibles}\n\n";

// Dispatch job
echo "🚀 Enviando job de procesamiento ML...\n";
\App\Jobs\ProcesarOfertaMLJob::dispatch($oferta);
echo "✅ Job enviado a la cola\n\n";

// Disparar evento
echo "📢 Disparando evento OfertaPublicada...\n";
event(new \App\Events\OfertaPublicada($oferta));
echo "✅ Evento disparado\n\n";

echo "✅ Prueba completada exitosamente!\n";
echo "📋 Verifica los logs para ver el procesamiento:\n";
echo "   docker-compose logs -f queue\n";
echo "   docker-compose logs -f laravel\n";

