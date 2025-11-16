# Configuración de Machine Learning

## Modelos ML Implementados

El sistema incluye los siguientes componentes ML:

### 1. Document Processor (Procesador de Documentos)

- **OCR**: Extracción de texto de PDFs y DOCX
- **Clasificación**: Identificación automática del tipo de documento
- **Extracción de campos**: Detección de fechas, emails, teléfonos

**Ubicación**: `ml-services/services/document_processor.py`

### 2. Resume Extractor (Extractor de CVs)

- **Extracción de información personal**: Nombre, email, teléfono
- **Detección de habilidades**: Búsqueda de habilidades técnicas y profesionales
- **Extracción de experiencia**: Análisis de historial laboral
- **Extracción de educación**: Identificación de formación académica

**Ubicación**: `ml-services/services/resume_extractor.py`

### 3. Resume Analyzer (Analizador de CVs)

- **Matching de habilidades**: Comparación con habilidades requeridas
- **Scoring de experiencia**: Evaluación de años de experiencia
- **Scoring de educación**: Evaluación del nivel educativo
- **Similitud semántica**: Análisis TF-IDF + Cosine Similarity
- **Recomendaciones**: Generación automática de recomendaciones

**Ubicación**: `ml-services/services/resume_analyzer.py`

## Mejoras Futuras con Deep Learning

### Opción 1: Integrar TensorFlow

```python
# ml-services/services/tensorflow_classifier.py
import tensorflow as tf
from tensorflow import keras

class TensorFlowDocumentClassifier:
    def __init__(self):
        self.model = keras.models.load_model('models/document_classifier.h5')
    
    def classify(self, text):
        # Preprocesar texto
        # Predecir con modelo
        pass
```

### Opción 2: Integrar PyTorch

```python
# ml-services/services/pytorch_extractor.py
import torch
from transformers import pipeline

class PyTorchResumeExtractor:
    def __init__(self):
        self.ner_pipeline = pipeline("ner", model="dbmdz/bert-large-cased-finetuned-conll03-english")
    
    def extract_entities(self, text):
        # Usar NER para extraer entidades nombradas
        pass
```

## Entrenar Modelos Personalizados

### 1. Preparar Datos

```python
# ml-services/training/prepare_data.py
import pandas as pd
from sklearn.model_selection import train_test_split

# Cargar datos etiquetados
data = pd.read_csv('training_data/documents.csv')

# Separar features y labels
X = data['text']
y = data['category']

# Dividir en train/test
X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.2)
```

### 2. Entrenar Modelo

```python
# ml-services/training/train_classifier.py
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.naive_bayes import MultinomialNB
import pickle

# Vectorizar
vectorizer = TfidfVectorizer()
X_train_vec = vectorizer.fit_transform(X_train)
X_test_vec = vectorizer.transform(X_test)

# Entrenar
classifier = MultinomialNB()
classifier.fit(X_train_vec, y_train)

# Guardar modelo
with open('models/document_classifier.pkl', 'wb') as f:
    pickle.dump((vectorizer, classifier), f)
```

### 3. Usar Modelo Entrenado

El modelo entrenado se carga automáticamente en `DocumentProcessor._load_classifier()`

## Modelos Pre-entrenados Disponibles

### Para NLP en Español

- **spaCy**: `python -m spacy download es_core_news_sm`
- **BERT Multilingüe**: `transformers` con modelos multilingües

### Para Clasificación de Texto

- **scikit-learn**: Ya incluido
- **TensorFlow/Keras**: Para redes neuronales
- **PyTorch**: Alternativa a TensorFlow

### Para OCR Mejorado

- **Tesseract OCR**: Mejor precisión que PyPDF2
- **Google Vision API**: OCR en la nube (requiere API key)
- **EasyOCR**: Alternativa open source

## Instalación de Dependencias Adicionales

### TensorFlow

```bash
docker-compose exec ml-api pip install tensorflow
```

### PyTorch

```bash
docker-compose exec ml-api pip install torch transformers
```

### Tesseract OCR

```dockerfile
# Actualizar Dockerfile de ml-services
RUN apt-get update && apt-get install -y \
    tesseract-ocr \
    tesseract-ocr-spa
```

Luego en Python:

```bash
pip install pytesseract
```

### spaCy

```bash
docker-compose exec ml-api pip install spacy
docker-compose exec ml-api python -m spacy download es_core_news_sm
```

## Ejemplo de Uso Avanzado

### Clasificación con Deep Learning

```python
from services.tensorflow_classifier import TensorFlowDocumentClassifier

classifier = TensorFlowDocumentClassifier()
category = classifier.classify(document_text)
```

### Extracción con BERT

```python
from services.pytorch_extractor import PyTorchResumeExtractor

extractor = PyTorchResumeExtractor()
entities = extractor.extract_entities(resume_text)
```

## Optimización de Modelos

### Caché de Resultados

Los resultados pueden ser cacheados para mejorar rendimiento:

```python
from functools import lru_cache

@lru_cache(maxsize=100)
def classify_document(text_hash, text):
    # Procesar solo si no está en caché
    pass
```

### Procesamiento Asíncrono

Usar Celery o Redis Queue para procesamiento asíncrono:

```python
from celery import Celery

app = Celery('ml_tasks')

@app.task
def process_resume_async(resume_id):
    # Procesar en segundo plano
    pass
```

## Monitoreo y Métricas

### Logging de Predicciones

```python
import logging

logger = logging.getLogger(__name__)

def classify_with_logging(text):
    result = classifier.classify(text)
    logger.info(f"Classification: {result}", extra={
        'text_length': len(text),
        'confidence': result['confidence']
    })
    return result
```

### Métricas de Precisión

```python
from sklearn.metrics import accuracy_score, classification_report

y_pred = classifier.predict(X_test_vec)
accuracy = accuracy_score(y_test, y_pred)
print(classification_report(y_test, y_pred))
```

