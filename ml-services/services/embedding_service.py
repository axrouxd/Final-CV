"""
Servicio para generar embeddings usando técnicas de NLP
"""
import logging
from typing import List, Dict, Any
import numpy as np
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.decomposition import TruncatedSVD

logger = logging.getLogger(__name__)


class EmbeddingService:
    """
    Servicio para generar embeddings de texto
    Usa TF-IDF + SVD para generar embeddings de 384 dimensiones (compatible con Sentence-BERT)
    """
    
    def __init__(self):
        self.vectorizer = TfidfVectorizer(
            max_features=5000,
            stop_words='english',
            ngram_range=(1, 2)
        )
        self.svd = TruncatedSVD(n_components=384, random_state=42)
        self._fitted = False
    
    def _fit_if_needed(self, texts: List[str]):
        """Ajustar modelos si es necesario"""
        if not self._fitted and texts:
            try:
                tfidf_matrix = self.vectorizer.fit_transform(texts)
                self.svd.fit(tfidf_matrix)
                self._fitted = True
            except Exception as e:
                logger.warning(f"Error ajustando modelos: {e}")
    
    def generate_embedding(self, text: str) -> List[float]:
        """
        Generar embedding de 384 dimensiones para un texto
        """
        try:
            # Normalizar texto
            text = text.lower().strip()
            
            # Si no hay texto suficiente, generar embedding vacío
            if len(text) < 10:
                return [0.0] * 384
            
            # Ajustar modelos si es necesario (usar el texto actual)
            if not self._fitted:
                self._fit_if_needed([text])
            
            # Vectorizar
            tfidf_matrix = self.vectorizer.transform([text])
            
            # Reducir dimensionalidad a 384
            embedding = self.svd.transform(tfidf_matrix)[0]
            
            # Normalizar a valores entre -1 y 1
            norm = np.linalg.norm(embedding)
            if norm > 0:
                embedding = embedding / norm
            
            return embedding.tolist()
        except Exception as e:
            logger.error(f"Error generando embedding: {e}")
            return [0.0] * 384
    
    def generate_embedding_batch(self, texts: List[str]) -> List[List[float]]:
        """
        Generar embeddings para múltiples textos
        """
        try:
            if not texts:
                return []
            
            # Ajustar modelos con todos los textos
            self._fit_if_needed(texts)
            
            # Generar embeddings
            embeddings = []
            for text in texts:
                embedding = self.generate_embedding(text)
                embeddings.append(embedding)
            
            return embeddings
        except Exception as e:
            logger.error(f"Error generando embeddings batch: {e}")
            return [[0.0] * 384] * len(texts)

