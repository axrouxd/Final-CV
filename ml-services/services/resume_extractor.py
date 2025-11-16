"""
Extractor de información de CVs usando ML/NLP
Extrae: nombre, email, teléfono, habilidades, experiencia, educación
"""
import logging
import io
import re
from typing import Dict, Any, List, Optional
import PyPDF2
from docx import Document
from collections import Counter

logger = logging.getLogger(__name__)


class ResumeExtractor:
    """
    Extractor de información estructurada de CVs
    """
    
    # Habilidades comunes en tecnología (expandir según necesidades)
    COMMON_SKILLS = [
        'python', 'javascript', 'java', 'react', 'node.js', 'laravel', 'php',
        'mysql', 'postgresql', 'mongodb', 'docker', 'kubernetes', 'aws',
        'git', 'linux', 'agile', 'scrum', 'tensorflow', 'pytorch',
        'machine learning', 'deep learning', 'nlp', 'ci/cd', 'api',
        'rest', 'graphql', 'vue.js', 'angular', 'typescript', 'sql',
        'html', 'css', 'sass', 'bootstrap', 'tailwind', 'express',
        'django', 'flask', 'spring', 'redis', 'elasticsearch'
    ]
    
    def __init__(self):
        pass
    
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
            try:
                return file_bytes.decode('utf-8')
            except:
                return ""
    
    def _extract_email(self, text: str) -> Optional[str]:
        """Extraer email"""
        email_pattern = r'\b[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Z|a-z]{2,}\b'
        emails = re.findall(email_pattern, text)
        return emails[0] if emails else None
    
    def _extract_phone(self, text: str) -> Optional[str]:
        """Extraer número de teléfono"""
        phone_patterns = [
            r'[\+]?[(]?[0-9]{1,4}[)]?[-\s\.]?[(]?[0-9]{1,4}[)]?[-\s\.]?[0-9]{1,9}',
            r'\d{3}[-.\s]?\d{3}[-.\s]?\d{4}',
        ]
        for pattern in phone_patterns:
            phones = re.findall(pattern, text)
            if phones:
                return phones[0]
        return None
    
    def _extract_name(self, text: str) -> str:
        """
        Intentar extraer nombre del candidato
        Generalmente está en las primeras líneas
        """
        lines = text.split('\n')[:10]
        for line in lines:
            line = line.strip()
            if len(line) > 3 and len(line) < 50:
                # Buscar patrones de nombre (mayúsculas, 2-4 palabras)
                words = line.split()
                if 2 <= len(words) <= 4:
                    if all(word[0].isupper() for word in words if word):
                        return line
        return "Candidato"
    
    def _extract_skills(self, text: str) -> List[str]:
        """
        Extraer habilidades del texto
        Busca habilidades comunes y también patrones como "Skills:", "Habilidades:"
        """
        text_lower = text.lower()
        found_skills = []
        
        # Buscar sección de habilidades
        skill_section_patterns = [
            r'skills?[:\s]+(.*?)(?:\n\n|\n[A-Z]|$)',
            r'habilidades?[:\s]+(.*?)(?:\n\n|\n[A-Z]|$)',
            r'competencia[s]?[:\s]+(.*?)(?:\n\n|\n[A-Z]|$)',
        ]
        
        skill_text = ""
        for pattern in skill_section_patterns:
            matches = re.findall(pattern, text_lower, re.IGNORECASE | re.DOTALL)
            if matches:
                skill_text = matches[0]
                break
        
        # Si no hay sección, buscar en todo el texto
        if not skill_text:
            skill_text = text_lower
        
        # Buscar habilidades comunes
        for skill in self.COMMON_SKILLS:
            if skill in skill_text:
                found_skills.append(skill.title())
        
        # También buscar palabras clave adicionales
        keywords = re.findall(r'\b[a-z]+\.[a-z]+\b', skill_text)  # node.js, etc.
        found_skills.extend([k.title() for k in keywords if k not in [s.lower() for s in found_skills]])
        
        return list(set(found_skills))[:20]  # Limitar a 20 habilidades
    
    def _extract_experience(self, text: str) -> List[Dict[str, Any]]:
        """
        Extraer experiencia laboral
        Busca patrones de fechas y títulos de trabajo
        """
        experience = []
        
        # Buscar sección de experiencia
        exp_patterns = [
            r'experience[:\s]+(.*?)(?:\n\n\n|education|educación|skills|$)',
            r'experiencia[:\s]+(.*?)(?:\n\n\n|educación|skills|habilidades|$)',
            r'trabajo[:\s]+(.*?)(?:\n\n\n|educación|skills|$)',
        ]
        
        exp_text = ""
        for pattern in exp_patterns:
            matches = re.findall(pattern, text, re.IGNORECASE | re.DOTALL)
            if matches:
                exp_text = matches[0]
                break
        
        if not exp_text:
            exp_text = text
        
        # Buscar patrones de fechas con títulos
        date_pattern = r'\d{4}|\d{1,2}[/-]\d{4}'
        lines = exp_text.split('\n')
        
        current_exp = {}
        for i, line in enumerate(lines):
            if re.search(date_pattern, line):
                # Posible entrada de experiencia
                words = line.split()
                if len(words) >= 3:
                    current_exp = {
                        'title': ' '.join(words[:3]),
                        'period': line.strip(),
                    }
                    if i + 1 < len(lines):
                        current_exp['description'] = lines[i + 1].strip()[:200]
                    experience.append(current_exp)
        
        return experience[:5]  # Limitar a 5 experiencias
    
    def _extract_education(self, text: str) -> List[Dict[str, Any]]:
        """
        Extraer educación
        """
        education = []
        
        # Buscar sección de educación
        edu_patterns = [
            r'education[:\s]+(.*?)(?:\n\n\n|experience|skills|$)',
            r'educación[:\s]+(.*?)(?:\n\n\n|experiencia|skills|habilidades|$)',
        ]
        
        edu_text = ""
        for pattern in edu_patterns:
            matches = re.findall(pattern, text, re.IGNORECASE | re.DOTALL)
            if matches:
                edu_text = matches[0]
                break
        
        if not edu_text:
            edu_text = text
        
        # Buscar títulos académicos
        degree_keywords = ['ingeniería', 'engineer', 'licenciatura', 'bachelor', 
                          'maestría', 'master', 'doctorado', 'phd', 'diploma']
        
        lines = edu_text.split('\n')
        for line in lines:
            if any(keyword in line.lower() for keyword in degree_keywords):
                education.append({
                    'degree': line.strip()[:100]
                })
        
        return education[:5]
    
    def _generate_summary(self, text: str) -> str:
        """Generar resumen del CV"""
        # Tomar primeras 3 líneas relevantes o primeros 200 caracteres
        lines = [line.strip() for line in text.split('\n')[:10] if line.strip()]
        summary = ' '.join(lines[:3])
        return summary[:300] if len(summary) > 300 else summary
    
    def _calculate_initial_score(self, skills: List[str], experience: List) -> float:
        """
        Calcular score inicial basado en completitud del CV
        """
        score = 50.0  # Base
        
        # Bonificación por habilidades
        if skills:
            score += min(len(skills) * 2, 30)
        
        # Bonificación por experiencia
        if experience:
            score += min(len(experience) * 5, 20)
        
        return min(score, 100.0)
    
    def extract(
        self,
        file_bytes: bytes,
        filename: str,
        mime_type: str
    ) -> Dict[str, Any]:
        """
        Extraer toda la información del CV
        """
        logger.info(f"Extrayendo información de CV: {filename}")
        
        # Extraer texto
        text = self._extract_text(file_bytes, mime_type)
        
        if not text or len(text.strip()) < 50:
            return {
                'extracted_data': {},
                'skills': [],
                'experience': [],
                'education': [],
                'summary': 'CV no procesable',
                'initial_score': 0.0
            }
        
        # Extraer información
        name = self._extract_name(text)
        email = self._extract_email(text) or ""
        phone = self._extract_phone(text) or ""
        skills = self._extract_skills(text)
        experience = self._extract_experience(text)
        education = self._extract_education(text)
        summary = self._generate_summary(text)
        
        # Calcular score inicial
        initial_score = self._calculate_initial_score(skills, experience)
        
        return {
            'extracted_data': {
                'name': name,
                'email': email,
                'phone': phone,
            },
            'skills': skills,
            'experience': experience,
            'education': education,
            'summary': summary,
            'initial_score': round(initial_score, 2)
        }

