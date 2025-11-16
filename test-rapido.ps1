# Script de Verificación Rápida del Sistema
# Verifica que los servicios estén corriendo y respondan correctamente

Write-Host "⚡ VERIFICACIÓN RÁPIDA DEL SISTEMA" -ForegroundColor Cyan
Write-Host "=================================" -ForegroundColor Cyan
Write-Host ""

$allOk = $true

# Verificar Laravel
Write-Host "🔍 Verificando Laravel..." -ForegroundColor Yellow
try {
    $response = Invoke-WebRequest -Uri "http://localhost:8000/up" -Method GET -TimeoutSec 3 -UseBasicParsing -ErrorAction Stop
    if ($response.StatusCode -eq 200) {
        Write-Host "  ✅ Laravel está corriendo en http://localhost:8000" -ForegroundColor Green
    } else {
        Write-Host "  ❌ Laravel respondió con código: $($response.StatusCode)" -ForegroundColor Red
        $allOk = $false
    }
} catch {
    Write-Host "  ❌ Laravel no está disponible" -ForegroundColor Red
    Write-Host "     Ejecuta: cd final-app && composer run dev" -ForegroundColor Gray
    $allOk = $false
}

# Verificar Servicio ML
Write-Host "🔍 Verificando Servicio ML..." -ForegroundColor Yellow
try {
    $response = Invoke-WebRequest -Uri "http://localhost:5000/health" -Method GET -TimeoutSec 3 -UseBasicParsing -ErrorAction Stop
    $data = $response.Content | ConvertFrom-Json
    if ($data.status -eq "healthy") {
        Write-Host "  ✅ Servicio ML está corriendo en http://localhost:5000" -ForegroundColor Green
    } else {
        Write-Host "  ❌ Servicio ML no está saludable" -ForegroundColor Red
        $allOk = $false
    }
} catch {
    Write-Host "  ❌ Servicio ML no está disponible" -ForegroundColor Red
    Write-Host "     Ejecuta: cd ml-services && python app.py" -ForegroundColor Gray
    $allOk = $false
}

Write-Host ""

if ($allOk) {
    Write-Host "✅ Sistema operativo al 100%" -ForegroundColor Green
    Write-Host ""
    Write-Host "URLs disponibles:" -ForegroundColor Cyan
    Write-Host "  - Laravel: http://localhost:8000" -ForegroundColor White
    Write-Host "  - ML API: http://localhost:5000" -ForegroundColor White
    Write-Host "  - Health Check ML: http://localhost:5000/health" -ForegroundColor White
    exit 0
} else {
    Write-Host "❌ Sistema no está completamente operativo" -ForegroundColor Red
    Write-Host ""
    Write-Host "Solución:" -ForegroundColor Yellow
    Write-Host "  1. Ejecuta: .\iniciar-todo.ps1" -ForegroundColor White
    Write-Host "  2. O ejecuta los servicios manualmente:" -ForegroundColor White
    Write-Host "     - Terminal 1: cd ml-services && python app.py" -ForegroundColor Gray
    Write-Host "     - Terminal 2: cd final-app && composer run dev" -ForegroundColor Gray
    exit 1
}

