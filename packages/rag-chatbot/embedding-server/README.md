# Local Embedding Server

Local embedding generation using sentence-transformers. No external API calls required.

## Quick Start

### Option 1: Direct Python

```bash
# Install dependencies
pip install -r requirements.txt

# Start server
python server.py
```

### Option 2: Docker

```bash
# Build and run
docker build -t embedding-server .
docker run -p 8080:8080 embedding-server
```

### Option 3: Docker Compose (with Yii2 app)

Already included in `docker-compose.yml`:

```bash
docker-compose up embedding-server
```

## API Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/` | Server info |
| GET | `/health` | Health check |
| POST | `/embed` | Embed single text |
| POST | `/embed/batch` | Embed multiple texts |
| GET | `/models` | List available models |
| POST | `/models/load` | Pre-load a model |

## Usage Examples

### Single Embedding

```bash
curl -X POST http://localhost:8080/embed \
  -H "Content-Type: application/json" \
  -d '{"text": "What is PHP?", "model": "all-MiniLM-L6-v2"}'
```

### Batch Embeddings

```bash
curl -X POST http://localhost:8080/embed/batch \
  -H "Content-Type: application/json" \
  -d '{"texts": ["Hello world", "How are you?"], "model": "all-MiniLM-L6-v2"}'
```

### PHP Usage

```php
$provider = new LocalServerProvider('http://localhost:8080');
$embedding = $provider->embed('What is PHP?');
```

## Available Models

| Model | Dimension | Size | Language |
|-------|-----------|------|----------|
| all-MiniLM-L6-v2 | 384 | 80MB | English |
| all-mpnet-base-v2 | 768 | 420MB | English |
| paraphrase-multilingual-MiniLM-L12-v2 | 384 | 470MB | Multilingual |

## Performance

- **First request**: ~2-5 seconds (model loading)
- **Subsequent requests**: ~10-50ms per text
- **Batch processing**: ~5-20ms per text
- **Memory usage**: ~200MB-1GB depending on model

## Configuration

Environment variables:

```bash
MODEL_NAME=all-MiniLM-L6-v2  # Default model
PORT=8080                     # Server port
HOST=0.0.0.0                 # Bind address
```
