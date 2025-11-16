# Script para iniciar el Servicio ML (Flask)
Write-Host "🚀 Iniciando Servicio ML (Flask)..." -ForegroundColor Green
Write-Host "📍 Puerto: 5000" -ForegroundColor Cyan
Write-Host "🌐 URL: http://localhost:5000" -ForegroundColor Cyan
Write-Host ""

# Cambiar al directorio del servicio ML
Set-Location "ml-services"

# Ejecutar Flask
python app.py

