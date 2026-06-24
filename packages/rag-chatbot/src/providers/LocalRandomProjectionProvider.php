<?php

declare(strict_types=1);

namespace packages\rag\src\providers;

use packages\rag\src\interfaces\EmbeddingProviderInterface;

/**
 * Local Random Projection based embedding provider
 * Uses Johnson-Lindenstrauss lemma for dimensionality reduction
 * Better semantic similarity than TF-IDF.
 */
class LocalRandomProjectionProvider implements EmbeddingProviderInterface
{
    private int $dimension;

    private array $projectionMatrix = [];

    private bool $initialized = false;

    public function __construct( int $dimension = 256, ?int $seed = null )
    {
        $this->dimension = $dimension;
        $this->initProjectionMatrix( $seed );
    }

    /**
     * Generate embedding for a single text.
     */
    public function embed( string $text ): array
    {
        // Convert text to feature vector
        $features = $this->textToFeatures( $text );

        // Apply random projection
        $projected = $this->project( $features );

        return $this->normalize( $projected );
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
        return 'local-random-projection';
    }

    /**
     * Initialize projection matrix using Gaussian-like distribution.
     */
    private function initProjectionMatrix( ?int $seed ): void
    {
        if ( $seed !== null )
        {
            mt_srand( $seed );
        }

        // Sparse random projection matrix
        // Using 1/sqrt(dimension) as the scale
        $scale = 1.0 / sqrt( $this->dimension );

        for ( $i = 0; $i < 10000; $i++ ) // Max vocabulary size
        {$row = [];
            for ( $j = 0; $j < $this->dimension; $j++ )
            {
                $rand = mt_rand() / mt_getrandmax();
                // Sparse: most values are 0
                if ( $rand < 0.5 )
                {
                    $row[] = 0.0;
                } elseif ( $rand < 0.75 )
                {
                    $row[] = $scale;
                } else
                {
                    $row[] = -$scale;
                }
            }
            $this->projectionMatrix[] = $row;
        }

        $this->initialized = true;
    }

    /**
     * Convert text to feature vector.
     */
    private function textToFeatures( string $text ): array
    {
        $tokens = $this->tokenize( $text );

        // Create feature vector using hashing
        $features = array_fill( 0, 10000, 0.0 );

        foreach ( $tokens as $token )
        {
            $hash = crc32( $token ) % 10000;
            $features[$hash] += 1.0;
        }

        // Normalize features
        $norm = sqrt( array_reduce( $features, fn ( $sum, $v ) => $sum + $v * $v, 0 ) );
        if ( $norm > 0 )
        {
            $features = array_map( fn ( $v ) => $v / $norm, $features );
        }

        return $features;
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
     * Apply random projection.
     */
    private function project( array $features ): array
    {
        $projected = array_fill( 0, $this->dimension, 0.0 );

        for ( $i = 0; $i < min( count( $features ), count( $this->projectionMatrix ) ); $i++ )
        {
            if ( $features[$i] != 0 )
            {
                for ( $j = 0; $j < $this->dimension; $j++ )
                {
                    $projected[$j] += $features[$i] * $this->projectionMatrix[$i][$j];
                }
            }
        }

        return $projected;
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
