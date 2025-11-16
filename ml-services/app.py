from flask import Flask, request, jsonify
from flask_cors import CORS
import base64
import os
import logging
from services.document_processor import DocumentProcessor
from services.resume_extractor import ResumeExtractor
from services.resume_analyzer import ResumeAnalyzer
from services.embedding_service import EmbeddingService
from services.nlp_classifier import NLPClassifier
from services.job_posting_categorizer import JobPostingCategorizer

app = Flask(__name__)
CORS(app)

logging.basicConfig(level=logging.INFO)
logger = logging.getLogger(__name__)

# Inicializar servicios ML
document_processor = DocumentProcessor()
resume_extractor = ResumeExtractor()
resume_analyzer = ResumeAnalyzer()
embedding_service = EmbeddingService()
nlp_classifier = NLPClassifier()
job_categorizer = JobPostingCategorizer()


@app.route('/health', methods=['GET'])
def health():
    """Endpoint de salud"""
    return jsonify({'status': 'healthy', 'service': 'ml-api'}), 200


@app.route('/api/documents/process', methods=['POST'])
def process_document():
    """
    Procesar un documento (OCR, clasificación, extracción)
    """
    try:
        data = request.json
        document_id = data.get('document_id')
        filename = data.get('filename')
        mime_type = data.get('mime_type')
        file_content = data.get('file_content')  # base64
        document_type = data.get('document_type')

        logger.info(f"Procesando documento {document_id}: {filename}")

        # Decodificar archivo
        file_bytes = base64.b64decode(file_content)

        # Procesar documento
        result = document_processor.process(
            file_bytes=file_bytes,
            filename=filename,
            mime_type=mime_type,
            document_type=document_type
        )

        return jsonify(result), 200

    except Exception as e:
        logger.error(f"Error procesando documento: {str(e)}", exc_info=True)
        return jsonify({
            'error': 'Error procesando documento',
            'message': str(e)
        }), 500


@app.route('/api/resumes/extract', methods=['POST'])
def extract_resume():
    """
    Extraer información de un CV (datos personales, habilidades, experiencia, educación)
    """
    try:
        data = request.json
        resume_id = data.get('resume_id')
        filename = data.get('filename')
        mime_type = data.get('mime_type')
        file_content = data.get('file_content')  # base64

        logger.info(f"Extrayendo información de CV {resume_id}: {filename}")

        # Decodificar archivo
        file_bytes = base64.b64decode(file_content)

        # Extraer información del CV
        result = resume_extractor.extract(
            file_bytes=file_bytes,
            filename=filename,
            mime_type=mime_type
        )

        return jsonify(result), 200

    except Exception as e:
        logger.error(f"Error extrayendo CV: {str(e)}", exc_info=True)
        return jsonify({
            'error': 'Error extrayendo información del CV',
            'message': str(e)
        }), 500


@app.route('/api/resumes/analyze', methods=['POST'])
def analyze_resume():
    """
    Analizar un CV contra una oferta de trabajo
    Calcula scores de match y proporciona recomendaciones
    """
    try:
        data = request.json
        resume_data = data.get('resume_data', {})
        job_posting = data.get('job_posting', {})

        logger.info("Analizando match CV vs oferta de trabajo")

        # Analizar match
        result = resume_analyzer.analyze(
            resume_data=resume_data,
            job_posting=job_posting
        )

        return jsonify(result), 200

    except Exception as e:
        logger.error(f"Error analizando CV: {str(e)}", exc_info=True)
        return jsonify({
            'error': 'Error analizando CV',
            'message': str(e)
        }), 500


@app.route('/nlp/classify', methods=['POST'])
def nlp_classify():
    """
    Clasificar texto usando NLP
    Extrae nivel, soft skills y otras características
    """
    try:
        data = request.json
        text = data.get('text', '')
        candidate_labels = data.get('candidate_labels', [])

        logger.info("Clasificando texto con NLP")

        # Clasificar
        result = nlp_classifier.classify(text, candidate_labels)

        return jsonify(result), 200

    except Exception as e:
        logger.error(f"Error en clasificación NLP: {str(e)}", exc_info=True)
        return jsonify({
            'error': 'Error en clasificación NLP',
            'message': str(e)
        }), 500


@app.route('/embeddings/generate', methods=['POST'])
def generate_embedding():
    """
    Generar embedding de texto
    Retorna un vector de 384 dimensiones
    """
    try:
        data = request.json
        text = data.get('text', '')
        model = data.get('model', 'sentence-transformers/all-MiniLM-L6-v2')

        logger.info(f"Generando embedding con modelo: {model}")

        # Generar embedding
        embedding = embedding_service.generate_embedding(text)

        return jsonify({
            'embedding': embedding,
            'model': model,
            'version': '1.0',
            'dimensions': len(embedding)
        }), 200

    except Exception as e:
        logger.error(f"Error generando embedding: {str(e)}", exc_info=True)
        return jsonify({
            'error': 'Error generando embedding',
            'message': str(e)
        }), 500


@app.route('/categorize', methods=['POST'])
def categorize_job_posting():
    """
    Categorizar oferta de trabajo usando ONET/ESCO
    """
    try:
        data = request.json
        title = data.get('title', '')
        description = data.get('description', '')
        skills = data.get('skills', [])

        logger.info(f"Categorizando oferta: {title}")

        # Categorizar
        result = job_categorizer.categorize(title, description, skills)

        return jsonify(result), 200

    except Exception as e:
        logger.error(f"Error categorizando oferta: {str(e)}", exc_info=True)
        return jsonify({
            'error': 'Error categorizando oferta',
            'message': str(e)
        }), 500


if __name__ == '__main__':
    port = int(os.environ.get('PORT', 5000))
    app.run(host='0.0.0.0', port=port, debug=False)

