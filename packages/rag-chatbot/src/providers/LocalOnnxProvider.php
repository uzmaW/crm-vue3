<?php

declare(strict_types=1);

namespace packages\rag\src\providers;

use packages\rag\src\interfaces\EmbeddingProviderInterface;
use RuntimeException;

/**
 * ONNX Runtime based embedding provider
 * Runs pre-trained ONNX models directly in PHP.
 *
 * Requires: php-onnxruntime extension or ONNX Runtime binaries
 *
 * This is a fallback provider that uses a simple hash-based approach
 * when ONNX is not available
 */
class LocalOnnxProvider implements EmbeddingProviderInterface
{
    private int $dimension;

    private string $modelPath;

    private bool $onnxAvailable;

    public function __construct( int $dimension = 384, string $modelPath = '' )
    {
        $this->dimension = $dimension;
        $this->modelPath = $modelPath ?: dirname( __DIR__ ) . '/models/tokenizer.json';
        $this->onnxAvailable = extension_loaded( 'onnxruntime' );
    }

    /**
     * Generate embedding for a single text.
     */
    public function embed( string $text ): array
    {
        if ( $this->onnxAvailable )
        {
            return $this->embedWithOnnx( $text );
        }

        // Fallback to deterministic hash-based embedding
        return $this->embedWithHash( $text );
    }

    /**
     * Generate embeddings for multiple texts.
     */
    public function embedBatch( array $texts ): array
    {
        $embeddings = [];
        foreach ( $texts as $text )
        {
            $embeddings[] = $this->embed( $text );
        }
        return $embeddings;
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
        return $this->onnxAvailable ? 'local-onnx' : 'local-hash';
    }

    /**
     * Embed using ONNX Runtime (if available).
     */
    private function embedWithOnnx( string $text ): array
    {
        // This would use php-onnxruntime extension
        // For now, throw if not implemented
        throw new RuntimeException(
            'ONNX embedding not yet implemented. ' .
            'Use local-server or local-random-projection instead.'
        );
    }

    /**
     * Deterministic hash-based embedding
     * Not as good as real embeddings but works offline.
     */
    private function embedWithHash( string $text ): array
    {
        $vector = array_fill( 0, $this->dimension, 0.0 );

        // Tokenize
        $tokens = $this->tokenize( $text );

        // Create embedding using multiple hash functions
        foreach ( $tokens as $index => $token )
        {
            // Use multiple hash functions for better distribution
            $hashes = [
                crc32( $token ),
                md5( $token ),
                sha1( $token ),
            ];

            foreach ( $hashes as $hashIndex => $hashValue )
            {
                $hash = is_string( $hashValue ) ? hexdec( substr( $hashValue, 0, 8 ) ) : $hashValue;
                $position = abs( $hash ) % $this->dimension;
                $sign = ( $hash & 1 ) ? 1.0 : -1.0;

                // Add positional encoding
                $value = $sign * ( 1.0 / ( 1 + $index ) );
                $vector[$position] += $value;
            }
        }

        // Apply smooth function
        foreach ( $vector as &$value )
        {
            $value = tanh( $value );
        }

        return $this->normalize( $vector );
    }

    /**
     * Tokenize text.
     */
    private function tokenize( string $text ): array
    {
        $text = strtolower( $text );
        $text = preg_replace( '/[^a-z0-9\s]/', ' ', $text );
        $tokens = preg_split( '/\s+/', $text, -1, PREG_SPLIT_NO_EMPTY );

        // Remove stop words
        $stopWords = [
            'the', 'a', 'an', 'and', 'or', 'but', 'in', 'on', 'at', 'to', 'for',
            'of', 'with', 'by', 'from', 'is', 'are', 'was', 'were', 'be', 'been',
            'being', 'have', 'has', 'had', 'do', 'does', 'did', 'will', 'would',
            'could', 'should', 'may', 'might', 'shall', 'can', 'this', 'that',
        ];

        return array_values( array_diff( $tokens, $stopWords ) );
    }

    /**
     * L2 normalize vector.
     */
    private function normalize( array $vector ): array
    {
        $norm = 0.0;
        foreach ( $vector as $value )
        {
            $norm += $value * $value;
        }
        $norm = sqrt( $norm );

        if ( $norm == 0 )
        {
            return $vector;
        }

        return array_map( fn ( $v ) => $v / $norm, $vector );
    }
}
