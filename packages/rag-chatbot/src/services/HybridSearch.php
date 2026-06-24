<?php

declare(strict_types=1);

namespace packages\rag\src\services;

use packages\rag\src\interfaces\EmbeddingProviderInterface;
use packages\rag\src\models\Chunk;
use packages\rag\src\models\Document;

/**
 * HybridSearch - Combines vector (semantic) and fulltext (keyword) search.
 *
 * Best of both worlds:
 * - Vector search: understands meaning, synonyms, context
 * - Fulltext search: fast, exact keyword matching
 */
class HybridSearch
{
    private VectorSearch $vectorSearch;

    private FulltextSearch $fulltextSearch;

    private EmbeddingCreator $embeddingCreator;

    private float $vectorWeight;

    private float $fulltextWeight;

    public function __construct(
        ?EmbeddingProviderInterface $provider = null,
        float $vectorWeight = 0.6,
        float $fulltextWeight = 0.4
    ) {
        $this->vectorSearch = new VectorSearch();
        $this->fulltextSearch = new FulltextSearch();
        $this->embeddingCreator = new EmbeddingCreator( $provider );
        $this->vectorWeight = $vectorWeight;
        $this->fulltextWeight = $fulltextWeight;
    }

    /**
     * Hybrid search combining vector and fulltext.
     */
    public function search(
        string $query,
        int $tenantId,
        int $limit = 10,
        array $options = []
    ): array {
        $vectorLimit = $options['vector_limit'] ?? max( $limit * 2, 20 );
        $fulltextLimit = $options['fulltext_limit'] ?? max( $limit * 2, 20 );
        $minScore = $options['min_score'] ?? 0.1;

        // Run both searches in parallel
        $vectorResults = $this->vectorSearch->search(
            $this->embeddingCreator->embedQuery( $query ),
            $tenantId,
            $vectorLimit,
            0.2
        );

        $fulltextResults = $this->fulltextSearch->searchChunks(
            $query,
            $tenantId,
            $fulltextLimit,
            0.3
        );

        // Merge and re-rank results
        $merged = $this->mergeResults( $vectorResults, $fulltextResults );

        // Sort by combined score
        usort( $merged, fn ( $a, $b ) => $b['combined_score'] <=> $a['combined_score'] );

        // Apply minimum score filter
        $merged = array_filter( $merged, fn ( $r ) => $r['combined_score'] >= $minScore );

        // Return top N
        return array_slice( $merged, 0, $limit, true );
    }

    /**
     * Search with filters (document, date, etc.).
     */
    public function searchWithFilters(
        string $query,
        int $tenantId,
        array $filters = [],
        int $limit = 10
    ): array {
        $results = $this->search( $query, $tenantId, $limit * 2 );

        // Apply filters
        if ( !empty( $filters['document_id'] ) )
        {
            $results = array_filter( $results, fn ( $r ) => $r['document_id'] == $filters['document_id'] );
        }

        if ( !empty( $filters['document_ids'] ) )
        {
            $results = array_filter( $results, fn ( $r ) => in_array( $r['document_id'], $filters['document_ids'] ) );
        }

        return array_slice( $results, 0, $limit, true );
    }

    /**
     * Get context for RAG (formatted for LLM).
     */
    public function getRagContext(
        string $query,
        int $tenantId,
        int $maxChunks = 5,
        float $minScore = 0.3
    ): string {
        $results = $this->search( $query, $tenantId, $maxChunks, [
            'min_score' => $minScore,
        ] );

        if ( empty( $results ) )
        {
            return "No relevant documents found.";
        }

        $contextParts = [];
        foreach ( $results as $index => $result )
        {
            $score = round( $result['combined_score'] * 100, 1 );
            $preview = substr( $result['content'], 0, 200 );
            $contextParts[] = "[Document {$result['document_id']}, Relevance: {$score}%]\n{$preview}...";
        }

        return implode( "\n\n", $contextParts );
    }

    /**
     * Merge vector and fulltext results.
     */
    private function mergeResults( array $vectorResults, array $fulltextResults ): array
    {
        $merged = [];
        $seen = [];

        // Process vector results
        foreach ( $vectorResults as $result )
        {
            $key = $result['chunk_id'] ?? $result['chunk']->id;
            if ( isset( $seen[$key] ) )
            {
                continue;
            }

            $vectorScore = $result['score'] ?? 0;
            $combinedScore = $vectorScore * $this->vectorWeight;

            $merged[] = [
                'chunk_id' => $key,
                'document_id' => $result['chunk']->document_id ?? null,
                'content' => $result['chunk']->content ?? '',
                'vector_score' => $vectorScore,
                'fulltext_score' => 0,
                'combined_score' => $combinedScore,
                'type' => 'vector',
            ];
            $seen[$key] = true;
        }

        // Process fulltext results
        foreach ( $fulltextResults as $result )
        {
            $key = $result['chunk_id'];
            $fulltextScore = $result['score'];

            if ( isset( $seen[$key] ) )
            {
                // Boost existing result
                foreach ( $merged as &$item )
                {
                    if ( $item['chunk_id'] === $key )
                    {
                        $item['fulltext_score'] = $fulltextScore;
                        $item['combined_score'] += $fulltextScore * $this->fulltextWeight;
                        $item['type'] = 'hybrid';
                        break;
                    }
                }
                unset( $item );
            } else
            {
                $combinedScore = $fulltextScore * $this->fulltextWeight;
                $merged[] = [
                    'chunk_id' => $key,
                    'document_id' => $result['document_id'],
                    'content' => $result['content'],
                    'vector_score' => 0,
                    'fulltext_score' => $fulltextScore,
                    'combined_score' => $combinedScore,
                    'type' => 'fulltext',
                ];
                $seen[$key] = true;
            }
        }

        return $merged;
    }

    /**
     * Get search statistics.
     */
    public function getStats( int $tenantId ): array
    {
        $totalChunks = Chunk::find()
            ->where( ['tenant_id' => $tenantId] )
            ->count();

        $embeddedChunks = Chunk::find()
            ->where( ['tenant_id' => $tenantId] )
            ->andWhere( ['not', ['embedding' => null]] )
            ->count();

        $totalDocuments = Document::find()
            ->where( ['tenant_id' => $tenantId] )
            ->count();

        return [
            'total_chunks' => $totalChunks,
            'embedded_chunks' => $embeddedChunks,
            'total_documents' => $totalDocuments,
            'vector_coverage' => $totalChunks > 0
                ? round( $embeddedChunks / $totalChunks * 100, 1 )
                : 0,
            'vector_weight' => $this->vectorWeight,
            'fulltext_weight' => $this->fulltextWeight,
        ];
    }
}
