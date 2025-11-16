<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Candidato Destacado</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <div style="background-color: #f8f9fa; padding: 30px; border-radius: 10px; margin-bottom: 20px;">
        <h1 style="color: #2c3e50; margin-top: 0;">¡Hola {{ $usuario->name }}!</h1>
        <p>Hemos encontrado un nuevo candidato destacado para tu oferta de trabajo:</p>
        
        <div style="background-color: white; padding: 20px; border-radius: 5px; margin: 20px 0; border-left: 4px solid #28a745;">
            <h2 style="color: #28a745; margin-top: 0;">{{ $resume->candidate_name }}</h2>
            <p style="color: #666; margin-bottom: 15px;">
                <strong>Oferta:</strong> {{ $jobPosting->title }}
            </p>
            
            <div style="background-color: #e9ecef; padding: 15px; border-radius: 5px; margin: 15px 0;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                    <span><strong>Score Final:</strong></span>
                    <span style="font-size: 24px; color: #28a745; font-weight: bold;">
                        {{ number_format($matching->final_score * 100, 1) }}%
                    </span>
                </div>
                <div style="font-size: 12px; color: #666;">
                    <div>Similitud: {{ number_format($matching->similarity_score * 100, 1) }}%</div>
                    @if($matching->ml_score)
                        <div>ML Score: {{ number_format($matching->ml_score * 100, 1) }}%</div>
                    @endif
                </div>
            </div>

            @if($resume->skills && count($resume->skills) > 0)
                <div style="margin-top: 15px;">
                    <strong>Habilidades principales:</strong>
                    <div style="display: flex; flex-wrap: wrap; gap: 8px; margin-top: 8px;">
                        @foreach(array_slice($resume->skills, 0, 8) as $skill)
                            <span style="background-color: #007bff; color: white; padding: 4px 10px; border-radius: 12px; font-size: 12px;">
                                {{ $skill }}
                            </span>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($resume->summary)
                <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #dee2e6;">
                    <strong>Resumen:</strong>
                    <p style="color: #666; font-size: 14px; margin-top: 5px;">
                        {{ Str::limit($resume->summary, 200) }}
                    </p>
                </div>
            @endif
        </div>
        
        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ route('job-postings.show', $jobPosting->id) }}" 
               style="background-color: #007bff; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; display: inline-block;">
                Ver Detalles del Candidato
            </a>
        </div>
        
        <p style="font-size: 12px; color: #666; margin-top: 30px;">
            Este candidato fue seleccionado automáticamente por nuestro sistema de matching con IA, 
            basado en similitud de embeddings y modelo predictivo XGBoost.
        </p>
    </div>
    
    <div style="text-align: center; color: #666; font-size: 12px; margin-top: 20px;">
        <p>© {{ date('Y') }} Sistema de Gestión Documental. Todos los derechos reservados.</p>
    </div>
</body>
</html>

