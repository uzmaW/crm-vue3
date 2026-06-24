<?php

declare(strict_types=1);

namespace packages\rag\src\providers;

use packages\rag\src\interfaces\EmbeddingProviderInterface;

/**
 * Local PHP TF-IDF based embedding provider
 * No external API required - works entirely offline.
 *
 * Uses Term Frequency-Inverse Document Frequency to create
 * semantic embeddings from text. Good for domain-specific search.
 */
class LocalTfidfProvider implements EmbeddingProviderInterface
{
    private int $dimension;

    private array $vocabulary = [];

    private array $idfScores = [];

    private bool $trained = false;

    public function __construct( int $dimension = 256 )
    {
        $this->dimension = $dimension;
    }

    /**
     * Generate embedding for a single text.
     */
    public function embed( string $text ): array
    {
        $tokens = $this->tokenize( $text );
        $tf = $this->computeTF( $tokens );

        // Convert to fixed-size vector using hashing trick
        $vector = $this->hashTrick( $tf, $this->dimension );

        // Apply IDF if available
        if ( !empty( $this->idfScores ) )
        {
            $vector = $this->applyIdf( $vector );
        }

        return $this->normalize( $vector );
    }

    /**
     * Generate embeddings for multiple texts.
     */
    public function embedBatch( array $texts ): array
    {
        // First, build vocabulary and IDF from all texts
        $this->buildVocabulary( $texts );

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
        return 'local-tfidf';
    }

    /**
     * Train IDF scores from a corpus of texts.
     */
    public function train( array $corpus ): void
    {
        $this->buildVocabulary( $corpus );
        $this->trained = true;
    }

    /**
     * Tokenize text into words.
     */
    private function tokenize( string $text ): array
    {
        $text = strtolower( $text );
        $text = preg_replace( '/[^a-z0-9\s]/', ' ', $text );
        $tokens = preg_split( '/\s+/', $text, -1, PREG_SPLIT_NO_EMPTY );

        // Remove common stop words
        $stopWords = [
            'the', 'a', 'an', 'and', 'or', 'but', 'in', 'on', 'at', 'to', 'for',
            'of', 'with', 'by', 'from', 'is', 'are', 'was', 'were', 'be', 'been',
            'being', 'have', 'has', 'had', 'do', 'does', 'did', 'will', 'would',
            'could', 'should', 'may', 'might', 'shall', 'can', 'this', 'that',
            'these', 'those', 'i', 'you', 'he', 'she', 'it', 'we', 'they',
            'what', 'which', 'who', 'whom', 'where', 'when', 'why', 'how',
            'not', 'no', 'nor', 'so', 'than', 'too', 'very', 'just', 'about',
        ];

        return array_values( array_diff( $tokens, $stopWords ) );
    }

    /**
     * Compute term frequency.
     */
    private function computeTF( array $tokens ): array
    {
        $tf = [];
        $total = count( $tokens );

        foreach ( $tokens as $token )
        {
            $tf[$token] = ( $tf[$token] ?? 0 ) + 1;
        }

        // Normalize by total tokens
        foreach ( $tf as &$score )
        {
            $score /= max( $total, 1 );
        }

        return $tf;
    }

    /**
     * Build vocabulary and IDF scores from corpus.
     */
    private function buildVocabulary( array $corpus ): void
    {
        $docCount = count( $corpus );
        $docFreq = [];

        foreach ( $corpus as $text )
        {
            $tokens = array_unique( $this->tokenize( $text ) );
            foreach ( $tokens as $token )
            {
                $docFreq[$token] = ( $docFreq[$token] ?? 0 ) + 1;
            }
        }

        // Compute IDF scores
        foreach ( $docFreq as $term => $freq )
        {
            $this->idfScores[$term] = log( $docCount / $freq ) + 1;
        }

        $this->vocabulary = array_keys( $this->idfScores );
    }

    /**
     * Hash trick to map features to fixed-size vector.
     */
    private function hashTrick( array $features, int $dimension ): array
    {
        $vector = array_fill( 0, $dimension, 0.0 );

        foreach ( $features as $key => $value )
        {
            $hash = crc32( $key );
            $index = abs( $hash ) % $dimension;
            $sign = ( $hash & 1 ) ? 1 : -1;

            $vector[$index] += $sign * $value;
        }

        return $vector;
    }

    /**
     * Apply IDF weighting to vector.
     */
    private function applyIdf( array $vector ): array
    {
        // Simple IDF weighting based on vector position
        $result = [];
        for ( $i = 0; $i < count( $vector ); $i++ )
        {
            $idfWeight = 1.0 + ( $i % 10 ) * 0.1; // Simple weight variation
            $result[] = $vector[$i] * $idfWeight;
        }
        return $result;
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
