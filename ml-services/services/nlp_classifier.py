"""
Clasificador NLP para ofertas de trabajo
Extrae nivel, soft skills y otras características
"""
import logging
from typing import Dict, Any, List
import re

logger = logging.getLogger(__name__)


class NLPClassifier:
    """
    Clasificador para extraer información de ofertas de trabajo usando NLP básico
    """
    
    def __init__(self):
        # Patrones para detectar nivel
        self.nivel_patterns = {
            'senior': [
                r'\bsenior\b', r'\bsr\.\b', r'\bexperto\b', r'\blead\b',
                r'\bprincipal\b', r'\barchitect\b', r'\b5\+\s*años\b',
                r'\b10\+\s*años\b', r'\bexperiencia\s+avanzada\b'
            ],
            'mid': [
                r'\bmid\b', r'\bintermedio\b', r'\b3-5\s*años\b',
                r'\b2-4\s*años\b', r'\bexperiencia\s+media\b'
            ],
            'junior': [
                r'\bjunior\b', r'\bjr\.\b', r'\binicial\b', r'\bentry\b',
                r'\b0-2\s*años\b', r'\b1-3\s*años\b', r'\bprincipiante\b'
            ]
        }
        
        # Patrones para soft skills
        self.soft_skills_patterns = {
            'comunicación': [r'\bcomunicaci[oó]n\b', r'\bcomunicar\b', r'\bpresentaci[oó]n\b'],
            'trabajo en equipo': [r'\btrabajo\s+en\s+equipo\b', r'\bcolaboraci[oó]n\b', r'\bteamwork\b'],
            'liderazgo': [r'\bliderazgo\b', r'\bl[íi]der\b', r'\bmanagement\b', r'\bdirigir\b'],
            'adaptabilidad': [r'\badaptabilidad\b', r'\bflexibilidad\b', r'\badaptaci[oó]n\b'],
            'creatividad': [r'\bcreatividad\b', r'\bcreativo\b', r'\binnovaci[oó]n\b'],
            'resolución de problemas': [
                r'\bresoluci[oó]n\s+de\s+problemas\b', r'\bproblem\s+solving\b',
                r'\ban[áa]lisis\b', r'\bdebugging\b'
            ],
            'empatía': [r'\bempat[íi]a\b', r'\bcomprensi[oó]n\b'],
            'proactividad': [r'\bproactividad\b', r'\bproactivo\b', r'\bautonom[íi]a\b']
        }
    
    def classify(self, text: str, candidate_labels: List[str] = None) -> Dict[str, Any]:
        """
        Clasificar texto y extraer información
        """
        text_lower = text.lower()
        
        # Extraer nivel
        nivel = self._extract_nivel(text_lower)
        
        # Extraer soft skills
        soft_skills = self._extract_soft_skills(text_lower)
        
        # Calcular scores para las labels candidatas
        labels = candidate_labels or []
        scores = []
        detected_labels = []
        
        for label in labels:
            score = self._calculate_label_score(text_lower, label)
            if score > 0.3:  # Umbral mínimo
                scores.append(score)
                detected_labels.append(label)
        
        return {
            'labels': detected_labels,
            'scores': scores,
            'nivel': nivel,
            'soft_skills': soft_skills
        }
    
    def _extract_nivel(self, text: str) -> str:
        """Extraer nivel de experiencia"""
        scores = {'senior': 0, 'mid': 0, 'junior': 0}
        
        for nivel, patterns in self.nivel_patterns.items():
            for pattern in patterns:
                matches = len(re.findall(pattern, text, re.IGNORECASE))
                scores[nivel] += matches
        
        # Retornar el nivel con mayor score
        if max(scores.values()) > 0:
            return max(scores, key=scores.get)
        return None
    
    def _extract_soft_skills(self, text: str) -> List[str]:
        """Extraer soft skills mencionadas"""
        detected_skills = []
        
        for skill, patterns in self.soft_skills_patterns.items():
            for pattern in patterns:
                if re.search(pattern, text, re.IGNORECASE):
                    if skill not in detected_skills:
                        detected_skills.append(skill)
                    break
        
        return detected_skills
    
    def _calculate_label_score(self, text: str, label: str) -> float:
        """Calcular score para una label específica"""
        label_lower = label.lower()
        
        # Buscar coincidencias exactas
        exact_matches = len(re.findall(rf'\b{re.escape(label_lower)}\b', text))
        
        # Buscar coincidencias parciales
        partial_matches = len(re.findall(label_lower, text))
        
        # Calcular score (0-1)
        score = min(1.0, (exact_matches * 0.5 + partial_matches * 0.1) / 10)
        
        return score

