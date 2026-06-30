<p align="center">
    <picture>
        <source media="(prefers-color-scheme: dark)" srcset="https://www.yiiframework.com/image/design/logo/yii3_full_for_dark.svg">
        <source media="(prefers-color-scheme: light)" srcset="https://www.yiiframework.com/image/design/logo/yii3_full_for_light.svg">
        <img src="https://www.yiiframework.com/image/design/logo/yii3_full_for_light.svg" alt="Yii Framework" height="100">
    </picture>
    <h1 align="center">Yii 2 Advanced Application</h1>
    <h3 align="center">Multi-Package Architecture with AI, CRM, RAG Search & More</h3>
    <br>
</p>

---

## Features Overview

| Package | Description | Status |
|---------|-------------|--------|
| **Tenant** | Multi-tenancy with shared DB | Working |
| **Upload** | File upload (Local + S3) | Working |
| **Page** | CMS page management | Working |
| **CRM** | Contacts, Companies, Deals, Pipeline | Working |
| **Real-Time** | WebSocket server (Ratchet) | Working |
| **AI Agents** | OpenAI + Ollama integration | Working |
| **Face Detection** | PHP-OpenCV + Azure + Rekognition | Working |
| **RAG Chatbot** | Domain-specific chatbot | Working |
| **AI Chat** | General AI chat | Working |
| **Hybrid Search** | Vector + Fulltext search | Working |

---

## Quick Start

### Prerequisites

- PHP 8.2+
- MySQL 8.0+
- Composer
- Docker (optional)

### Installation

```bash
# Clone the repository
git clone <repository-url>
cd yii2

# Install PHP dependencies
composer update

# Initialize for development
php init --env=Development --overwrite=All

# Run migrations (from project root)
php yii migrate

# Start development server (from project root)
php yii serve --docroot=frontend/web --port=8080
# For backend: php yii serve --docroot=backend/web --port=8081
```

### Docker Installation (Recommended)

```bash
# Start all services
docker-compose up -d

# Access the application
# Frontend: http://localhost:20080
# Backend:  http://localhost:21080
# WebSocket: ws://localhost:20081
# Embedding Server: http://localhost:8080
```

---

## Package Details

### 1. Tenant Package (Multi-Tenancy)

Shared database multi-tenancy with `tenant_id` on every table.

```php
use packages\tenant\src\models\Tenant;
use packages\tenant\src\TenantContext;

// Get current tenant
$tenant = Yii::$app->get('tenantContext')->getTenant();

// Auto-filter by tenant
$contacts = Contact::find()->where(['tenant_id' => $tenant->id])->all();
```

**Console Commands:**
```bash
# Run from project root
php yii tenant/create --name="Company" --domain="company.example.com" --slug="company"
php yii tenant/list
```

---

### 2. Upload Package (File Storage)

Local and S3 storage with Flysystem.

```php
use packages\upload\src\services\StorageManager;
use packages\upload\src\services\UploadHandler;

// Upload file
$handler = Yii::$app->get('uploadHandler');
$media = $handler->upload($uploadedFile);

// Get URL
$url = $media->getUrl();

// Use S3
$storage = Yii::$app->get('storageManager')->disk('s3');
$storage->putContents('hello.txt', 'path/to/file.txt');
```

---

### 3. Page Package (CMS)

Page management with templates and blocks.

```php
use packages\page\src\services\PageService;

$service = new PageService();

// Create page
$page = $service->create([
    'title' => 'About Us',
    'slug' => 'about',
    'content' => '<p>We are awesome</p>',
    'status' => 'published',
]);

// Render with blocks
$html = $service->render($page);
```

---

### 4. CRM Package

Full CRM with contacts, companies, deals, and pipeline.

