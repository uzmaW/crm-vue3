<?php

declare(strict_types=1);

namespace packages\rag\src\interfaces;

interface EmbeddingProviderInterface
{
    /**
     * Generate embedding vector for text.
     */
    public function embed( string $text ): array;

    /**
     * Generate embeddings for multiple texts.
     */
    public function embedBatch( array $texts ): array;

    /**
     * Get embedding dimension.
     */
    public function getDimension(): int;

    /**
     * Get provider name.
     */
    public function getName(): string;
}
