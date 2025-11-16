<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Empresa Interesada en tu Perfil</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <div style="background-color: #f8f9fa; padding: 30px; border-radius: 10px; margin-bottom: 20px;">
        <h1 style="color: #2c3e50; margin-top: 0;">¡Hola {{ $resume->candidate_name }}!</h1>
        <p>Tenemos excelentes noticias para ti:</p>
        
        <div style="background-color: white; padding: 20px; border-radius: 5px; margin: 20px 0; border-left: 4px solid #007bff;">
            <h2 style="color: #007bff; margin-top: 0;">{{ $empresa->nombre_comercial ?? 'Una empresa' }} está interesada en tu perfil</h2>
            
            <div style="margin-bottom: 20px;">
                <p style="font-size: 18px; margin: 15px 0;">
                    <strong>Oferta de trabajo:</strong> {{ $jobPosting->title }}
                </p>
                <p style="color: #666; margin-bottom: 15px;">
                    {{ Str::limit($jobPosting->description, 200) }}
                </p>
            </div>

            <div style="background-color: #e9ecef; padding: 15px; border-radius: 5px; margin: 15px 0;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                    <span><strong>Tu Score de Match:</strong></span>
                    <span style="font-size: 24px; color: #28a745; font-weight: bold;">
                        {{ $score }}%
                    </span>
                </div>
                <p style="font-size: 12px; color: #666; margin: 0;">
                    Tu perfil tiene una alta coincidencia con esta oferta.
                </p>
            </div>

            @if($mensajePersonalizado)
                <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid #dee2e6;">
                    <strong>Mensaje personalizado de la empresa:</strong>
                    <p style="color: #666; font-style: italic; margin-top: 10px;">
                        "{{ $mensajePersonalizado }}"
                    </p>
                </div>
            @endif

            @if($jobPosting->required_skills && count($jobPosting->required_skills) > 0)
                <div style="margin-top: 20px;">
                    <strong>Habilidades requeridas:</strong>
                    <div style="display: flex; flex-wrap: wrap; gap: 8px; margin-top: 8px;">
                        @foreach(array_slice($jobPosting->required_skills, 0, 10) as $skill)
                            <span style="background-color: #007bff; color: white; padding: 4px 10px; border-radius: 12px; font-size: 12px;">
                                {{ $skill }}
                            </span>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
        
        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ route('job-postings.show', $jobPosting->id) }}" 
               style="background-color: #28a745; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; display: inline-block;">
                Ver Detalles de la Oferta
            </a>
        </div>
        
        <p style="font-size: 12px; color: #666; margin-top: 30px;">
            Esta empresa ha seleccionado tu perfil automáticamente usando nuestro sistema de matching con IA. 
            ¡No pierdas esta oportunidad!
        </p>
    </div>
    
    <div style="text-align: center; color: #666; font-size: 12px; margin-top: 20px;">
        <p>© {{ date('Y') }} Sistema de Gestión Documental. Todos los derechos reservados.</p>
    </div>
</body>
</html>

