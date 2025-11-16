"""
Tests para los servicios ML (ResumeExtractor, ResumeAnalyzer, DocumentProcessor)
"""
import unittest
import base64
from services.resume_extractor import ResumeExtractor
from services.resume_analyzer import ResumeAnalyzer
from services.document_processor import DocumentProcessor


class ResumeExtractorTestCase(unittest.TestCase):
    """Tests para ResumeExtractor"""

    def setUp(self):
        self.extractor = ResumeExtractor()

    def test_extract_from_text(self):
        """Test de extracción de información desde texto"""
        text = """
        Juan Pérez
        Email: juan.perez@example.com
        Teléfono: 987654321
        
        Habilidades: Laravel, React, MySQL, Docker
        
        Experiencia:
        - Desarrollador Full Stack en Empresa XYZ (2020-2023)
        - Desarrollador Junior en Empresa ABC (2018-2020)
        
        Educación:
        - Ingeniería de Sistemas, Universidad Nacional (2014-2018)
        """
        
        result = self.extractor.extract(
            file_bytes=text.encode('utf-8'),
            filename='test.txt',
            mime_type='text/plain'
        )
        
        self.assertIn('name', result)
        self.assertIn('email', result)
        self.assertIn('skills', result)
        self.assertIsInstance(result['skills'], list)

    def test_extract_skills(self):
        """Test de extracción de habilidades"""
        text = "Tengo experiencia en Laravel, React, MySQL y Docker"
        result = self.extractor.extract(
            file_bytes=text.encode('utf-8'),
            filename='test.txt',
            mime_type='text/plain'
        )
        
        self.assertIn('skills', result)
        self.assertGreater(len(result['skills']), 0)


class ResumeAnalyzerTestCase(unittest.TestCase):
    """Tests para ResumeAnalyzer"""

    def setUp(self):
        self.analyzer = ResumeAnalyzer()

    def test_analyze_perfect_match(self):
        """Test de análisis con match perfecto"""
        resume_data = {
            'skills': ['Laravel', 'React', 'MySQL'],
            'experience_years': 5,
            'education_level': 'Universitario'
        }
        
        job_posting = {
            'required_skills': ['Laravel', 'React', 'MySQL'],
            'preferred_skills': ['Docker'],
            'min_experience_years': 3,
            'education_level': 'Universitario'
        }
        
        result = self.analyzer.analyze(
            resume_data=resume_data,
            job_posting=job_posting
        )
        
        self.assertIn('overall_score', result)
        self.assertIn('skills_match_score', result)
        self.assertGreater(result['overall_score'], 70)  # Match alto

    def test_analyze_partial_match(self):
        """Test de análisis con match parcial"""
        resume_data = {
            'skills': ['Laravel', 'React'],
            'experience_years': 2,
            'education_level': 'Técnico'
        }
        
        job_posting = {
            'required_skills': ['Laravel', 'React', 'MySQL', 'Docker'],
            'preferred_skills': [],
            'min_experience_years': 3,
            'education_level': 'Universitario'
        }
        
        result = self.analyzer.analyze(
            resume_data=resume_data,
            job_posting=job_posting
        )
        
        self.assertIn('overall_score', result)
        self.assertIn('missing_skills', result)
        self.assertGreater(len(result['missing_skills']), 0)

    def test_analyze_no_match(self):
        """Test de análisis sin match"""
        resume_data = {
            'skills': ['Python', 'Django'],
            'experience_years': 1,
            'education_level': 'Secundaria'
        }
        
        job_posting = {
            'required_skills': ['Laravel', 'React', 'MySQL'],
            'preferred_skills': [],
            'min_experience_years': 5,
            'education_level': 'Universitario'
        }
        
        result = self.analyzer.analyze(
            resume_data=resume_data,
            job_posting=job_posting
        )
        
        self.assertIn('overall_score', result)
        self.assertLess(result['overall_score'], 50)  # Match bajo


class DocumentProcessorTestCase(unittest.TestCase):
    """Tests para DocumentProcessor"""

    def setUp(self):
        self.processor = DocumentProcessor()

    def test_process_text_document(self):
        """Test de procesamiento de documento de texto"""
        text_content = b"Este es un documento de prueba para clasificación."
        
        result = self.processor.process(
            file_bytes=text_content,
            filename='test.txt',
            mime_type='text/plain',
            document_type=None
        )
        
        self.assertIn('text', result)
        self.assertIn('document_type', result)
        self.assertIsInstance(result['text'], str)

    def test_classify_document(self):
        """Test de clasificación de documento"""
        text_content = b"DNI: 12345678\nNombre: Juan Pérez\nDirección: Lima, Perú"
        
        result = self.processor.process(
            file_bytes=text_content,
            filename='dni.pdf',
            mime_type='application/pdf',
            document_type=None
        )
        
        self.assertIn('document_type', result)


if __name__ == '__main__':
    unittest.main()
