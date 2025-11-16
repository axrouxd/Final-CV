# 🚀 Guía para Ejecutar los Servidores SIN Docker

Esta guía te ayudará a ejecutar Laravel y el servicio ML directamente en tu máquina, sin usar Docker.

## 📋 Prerequisitos

### Para Laravel:
- ✅ **PHP 8.2 o superior** (`php -v`)
- ✅ **Composer** (`composer --version`)
- ✅ **Node.js 18+ y npm** (`node -v` y `npm -v`)
- ✅ **SQLite** (viene con PHP) o MySQL

### Para el Servicio ML:
- ✅ **Python 3.9 o superior** (`python --version` o `python3 --version`)
- ✅ **pip** (gestor de paquetes de Python)

## 🔧 Paso 1: Configurar Laravel

### 1.1. Navegar a la carpeta de Laravel

```bash
cd "C:\Users\vilel\Senati 5 Semestre\Final\final-app"
```

### 1.2. Instalar dependencias de PHP

```bash
composer install
```

### 1.3. Configurar archivo .env

Si no tienes un archivo `.env`, créalo copiando el ejemplo:

```bash
# En Windows PowerShell
copy .env.example .env

# O si no existe .env.example, crea uno básico
```

**Configuración mínima del .env:**

```env
APP_NAME="Sistema de Gestión"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

# Base de datos SQLite (más fácil, no requiere MySQL)
DB_CONNECTION=sqlite
# DB_DATABASE ya está configurado para usar database/database.sqlite

# O si prefieres MySQL:
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=document_management
# DB_USERNAME=root
# DB_PASSWORD=

# Servicio ML
ML_API_URL=http://localhost:5000

# Queue (usar database para simplicidad)
QUEUE_CONNECTION=database

# Mail (usar log para desarrollo)
MAIL_MAILER=log
```

### 1.4. Generar clave de aplicación

```bash
php artisan key:generate
```

### 1.5. Crear base de datos SQLite (si no existe)

```bash
# Verificar si existe
dir database\database.sqlite

# Si no existe, créalo
New-Item -Path database\database.sqlite -ItemType File
```

### 1.6. Ejecutar migraciones

```bash
php artisan migrate
```

### 1.7. Crear tablas para queue (si usas database queue)

```bash
php artisan queue:table
php artisan migrate
```

### 1.8. Crear usuarios de prueba

```bash
php artisan db:seed --class=UsuariosPruebaSeeder
```

### 1.9. Instalar dependencias de Node.js

```bash
npm install
```

### 1.10. Compilar assets del frontend

```bash
# Para desarrollo (con hot reload)
npm run dev

# O para producción (una sola vez)
npm run build
```

## 🐍 Paso 2: Configurar el Servicio ML (Flask)

### 2.1. Navegar a la carpeta del servicio ML

```bash
cd "C:\Users\vilel\Senati 5 Semestre\Final\ml-services"
```

### 2.2. Crear entorno virtual de Python (recomendado)

```bash
# Crear entorno virtual
python -m venv venv

# Activar entorno virtual (Windows PowerShell)
.\venv\Scripts\Activate.ps1

# Si tienes problemas con la política de ejecución, ejecuta primero:
# Set-ExecutionPolicy -ExecutionPolicy RemoteSigned -Scope CurrentUser
```

### 2.3. Instalar dependencias

```bash
pip install -r requirements.txt
```

## 🚀 Paso 3: Ejecutar los Servidores

### Opción A: Ejecutar en Terminales Separadas (Recomendado)

**Terminal 1 - Servicio ML (Flask):**

```bash
cd "C:\Users\vilel\Senati 5 Semestre\Final\ml-services"
.\venv\Scripts\Activate.ps1  # Si usas entorno virtual
python app.py
```

El servicio ML estará disponible en: **http://localhost:5000**

**Terminal 2 - Laravel (Backend + Frontend):**

```bash
cd "C:\Users\vilel\Senati 5 Semestre\Final\final-app"

# Opción 1: Servidor de desarrollo completo (recomendado)
composer run dev

# Opción 2: Ejecutar manualmente cada servicio
# Terminal 2a: Servidor PHP
php artisan serve

# Terminal 2b: Queue Worker (en otra terminal)
php artisan queue:work

# Terminal 2c: Vite (frontend) (en otra terminal)
npm run dev
```

Laravel estará disponible en: **http://localhost:8000**

### Opción B: Usar el Script de Desarrollo de Laravel

Laravel tiene un script que ejecuta todo automáticamente:

```bash
cd "C:\Users\vilel\Senati 5 Semestre\Final\final-app"
composer run dev
```

