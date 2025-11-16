<?php

/**
 * Script de verificación del sistema de ofertas
 * Ejecutar: php artisan tinker < scripts/verificar-sistema-ofertas.php
 * O: docker-compose exec laravel php artisan tinker < scripts/verificar-sistema-ofertas.php
 */

echo "🔍 Verificando Sistema de Ofertas de Trabajo\n";
echo "==========================================\n\n";

// 1. Verificar migraciones
echo "1. Verificando migraciones...\n";
$tables = [
    'job_postings' => 'Tabla de ofertas',
    'oferta_embeddings' => 'Tabla de embeddings',
];

foreach ($tables as $table => $desc) {
    if (Schema::hasTable($table)) {
        echo "   ✅ {$desc} ({$table}) existe\n";
        
        // Verificar columnas importantes
        if ($table === 'job_postings') {
            $columns = ['status', 'modalidad', 'nivel', 'soft_skills', 'onet_code', 'esco_code'];
            foreach ($columns as $col) {
                if (Schema::hasColumn($table, $col)) {
                    echo "      ✅ Columna {$col} existe\n";
                } else {
                    echo "      ❌ Columna {$col} NO existe\n";
                }
            }
        }
    } else {
        echo "   ❌ {$desc} ({$table}) NO existe\n";
    }
}

// 2. Verificar configuración
echo "\n2. Verificando configuración...\n";
$mlApiUrl = config('services.ml.api_url');
echo "   ML API URL: " . ($mlApiUrl ?: '❌ NO configurado') . "\n";

$elasticsearchHost = config('services.elasticsearch.host');
echo "   Elasticsearch Host: " . ($elasticsearchHost ?: '❌ NO configurado (opcional)') . "\n";

$queueConnection = config('queue.default');
echo "   Queue Connection: {$queueConnection}\n";

// 3. Verificar modelos
echo "\n3. Verificando modelos...\n";
try {
    $jobPostingCount = \App\Models\JobPosting::count();
    echo "   ✅ Modelo JobPosting funciona\n";
    echo "   Total ofertas: {$jobPostingCount}\n";
    
    $embeddingCount = \App\Models\OfertaEmbedding::count();
    echo "   ✅ Modelo OfertaEmbedding funciona\n";
    echo "   Total embeddings: {$embeddingCount}\n";
} catch (\Exception $e) {
    echo "   ❌ Error con modelos: " . $e->getMessage() . "\n";
}

// 4. Verificar jobs
echo "\n4. Verificando jobs...\n";
$jobsTable = config('queue.connections.database.table', 'jobs');
if (Schema::hasTable($jobsTable)) {
    $pendingJobs = DB::table($jobsTable)->where('queue', 'default')->count();
    echo "   ✅ Tabla de jobs existe\n";
    echo "   Jobs pendientes: {$pendingJobs}\n";
} else {
    echo "   ❌ Tabla de jobs NO existe\n";
}

// 5. Verificar eventos
echo "\n5. Verificando eventos y listeners...\n";
$eventServiceProvider = new \ReflectionClass(\App\Providers\AppServiceProvider::class);
$listenProperty = $eventServiceProvider->getProperty('listen');
$listenProperty->setAccessible(true);
$listeners = $listenProperty->getValue(new \App\Providers\AppServiceProvider(app()));

if (isset($listeners[\App\Events\OfertaPublicada::class])) {
    echo "   ✅ Evento OfertaPublicada registrado\n";
    echo "   Listeners: " . count($listeners[\App\Events\OfertaPublicada::class]) . "\n";
} else {
    echo "   ❌ Evento OfertaPublicada NO registrado\n";
}

// 6. Verificar empresas y ofertas disponibles
echo "\n6. Verificando empresas...\n";
try {
    $empresas = \App\Models\Empresa::withCount('usuarios')->get();
    echo "   Total empresas: " . $empresas->count() . "\n";
    foreach ($empresas as $empresa) {
        echo "   - {$empresa->razon_social}: {$empresa->ofertas_disponibles} ofertas disponibles\n";
    }
} catch (\Exception $e) {
    echo "   ⚠️  Error: " . $e->getMessage() . "\n";
}

echo "\n✅ Verificación completada\n";
echo "==========================================\n";

