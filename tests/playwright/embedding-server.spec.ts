import { test, expect } from '@playwright/test';

const EMBEDDING_SERVER_URL = 'http://localhost:8080';

test.describe('Embedding Server', () => {
  test('should be healthy', async ({ request }) => {
    const response = await request.get(`${EMBEDDING_SERVER_URL}/health`);
    expect(response.ok()).toBeTruthy();
    
    const data = await response.json();
    expect(data.status).toBe('healthy');
    expect(data.model).toBeTruthy();
    expect(data.dimension).toBeGreaterThan(0);
  });

  test('should return server info', async ({ request }) => {
    const response = await request.get(`${EMBEDDING_SERVER_URL}/`);
    expect(response.ok()).toBeTruthy();
    
    const data = await response.json();
    expect(data.name).toBe('Local Embedding Server');
    expect(data.status).toBe('running');
  });

  test('should generate single embedding', async ({ request }) => {
    const response = await request.post(`${EMBEDDING_SERVER_URL}/embed`, {
      data: {
        text: 'What is PHP programming language?',
        model: 'all-MiniLM-L6-v2',
      },
    });
    
    expect(response.ok()).toBeTruthy();
    
    const data = await response.json();
    expect(data.embedding).toBeTruthy();
    expect(Array.isArray(data.embedding)).toBeTruthy();
    expect(data.dimension).toBe(384);
    expect(data.processing_time_ms).toBeGreaterThan(0);
  });

  test('should generate batch embeddings', async ({ request }) => {
    const response = await request.post(`${EMBEDDING_SERVER_URL}/embed/batch`, {
      data: {
        texts: [
          'Hello world',
          'How are you?',
          'PHP is awesome',
        ],
        model: 'all-MiniLM-L6-v2',
      },
    });
    
    expect(response.ok()).toBeTruthy();
    
    const data = await response.json();
    expect(data.embeddings).toBeTruthy();
    expect(Array.isArray(data.embeddings)).toBeTruthy();
    expect(data.embeddings.length).toBe(3);
    expect(data.count).toBe(3);
  });

  test('should list available models', async ({ request }) => {
    const response = await request.get(`${EMBEDDING_SERVER_URL}/models`);
    expect(response.ok()).toBeTruthy();
    
    const data = await response.json();
    expect(data.loaded_models).toBeTruthy();
    expect(data.recommended_models).toBeTruthy();
  });
});
