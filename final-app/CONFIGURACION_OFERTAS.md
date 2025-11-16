# Configuración del Sistema de Publicación de Ofertas

## ✅ Funcionalidades Implementadas

### 1. Formulario de Creación de Ofertas
- **Ruta**: `/job-postings/create`
- **Acceso**: Botón "Crear Oferta" en Dashboard
- **Campos**:
  - Título del puesto (único por empresa)
  - Descripción (mínimo 50 caracteres)
  - Habilidades técnicas requeridas (mínimo 3, con tags)
  - Habilidades preferidas (opcional)
  - Años de experiencia (mínimo y máximo)
  - Modalidad (remoto, presencial, híbrido)
  - Ciudad (requerida si no es remoto)
  - Tipo de contrato
  - Salario (rango opcional)
  - Fecha límite (debe ser > hoy)
  - Departamento y nivel educativo (opcionales)

### 2. Validaciones Backend
- ✅ Título único por empresa
- ✅ Mínimo 3 habilidades técnicas
- ✅ Fecha límite > hoy
- ✅ Verificación de cupo disponible (plan gratuito: 3 ofertas/mes)
- ✅ Validación de salario (máximo >= mínimo)

### 3. Procesamiento ML
- **Job**: `ProcesarOfertaMLJob`
- **Funcionalidades**:
  - NLP con HuggingFace (zero-shot classification)
  - Extracción de nivel (junior/mid/senior)
  - Extracción de soft skills
  - Generación de embeddings (Sentence-BERT, 384 dimensiones)
  - Categorización ONET/ESCO
  - Indexación en Elasticsearch

### 4. Notificaciones
- **Evento**: `OfertaPublicada`
- **Listener**: `NotificarCandidatosOferta`
  - Busca candidatos con match > 0.8 (por habilidades)
  - Envía emails a candidatos coincidentes
- **Email Template**: `emails/nueva-oferta-candidato.blade.php`

### 5. Mensajes Flash
- Notificaciones toast en la página de ofertas
- Auto-dismiss después de 5 segundos
- Mensajes de éxito y error

## 🔧 Configuración Requerida

### Variables de Entorno (.env)

```env
# Servicio ML API
ML_API_URL=http://ml-api:5000

# Elasticsearch (Opcional)
ELASTICSEARCH_HOST=http://localhost:9200
ELASTICSEARCH_INDEX=job_postings
ELASTICSEARCH_USERNAME=
ELASTICSEARCH_PASSWORD=
```

### Servicio ML API

El servicio ML debe exponer los siguientes endpoints:

1. **POST /nlp/classify**
   ```json
   {
     "text": "descripción de la oferta",
     "candidate_labels": ["junior", "mid", "senior", ...]
   }
   ```
   Respuesta:
   ```json
   {
     "labels": ["senior", "remoto", ...],
     "scores": [0.95, 0.87, ...]
   }
   ```

2. **POST /embeddings/generate**
   ```json
   {
     "text": "texto para generar embedding",
     "model": "sentence-transformers/all-MiniLM-L6-v2"
   }
   ```
   Respuesta:
   ```json
   {
     "embedding": [0.123, -0.456, ...] // 384 dimensiones
   }
   ```

3. **POST /categorize**
   ```json
   {
     "title": "título de la oferta",
     "description": "descripción",
     "skills": ["Python", "React", ...]
   }
   ```
   Respuesta:
   ```json
   {
     "onet_code": "15-1132.00",
     "esco_code": "2511.6"
   }
   ```

## 📋 Próximos Pasos

1. **Iniciar Queue Worker**:
   ```bash
   php artisan queue:work
   ```

2. **Verificar Servicio ML**:
   - Asegurar que el servicio ML esté corriendo
   - Verificar que los endpoints estén disponibles
   - Probar con una oferta de prueba

3. **Configurar Elasticsearch** (Opcional):
   - Instalar Elasticsearch
   - Crear índice `job_postings`
   - Configurar variables de entorno

4. **Probar Flujo Completo**:
   - Crear una oferta desde el dashboard
   - Verificar que se procese con ML
   - Verificar que se envíen notificaciones a candidatos

## 🐛 Troubleshooting

### Error: "No tienes ofertas disponibles"
- Verificar que la empresa tenga ofertas disponibles
- Revisar `empresas.ofertas_disponibles`
- Actualizar plan si es necesario

### Error: ML API no responde
- Verificar `ML_API_URL` en `.env`
- Verificar que el servicio ML esté corriendo
- Revisar logs: `storage/logs/laravel.log`

### Elasticsearch no indexa
- Verificar `ELASTICSEARCH_HOST`
- Revisar logs para errores de conexión
- El sistema funciona sin Elasticsearch (opcional)

## 📝 Notas

- Las ofertas se publican con estado "publicada" automáticamente
- El procesamiento ML se ejecuta en background (queue)
- Los candidatos se notifican automáticamente si tienen match > 0.8
- El sistema consume una oferta disponible al publicar

