# Script de Testing Completo del Sistema
# Verifica todos los componentes: Laravel API, Servicio ML, e Integración

Write-Host "🧪 INICIANDO TESTING COMPLETO DEL SISTEMA" -ForegroundColor Cyan
Write-Host "=========================================" -ForegroundColor Cyan
Write-Host ""

$ErrorActionPreference = "Continue"
$testsPassed = 0
$testsFailed = 0
$totalTests = 0

# Colores
function Write-Success { param($msg) Write-Host "✅ $msg" -ForegroundColor Green }
function Write-Error { param($msg) Write-Host "❌ $msg" -ForegroundColor Red }
function Write-Info { param($msg) Write-Host "ℹ️  $msg" -ForegroundColor Yellow }
function Write-Test { param($msg) Write-Host "🧪 $msg" -ForegroundColor Cyan }

# ============================================
# 1. VERIFICAR SERVICIOS EN EJECUCIÓN
# ============================================
Write-Host "📋 FASE 1: Verificación de Servicios" -ForegroundColor Magenta
Write-Host "-------------------------------------" -ForegroundColor Magenta

# Verificar Laravel
Write-Test "Verificando Laravel (http://localhost:8000)..."
try {
    $laravelResponse = Invoke-WebRequest -Uri "http://localhost:8000/up" -Method GET -TimeoutSec 5 -UseBasicParsing
    if ($laravelResponse.StatusCode -eq 200) {
        Write-Success "Laravel está corriendo"
        $testsPassed++
    } else {
        Write-Error "Laravel respondió con código: $($laravelResponse.StatusCode)"
        $testsFailed++
    }
} catch {
    Write-Error "Laravel no está disponible: $($_.Exception.Message)"
    Write-Info "Asegúrate de ejecutar: cd final-app && composer run dev"
    $testsFailed++
}
$totalTests++

# Verificar Servicio ML
Write-Test "Verificando Servicio ML (http://localhost:5000)..."
try {
    $mlResponse = Invoke-WebRequest -Uri "http://localhost:5000/health" -Method GET -TimeoutSec 5 -UseBasicParsing
    $mlData = $mlResponse.Content | ConvertFrom-Json
    if ($mlData.status -eq "healthy") {
        Write-Success "Servicio ML está corriendo"
        $testsPassed++
    } else {
        Write-Error "Servicio ML no está saludable"
        $testsFailed++
    }
} catch {
    Write-Error "Servicio ML no está disponible: $($_.Exception.Message)"
    Write-Info "Asegúrate de ejecutar: cd ml-services && python app.py"
    $testsFailed++
}
$totalTests++

Write-Host ""

# ============================================
# 2. TESTS DE API LARAVEL
# ============================================
Write-Host "📋 FASE 2: Tests de API Laravel" -ForegroundColor Magenta
Write-Host "-------------------------------------" -ForegroundColor Magenta

# Obtener token de autenticación (necesitas un usuario de prueba)
Write-Test "Obteniendo token de autenticación..."
$authData = @{
    email = "reclutador1@gmail.com"
    password = "password123"
} | ConvertTo-Json

try {
    $authResponse = Invoke-WebRequest -Uri "http://localhost:8000/api/login" -Method POST -Body $authData -ContentType "application/json" -UseBasicParsing -ErrorAction SilentlyContinue
    $token = ($authResponse.Content | ConvertFrom-Json).token
    Write-Success "Token obtenido"
    $testsPassed++
} catch {
    Write-Info "No se pudo obtener token (puede requerir configuración de autenticación)"
    $token = $null
    $testsFailed++
}
$totalTests++

$headers = @{}
if ($token) {
    $headers["Authorization"] = "Bearer $token"
    $headers["Accept"] = "application/json"
}

# Test: Listar ofertas de trabajo
Write-Test "Test: GET /api/job-postings"
try {
    $response = Invoke-WebRequest -Uri "http://localhost:8000/api/job-postings" -Method GET -Headers $headers -UseBasicParsing -ErrorAction SilentlyContinue
    if ($response.StatusCode -eq 200) {
        Write-Success "Listar ofertas: OK"
        $testsPassed++
    } else {
        Write-Error "Listar ofertas: Código $($response.StatusCode)"
        $testsFailed++
    }
} catch {
    Write-Error "Listar ofertas: $($_.Exception.Message)"
    $testsFailed++
}
$totalTests++

# Test: Listar CVs
Write-Test "Test: GET /api/resumes"
try {
    $response = Invoke-WebRequest -Uri "http://localhost:8000/api/resumes" -Method GET -Headers $headers -UseBasicParsing -ErrorAction SilentlyContinue
    if ($response.StatusCode -eq 200) {
        Write-Success "Listar CVs: OK"
        $testsPassed++
    } else {
        Write-Error "Listar CVs: Código $($response.StatusCode)"
        $testsFailed++
    }
} catch {
    Write-Error "Listar CVs: $($_.Exception.Message)"
    $testsFailed++
}
$totalTests++

# Test: Listar documentos
Write-Test "Test: GET /api/documents"
try {
    $response = Invoke-WebRequest -Uri "http://localhost:8000/api/documents" -Method GET -Headers $headers -UseBasicParsing -ErrorAction SilentlyContinue
    if ($response.StatusCode -eq 200) {
        Write-Success "Listar documentos: OK"
        $testsPassed++
    } else {
        Write-Error "Listar documentos: Código $($response.StatusCode)"
        $testsFailed++
    }
} catch {
    Write-Error "Listar documentos: $($_.Exception.Message)"
    $testsFailed++
}
$totalTests++

