# Script para iniciar ambos servidores en ventanas separadas
Write-Host "🚀 Iniciando todos los servidores..." -ForegroundColor Green
Write-Host ""

# Obtener la ruta del directorio actual
$scriptPath = Split-Path -Parent $MyInvocation.MyCommand.Path

# Iniciar Servicio ML en nueva ventana
Write-Host "📦 Iniciando Servicio ML en nueva ventana..." -ForegroundColor Yellow
Start-Process powershell -ArgumentList "-NoExit", "-Command", "cd '$scriptPath'; .\iniciar-servidor-ml.ps1"

# Esperar un poco
Start-Sleep -Seconds 2

# Iniciar Laravel en nueva ventana
Write-Host "📦 Iniciando Laravel en nueva ventana..." -ForegroundColor Yellow
Start-Process powershell -ArgumentList "-NoExit", "-Command", "cd '$scriptPath'; .\iniciar-laravel.ps1"

Write-Host ""
Write-Host "✅ Servidores iniciados!" -ForegroundColor Green
Write-Host "📍 Laravel: http://localhost:8000" -ForegroundColor Cyan
Write-Host "📍 ML API: http://localhost:5000" -ForegroundColor Cyan
Write-Host ""
Write-Host "Presiona cualquier tecla para cerrar esta ventana..." -ForegroundColor Gray
$null = $Host.UI.RawUI.ReadKey("NoEcho,IncludeKeyDown")

