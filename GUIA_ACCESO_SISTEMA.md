# 🚀 Guía de Acceso al Sistema

## Paso 1: Verificar Prerequisitos

**IMPORTANTE**: Asegúrate de tener instalado:
- PHP 8.2 o superior
- Composer
- Node.js 18+ y npm
- Python 3.9 o superior
- MySQL o SQLite

## Paso 2: Configurar Laravel

Abre PowerShell o Terminal en la carpeta del proyecto y ejecuta:

```bash
# Navegar a la carpeta de Laravel
cd "C:\Users\vilel\Senati 5 Semestre\Final\final-app"

# Instalar dependencias de PHP
composer install

# Configurar archivo .env (si no existe)
copy .env.example .env

# Generar clave de aplicación
php artisan key:generate

# Ejecutar migraciones (crear tablas en la base de datos)
php artisan migrate

# Crear usuarios de prueba
php artisan db:seed --class=UsuariosPruebaSeeder

# Instalar dependencias de Node.js
npm install

# Compilar assets del frontend
npm run build
```

## Paso 3: Configurar el Servicio ML

```bash
# Navegar a la carpeta del servicio ML
cd "C:\Users\vilel\Senati 5 Semestre\Final\ml-services"

# Crear entorno virtual de Python
python -m venv venv

# Activar entorno virtual (Windows PowerShell)
.\venv\Scripts\Activate.ps1

# Si tienes problemas con la política de ejecución, ejecuta primero:
# Set-ExecutionPolicy -ExecutionPolicy RemoteSigned -Scope CurrentUser

# Instalar dependencias
pip install -r requirements.txt
```

## Paso 4: Iniciar los Servicios

### Terminal 1 - Servicio ML (Flask):

```bash
cd "C:\Users\vilel\Senati 5 Semestre\Final\ml-services"
.\venv\Scripts\Activate.ps1  # Si usas entorno virtual
python app.py
```

El servicio ML estará disponible en: **http://localhost:5000**

### Terminal 2 - Laravel (Backend + Frontend):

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

## Paso 5: Acceder al Sistema

### 🌐 URL de Acceso

Abre tu navegador y ve a:

**http://localhost:8000**

O directamente al login:

**http://localhost:8000/login**

### 🔑 Credenciales de Prueba

#### 👤 Como CIUDADANO (Candidato):
- **Email**: `ciudadano1@gmail.com`
- **Contraseña**: `password123`

#### 🏢 Como RECLUTADOR (Empresa):
- **Email**: `reclutador1@gmail.com`
- **Contraseña**: `password123`

#### 👨‍💼 Como ADMIN:
- **Email**: `admin@gmail.com`
- **Contraseña**: `admin123`

## Paso 6: Verificar que Todo Funciona

### Verificar Laravel:
Abre en el navegador: http://localhost:8000

### Verificar ML API:
Abre en el navegador: http://localhost:5000/health

Deberías ver una respuesta JSON con `{"status": "ok"}`

## 🔧 Solución de Problemas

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

### Error: "No puedo acceder a http://localhost:8000"
1. Verifica que el servidor PHP esté corriendo: `php artisan serve`
2. Verifica los logs: `Get-Content storage\logs\laravel.log -Tail 50 -Wait`
3. Verifica que el puerto 8000 esté disponible

### Error: "Base de datos no conecta"
1. Si usas SQLite: Verifica que `database/database.sqlite` existe
2. Si usas MySQL: Verifica que MySQL está corriendo y las credenciales son correctas en `.env`

### Los usuarios de prueba no existen
Ejecuta el seeder nuevamente:
```bash
cd final-app
php artisan db:seed --class=UsuariosPruebaSeeder
```

## 📋 Comandos Útiles

### Ver logs en tiempo real:
```bash
# Laravel
Get-Content final-app\storage\logs\laravel.log -Tail 50 -Wait

# ML Service
# Los logs aparecen en la terminal donde ejecutaste python app.py
```

### Limpiar caché:
```bash
cd final-app
php artisan config:clear
php artisan cache:clear
php artisan route:clear
```

### Detener servicios:
- Presiona `Ctrl+C` en las terminales donde están corriendo los servicios

### Reiniciar servicios:
Simplemente vuelve a ejecutar los comandos de inicio en las terminales correspondientes.

## ✅ Checklist de Verificación

Antes de intentar acceder, verifica:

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

## 🎯 Próximos Pasos

Una vez que puedas acceder:

1. **Como Ciudadano**: Sube un CV y explora el dashboard
2. **Como Reclutador**: Crea una oferta de trabajo y ve los candidatos
3. **Como Admin**: Explora todas las funcionalidades del sistema

## 📞 ¿Necesitas Ayuda?

Si sigues teniendo problemas:

1. Revisa los logs de Laravel: `Get-Content final-app\storage\logs\laravel.log -Tail 50`
2. Verifica que todos los servicios estén corriendo
3. Asegúrate de que los puertos 8000 y 5000 estén disponibles
