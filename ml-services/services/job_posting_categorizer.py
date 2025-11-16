"""
Categorizador de ofertas de trabajo usando ONET/ESCO
"""
import logging
from typing import Dict, Any, List
import re

logger = logging.getLogger(__name__)


class JobPostingCategorizer:
    """
    Categorizador básico de ofertas de trabajo
    Mapea títulos y habilidades a códigos ONET/ESCO simplificados
    """
    
    def __init__(self):
        # Mapeo simplificado de títulos a códigos ONET
        self.title_to_onet = {
            'desarrollador': '15-1132.00',
            'developer': '15-1132.00',
            'programador': '15-1132.00',
            'ingeniero': '15-1132.00',
            'engineer': '15-1132.00',
            'analista': '15-1121.00',
            'analyst': '15-1121.00',
            'arquitecto': '15-1133.00',
            'architect': '15-1133.00',
            'devops': '15-1152.00',
            'data scientist': '15-2041.00',
            'científico de datos': '15-2041.00',
            'diseñador': '15-1255.00',
            'designer': '15-1255.00',
            'frontend': '15-1132.00',
            'backend': '15-1132.00',
            'full stack': '15-1132.00',
        }
        
        # Mapeo simplificado a códigos ESCO
        self.title_to_esco = {
            'desarrollador': 'ISCO-2512',
            'developer': 'ISCO-2512',
            'programador': 'ISCO-2512',
            'ingeniero': 'ISCO-2151',
            'engineer': 'ISCO-2151',
            'analista': 'ISCO-2511',
            'analyst': 'ISCO-2511',
            'arquitecto': 'ISCO-2151',
            'architect': 'ISCO-2151',
            'devops': 'ISCO-2151',
            'data scientist': 'ISCO-2514',
            'científico de datos': 'ISCO-2514',
        }
    
    def categorize(self, title: str, description: str, skills: List[str]) -> Dict[str, str]:
        """
        Categorizar oferta de trabajo
        """
        title_lower = title.lower()
        description_lower = description.lower()
        combined_text = f"{title_lower} {description_lower} {' '.join(skills).lower()}"
        
        # Buscar código ONET
        onet_code = self._find_onet_code(title_lower, combined_text)
        
        # Buscar código ESCO
        esco_code = self._find_esco_code(title_lower, combined_text)
        
        return {
            'onet_code': onet_code,
            'esco_code': esco_code
        }
    
    def _find_onet_code(self, title: str, text: str) -> str:
        """Encontrar código ONET"""
        for keyword, code in self.title_to_onet.items():
            if keyword in title or keyword in text:
                return code
        return None
    
    def _find_esco_code(self, title: str, text: str) -> str:
        """Encontrar código ESCO"""
        for keyword, code in self.title_to_esco.items():
            if keyword in title or keyword in text:
                return code
        return None

