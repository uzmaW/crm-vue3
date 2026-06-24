<?php

declare(strict_types=1);

namespace packages\rag\src\providers;

use Exception;
use GuzzleHttp\Client;
use packages\rag\src\interfaces\EmbeddingProviderInterface;

/**
 * Local Embedding Server provider
 * Connects to a local Python embedding server using sentence-transformers.
 *
 * Start the server:
 *   cd packages/rag-chatbot/embedding-server
 *   python server.py
 */
class LocalServerProvider implements EmbeddingProviderInterface
{
    private Client $client;

    private string $baseUrl;

    private string $model;

    private int $dimension;

    public function __construct(
        string $baseUrl = 'http://localhost:8080',
        string $model = 'all-MiniLM-L6-v2',
        int $dimension = 384
    ) {
        $this->client = new Client( [
            'base_uri' => $baseUrl,
            'timeout' => 30,
        ] );
        $this->baseUrl = $baseUrl;
        $this->model = $model;
        $this->dimension = $dimension;
    }

    /**
     * Generate embedding for a single text.
     */
    public function embed( string $text ): array
    {
        $response = $this->client->post( '/embed', [
            'json' => [
                'text' => $text,
                'model' => $this->model,
            ],
        ] );

        $data = json_decode( $response->getBody()->getContents(), true );
        return $data['embedding'] ?? [];
    }

    /**
     * Generate embeddings for multiple texts.
     */
    public function embedBatch( array $texts ): array
    {
        $response = $this->client->post( '/embed/batch', [
            'json' => [
                'texts' => $texts,
                'model' => $this->model,
            ],
        ] );

        $data = json_decode( $response->getBody()->getContents(), true );
        return $data['embeddings'] ?? [];
    }

    /**
     * Get embedding dimension.
     */
    public function getDimension(): int
    {
        return $this->dimension;
    }

    /**
     * Get provider name.
     */
    public function getName(): string
    {
        return 'local-server';
    }

    /**
     * Check if server is available.
     */
    public function isAvailable(): bool
    {
        try
        {
            $response = $this->client->get( '/health' );
            return $response->getStatusCode() === 200;
        } catch ( Exception )
        {
            return false;
        }
    }

    /**
     * Get server info.
     */
    public function getServerInfo(): array
    {
        try
        {
            $response = $this->client->get( '/' );
            return json_decode( $response->getBody()->getContents(), true );
        } catch ( Exception )
        {
            return ['status' => 'unavailable'];
        }
    }
}
