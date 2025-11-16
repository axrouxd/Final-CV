# 🧪 Guía de Testing del Sistema

Esta guía explica cómo ejecutar los tests del sistema completo de gestión documental y selección de CVs.

## 📋 Índice

1. [Tests de Laravel](#tests-de-laravel)
2. [Tests del Servicio ML](#tests-del-servicio-ml)
3. [Tests End-to-End](#tests-end-to-end)
4. [Verificación Rápida](#verificación-rápida)

## 🚀 Tests de Laravel

Los tests de Laravel están ubicados en `final-app/tests/` y cubren:

### Tests de API

- **DocumentApiTest.php**: Tests para endpoints de documentos
  - Listar documentos
  - Subir documento
  - Ver documento
  - Descargar documento
  - Eliminar documento
  - Validaciones

- **ResumeApiTest.php**: Tests para endpoints de CVs
  - Listar CVs
  - Subir CV
  - Analizar CV contra oferta
  - Marcar/desmarcar selección
  - Descargar CV
  - Filtros y búsquedas

- **JobPostingApiTest.php**: Tests para endpoints de ofertas
  - Listar ofertas
  - Crear oferta
  - Actualizar oferta
  - Eliminar oferta
  - Obtener mejores candidatos
  - Validaciones

### Ejecutar Tests de Laravel

```bash
# Desde el directorio raíz
cd final-app

# Ejecutar todos los tests
php artisan test

# Ejecutar tests específicos
php artisan test --filter DocumentApiTest
php artisan test --filter ResumeApiTest
php artisan test --filter JobPostingApiTest

# Tests con cobertura
php artisan test --coverage

# Ver lista de tests
php artisan test --list-tests
```

### Requisitos para Tests de Laravel

- Base de datos de testing configurada (SQLite en memoria por defecto)
- Factories creados para los modelos
- Migraciones ejecutadas

## 🐍 Tests del Servicio ML

Los tests del servicio ML están ubicados en `ml-services/tests/` y cubren:

### Tests de API

- **test_ml_api.py**: Tests para endpoints de la API Flask
  - Health check
  - Procesamiento de documentos
  - Extracción de CVs
  - Análisis de match CV vs oferta
  - Manejo de errores

### Tests de Servicios

- **test_services.py**: Tests para servicios ML
  - ResumeExtractor: Extracción de información de CVs
  - ResumeAnalyzer: Análisis de match
  - DocumentProcessor: Procesamiento de documentos

### Ejecutar Tests del Servicio ML

```bash
# Desde el directorio raíz
cd ml-services

# Ejecutar todos los tests
python -m unittest discover -s tests -p "test_*.py" -v

# Ejecutar test específico
python -m unittest tests.test_ml_api.MLAPITestCase.test_health_endpoint

# Ejecutar tests de servicios
python -m unittest tests.test_services -v
```

### Requisitos para Tests del Servicio ML

- Python 3.9+
- Dependencias instaladas (`pip install -r requirements.txt`)
- Servicio ML puede estar corriendo o no (los tests pueden iniciarlo)

## 🔄 Tests End-to-End

El script `test-sistema-completo.ps1` ejecuta tests de integración que verifican:

1. **Verificación de Servicios**
   - Laravel corriendo en puerto 8000
   - Servicio ML corriendo en puerto 5000

2. **Tests de API Laravel**
   - Autenticación
   - Endpoints de documentos
   - Endpoints de CVs
   - Endpoints de ofertas

3. **Tests de Servicio ML**
   - Health check
   - Procesamiento de documentos
   - Análisis de CVs

4. **Tests de Integración**
   - Comunicación Laravel -> ML
   - Flujo completo de procesamiento

### Ejecutar Tests End-to-End

```powershell
# Desde PowerShell en el directorio raíz
.\test-sistema-completo.ps1
```

**Requisitos:**
- Laravel corriendo en `http://localhost:8000`
- Servicio ML corriendo en `http://localhost:5000`
- Usuario de prueba configurado (reclutador1@gmail.com / password123)

## ⚡ Verificación Rápida

El script `test-rapido.ps1` realiza una verificación rápida del sistema:

```powershell
# Desde PowerShell en el directorio raíz
.\test-rapido.ps1
```

Este script verifica:
- ✅ Laravel está corriendo
- ✅ Servicio ML está corriendo y saludable

## 📊 Cobertura de Tests

### Laravel API Tests

| Módulo | Cobertura | Tests |
|--------|-----------|-------|
| Documentos | ✅ Completo | 10 tests |
| CVs | ✅ Completo | 12 tests |
| Ofertas | ✅ Completo | 13 tests |
| Autenticación | ✅ Completo | Incluido |

### Servicio ML Tests

| Módulo | Cobertura | Tests |
|--------|-----------|-------|
| API Endpoints | ✅ Completo | 6 tests |
| ResumeExtractor | ✅ Completo | 2 tests |
| ResumeAnalyzer | ✅ Completo | 3 tests |
| DocumentProcessor | ✅ Completo | 2 tests |

## 🛠️ Solución de Problemas

### Tests de Laravel fallan

1. **Base de datos no configurada:**
   ```bash
   cd final-app
   php artisan migrate
   ```

2. **Factories no encontrados:**
   - Verifica que los factories estén en `database/factories/`
   - Ejecuta `composer dump-autoload`

3. **Permisos de storage:**
   ```bash
   chmod -R 775 storage bootstrap/cache
   ```

### Tests del Servicio ML fallan

1. **Dependencias no instaladas:**
   ```bash
   cd ml-services
   pip install -r requirements.txt
   ```

2. **Servicio ML no responde:**
   - Verifica que el servicio esté corriendo: `python app.py`
   - Verifica el puerto: `http://localhost:5000/health`

### Tests End-to-End fallan

1. **Servicios no corriendo:**
   ```powershell
   # Ejecutar todos los servicios
   .\iniciar-todo.ps1
   ```

2. **Autenticación falla:**
   - Verifica que exista el usuario de prueba
   - Ejecuta: `php artisan db:seed --class=UsuariosPruebaSeeder`

## 📝 Notas Importantes

1. **Base de Datos de Testing:**
   - Laravel usa SQLite en memoria para tests (configurado en `phpunit.xml`)
   - No afecta la base de datos de desarrollo/producción

2. **Archivos de Prueba:**
   - Los tests usan `Storage::fake()` para no guardar archivos reales
   - Los archivos se crean en memoria durante los tests

3. **Servicio ML:**
   - Los tests pueden ejecutarse con el servicio corriendo o no
   - Si el servicio no está corriendo, algunos tests pueden fallar

4. **Autenticación:**
   - Los tests de API requieren autenticación con Sanctum
   - Se crea un usuario de prueba en cada test

## ✅ Checklist de Testing

Antes de ejecutar los tests, verifica:

- [ ] PHP 8.2+ instalado
- [ ] Composer instalado
- [ ] Python 3.9+ instalado
- [ ] Dependencias de Laravel instaladas (`composer install`)
- [ ] Dependencias de Python instaladas (`pip install -r requirements.txt`)
- [ ] Migraciones ejecutadas (`php artisan migrate`)
- [ ] Factories creados
- [ ] Servicios corriendo (para tests E2E)

## 🎯 Próximos Pasos

Para mejorar el sistema de testing:

1. **Aumentar Cobertura:**
   - Tests de integración más completos
   - Tests de performance
   - Tests de seguridad

2. **CI/CD:**
   - Integrar tests en pipeline de CI/CD
   - Ejecutar tests automáticamente en cada commit

3. **Mocks:**
   - Mockear servicios externos
   - Mockear llamadas al servicio ML desde Laravel

4. **Documentación:**
   - Documentar casos de prueba
   - Crear ejemplos de uso

---

**Última actualización:** $(Get-Date -Format "yyyy-MM-dd")