```php
use packages\crm\src\services\CrmService;

$crm = new CrmService();

// Create contact
$contact = $crm->createContact([
    'first_name' => 'John',
    'last_name' => 'Doe',
    'email' => 'john@example.com',
]);

// Create deal
$deal = $crm->createDeal([
    'title' => 'Big Deal',
    'amount' => 50000,
    'pipeline_id' => 1,
    'stage_id' => 1,
]);

// Get stats
$stats = $crm->getDashboardStats($tenantId);
```

**Routes:**
- `/crm/contact/index` - Contacts list
- `/crm/company/index` - Companies list
- `/crm/deal/index` - Deals list
- `/crm/dashboard/index` - Dashboard

---

### 5. Real-Time Package (WebSocket)

Ratchet-based WebSocket server.

```javascript
// Client-side JavaScript
const ws = new WebSocket('ws://localhost:20081');

ws.onopen = () => {
    ws.send(JSON.stringify({
        event: 'subscribe',
        channel: 'notifications'
    }));
};

ws.onmessage = (msg) => {
    const data = JSON.parse(msg.data);
    console.log(data);
};
```

**Console Command:**
```bash
# Run from project root
php yii rt/serve --host=0.0.0.0 --port=20081
```

---

### 6. AI Agents Package

Multi-provider AI integration (OpenAI + Ollama).

```php
use packages\ai\src\services\ConversationService;
use packages\ai\src\services\AiProviderFactory;

// Create provider
$provider = AiProviderFactory::create('openai', [
    'api_key' => $_ENV['OPENAI_API_KEY'],
    'model' => 'gpt-4',
]);

// Or use Ollama (local)
$provider = AiProviderFactory::create('ollama', [
    'base_url' => 'http://localhost:11434',
    'model' => 'llama3',
]);

// Chat
$response = $provider->chat([
    ['role' => 'system', 'content' => 'You are helpful.'],
    ['role' => 'user', 'content' => 'What is PHP?'],
]);
```

**Routes:**
- `/ai/agent/index` - List agents
- `/ai/agent/chat?id=1` - Chat with agent

---

### 7. Face Detection Package

Multiple detection backends.

```php
use packages\face\src\services\FaceDetectorFactory;
use packages\face\src\services\FaceMatcher;

// Create detector
$detector = FaceDetectorFactory::create('php-opencv');
// Or: 'azure', 'rekognition'

$matcher = new FaceMatcher($detector);

// Add face to collection
$face = $matcher->addFace($collectionId, $tenantId, 'John', '/path/to/image.jpg');

// Recognize face
$match = $matcher->findMatch($collectionId, '/path/to/test.jpg');
```

**Routes:**
- `/face/face/index` - Collections
- `/face/face/recognize?collectionId=1` - Recognition

---

### 8. RAG Chatbot Package

Domain-specific chatbot with document ingestion.

```php
use packages\rag\src\services\RagChatService;
use packages\rag\src\services\EmbeddingCreator;

// Create knowledge base
$kb = new KnowledgeBase();
$kb->name = 'Company Docs';
$kb->save();

// Add document
$doc = new Document();
$doc->knowledge_base_id = $kb->id;
$doc->title = 'Policy';
$doc->content = file_get_contents('policy.txt');
$doc->save();

// Process into embeddings
$creator = new EmbeddingCreator();
$creator->processDocument($doc);

// Chat with RAG
$service = new RagChatService(
    new EmbeddingService($provider),
    new VectorSearch(),
    $aiProvider
);

$chat = $service->createChat($tenantId, $kb->id);
$response = $service->sendMessage($chat, 'What is our refund policy?');
```

**Routes:**
- `/rag/rag/index` - Knowledge bases
- `/rag/rag/chat?kbId=1` - Chat with KB
- `/rag/search/index?q=query` - Search

---

### 9. AI Chat Package

General-purpose AI chat.

```php
use packages\aichat\src\services\AiChatService;

$service = new AiChatService($provider);

// Create session
$session = $service->createSession($tenantId, $userId);

// Send message
$response = $service->sendMessage($session, 'Hello!');
```

