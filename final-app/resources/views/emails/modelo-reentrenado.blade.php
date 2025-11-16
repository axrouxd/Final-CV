<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modelo Reentrenado</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <div style="background-color: #f8f9fa; padding: 30px; border-radius: 10px; margin-bottom: 20px;">
        <h1 style="color: #2c3e50; margin-top: 0;">¡Hola {{ $admin->name }}!</h1>
        <p>El modelo de Machine Learning ha sido reentrenado exitosamente.</p>
        
        <div style="background-color: white; padding: 20px; border-radius: 5px; margin: 20px 0; border-left: 4px solid #28a745;">
            <h2 style="color: #28a745; margin-top: 0;">Modelo Actualizado</h2>
            
            <div style="margin-bottom: 20px;">
                <p style="font-size: 18px; margin: 15px 0;">
                    <strong>Versión:</strong> {{ $metrics['version'] ?? 'N/A' }}
                </p>
            </div>

            <div style="background-color: #e9ecef; padding: 15px; border-radius: 5px; margin: 15px 0;">
                <h3 style="margin-top: 0; color: #2c3e50;">Métricas del Modelo</h3>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 10px;">
                    <div>
                        <strong>AUC:</strong> 
                        <span style="font-size: 20px; color: #28a745; font-weight: bold;">
                            {{ $metrics['auc'] ? number_format($metrics['auc'], 3) : 'N/A' }}
                        </span>
                    </div>
                    <div>
                        <strong>Accuracy:</strong> 
                        <span style="font-size: 18px;">
                            {{ $metrics['accuracy'] ? number_format($metrics['accuracy'] * 100, 2) . '%' : 'N/A' }}
                        </span>
                    </div>
                    <div>
                        <strong>Precision:</strong> 
                        <span style="font-size: 18px;">
                            {{ $metrics['precision'] ? number_format($metrics['precision'] * 100, 2) . '%' : 'N/A' }}
                        </span>
                    </div>
                    <div>
                        <strong>Recall:</strong> 
                        <span style="font-size: 18px;">
                            {{ $metrics['recall'] ? number_format($metrics['recall'] * 100, 2) . '%' : 'N/A' }}
                        </span>
                    </div>
                    <div>
                        <strong>F1 Score:</strong> 
                        <span style="font-size: 18px;">
                            {{ $metrics['f1_score'] ? number_format($metrics['f1_score'] * 100, 2) . '%' : 'N/A' }}
                        </span>
                    </div>
                    <div>
                        <strong>Muestras:</strong> 
                        <span style="font-size: 18px;">
                            {{ $metrics['training_samples'] ?? 'N/A' }}
                        </span>
                    </div>
                </div>
            </div>

            <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid #dee2e6;">
                <p style="color: #666; font-size: 14px; margin: 0;">
                    <strong>Fecha de entrenamiento:</strong> {{ $metrics['trained_at'] ?? now()->toDateTimeString() }}
                </p>
            </div>
        </div>
        
        <p style="font-size: 12px; color: #666; margin-top: 30px;">
            El modelo ha sido reentrenado con los últimos feedbacks recibidos y está listo para mejorar las predicciones de matching.
        </p>
    </div>
    
    <div style="text-align: center; color: #666; font-size: 12px; margin-top: 20px;">
        <p>© {{ date('Y') }} Sistema de Gestión Documental. Todos los derechos reservados.</p>
    </div>
</body>
</html>

