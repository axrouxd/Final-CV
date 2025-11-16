<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV Procesado</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <div style="background-color: #f8f9fa; padding: 30px; border-radius: 10px; margin-bottom: 20px;">
        <h1 style="color: #2c3e50; margin-top: 0;">¡Hola {{ $resume->candidate_name }}!</h1>
        <p>Tu CV ha sido procesado exitosamente con inteligencia artificial.</p>
        
        <div style="background-color: white; padding: 20px; border-radius: 5px; margin: 20px 0; border-left: 4px solid #28a745;">
            <h2 style="color: #28a745; margin-top: 0;">¡Excelentes noticias!</h2>
            <p style="font-size: 18px; margin: 15px 0;">
                <strong>Tu CV fue analizado. Tienes {{ $matchCount }} coincidencia{{ $matchCount !== 1 ? 's' : '' }} con ofertas activas.</strong>
            </p>
            
            @if($matchCount > 0)
                <p style="color: #666; margin-bottom: 15px;">
                    Hemos encontrado ofertas de trabajo que coinciden con tu perfil. Revisa las ofertas disponibles y postula a las que más te interesen.
                </p>
            @else
                <p style="color: #666; margin-bottom: 15px;">
                    Aunque no hemos encontrado coincidencias en este momento, tu CV ha sido procesado y guardado en nuestro sistema. Te notificaremos cuando aparezcan nuevas ofertas que coincidan con tu perfil.
                </p>
            @endif
        </div>

        @if($resume->skills && count($resume->skills) > 0)
            <div style="background-color: white; padding: 20px; border-radius: 5px; margin: 20px 0;">
                <h3 style="color: #2c3e50; margin-top: 0;">Habilidades detectadas:</h3>
                <div style="display: flex; flex-wrap: wrap; gap: 8px; margin-top: 10px;">
                    @foreach(array_slice($resume->skills, 0, 10) as $skill)
                        <span style="background-color: #e9ecef; padding: 5px 10px; border-radius: 15px; font-size: 12px;">
                            {{ $skill }}
                        </span>
                    @endforeach
                    @if(count($resume->skills) > 10)
                        <span style="background-color: #e9ecef; padding: 5px 10px; border-radius: 15px; font-size: 12px;">
                            +{{ count($resume->skills) - 10 }} más
                        </span>
                    @endif
                </div>
            </div>
        @endif
        
        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ route('resumes.index') }}" 
               style="background-color: #007bff; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; display: inline-block;">
                Ver Mi CV
            </a>
        </div>
        
        <p style="font-size: 12px; color: #666; margin-top: 30px;">
            Tu CV ha sido analizado usando inteligencia artificial para extraer información relevante y encontrar las mejores oportunidades laborales para ti.
        </p>
    </div>
    
    <div style="text-align: center; color: #666; font-size: 12px; margin-top: 20px;">
        <p>© {{ date('Y') }} Sistema de Gestión Documental. Todos los derechos reservados.</p>
    </div>
</body>
</html>

