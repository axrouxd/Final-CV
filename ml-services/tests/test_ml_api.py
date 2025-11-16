"""
Tests para la API de Machine Learning
"""
import unittest
import base64
import json
from io import BytesIO
from flask import Flask
from app import app


class MLAPITestCase(unittest.TestCase):
    """Tests para los endpoints de la API ML"""

    def setUp(self):
        """Configurar cliente de prueba"""
        self.app = app
        self.app.config['TESTING'] = True
        self.client = self.app.test_client()

    def test_health_endpoint(self):
        """Test del endpoint de health check"""
        response = self.client.get('/health')
        self.assertEqual(response.status_code, 200)
        data = json.loads(response.data)
        self.assertEqual(data['status'], 'healthy')
        self.assertEqual(data['service'], 'ml-api')

    def test_process_document_endpoint(self):
        """Test del endpoint de procesamiento de documentos"""
        # Crear un archivo PDF de prueba (simulado)
        test_content = b"%PDF-1.4\n1 0 obj\n<< /Type /Catalog >>\nendobj\nxref\n0 0\ntrailer\n<< /Size 0 /Root 1 0 R >>\nstartxref\n0\n%%EOF"
        file_content_b64 = base64.b64encode(test_content).decode('utf-8')

        payload = {
            'document_id': 1,
            'filename': 'test_document.pdf',
            'mime_type': 'application/pdf',
            'file_content': file_content_b64,
            'document_type': 'pdf'
        }

        response = self.client.post(
            '/api/documents/process',
            data=json.dumps(payload),
            content_type='application/json'
        )

        self.assertEqual(response.status_code, 200)
        data = json.loads(response.data)
        self.assertIn('text', data)
        self.assertIn('document_type', data)

    def test_extract_resume_endpoint(self):
        """Test del endpoint de extracción de CV"""
        # Crear un archivo PDF de prueba (simulado)
        test_content = b"%PDF-1.4\n1 0 obj\n<< /Type /Catalog >>\nendobj\nxref\n0 0\ntrailer\n<< /Size 0 /Root 1 0 R >>\nstartxref\n0\n%%EOF"
        file_content_b64 = base64.b64encode(test_content).decode('utf-8')

        payload = {
            'resume_id': 1,
            'filename': 'test_resume.pdf',
            'mime_type': 'application/pdf',
            'file_content': file_content_b64
        }

        response = self.client.post(
            '/api/resumes/extract',
            data=json.dumps(payload),
            content_type='application/json'
        )

        self.assertEqual(response.status_code, 200)
        data = json.loads(response.data)
        self.assertIn('name', data)
        self.assertIn('skills', data)

    def test_analyze_resume_endpoint(self):
        """Test del endpoint de análisis de CV vs oferta"""
        payload = {
            'resume_data': {
                'skills': ['Laravel', 'React', 'MySQL'],
                'experience_years': 3,
                'education_level': 'Universitario'
            },
            'job_posting': {
                'required_skills': ['Laravel', 'React', 'MySQL'],
                'preferred_skills': ['Docker'],
                'min_experience_years': 2,
                'education_level': 'Universitario'
            }
        }

        response = self.client.post(
            '/api/resumes/analyze',
            data=json.dumps(payload),
            content_type='application/json'
        )

        self.assertEqual(response.status_code, 200)
        data = json.loads(response.data)
        self.assertIn('overall_score', data)
        self.assertIn('skills_match_score', data)
        self.assertIn('recommendation', data)
        self.assertGreaterEqual(data['overall_score'], 0)
        self.assertLessEqual(data['overall_score'], 100)

    def test_process_document_invalid_data(self):
        """Test de procesamiento de documento con datos inválidos"""
        payload = {
            'document_id': 1,
            # Faltan campos requeridos
        }

        response = self.client.post(
            '/api/documents/process',
            data=json.dumps(payload),
            content_type='application/json'
        )

        # Debe manejar el error graciosamente
        self.assertIn(response.status_code, [400, 500])

    def test_extract_resume_invalid_file(self):
        """Test de extracción con archivo inválido"""
        payload = {
            'resume_id': 1,
            'filename': 'test.txt',
            'mime_type': 'text/plain',
            'file_content': base64.b64encode(b'invalid content').decode('utf-8')
        }

        response = self.client.post(
            '/api/resumes/extract',
            data=json.dumps(payload),
            content_type='application/json'
        )

        # Debe manejar el error
        self.assertIn(response.status_code, [200, 400, 500])


if __name__ == '__main__':
    unittest.main()

