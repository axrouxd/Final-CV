<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nueva Oferta de Trabajo</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <div style="background-color: #f8f9fa; padding: 30px; border-radius: 10px; margin-bottom: 20px;">
        <h1 style="color: #2c3e50; margin-top: 0;">¡Hola {{ $nombre }}!</h1>
        <p>Hemos encontrado una nueva oferta de trabajo que podría interesarte:</p>
        
        <div style="background-color: white; padding: 20px; border-radius: 5px; margin: 20px 0; border-left: 4px solid #007bff;">
            <h2 style="color: #007bff; margin-top: 0;">{{ $jobPosting->title }}</h2>
            <p style="color: #666; margin-bottom: 15px;">{{ Str::limit($jobPosting->description, 200) }}</p>
            
            <div style="margin-top: 15px;">
                @if($jobPosting->location)
                    <p style="margin: 5px 0;"><strong>Ubicación:</strong> {{ $jobPosting->location }}</p>
                @endif
                @if($jobPosting->modalidad)
                    <p style="margin: 5px 0;"><strong>Modalidad:</strong> {{ ucfirst($jobPosting->modalidad) }}</p>
                @endif
                @if($jobPosting->required_skills && count($jobPosting->required_skills) > 0)
                    <p style="margin: 5px 0;"><strong>Habilidades:</strong> {{ implode(', ', array_slice($jobPosting->required_skills, 0, 5)) }}</p>
                @endif
            </div>
        </div>
        
        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ $ofertaUrl }}" 
               style="background-color: #007bff; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; display: inline-block;">
                Ver Oferta Completa
            </a>
        </div>
        
        <p style="font-size: 12px; color: #666; margin-top: 30px;">
            Esta oferta coincide con tu perfil. ¡No pierdas la oportunidad!
        </p>
    </div>
    
    <div style="text-align: center; color: #666; font-size: 12px; margin-top: 20px;">
        <p>© {{ date('Y') }} Sistema de Gestión Documental. Todos los derechos reservados.</p>
    </div>
</body>
</html>

