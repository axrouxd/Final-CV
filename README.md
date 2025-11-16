# Sistema Automatizado de Gestión Documental y Selección de Curriculum

Sistema completo desarrollado con Laravel 12 y Machine Learning/Deep Learning para la gestión documental automatizada y selección inteligente de currículums.

## 🏗️ Arquitectura

El sistema está compuesto por:

- **Laravel 12** - Backend principal (API REST)
- **Flask + ML/DL** - Servicio de Machine Learning para procesamiento de documentos y CVs
- **MySQL** - Base de datos
- **Nginx** - Servidor web (opcional)

## 📋 Características

### Gestión Documental
- Subida y almacenamiento de documentos
- OCR (Reconocimiento Óptico de Caracteres)
- Clasificación automática de documentos
- Extracción de información estructurada

### Selección de CVs
- Extracción automática de información de CVs (PDF, DOCX)
- Análisis de habilidades, experiencia y educación
- Matching inteligente contra ofertas de trabajo
- Sistema de scoring basado en ML
- Recomendaciones automatizadas

### API ML/DL
- Procesamiento de documentos con NLP
- Extracción de información de CVs
- Análisis de match CV vs ofertas
- Clasificación de documentos

## 🌐 Acceso a la Aplicación

Una vez iniciados todos los servicios, puedes acceder a:

### Aplicación Web Principal
- **URL**: http://localhost (puerto 80)
- **Dashboard**: http://localhost/dashboard
- **Documentos**: http://localhost/documents
- **CVs**: http://localhost/resumes
- **Ofertas de Trabajo**: http://localhost/job-postings

### API REST
- **Base URL**: http://localhost/api
- **Documentación**: Los endpoints están disponibles bajo `/api/*`

### Servicio ML/Flask
- **URL**: http://localhost:5000
- **Health Check**: http://localhost:5000/health
- **API ML**: http://localhost:5000/api/*

### Base de Datos
- **MySQL**: localhost:3306
- **Base de datos**: `document_management` (configurable en `.env`)
- **Usuario**: `laravel` (configurable en `.env`)
- **Password**: Ver variable `DB_PASSWORD` en `.env`

## 🚀 Instalación y Configuración

### Prerequisitos

- PHP 8.2 o superior
- Composer
- Node.js 18+ y npm
- Python 3.9 o superior
- MySQL o SQLite
- Git
- Al menos 4GB de RAM disponible
- 10GB de espacio en disco libre

### Pasos de Instalación

1. **Clonar el repositorio** (si aplica)

2. **Configurar Laravel**

```bash
cd final-app
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed --class=UsuariosPruebaSeeder
npm install
npm run build
```

3. **Configurar el Servicio ML**

```bash
cd ml-services
python -m venv venv
# En Windows PowerShell:
.\venv\Scripts\Activate.ps1
# En Linux/Mac:
# source venv/bin/activate
pip install -r requirements.txt
```

4. **Configurar variables de entorno**

Editar `final-app/.env` con tus configuraciones, especialmente:
- `DB_CONNECTION` (mysql o sqlite)
- `ML_API_URL=http://localhost:5000`
- `QUEUE_CONNECTION=database`

## 📁 Estructura del Proyecto

```
.
├── final-app/              # Aplicación Laravel
│   ├── app/
│   │   ├── Http/Controllers/Api/  # Controladores API
│   │   ├── Models/                # Modelos Eloquent
│   │   └── Services/              # Servicios (MLService)
│   ├── database/migrations/       # Migraciones
│   └── routes/api.php             # Rutas API
├── ml-services/            # Servicio Flask con ML
│   ├── app.py                    # Aplicación Flask principal
│   ├── services/                 # Servicios ML
│   │   ├── document_processor.py # Procesador de documentos
│   │   ├── resume_extractor.py   # Extractor de CVs
│   │   └── resume_analyzer.py    # Analizador de matches
│   └── requirements.txt          # Dependencias Python
├── nginx/                  # Configuración Nginx (opcional)
└── README.md
```

## 🔌 Endpoints API

### Documentos

- `GET /api/documents` - Listar documentos
- `POST /api/documents` - Subir documento
- `GET /api/documents/{id}` - Ver documento
- `GET /api/documents/{id}/download` - Descargar documento
- `DELETE /api/documents/{id}` - Eliminar documento

### CVs

- `GET /api/resumes` - Listar CVs
- `POST /api/resumes` - Subir CV
- `GET /api/resumes/{id}` - Ver CV
- `POST /api/resumes/{id}/analyze` - Analizar CV contra oferta
- `POST /api/resumes/{id}/toggle-selection` - Marcar/desmarcar seleccionado
- `GET /api/resumes/{id}/download` - Descargar CV
- `DELETE /api/resumes/{id}` - Eliminar CV

### Ofertas de Trabajo

- `GET /api/job-postings` - Listar ofertas
- `POST /api/job-postings` - Crear oferta
- `GET /api/job-postings/{id}` - Ver oferta
- `PUT /api/job-postings/{id}` - Actualizar oferta
- `DELETE /api/job-postings/{id}` - Eliminar oferta
- `GET /api/job-postings/{id}/top-candidates` - Mejores candidatos

## 🤖 Servicio ML

El servicio ML expone los siguientes endpoints:

- `POST /api/documents/process` - Procesar documento
- `POST /api/resumes/extract` - Extraer información de CV
- `POST /api/resumes/analyze` - Analizar match CV vs oferta
- `GET /health` - Health check

## 🔧 Comandos Útiles

### Laravel

```bash
cd final-app

# Ejecutar migraciones
php artisan migrate

# Crear migración
php artisan make:migration nombre_migracion

# Ejecutar queue worker manualmente
php artisan queue:work

# Iniciar servidor de desarrollo
php artisan serve

# Ver logs
tail -f storage/logs/laravel.log
```

### ML Service

```bash
cd ml-services

# Activar entorno virtual (Windows)
.\venv\Scripts\Activate.ps1

# Activar entorno virtual (Linux/Mac)
# source venv/bin/activate

# Iniciar servicio
python app.py

# Verificar salud
curl http://localhost:5000/health
```

## 📊 Modelos de Datos

### Document
- Almacena documentos subidos
- Metadatos y tipo de documento
- Estado de procesamiento

### Resume
- Información de candidatos
- CVs procesados
- Habilidades, experiencia, educación extraídas
- Score ML

### JobPosting
- Ofertas de trabajo
- Requisitos y habilidades requeridas

### ResumeAnalysis
- Análisis de match CV vs oferta
- Scores detallados
- Recomendaciones

## 🔐 Autenticación

El sistema utiliza Laravel Sanctum para autenticación API. Todos los endpoints requieren autenticación excepto `/health`.

## 🧪 Tecnologías ML/DL

- **scikit-learn**: Clasificación y análisis de texto
- **TF-IDF**: Vectorización de texto
- **Cosine Similarity**: Matching semántico
- **NLP**: Extracción de información de documentos

## 📝 Notas

- Los documentos y CVs se almacenan en `storage/app/private`
- El procesamiento ML se ejecuta en segundo plano mediante queues
- Los modelos ML pueden entrenarse y guardarse en `ml-services/models/`

## 🔄 Mejoras Futuras

- Integración con TensorFlow/PyTorch para Deep Learning
- OCR mejorado con Tesseract o Google Vision API
- Modelos de clasificación entrenados personalizados
- Análisis de sentimiento en CVs
- Dashboard de analytics

## 📄 Licencia

MIT

## 👥 Autores

Sistema desarrollado para proyecto final SENATI 5to Semestre

