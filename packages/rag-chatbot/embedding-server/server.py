"""
FastAPI Embedding Server using sentence-transformers
Local embedding generation without external API calls

Install:
    pip install -r requirements.txt

Run:
    python server.py

Models:
    - all-MiniLM-L6-v2 (default, 384 dim, fast)
    - all-mpnet-base-v2 (768 dim, better quality)
    - paraphrase-multilingual-MiniLM-L12-v2 (384 dim, multilingual)
"""

from fastapi import FastAPI, HTTPException
from pydantic import BaseModel
from typing import List, Optional
import uvicorn
import numpy as np
from sentence_transformers import SentenceTransformer
import logging
import time

logging.basicConfig(level=logging.INFO)
logger = logging.getLogger(__name__)

app = FastAPI(
    title="Local Embedding Server",
    description="Local embedding generation using sentence-transformers",
    version="1.0.0"
)

# Global model cache
models = {}
current_model_name = None
current_model = None


class EmbedRequest(BaseModel):
    text: str
    model: Optional[str] = "all-MiniLM-L6-v2"


class BatchEmbedRequest(BaseModel):
    texts: List[str]
    model: Optional[str] = "all-MiniLM-L6-v2"


class EmbedResponse(BaseModel):
    embedding: List[float]
    model: str
    dimension: int
    processing_time_ms: float


class BatchEmbedResponse(BaseModel):
    embeddings: List[List[float]]
    model: str
    dimension: int
    count: int
    processing_time_ms: float


class HealthResponse(BaseModel):
    status: str
    model: str
    dimension: int
    models_available: List[str]


def load_model(model_name: str) -> SentenceTransformer:
    """Load or cache a sentence-transformers model"""
    global models
    
    if model_name not in models:
        logger.info(f"Loading model: {model_name}")
        models[model_name] = SentenceTransformer(model_name)
        logger.info(f"Model loaded: {model_name}")
    
    return models[model_name]


@app.on_event("startup")
async def startup_event():
    """Load default model on startup"""
    global current_model, current_model_name
    
    default_model = "all-MiniLM-L6-v2"
    logger.info(f"Loading default model: {default_model}")
    current_model = load_model(default_model)
    current_model_name = default_model
    logger.info("Server ready!")


@app.get("/")
async def root():
    """Root endpoint with server info"""
    return {
        "name": "Local Embedding Server",
        "version": "1.0.0",
        "status": "running",
        "current_model": current_model_name,
        "dimension": current_model.get_sentence_embedding_dimension(),
        "available_models": list(models.keys()),
        "endpoints": {
            "POST /embed": "Embed single text",
            "POST /embed/batch": "Embed multiple texts",
            "GET /health": "Health check",
            "GET /models": "List available models",
        }
    }


@app.get("/health", response_model=HealthResponse)
async def health():
    """Health check endpoint"""
    return HealthResponse(
        status="healthy",
        model=current_model_name,
        dimension=current_model.get_sentence_embedding_dimension(),
        models_available=list(models.keys())
    )


@app.post("/embed", response_model=EmbedResponse)
async def embed(request: EmbedRequest):
    """Generate embedding for a single text"""
    global current_model, current_model_name
    
    try:
        start_time = time.time()
        
        # Load model if different from current
        if request.model != current_model_name:
            current_model = load_model(request.model)
            current_model_name = request.model
        
        # Generate embedding
        embedding = current_model.encode(request.text)
        
        processing_time = (time.time() - start_time) * 1000
        
        return EmbedResponse(
            embedding=embedding.tolist(),
            model=current_model_name,
            dimension=len(embedding),
            processing_time_ms=round(processing_time, 2)
        )
    
    except Exception as e:
        logger.error(f"Embedding error: {str(e)}")
        raise HTTPException(status_code=500, detail=str(e))


@app.post("/embed/batch", response_model=BatchEmbedResponse)
async def embed_batch(request: BatchEmbedRequest):
    """Generate embeddings for multiple texts"""
    global current_model, current_model_name
    
    try:
        start_time = time.time()
        
        # Load model if different from current
        if request.model != current_model_name:
            current_model = load_model(request.model)
            current_model_name = request.model
        
        # Generate embeddings
        embeddings = current_model.encode(request.texts)
        
        processing_time = (time.time() - start_time) * 1000
        
        return BatchEmbedResponse(
            embeddings=embeddings.tolist(),
            model=current_model_name,
            dimension=embeddings.shape[1],
            count=len(request.texts),
            processing_time_ms=round(processing_time, 2)
        )
    
    except Exception as e:
        logger.error(f"Batch embedding error: {str(e)}")
        raise HTTPException(status_code=500, detail=str(e))


@app.get("/models")
async def list_models():
    """List available and loaded models"""
    return {
        "loaded_models": list(models.keys()),
        "recommended_models": {
            "all-MiniLM-L6-v2": {
                "dimension": 384,
                "description": "Fast, good quality, English",
                "size": "80MB"
            },
            "all-mpnet-base-v2": {
                "dimension": 768,
                "description": "Best quality, English",
                "size": "420MB"
            },
            "paraphrase-multilingual-MiniLM-L12-v2": {
                "dimension": 384,
                "description": "Multilingual, 50+ languages",
                "size": "470MB"
            }
        }
    }


@app.post("/models/load")
async def load_model_endpoint(model_name: str):
    """Pre-load a specific model"""
    try:
        load_model(model_name)
        return {
            "status": "loaded",
            "model": model_name,
            "dimension": models[model_name].get_sentence_embedding_dimension()
        }
    except Exception as e:
        raise HTTPException(status_code=500, detail=str(e))


if __name__ == "__main__":
    uvicorn.run(
        "server:app",
        host="0.0.0.0",
        port=8080,
        reload=True,
        workers=1
    )
