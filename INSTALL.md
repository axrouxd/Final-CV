# Guía de Instalación - Sistema de Gestión Documental

## Prerequisitos

- Docker Desktop (o Docker Engine + Docker Compose)
- Git
- Al menos 4GB de RAM disponible
- 10GB de espacio en disco

## Instalación Paso a Paso

### 1. Clonar/Preparar el proyecto

```bash
cd /ruta/al/proyecto
```

### 2. Configurar variables de entorno

Copia el archivo `.env.example` a `.env`:

```bash
cp .env.example .env
```

Edita el archivo `.env` y configura:

- `APP_KEY`: Se generará automáticamente
- `DB_PASSWORD`: Contraseña para MySQL
- `DB_ROOT_PASSWORD`: Contraseña root de MySQL
- Otros valores según tu configuración

### 3. Construir e iniciar contenedores Docker

```bash
docker-compose up -d --build
```

Esto construirá y levantará todos los servicios:
- MySQL (base de datos)
- Laravel (aplicación PHP)
- Nginx (servidor web)
- ML-API (servicio Flask con ML)
- Queue Worker (procesamiento en segundo plano)

### 4. Instalar dependencias de Laravel

```bash
docker-compose exec laravel composer install
```

### 5. Generar clave de aplicación

```bash
docker-compose exec laravel php artisan key:generate
```

### 6. Ejecutar migraciones

```bash
docker-compose exec laravel php artisan migrate
```

### 7. Configurar permisos de storage

```bash
docker-compose exec laravel chmod -R 775 storage bootstrap/cache
docker-compose exec laravel chown -R www-data:www-data storage bootstrap/cache
```

### 8. Instalar Laravel Sanctum (si no está incluido)

```bash
docker-compose exec laravel composer require laravel/sanctum
docker-compose exec laravel php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
docker-compose exec laravel php artisan migrate
```

### 9. Verificar servicios

```bash
# Ver estado de contenedores
docker-compose ps

# Ver logs
docker-compose logs -f

# Verificar salud de servicios
curl http://localhost/up  # Laravel health check
curl http://localhost:5000/health  # ML API health check
```

## Acceso a la Aplicación

- **Frontend/Web**: http://localhost
- **API**: http://localhost/api
- **ML API**: http://localhost:5000

## Comandos Útiles

### Laravel

```bash
# Tinker
docker-compose exec laravel php artisan tinker

# Crear migración
docker-compose exec laravel php artisan make:migration nombre_migracion

# Ejecutar seeders
docker-compose exec laravel php artisan db:seed

# Limpiar caché
docker-compose exec laravel php artisan cache:clear
docker-compose exec laravel php artisan config:clear
docker-compose exec laravel php artisan route:clear
```

### Base de Datos

```bash
# Acceder a MySQL
docker-compose exec mysql mysql -u laravel -p document_management

# Backup
docker-compose exec mysql mysqldump -u root -p document_management > backup.sql

# Restore
docker-compose exec -T mysql mysql -u root -p document_management < backup.sql
```

### Queue Worker

```bash
# Ver jobs pendientes
docker-compose exec laravel php artisan queue:work --tries=3

# Ver logs de queue
docker-compose logs -f queue
```

### ML Service

```bash
# Ver logs
docker-compose logs -f ml-api

# Acceder al contenedor
docker-compose exec ml-api bash

# Instalar dependencias adicionales
docker-compose exec ml-api pip install nombre-paquete
```

## Solución de Problemas

### Error: Puerto ya en uso

Si el puerto 80 está ocupado, cambia `APP_PORT` en `.env`:

```env
APP_PORT=8080
```

### Error: Permisos de storage

```bash
docker-compose exec laravel chmod -R 775 storage bootstrap/cache
```

### Error: Base de datos no conecta

Verifica que el contenedor MySQL esté corriendo:

```bash
docker-compose ps mysql
docker-compose logs mysql
```

### Error: ML API no responde

Verifica logs y salud:

```bash
docker-compose logs ml-api
curl http://localhost:5000/health
```

### Reconstruir todo desde cero

```bash
docker-compose down -v
docker-compose up -d --build
docker-compose exec laravel composer install
docker-compose exec laravel php artisan key:generate
docker-compose exec laravel php artisan migrate
```

## Desarrollo

### Modo desarrollo

Para desarrollo local, puedes usar:

```bash
# Laravel
docker-compose exec laravel php artisan serve --host=0.0.0.0

# Flask (ya está configurado)
# El servicio ml-api corre en modo desarrollo si FLASK_ENV=development
```

### Hot Reload

Los cambios en código se reflejan automáticamente gracias a los volumes de Docker.

## Producción

Para producción:

1. Cambiar `APP_ENV=production` y `APP_DEBUG=false` en `.env`
2. Optimizar autoloader: `composer install --optimize-autoloader --no-dev`
3. Cachear configuración: `php artisan config:cache`
4. Cachear rutas: `php artisan route:cache`
5. Usar HTTPS con certificados SSL
6. Configurar backups automáticos de base de datos
7. Configurar monitoreo y logs centralizados

