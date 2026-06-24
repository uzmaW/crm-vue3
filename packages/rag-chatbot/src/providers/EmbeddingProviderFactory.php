<?php

declare(strict_types=1);

namespace packages\rag\src\providers;

use Exception;
use InvalidArgumentException;
use packages\rag\src\interfaces\EmbeddingProviderInterface;

/**
 * Factory for creating embedding providers
 * Supports local and remote providers.
 */
class EmbeddingProviderFactory
{
    /** @var array<string, EmbeddingProviderInterface> */
    private static array $instances = [];

    /**
     * Create an embedding provider.
     */
    public static function create( string $driver, array $config = [] ): EmbeddingProviderInterface
    {
        return self::$instances[$driver] ??= match ( $driver )
        {
            // Local providers (no API required)
            'local-tfidf' => new LocalTfidfProvider(
                $config['dimension'] ?? 256
            ),
            'local-random-projection' => new LocalRandomProjectionProvider(
                $config['dimension'] ?? 256,
                $config['seed'] ?? null
            ),
            'local-server' => new LocalServerProvider(
                $config['base_url'] ?? 'http://localhost:8080',
                $config['model'] ?? 'all-MiniLM-L6-v2',
                $config['dimension'] ?? 384
            ),
            'local-onnx' => new LocalOnnxProvider(
                $config['dimension'] ?? 384,
                $config['model_path'] ?? ''
            ),

            // Remote providers (API required)
            'openai' => new OpenAiEmbeddingProvider(
                $config['api_key'] ?? $_ENV['OPENAI_API_KEY'] ?? '',
                $config['model'] ?? 'text-embedding-3-small'
            ),

            default => throw new InvalidArgumentException(
                "Unknown embedding provider: {$driver}. " .
                "Available: local-tfidf, local-random-projection, local-server, local-onnx, openai"
            ),
        };
    }

    /**
     * Get available providers.
     */
    public static function getAvailable(): array
    {
        $available = [];

        // Local providers are always available
        $available['local-tfidf'] = [
            'name' => 'TF-IDF (Local)',
            'description' => 'Term Frequency-Inverse Document Frequency. Fast, no dependencies.',
            'dimension' => 256,
            'requires_api' => false,
        ];

        $available['local-random-projection'] = [
            'name' => 'Random Projection (Local)',
            'description' => 'Johnson-Lindenstrauss dimensionality reduction. Good quality.',
            'dimension' => 256,
            'requires_api' => false,
        ];

        $available['local-onnx'] = [
            'name' => 'Hash-based (Local)',
            'description' => 'Deterministic hash-based embeddings. Works offline.',
            'dimension' => 384,
            'requires_api' => false,
        ];

        // Check if local server is available
        try
        {
            $server = new LocalServerProvider();
            if ( $server->isAvailable() )
            {
                $available['local-server'] = [
                    'name' => 'Sentence-Transformers (Local Server)',
                    'description' => 'Best quality local embeddings. Requires Python server.',
                    'dimension' => 384,
                    'requires_api' => false,
                    'requires_server' => true,
                ];
            }
        } catch ( Exception )
        {
            // Server not available
        }

        // Check for OpenAI
        if ( !empty( $_ENV['OPENAI_API_KEY'] ) )
        {
            $available['openai'] = [
                'name' => 'OpenAI',
                'description' => 'OpenAI embeddings API. Requires API key.',
                'dimension' => 1536,
                'requires_api' => true,
            ];
        }

        return $available;
    }

    /**
     * Get recommended provider for RAG.
     */
    public static function getRecommended(): string
    {
        // Try local server first (best quality)
        try
        {
            $server = new LocalServerProvider();
            if ( $server->isAvailable() )
            {
                return 'local-server';
            }
        } catch ( Exception )
        {
        }

        // Fall back to local random projection
        return 'local-random-projection';
    }

    /**
     * Clear instance cache.
     */
    public static function clearCache(): void
    {
        self::$instances = [];
    }
}
