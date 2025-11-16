<?php

/**
 * Script para probar las notificaciones WebSocket
 * 
 * Uso: php artisan tinker
 * Luego copia y pega el contenido de este archivo
 */

use App\Events\CVProcesado;
use App\Events\MatchingAltoScore;
use App\Events\OfertaCerrada;
use App\Models\JobPosting;
use App\Models\Matching;
use App\Models\Resume;

echo "=== Test de Notificaciones WebSocket ===\n\n";

// 1. Test CV Procesado
echo "1. Probando evento CV Procesado...\n";
$resume = Resume::where('status', 'procesado')->first();
if ($resume) {
    event(new CVProcesado($resume, null, rand(5, 15)));
    echo "   ✓ Evento CVProcesado disparado para resume ID: {$resume->id}\n";
    echo "   → Deberías ver una notificación en el dashboard del usuario {$resume->user_id}\n\n";
} else {
    echo "   ⚠ No se encontró ningún CV procesado. Sube un CV primero.\n\n";
}

// 2. Test Matching Alto Score
echo "2. Probando evento Matching Alto Score...\n";
$matching = Matching::where('final_score', '>=', 0.75)
    ->with(['resume', 'jobPosting.user.empresa'])
    ->first();
if ($matching && $matching->jobPosting->user->empresa_id) {
    event(new MatchingAltoScore($matching));
    echo "   ✓ Evento MatchingAltoScore disparado para matching ID: {$matching->id}\n";
    echo "   → Deberías ver una notificación en el dashboard de la empresa {$matching->jobPosting->user->empresa_id}\n\n";
} else {
    echo "   ⚠ No se encontró ningún matching con score alto (>=75%).\n\n";
}

// 3. Test Oferta Cerrada
echo "3. Probando evento Oferta Cerrada...\n";
$jobPosting = JobPosting::where('status', 'publicada')->first();
if ($jobPosting) {
    // Cerrar la oferta temporalmente para el test
    $jobPosting->update(['status' => 'cerrada', 'is_active' => false]);
    event(new OfertaCerrada($jobPosting));
    echo "   ✓ Evento OfertaCerrada disparado para job posting ID: {$jobPosting->id}\n";
    echo "   → Deberías ver una notificación en todos los dashboards\n";
    // Reabrir la oferta
    $jobPosting->update(['status' => 'publicada', 'is_active' => true]);
    echo "   (La oferta fue reabierta automáticamente)\n\n";
} else {
    echo "   ⚠ No se encontró ninguna oferta publicada.\n\n";
}

echo "=== Test completado ===\n";
echo "\nInstrucciones:\n";
echo "1. Asegúrate de que Soketi está corriendo: soketi start\n";
echo "2. Abre el dashboard en tu navegador\n";
echo "3. Verifica que las notificaciones aparecen en la esquina superior derecha\n";
echo "4. Revisa la consola del navegador para errores\n";

