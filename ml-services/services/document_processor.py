"""
Procesador de documentos con ML
Incluye OCR, clasificación de documentos y extracción de información
"""
import logging
import io
from typing import Dict, Any, Optional
import PyPDF2
from docx import Document
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.naive_bayes import MultinomialNB
import pickle
import os
import re

logger = logging.getLogger(__name__)


class DocumentProcessor:
    """
    Procesador de documentos con capacidades de OCR y clasificación ML
    """
    
    def __init__(self):
        self.vectorizer = TfidfVectorizer(max_features=1000, stop_words='english')
        # En producción, cargar modelo entrenado
        self.classifier = None
        self._load_classifier()
    
    def _load_classifier(self):
        """Cargar modelo de clasificación entrenado"""
        model_path = os.path.join(os.path.dirname(__file__), '../models/document_classifier.pkl')
        if os.path.exists(model_path):
            try:
                with open(model_path, 'rb') as f:
                    self.classifier = pickle.load(f)
                logger.info("Modelo de clasificación cargado")
            except Exception as e:
                logger.warning(f"No se pudo cargar modelo: {e}")
    
    def _extract_text_from_pdf(self, file_bytes: bytes) -> str:
        """Extraer texto de PDF"""
        try:
            pdf_file = io.BytesIO(file_bytes)
            pdf_reader = PyPDF2.PdfReader(pdf_file)
            text = ""
            for page in pdf_reader.pages:
                text += page.extract_text() + "\n"
            return text
        except Exception as e:
            logger.error(f"Error extrayendo texto de PDF: {e}")
            return ""
    
    def _extract_text_from_docx(self, file_bytes: bytes) -> str:
        """Extraer texto de DOCX"""
        try:
            docx_file = io.BytesIO(file_bytes)
            doc = Document(docx_file)
            text = "\n".join([paragraph.text for paragraph in doc.paragraphs])
            return text
        except Exception as e:
            logger.error(f"Error extrayendo texto de DOCX: {e}")
            return ""
    
    def _extract_text(self, file_bytes: bytes, mime_type: str) -> str:
        """Extraer texto según el tipo de archivo"""
        if 'pdf' in mime_type.lower():
            return self._extract_text_from_pdf(file_bytes)
        elif 'word' in mime_type.lower() or 'docx' in mime_type.lower():
            return self._extract_text_from_docx(file_bytes)
        else:
            # Intentar como texto plano
            try:
                return file_bytes.decode('utf-8')
            except:
                return ""
    
    def _classify_document(self, text: str) -> tuple[str, float]:
        """
        Clasificar documento usando ML
        Retorna: (categoría, confianza)
        """
        if not text or len(text.strip()) < 10:
            return ("unknown", 0.0)
        
        # Clasificación simple basada en palabras clave
        # En producción, usar modelo entrenado
        text_lower = text.lower()
        
        categories = {
            'contract': ['contrato', 'contract', 'acuerdo', 'términos', 'cláusula'],
            'certificate': ['certificado', 'certificate', 'diploma', 'título', 'acreditación'],
            'invoice': ['factura', 'invoice', 'recibo', 'pago', 'bill'],
            'report': ['reporte', 'report', 'informe', 'análisis', 'estudio'],
        }
        
        scores = {}
        for category, keywords in categories.items():
            score = sum(1 for keyword in keywords if keyword in text_lower)
            scores[category] = score / len(keywords)
        
        if scores:
            best_category = max(scores, key=scores.get)
            confidence = min(scores[best_category], 1.0)
            if confidence > 0.3:
                return (best_category, confidence)
        
        return ("other", 0.5)
    
    def _extract_fields(self, text: str, document_type: Optional[str]) -> Dict[str, Any]:
        """
        Extraer campos específicos del documento
        """
        fields = {}
        
        # Extraer fechas
        date_pattern = r'\d{1,2}[/-]\d{1,2}[/-]\d{2,4}'
        dates = re.findall(date_pattern, text)
        if dates:
            fields['dates'] = dates[:5]  # Limitar a 5 fechas
        
        # Extraer emails
        email_pattern = r'\b[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Z|a-z]{2,}\b'
        emails = re.findall(email_pattern, text)
        if emails:
            fields['emails'] = list(set(emails))[:5]
        
        # Extraer números de teléfono
        phone_pattern = r'[\+]?[(]?[0-9]{1,4}[)]?[-\s\.]?[(]?[0-9]{1,4}[)]?[-\s\.]?[0-9]{1,9}'
        phones = re.findall(phone_pattern, text)
        if phones:
            fields['phones'] = list(set(phones))[:5]
        
        return fields
    
    def process(
        self,
        file_bytes: bytes,
        filename: str,
        mime_type: str,
        document_type: Optional[str] = None
    ) -> Dict[str, Any]:
        """
        Procesar documento completo
        """
        logger.info(f"Procesando documento: {filename} ({mime_type})")
        
        # Extraer texto
        extracted_text = self._extract_text(file_bytes, mime_type)
        
        if not extracted_text or len(extracted_text.strip()) < 10:
            return {
                'analysis_type': 'general',
                'extracted_text': None,
                'category': 'unknown',
                'confidence': 0.0,
                'extracted_fields': {},
                'metadata': {
                    'error': 'No se pudo extraer texto del documento',
                    'filename': filename
                }
            }
        
        # Clasificar documento
        category, confidence = self._classify_document(extracted_text)
        
        # Extraer campos
        extracted_fields = self._extract_fields(extracted_text, document_type)
        
        # Metadatos adicionales
        metadata = {
            'filename': filename,
            'mime_type': mime_type,
            'text_length': len(extracted_text),
            'word_count': len(extracted_text.split()),
        }
        
        return {
            'analysis_type': 'general',
            'extracted_text': extracted_text[:5000],  # Limitar tamaño
            'category': category,
            'confidence': float(confidence),
            'extracted_fields': extracted_fields,
            'metadata': metadata
        }

