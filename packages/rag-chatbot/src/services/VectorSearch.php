<?php

declare(strict_types=1);

namespace packages\rag\src\services;

use packages\rag\src\models\Chunk;

class VectorSearch
{
    /**
     * Search for similar chunks using cosine similarity.
     *
     * @param array $queryEmbedding The query embedding vector
     * @param int $tenantId Tenant ID to filter by
     * @param int $limit Number of results to return
     * @param float $threshold Minimum similarity score
     *
     * @return array Top matching chunks with scores
     */
    public function search( array $queryEmbedding, int $tenantId, int $limit = 5, float $threshold = 0.3 ): array
    {
        // Get all chunks with embeddings for the tenant
        $chunks = Chunk::find()
            ->where( ['tenant_id' => $tenantId] )
            ->andWhere( ['not', ['embedding' => null]] )
            ->all();

        $results = [];

        foreach ( $chunks as $chunk )
        {
            $chunkEmbedding = json_decode( $chunk->embedding, true );
            if ( empty( $chunkEmbedding ) )
            {
                continue;
            }

            $similarity = $this->cosineSimilarity( $queryEmbedding, $chunkEmbedding );

            if ( $similarity >= $threshold )
            {
                $results[] = [
                    'chunk' => $chunk,
                    'score' => $similarity,
                ];
            }
        }

        // Sort by similarity score descending
        usort( $results, fn ( $a, $b ) => $b['score'] <=> $a['score'] );

        // Return top N results
        return array_slice( $results, 0, $limit );
    }

    /**
     * Calculate cosine similarity between two vectors.
     */
    public function cosineSimilarity( array $a, array $b ): float
    {
        if ( count( $a ) !== count( $b ) || empty( $a ) )
        {
            return 0.0;
        }

        $dotProduct = 0;
        $normA = 0;
        $normB = 0;

        for ( $i = 0; $i < count( $a ); $i++ )
        {
            $dotProduct += $a[$i] * $b[$i];
            $normA += $a[$i] ** 2;
            $normB += $b[$i] ** 2;
        }

        $normA = sqrt( $normA );
        $normB = sqrt( $normB );

        if ( $normA === 0 || $normB === 0 )
        {
            return 0.0;
        }

        return $dotProduct / ( $normA * $normB );
    }
}
