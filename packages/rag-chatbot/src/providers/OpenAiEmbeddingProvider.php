<?php

declare(strict_types=1);

namespace packages\rag\src\providers;

use OpenAI\OpenAI;
use packages\rag\src\interfaces\EmbeddingProviderInterface;

class OpenAiEmbeddingProvider implements EmbeddingProviderInterface
{
    private $client;

    private string $model;

    public function __construct( string $apiKey, string $model = 'text-embedding-3-small' )
    {
        $this->client = OpenAI::client( $apiKey );
        $this->model = $model;
    }

    public function embed( string $text ): array
    {
        $response = $this->client->embeddings()->create( [
            'model' => $this->model,
            'input' => $text,
        ] );

        return $response->data[0]->embedding;
    }

    public function embedBatch( array $texts ): array
    {
        $response = $this->client->embeddings()->create( [
            'model' => $this->model,
            'input' => $texts,
        ] );

        $embeddings = [];
        foreach ( $response->data as $item )
        {
            $embeddings[] = $item->embedding;
        }

        return $embeddings;
    }

    public function getDimension(): int
    {
        return match ( $this->model )
        {
            'text-embedding-3-small' => 1536,
            'text-embedding-3-large' => 3072,
            'text-embedding-ada-002' => 1536,
            default => 1536,
        };
    }

    public function getName(): string
    {
        return 'openai';
    }
}