**Routes:**
- `/ai-chat/chat/index` - Chat sessions
- `/ai-chat/chat/chat?id=1` - Continue chat

---

## Hybrid Search System

### Architecture

```
┌─────────────────────────────────────────────────────────────────┐
│                     HYBRID SEARCH                                │
│                                                                  │
│  User Query ──────────────────────────────────────────────────┐  │
│       │                                                      │  │
│       ▼                                                      │  │
│  ┌─────────────────┐              ┌─────────────────┐       │  │
│  │ Vector Search   │              │ Fulltext Search │       │  │
│  │ (Semantic)      │              │ (Keywords)      │       │  │
│  │                 │              │                 │       │  │
│  │ Embed Query     │              │ MySQL FULLTEXT  │       │  │
│  │ Cosine Similarity│             │ Boolean Mode    │       │  │
│  └────────┬────────┘              └────────┬────────┘       │  │
│           │                                │                │  │
│           └──────────────┬─────────────────┘                │  │
│                          ▼                                  │  │
│                  Merge & Re-rank                            │  │
│               (60% vector + 40% fulltext)                   │  │
│                          │                                  │  │
│                          ▼                                  │  │
│                  Top N Results ◄────────────────────────────┘  │
└─────────────────────────────────────────────────────────────────┘
```

### Usage

```php
use packages\rag\src\services\HybridSearch;
use packages\rag\src\services\EmbeddingCreator;

// Initialize search
$search = new HybridSearch();

// Search (combines vector + fulltext)
$results = $search->search('What is PHP?', $tenantId);

// Get results
foreach ($results as $result) {
    echo $result['document_title'];
    echo $result['content'];
    echo "Score: " . $result['combined_score'];
    echo "Type: " . $result['type']; // 'vector', 'fulltext', or 'hybrid'
}

// Get RAG context for LLM
$context = $search->getRagContext('What is PHP?', $tenantId, 5);

// Reindex knowledge base
$creator = new EmbeddingCreator();
$creator->processKnowledgeBase($kb);
```

### Search API

```bash
# Web search
GET /rag/search/index?q=What+is+PHP

# API search (JSON)
GET /rag/search/api?q=What+is+PHP&limit=10

# Search suggestions
GET /rag/search/suggest?q=php

# Reindex knowledge base
GET /rag/search/reindex?kbId=1

# Search statistics
GET /rag/search/stats?kbId=1
```

### Local Embedding Providers

No external API required:

| Provider | Dimension | Quality | Speed |
|----------|-----------|---------|-------|
| `local-random-projection` | 256 | Good | Fast |
| `local-tfidf` | 256 | Good | Fast |
| `local-onnx` | 384 | Good | Fast |
| `local-server` | 384 | Best | Medium |

```php
use packages\rag\src\providers\EmbeddingProviderFactory;

// Auto-detect best provider
$provider = EmbeddingProviderFactory::create(
    EmbeddingProviderFactory::getRecommended()
);

// Or specify
$provider = EmbeddingProviderFactory::create('local-random-projection');
$embedding = $provider->embed('What is PHP?');
```

### Python Embedding Server (Best Quality)

```bash
# Start server
cd packages/rag-chatbot/embedding-server
pip install -r requirements.txt
python server.py

# Or Docker
docker-compose up embedding-server
```

```php
// Use server
$provider = EmbeddingProviderFactory::create('local-server');
$embedding = $provider->embed('What is PHP?');
```

---

## Testing

### Unit Tests (Codeception)

```bash
# Run from project root
# Run all unit tests
vendor/bin/codecept run common tests/unit

# Run specific test suite
vendor/bin/codecept run common tests/unit/tenant
vendor/bin/codecept run common tests/unit/crm
vendor/bin/codecept run common tests/unit/rag
vendor/bin/codecept run common tests/unit/embedding
```

### Functional Tests

