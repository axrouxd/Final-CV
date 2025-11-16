# Script para iniciar Soketi (Servidor WebSocket)
Write-Host "🚀 Iniciando Soketi (Servidor WebSocket)..." -ForegroundColor Cyan

# Verificar si Soketi está instalado
$soketiInstalled = npm list -g @soketi/soketi 2>&1 | Select-String "soketi"
if (-not $soketiInstalled) {
    Write-Host "⚠️  Soketi no está instalado. Instalando..." -ForegroundColor Yellow
    npm install -g @soketi/soketi
}

# Verificar si ya está corriendo
try {
    $response = Invoke-WebRequest -Uri "http://127.0.0.1:6001" -TimeoutSec 2 -UseBasicParsing -ErrorAction Stop
    Write-Host "✓ Soketi ya está corriendo en el puerto 6001" -ForegroundColor Green
    exit 0
} catch {
    Write-Host "→ Iniciando Soketi en el puerto 6001..." -ForegroundColor Yellow
}

# Iniciar Soketi usando cmd
$soketiProcess = Start-Process -FilePath "cmd.exe" -ArgumentList "/c", "npx", "-y", "@soketi/soketi", "start" -PassThru -WindowStyle Hidden

# Esperar a que inicie
Start-Sleep -Seconds 3

# Verificar que esté corriendo
$maxAttempts = 5
$attempt = 0
$started = $false

while ($attempt -lt $maxAttempts -and -not $started) {
    try {
        $response = Invoke-WebRequest -Uri "http://127.0.0.1:6001" -TimeoutSec 2 -UseBasicParsing -ErrorAction Stop
        Write-Host "✓ Soketi iniciado correctamente en http://127.0.0.1:6001" -ForegroundColor Green
        $started = $true
    } catch {
        $attempt++
        if ($attempt -lt $maxAttempts) {
            Write-Host "→ Esperando que Soketi inicie... (intento $attempt/$maxAttempts)" -ForegroundColor Yellow
            Start-Sleep -Seconds 2
        } else {
            Write-Host "✗ No se pudo verificar que Soketi esté corriendo. Verifica manualmente." -ForegroundColor Red
            Write-Host "  Puedes verificar con: curl http://127.0.0.1:6001" -ForegroundColor Gray
        }
    }
}

if ($started) {
    Write-Host ""
    Write-Host "✅ WebSocket habilitado y listo para usar" -ForegroundColor Green
    Write-Host "   Servidor: ws://127.0.0.1:6001" -ForegroundColor Gray
    Write-Host ""
}

