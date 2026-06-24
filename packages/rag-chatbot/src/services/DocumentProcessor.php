<?php

declare(strict_types=1);

namespace packages\rag\src\services;

use packages\rag\src\models\Chunk;
use packages\rag\src\models\Document;

class DocumentProcessor
{
    private int $chunkSize;

    private int $chunkOverlap;

    public function __construct( int $chunkSize = 500, int $chunkOverlap = 50 )
    {
        $this->chunkSize = $chunkSize;
        $this->chunkOverlap = $chunkOverlap;
    }

    /**
     * Process a document: split into chunks and store.
     */
    public function process( Document $document ): array
    {
        $content = $document->content;
        if ( empty( $content ) )
        {
            return [];
        }

        $chunks = $this->splitIntoChunks( $content );
        $storedChunks = [];

        foreach ( $chunks as $index => $chunkContent )
        {
            $chunk = new Chunk();
            $chunk->document_id = $document->id;
            $chunk->tenant_id = $document->tenant_id;
            $chunk->content = $chunkContent;
            $chunk->chunk_index = $index;
            $chunk->token_count = $this->estimateTokens( $chunkContent );

            if ( $chunk->save() )
            {
                $storedChunks[] = $chunk;
            }
        }

        // Update document chunk count
        $document->chunk_count = count( $storedChunks );
        $document->status = 'processed';
        $document->save();

        return $storedChunks;
    }

    /**
     * Split text into overlapping chunks.
     */
    public function splitIntoChunks( string $text ): array
    {
        $sentences = preg_split( '/(?<=[.!?])\s+/', $text, -1, PREG_SPLIT_NO_EMPTY );
        $chunks = [];
        $currentChunk = '';
        $currentLength = 0;

        foreach ( $sentences as $sentence )
        {
            $sentenceLength = str_word_count( $sentence );

            if ( $currentLength + $sentenceLength > $this->chunkSize && !empty( $currentChunk ) )
            {
                $chunks[] = trim( $currentChunk );

                // Add overlap
                $overlapWords = explode( ' ', $currentChunk );
                $overlapCount = min( count( $overlapWords ), $this->chunkOverlap );
                $currentChunk = implode( ' ', array_slice( $overlapWords, -$overlapCount ) ) . ' ' . $sentence;
                $currentLength = $overlapCount + $sentenceLength;
            } else
            {
                $currentChunk .= ( $currentChunk ? ' ' : '' ) . $sentence;
                $currentLength += $sentenceLength;
            }
        }

        if ( !empty( trim( $currentChunk ) ) )
        {
            $chunks[] = trim( $currentChunk );
        }

        return $chunks;
    }

    /**
     * Estimate token count (rough: 1 token ≈ 0.75 words).
     */
    private function estimateTokens( string $text ): int
    {
        return (int) ceil( str_word_count( $text ) / 0.75 );
    }
}
