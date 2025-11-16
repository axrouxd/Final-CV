# Script para ejecutar tests de Laravel
Write-Host "🧪 Ejecutando Tests de Laravel..." -ForegroundColor Cyan
Write-Host ""

# Cambiar al directorio de Laravel
Set-Location "final-app"

# Ejecutar tests
Write-Host "Ejecutando tests con PHPUnit/Pest..." -ForegroundColor Yellow
php artisan test

# Si hay errores, mostrar ayuda
if ($LASTEXITCODE -ne 0) {
    Write-Host ""
    Write-Host "⚠️  Algunos tests fallaron" -ForegroundColor Yellow
    Write-Host ""
    Write-Host "Comandos útiles:" -ForegroundColor Cyan
    Write-Host "  - Ejecutar tests específicos: php artisan test --filter NombreTest" -ForegroundColor White
    Write-Host "  - Tests con cobertura: php artisan test --coverage" -ForegroundColor White
    Write-Host "  - Ver tests disponibles: php artisan test --list-tests" -ForegroundColor White
} else {
    Write-Host ""
    Write-Host "✅ Todos los tests pasaron!" -ForegroundColor Green
}

# Volver al directorio raíz
Set-Location ".."

