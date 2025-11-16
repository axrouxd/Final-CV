<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifica tu empresa</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <div style="background-color: #f8f9fa; padding: 30px; border-radius: 10px; margin-bottom: 20px;">
        <h1 style="color: #2c3e50; margin-top: 0;">¡Bienvenido a nuestro sistema!</h1>
        <p>Hola,</p>
        <p>Gracias por registrar tu empresa <strong>{{ $empresa->razon_social }}</strong> en nuestro sistema.</p>
        <p>Para completar tu registro y activar tu cuenta, por favor verifica tu dirección de correo electrónico corporativo haciendo clic en el botón de abajo:</p>
        
        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ $verificationUrl }}" 
               style="background-color: #007bff; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; display: inline-block;">
                Verificar Empresa
            </a>
        </div>
        
        <p style="font-size: 12px; color: #666;">
            Si el botón no funciona, copia y pega el siguiente enlace en tu navegador:<br>
            <a href="{{ $verificationUrl }}" style="color: #007bff; word-break: break-all;">{{ $verificationUrl }}</a>
        </p>
        
        <div style="background-color: #e7f3ff; padding: 15px; border-radius: 5px; margin: 20px 0;">
            <p style="margin: 0; font-size: 14px;"><strong>Información de tu cuenta:</strong></p>
            <ul style="margin: 10px 0; padding-left: 20px;">
                <li>RUC: {{ $empresa->ruc }}</li>
                <li>Razón Social: {{ $empresa->razon_social }}</li>
                <li>Plan: Gratuito (3 ofertas disponibles)</li>
            </ul>
        </div>
        
        <p style="font-size: 12px; color: #666; margin-top: 30px;">
            Este enlace expirará en 7 días. Si no solicitaste este registro, puedes ignorar este correo.
        </p>
    </div>
    
    <div style="text-align: center; color: #666; font-size: 12px; margin-top: 20px;">
        <p>© {{ date('Y') }} Sistema de Gestión Documental. Todos los derechos reservados.</p>
    </div>
</body>
</html>

