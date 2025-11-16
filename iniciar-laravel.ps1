# Script para iniciar Laravel con todos los servicios
Write-Host "🚀 Iniciando Laravel (Backend + Frontend)..." -ForegroundColor Green
Write-Host "📍 Puerto: 8000" -ForegroundColor Cyan
Write-Host "🌐 URL: http://localhost:8000" -ForegroundColor Cyan
Write-Host ""

# Cambiar al directorio de Laravel
Set-Location "final-app"

# Ejecutar el script de desarrollo de Laravel
composer run dev

