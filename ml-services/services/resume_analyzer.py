"""
Analizador de CVs contra ofertas de trabajo
Usa ML para calcular match scores y proporcionar recomendaciones
"""
import logging
from typing import Dict, Any, List
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.metrics.pairwise import cosine_similarity
import numpy as np

logger = logging.getLogger(__name__)


class ResumeAnalyzer:
    """
    Analizador de match entre CVs y ofertas de trabajo
    """
    
    def __init__(self):
        self.vectorizer = TfidfVectorizer(stop_words='english')
    
    def _calculate_skills_match(
        self,
        resume_skills: List[str],
        required_skills: List[str],
        preferred_skills: List[str] = None
    ) -> Dict[str, Any]:
        """
        Calcular match de habilidades
        """
        if not resume_skills or not required_skills:
            return {
                'score': 0.0,
                'matches': [],
                'missing': required_skills.copy() if required_skills else []
            }
        
        resume_skills_lower = [s.lower() for s in resume_skills]
        required_skills_lower = [s.lower() for s in required_skills]
        preferred_skills_lower = [s.lower() for s in (preferred_skills or [])]
        
        # Habilidades que coinciden (requeridas)
        matches = []
        missing = []
        
        for skill in required_skills_lower:
            # Buscar match parcial o exacto
            found = False
            for resume_skill in resume_skills_lower:
                if skill in resume_skill or resume_skill in skill:
                    matches.append(skill)
                    found = True
                    break
            if not found:
                missing.append(skill)
        
        # Calcular score: % de habilidades requeridas encontradas
        match_score = (len(matches) / len(required_skills)) * 100 if required_skills else 0
        
        # Bonus por habilidades preferidas
        preferred_matches = []
        if preferred_skills_lower:
            for skill in preferred_skills_lower:
                for resume_skill in resume_skills_lower:
                    if skill in resume_skill or resume_skill in skill:
                        preferred_matches.append(skill)
                        break
        
        # Ajustar score con habilidades preferidas (bonus de hasta 20 puntos)
        preferred_bonus = min(len(preferred_matches) * 5, 20)
        
        return {
            'score': min(match_score + preferred_bonus, 100.0),
            'matches': list(set(matches)),
            'missing': missing,
            'preferred_matches': list(set(preferred_matches))
        }
    
    def _calculate_experience_score(
        self,
        resume_experience: List[Dict],
        min_years: int = None
    ) -> float:
        """
        Calcular score de experiencia
        """
        if not resume_experience:
            return 0.0
        
        if min_years is None:
            # Si no hay mínimo requerido, cualquier experiencia es buena
            return min(len(resume_experience) * 20, 100.0)
        
        # Estimar años de experiencia basado en número de trabajos
        # Asumir promedio de 2 años por trabajo
        estimated_years = len(resume_experience) * 2
        
        if estimated_years >= min_years:
            return 100.0
        else:
            # Proporcional
            return (estimated_years / min_years) * 100.0
    
    def _calculate_education_score(
        self,
        resume_education: List[Dict],
        required_level: str = None
    ) -> float:
        """
        Calcular score de educación
        """
        if not required_level:
            return 50.0  # Neutral si no hay requerimiento
        
        if not resume_education:
            return 0.0
        
        # Niveles de educación (jerarquía)
        education_hierarchy = {
            'secundaria': 1,
            'técnico': 2,
            'universitario': 3,
            'bachelor': 3,
            'licenciatura': 3,
            'maestría': 4,
            'master': 4,
            'doctorado': 5,
            'phd': 5,
        }
        
        required_level_lower = required_level.lower()
        required_rank = education_hierarchy.get(required_level_lower, 3)
        
        # Buscar nivel más alto en el CV
        max_rank = 0
        for edu in resume_education:
            degree_text = edu.get('degree', '').lower()
            for level, rank in education_hierarchy.items():
                if level in degree_text:
                    max_rank = max(max_rank, rank)
                    break
        
        if max_rank >= required_rank:
            return 100.0
        elif max_rank > 0:
            return (max_rank / required_rank) * 100.0
        else:
            return 0.0
    
    def _calculate_text_similarity(
        self,
        resume_text: str,
        job_description: str
    ) -> float:
        """
        Calcular similitud semántica entre CV y descripción del trabajo
        """
        if not resume_text or not job_description:
            return 0.0
        
        try:
            # Combinar textos
            texts = [resume_text, job_description]
            
            # Vectorizar
            tfidf_matrix = self.vectorizer.fit_transform(texts)
            
            # Calcular similitud coseno
            similarity = cosine_similarity(tfidf_matrix[0:1], tfidf_matrix[1:2])[0][0]
            
            return float(similarity * 100)  # Convertir a porcentaje
        except Exception as e:
            logger.warning(f"Error calculando similitud de texto: {e}")
            return 0.0
    
    def _generate_recommendation(
        self,
        overall_score: float,
        strengths: List[str],
        weaknesses: List[str]
    ) -> str:
        """
        Generar recomendación basada en el análisis
        """
        if overall_score >= 80:
            return f"Excelente candidato. Puntuación: {overall_score:.1f}/100. Fortalezas principales: {', '.join(strengths[:3]) if strengths else 'N/A'}."
        elif overall_score >= 60:
            return f"Buen candidato con potencial. Puntuación: {overall_score:.1f}/100. Áreas de mejora: {', '.join(weaknesses[:2]) if weaknesses else 'N/A'}."
        elif overall_score >= 40:
            return f"Candidato con limitaciones. Puntuación: {overall_score:.1f}/100. Faltan habilidades clave: {', '.join(weaknesses[:3]) if weaknesses else 'N/A'}."
        else:
            return f"No recomendado. Puntuación: {overall_score:.1f}/100. No cumple con los requisitos principales."
    
    def analyze(
        self,
        resume_data: Dict[str, Any],
        job_posting: Dict[str, Any]
    ) -> Dict[str, Any]:
        """
        Analizar match completo entre CV y oferta
        """
        logger.info("Analizando match CV vs oferta")
        
        # Extraer datos
        resume_skills = resume_data.get('skills', [])
        resume_experience = resume_data.get('experience', [])
        resume_education = resume_data.get('education', [])
        resume_summary = resume_data.get('summary', '')
        
        required_skills = job_posting.get('required_skills', [])
        preferred_skills = job_posting.get('preferred_skills', [])
        min_experience_years = job_posting.get('min_experience_years')
        education_level = job_posting.get('education_level')
        job_description = job_posting.get('description', '')
        
        # Calcular scores individuales
        skills_match = self._calculate_skills_match(
            resume_skills, required_skills, preferred_skills
        )
        skills_score = skills_match['score']
        
        experience_score = self._calculate_experience_score(
            resume_experience, min_experience_years
        )
        
        education_score = self._calculate_education_score(
            resume_education, education_level
        )
        
        # Similitud de texto (peso menor)
        text_similarity = self._calculate_text_similarity(
            resume_summary, job_description
        )
        
        # Calcular score general (ponderado)
        # Habilidades: 50%, Experiencia: 30%, Educación: 15%, Texto: 5%
        overall_score = (
            skills_score * 0.5 +
            experience_score * 0.3 +
            education_score * 0.15 +
            text_similarity * 0.05
        )
        
        # Identificar fortalezas y debilidades
        strengths = []
        weaknesses = []
        
        if skills_score >= 70:
            strengths.append("Excelente match de habilidades")
        elif skills_score < 40:
            weaknesses.append("Faltan habilidades requeridas")
        
        if experience_score >= 70:
            strengths.append("Experiencia adecuada")
        elif experience_score < 40:
            weaknesses.append("Experiencia insuficiente")
        
        if education_score >= 70:
            strengths.append("Nivel educativo adecuado")
        elif education_score < 40:
            weaknesses.append("Nivel educativo por debajo del requerido")
        
        if skills_match['matches']:
            strengths.append(f"Habilidades destacadas: {', '.join(skills_match['matches'][:3])}")
        
        if skills_match['missing']:
            weaknesses.append(f"Habilidades faltantes: {', '.join(skills_match['missing'][:3])}")
        
        # Generar recomendación
        recommendation = self._generate_recommendation(
            overall_score, strengths, weaknesses
        )
        
        return {
            'overall_score': round(overall_score, 2),
            'skills_match_score': round(skills_score, 2),
            'experience_score': round(experience_score, 2),
            'education_score': round(education_score, 2),
            'skill_matches': skills_match['matches'],
            'missing_skills': skills_match['missing'],
            'strengths': strengths,
            'weaknesses': weaknesses,
            'recommendation': recommendation
        }