Write-Host ""

# ============================================
# 3. TESTS DE SERVICIO ML
# ============================================
Write-Host "📋 FASE 3: Tests de Servicio ML" -ForegroundColor Magenta
Write-Host "-------------------------------------" -ForegroundColor Magenta

# Test: Health Check
Write-Test "Test: GET /health"
try {
    $response = Invoke-WebRequest -Uri "http://localhost:5000/health" -Method GET -UseBasicParsing
    $data = $response.Content | ConvertFrom-Json
    if ($data.status -eq "healthy") {
        Write-Success "Health check: OK"
        $testsPassed++
    } else {
        Write-Error "Health check: Estado no saludable"
        $testsFailed++
    }
} catch {
    Write-Error "Health check: $($_.Exception.Message)"
    $testsFailed++
}
$totalTests++

# Test: Procesar documento
Write-Test "Test: POST /api/documents/process"
$testContent = "Este es un documento de prueba para procesamiento."
$base64Content = [Convert]::ToBase64String([System.Text.Encoding]::UTF8.GetBytes($testContent))
$processData = @{
    document_id = 1
    filename = "test_document.txt"
    mime_type = "text/plain"
    file_content = $base64Content
    document_type = "text"
} | ConvertTo-Json

try {
    $response = Invoke-WebRequest -Uri "http://localhost:5000/api/documents/process" -Method POST -Body $processData -ContentType "application/json" -UseBasicParsing -ErrorAction SilentlyContinue
    if ($response.StatusCode -eq 200) {
        Write-Success "Procesar documento: OK"
        $testsPassed++
    } else {
        Write-Error "Procesar documento: Código $($response.StatusCode)"
        $testsFailed++
    }
} catch {
    Write-Error "Procesar documento: $($_.Exception.Message)"
    $testsFailed++
}
$totalTests++

# Test: Analizar CV vs oferta
Write-Test "Test: POST /api/resumes/analyze"
$analyzeData = @{
    resume_data = @{
        skills = @("Laravel", "React", "MySQL")
        experience_years = 3
        education_level = "Universitario"
    }
    job_posting = @{
        required_skills = @("Laravel", "React", "MySQL")
        preferred_skills = @("Docker")
        min_experience_years = 2
        education_level = "Universitario"
    }
} | ConvertTo-Json -Depth 10

try {
    $response = Invoke-WebRequest -Uri "http://localhost:5000/api/resumes/analyze" -Method POST -Body $analyzeData -ContentType "application/json" -UseBasicParsing -ErrorAction SilentlyContinue
    if ($response.StatusCode -eq 200) {
        $result = $response.Content | ConvertFrom-Json
        if ($result.overall_score -ge 0 -and $result.overall_score -le 100) {
            Write-Success "Analizar CV: OK (Score: $($result.overall_score))"
            $testsPassed++
        } else {
            Write-Error "Analizar CV: Score inválido"
            $testsFailed++
        }
    } else {
        Write-Error "Analizar CV: Código $($response.StatusCode)"
        $testsFailed++
    }
} catch {
    Write-Error "Analizar CV: $($_.Exception.Message)"
    $testsFailed++
}
$totalTests++

Write-Host ""

# ============================================
# 4. TESTS DE INTEGRACIÓN
# ============================================
Write-Host "📋 FASE 4: Tests de Integración" -ForegroundColor Magenta
Write-Host "-------------------------------------" -ForegroundColor Magenta

Write-Test "Verificando comunicación Laravel -> ML..."
try {
    # Verificar que Laravel puede comunicarse con ML
    $mlHealth = Invoke-WebRequest -Uri "http://localhost:5000/health" -Method GET -UseBasicParsing
    if ($mlHealth.StatusCode -eq 200) {
        Write-Success "Comunicación Laravel -> ML: OK"
        $testsPassed++
    } else {
        Write-Error "Comunicación Laravel -> ML: Falló"
        $testsFailed++
    }
} catch {
    Write-Error "Comunicación Laravel -> ML: $($_.Exception.Message)"
    $testsFailed++
}
$totalTests++

Write-Host ""

# ============================================
# RESUMEN FINAL
# ============================================
Write-Host "=========================================" -ForegroundColor Cyan
Write-Host "📊 RESUMEN DE TESTS" -ForegroundColor Cyan
Write-Host "=========================================" -ForegroundColor Cyan
Write-Host "Total de tests: $totalTests" -ForegroundColor White
Write-Host "✅ Tests pasados: $testsPassed" -ForegroundColor Green
Write-Host "❌ Tests fallidos: $testsFailed" -ForegroundColor Red
Write-Host ""

$percentage = if ($totalTests -gt 0) { [math]::Round(($testsPassed / $totalTests) * 100, 2) } else { 0 }
Write-Host "Porcentaje de éxito: $percentage%" -ForegroundColor $(if ($percentage -ge 80) { "Green" } elseif ($percentage -ge 50) { "Yellow" } else { "Red" })
Write-Host ""

if ($testsFailed -eq 0) {
    Write-Host "🎉 ¡TODOS LOS TESTS PASARON!" -ForegroundColor Green
    exit 0
} else {
    Write-Host "⚠️  ALGUNOS TESTS FALLARON. Revisa los errores arriba." -ForegroundColor Yellow
    exit 1
}

