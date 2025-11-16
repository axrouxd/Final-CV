# Script para ejecutar tests del servicio ML
Write-Host "🧪 Ejecutando Tests del Servicio ML..." -ForegroundColor Cyan
Write-Host ""

# Cambiar al directorio del servicio ML
Set-Location "ml-services"

# Verificar que Python está disponible
try {
    $pythonVersion = python --version 2>&1
    Write-Host "Python detectado: $pythonVersion" -ForegroundColor Green
} catch {
    Write-Host "❌ Python no está disponible. Instala Python 3.9+ primero." -ForegroundColor Red
    exit 1
}

# Ejecutar tests
Write-Host "Ejecutando tests con unittest..." -ForegroundColor Yellow
python -m unittest discover -s tests -p "test_*.py" -v

# Si hay errores, mostrar ayuda
if ($LASTEXITCODE -ne 0) {
    Write-Host ""
    Write-Host "⚠️  Algunos tests fallaron" -ForegroundColor Yellow
    Write-Host ""
    Write-Host "Comandos útiles:" -ForegroundColor Cyan
    Write-Host "  - Ejecutar test específico: python -m unittest tests.test_ml_api.MLAPITestCase.test_health_endpoint" -ForegroundColor White
    Write-Host "  - Tests con más detalle: python -m unittest discover -s tests -v" -ForegroundColor White
} else {
    Write-Host ""
    Write-Host "✅ Todos los tests pasaron!" -ForegroundColor Green
}

# Volver al directorio raíz
Set-Location ".."

