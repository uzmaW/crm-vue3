<?php

declare(strict_types=1);

namespace packages\rag\src\services;

use packages\rag\src\interfaces\EmbeddingProviderInterface;
use packages\rag\src\models\Chunk;

class EmbeddingService
{
    public function __construct(
        private readonly EmbeddingProviderInterface $provider
    ) {}

    /**
     * Generate and store embedding for a chunk.
     */
    public function embedChunk( Chunk $chunk ): bool
    {
        $embedding = $this->provider->embed( $chunk->content );
        $chunk->embedding = json_encode( $embedding );
        return $chunk->save();
    }

    /**
     * Generate embeddings for multiple chunks.
     */
    public function embedChunks( array $chunks ): int
    {
        $texts = array_map( fn ( Chunk $c ) => $c->content, $chunks );
        $embeddings = $this->provider->embedBatch( $texts );

        $embedded = 0;
        foreach ( $chunks as $index => $chunk )
        {
            if ( isset( $embeddings[$index] ) )
            {
                $chunk->embedding = json_encode( $embeddings[$index] );
                $chunk->save();
                $embedded++;
            }
        }

        return $embedded;
    }

    /**
     * Generate embedding for query text.
     */
    public function embedQuery( string $query ): array
    {
        return $this->provider->embed( $query );
    }

    public function getProviderName(): string
    {
        return $this->provider->getName();
    }
}
