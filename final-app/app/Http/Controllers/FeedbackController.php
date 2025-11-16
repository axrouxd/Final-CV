<?php

namespace App\Http\Controllers;

use App\Events\FeedbackRecibido;
use App\Models\Feedback;
use App\Models\Matching;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class FeedbackController extends Controller
{
    /**
     * Guardar feedback de un candidato
     */
    public function store(Request $request, Matching $matching)
    {
        $user = $request->user();
        
        // Verificar permisos
        if (!$user->isReclutador() || $matching->jobPosting->user_id !== $user->id) {
            return back()->withErrors(['error' => 'No tienes permiso para dar feedback sobre este candidato.']);
        }

        // Validaciones
        $validated = $request->validate([
            'resultado' => ['required', 'string', Rule::in(['contratado', 'rechazado', 'entrevistado'])],
            'comentarios' => ['nullable', 'string', 'max:1000'],
        ], [
            'resultado.required' => 'Debes seleccionar un resultado.',
            'resultado.in' => 'El resultado debe ser: contratado, rechazado o entrevistado.',
        ]);

        return DB::transaction(function () use ($matching, $user, $validated) {
            // Crear o actualizar feedback
            $feedback = Feedback::updateOrCreate(
                ['matching_id' => $matching->id],
                [
                    'user_id' => $user->id,
                    'resultado' => $validated['resultado'],
                    'comentarios' => $validated['comentarios'] ?? null,
                    'procesado_para_reentrenamiento' => false,
                ]
            );

            // Actualizar estado del matching según el resultado
            $nuevoEstado = match($validated['resultado']) {
                'contratado' => 'aceptado',
                'rechazado' => 'rechazado',
                'entrevistado' => 'revisado',
                default => 'revisado',
            };

            $matching->update(['estado' => $nuevoEstado]);

            // Disparar evento
            event(new FeedbackRecibido($feedback));

            return back()->with('success', 'Feedback guardado exitosamente.');
        });
    }
}