Esto ejecuta:
- ✅ Servidor PHP (puerto 8000)
- ✅ Queue Worker
- ✅ Vite (frontend con hot reload)
- ✅ Logs en tiempo real

**Nota**: Aún necesitas ejecutar el servicio ML en otra terminal.

## 🌐 Paso 4: Acceder al Sistema

### URLs de Acceso:

- **Aplicación Web**: http://localhost:8000
- **Login**: http://localhost:8000/login
- **ML API Health**: http://localhost:5000/health

### 🔑 Credenciales de Prueba:

#### 👤 Ciudadano:
- Email: `ciudadano1@gmail.com`
- Contraseña: `password123`

#### 🏢 Reclutador:
- Email: `reclutador1@gmail.com`
- Contraseña: `password123`

#### 👨‍💼 Admin:
- Email: `admin@gmail.com`
- Contraseña: `admin123`

## 🔧 Comandos Útiles

### Laravel:

```bash
# Limpiar caché
php artisan config:clear
php artisan cache:clear
php artisan route:clear

# Ver rutas
php artisan route:list

# Tinker (consola interactiva)
php artisan tinker

# Ver logs
Get-Content storage\logs\laravel.log -Tail 50 -Wait
```

### Servicio ML:

```bash
# Verificar que está corriendo
curl http://localhost:5000/health

# O en PowerShell:
Invoke-WebRequest -Uri http://localhost:5000/health
```

## ⚠️ Solución de Problemas

### Error: "PHP no se reconoce como comando"
- Instala PHP y agrégalo al PATH
- O usa XAMPP/WAMP que incluye PHP

### Error: "Composer no se reconoce"
- Instala Composer desde https://getcomposer.org/
- Asegúrate de agregarlo al PATH

### Error: "Puerto 8000 ya está en uso"
Cambia el puerto:
```bash
php artisan serve --port=8080
```

### Error: "Puerto 5000 ya está en uso"
Cambia el puerto en `ml-services/app.py`:
```python
port = int(os.environ.get('PORT', 5001))
```

Y actualiza `ML_API_URL` en `.env` de Laravel:
```env
ML_API_URL=http://localhost:5001
```

### Error: "No se puede conectar a la base de datos"
- Si usas SQLite: Verifica que `database/database.sqlite` existe
- Si usas MySQL: Verifica que MySQL está corriendo y las credenciales son correctas

### Error: "Module not found" en Python
Asegúrate de estar en el entorno virtual:
```bash
.\venv\Scripts\Activate.ps1
pip install -r requirements.txt
```

### Error: "Vite no encuentra el servidor"
Ejecuta `npm run dev` en una terminal separada o usa `composer run dev`

## 📝 Notas Importantes

1. **Queue Worker**: Debe estar corriendo para procesar jobs (envío de emails, procesamiento de CVs, etc.)

2. **Hot Reload**: Si usas `npm run dev`, los cambios en el frontend se reflejan automáticamente

3. **Base de Datos**: SQLite es más fácil para desarrollo, pero MySQL es mejor para producción

4. **Entorno Virtual**: Usar un entorno virtual de Python es recomendado para evitar conflictos de dependencias

5. **Puertos**:
   - Laravel: 8000 (por defecto)
   - ML API: 5000 (por defecto)
   - Asegúrate de que ambos estén disponibles

## ✅ Checklist de Verificación

Antes de acceder, verifica:

- [ ] PHP 8.2+ instalado
- [ ] Composer instalado
- [ ] Node.js y npm instalados
- [ ] Python 3.9+ instalado
- [ ] Dependencias de Laravel instaladas (`composer install`)
- [ ] Dependencias de Node instaladas (`npm install`)
- [ ] Dependencias de Python instaladas (`pip install -r requirements.txt`)
- [ ] Archivo `.env` configurado
- [ ] Clave de aplicación generada
- [ ] Migraciones ejecutadas
- [ ] Usuarios de prueba creados
- [ ] Servicio ML corriendo en puerto 5000
- [ ] Laravel corriendo en puerto 8000
- [ ] Queue worker corriendo (si usas jobs)

## 🎯 Resumen Rápido

```bash
# Terminal 1: Servicio ML
cd ml-services
python -m venv venv
.\venv\Scripts\Activate.ps1
pip install -r requirements.txt
python app.py

# Terminal 2: Laravel
cd final-app
composer install
copy .env.example .env  # Si no existe
php artisan key:generate
php artisan migrate
php artisan db:seed --class=UsuariosPruebaSeeder
npm install
composer run dev
```

¡Listo! Accede a http://localhost:8000 🎉

