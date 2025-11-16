# Guía de Verificación del Sistema de Ofertas

## ✅ Pasos de Verificación

### 1. Verificar Estado de Contenedores

```bash
docker-compose ps
```

Debe mostrar:
- ✅ `doc-management-laravel` - running
- ✅ `doc-management-queue` - running (importante para procesar jobs)
- ✅ `doc-management-ml-api` - running
- ✅ `doc-management-mysql` - running

### 2. Verificar Migraciones

```bash
docker-compose exec laravel php artisan migrate:status
```

Verificar que estas migraciones estén ejecutadas:
- ✅ `2025_11_04_134605_add_ml_fields_to_job_postings_table`
- ✅ `2025_11_04_134610_create_oferta_embeddings_table`

Si están pendientes:
```bash
docker-compose exec laravel php artisan migrate
```

### 3. Verificar Queue Worker

```bash
# Verificar que el contenedor de queue esté corriendo
docker-compose ps queue

# Ver logs del queue worker
docker-compose logs -f queue
```

Si no está corriendo:
```bash
docker-compose up -d queue
```

### 4. Verificar Servicio ML

```bash
# Verificar salud del servicio
curl http://localhost:5000/health

# Ver logs
docker-compose logs ml-api
```

### 5. Verificar Configuración

```bash
docker-compose exec laravel php artisan tinker
```

Luego ejecutar:
```php
config('services.ml.api_url')  // Debe ser: http://ml-api:5000
config('queue.default')         // Debe ser: database
```

### 6. Probar Creación de Oferta

**Opción A: Desde el navegador**
1. Inicia sesión como reclutador
2. Ve al Dashboard
3. Click en "Crear Oferta"
4. Completa el formulario
5. Click en "Publicar Oferta"

**Opción B: Desde Tinker**
```bash
docker-compose exec laravel php artisan tinker
```

Luego pegar el contenido de `scripts/test-crear-oferta.php`

### 7. Verificar Procesamiento

Después de crear una oferta, verificar:

```bash
# Ver jobs en cola
docker-compose exec laravel php artisan queue:work --once

# Ver logs del procesamiento
docker-compose logs -f queue | grep -i "procesar\|oferta\|ml"

# Verificar que se creó el embedding
docker-compose exec laravel php artisan tinker
```

En tinker:
```php
$oferta = \App\Models\JobPosting::latest()->first();
$oferta->embedding;  // Debe tener un embedding asociado
$oferta->nivel;      // Debe tener nivel (junior/mid/senior)
$oferta->soft_skills; // Debe tener soft skills
```

### 8. Verificar Notificaciones

```bash
# Ver logs de emails enviados
docker-compose logs laravel | grep -i "email\|candidato\|notificar"

# Verificar tabla de jobs
docker-compose exec laravel php artisan tinker
```

En tinker:
```php
DB::table('jobs')->where('queue', 'default')->count();  // Jobs pendientes
```

## 🐛 Troubleshooting

### Queue Worker no procesa jobs

```bash
# Reiniciar queue worker
docker-compose restart queue

# Ver logs detallados
docker-compose logs queue
```

### ML API no responde

```bash
# Verificar que esté corriendo
docker-compose ps ml-api

# Ver logs
docker-compose logs ml-api

# Reiniciar si es necesario
docker-compose restart ml-api
```

### Error: "No tienes ofertas disponibles"

```bash
docker-compose exec laravel php artisan tinker
```

```php
$empresa = \App\Models\Empresa::first();
$empresa->update(['ofertas_disponibles' => 10]);
```

### Jobs no se procesan

```bash
# Verificar que la tabla jobs existe
docker-compose exec laravel php artisan migrate

# Verificar jobs pendientes
docker-compose exec laravel php artisan queue:work --once
```

## ✅ Checklist Final

- [ ] Contenedores Docker corriendo
- [ ] Migraciones ejecutadas
- [ ] Queue worker corriendo
- [ ] ML API disponible
- [ ] Usuario reclutador creado
- [ ] Empresa con ofertas disponibles
- [ ] Oferta creada exitosamente
- [ ] Job procesado (embedding generado)
- [ ] Notificaciones enviadas (si hay candidatos)

## 📊 Monitoreo Continuo

Para monitorear el sistema en tiempo real:

```bash
# Logs de aplicación
docker-compose logs -f laravel

# Logs de queue
docker-compose logs -f queue

# Logs de ML API
docker-compose logs -f ml-api
```

## 🚀 Siguiente Paso

Una vez verificado todo, puedes:
1. Crear ofertas desde la interfaz web
2. Verificar que se procesen automáticamente
3. Verificar que los candidatos reciban notificaciones