```bash
# Run from project root
# Run functional tests
vendor/bin/codecept run frontend tests/functional
```

### Playwright Browser Tests

```bash
# Install Playwright
npm install

# Run all tests
npx playwright test

# Run specific test
npx playwright test homepage.spec.ts
npx playwright test auth.spec.ts
npx playwright test backend-modules.spec.ts
npx playwright test search.spec.ts

# Run with UI
npx playwright test --ui

# Run headed (see browser)
npx playwright test --headed
```

### All Tests

```bash
npm run test:all
```

---

## Console Commands

| Command | Description |
|---------|-------------|
| `php yii tenant/create` | Create a tenant (run from root) |
| `php yii tenant/list` | List all tenants (run from root) |
| `php yii tenant/delete` | Delete a tenant (run from root) |
| `php yii rt/serve` | Start WebSocket server (run from root) |
| `php yii migrate` | Run migrations (run from root) |

---

## Docker Services

| Service | Port | Description |
|---------|------|-------------|
| frontend | 20080 | Frontend web app |
| backend | 21080 | Backend admin panel |
| websocket | 20081 | WebSocket server |
| embedding-server | 8080 | Python embedding server |
| mysql | 3306 | MySQL database |

```bash
# Start all
docker-compose up -d

# Start specific
docker-compose up frontend backend

# View logs
docker-compose logs -f embedding-server
```

---

## Environment Variables

```env
# Database
DB_HOST=localhost
DB_NAME=yii2advanced
DB_USER=yii2advanced
DB_PASS=secret

# OpenAI (optional)
OPENAI_API_KEY=sk-...

# Azure Face API (optional)
AZURE_FACE_ENDPOINT=https://...
AZURE_FACE_API_KEY=...

# AWS Rekognition (optional)
AWS_ACCESS_KEY_ID=...
AWS_SECRET_ACCESS_KEY=...
AWS_REGION=us-east-1
```

---

## Directory Structure

```
yii2/
├── common/                    # Shared code
├── frontend/                  # Frontend app
├── backend/                   # Backend admin
├── console/                   # CLI commands
├── packages/                  # Custom packages
│   ├── tenant/               # Multi-tenancy
│   ├── upload/               # File upload
│   ├── page/                 # CMS
│   ├── crm/                  # CRM
│   ├── realtime/             # WebSocket
│   ├── ai-agents/            # AI agents
│   ├── face-detection/       # Face detection
│   ├── rag-chatbot/          # RAG chatbot
│   │   └── embedding-server/ # Python server
│   └── ai-chat/              # AI chat
├── tests/
│   └── playwright/           # Browser tests
└── vendor/                   # Dependencies
```

---

## Routes Summary

### Frontend
| Route | Description |
|-------|-------------|
| `/` | Homepage |
| `/site/login` | Login |
| `/site/signup` | Signup |
| `/page/page/index` | Pages |
| `/face/face/index` | Face collections |
| `/rag/rag/index` | Knowledge bases |
| `/rag/search/index` | Search |
| `/rag/rag/chat` | RAG chat |
| `/ai-chat/chat/index` | AI chat |

### Backend
| Route | Description |
|-------|-------------|
| `/tenant/tenant/index` | Manage tenants |
| `/upload/media/index` | Media library |
| `/page/page/index` | Manage pages |
| `/crm/contact/index` | Contacts |
| `/crm/company/index` | Companies |
| `/crm/deal/index` | Deals |
| `/crm/dashboard/index` | CRM dashboard |
| `/ai/agent/index` | AI agents |
| `/face/face/index` | Face collections |
| `/rag/rag/index` | Knowledge bases |
| `/rag/search/index` | Search |

---

## License

[![License](https://img.shields.io/badge/License-BSD--3--Clause-brightgreen.svg?style=for-the-badge&logo=opensourceinitiative&logoColor=white&labelColor=555555)](LICENSE.md)
