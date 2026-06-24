<?php

declare(strict_types=1);

namespace packages\rag\src\services;

use yii\db\Query;

/**
 * FulltextSearch - MySQL FULLTEXT based keyword search
 * Fast, efficient for exact keyword matching.
 */
class FulltextSearch
{
    /**
     * Search chunks using MySQL FULLTEXT.
     */
    public function searchChunks( string $query, int $tenantId, int $limit = 20, float $minRelevance = 0.5 ): array
    {
        $query = $this->sanitizeQuery( $query );

        if ( empty( $query ) )
        {
            return [];
        }

        $results = ( new Query() )
            ->select( [
                'chunk.*',
                'MATCH(content) AGAINST(:query IN NATURAL LANGUAGE MODE) AS relevance_score',
                'd.title AS document_title',
            ] )
            ->from( ['chunk' => '{{%rag_chunk}}'] )
            ->innerJoin( ['d' => '{{%rag_document}}'], 'chunk.document_id = d.id' )
            ->where( ['chunk.tenant_id' => $tenantId] )
            ->andWhere( 'MATCH(chunk.content) AGAINST(:query IN NATURAL LANGUAGE MODE)' )
            ->andWhere( ['>=', 'relevance_score', $minRelevance] )
            ->orderBy( 'relevance_score DESC' )
            ->limit( $limit )
            ->addParams( [':query' => $query] )
            ->all();

        return array_map( function ( $row ) {
            return [
                'chunk_id' => $row['id'],
                'document_id' => $row['document_id'],
                'document_title' => $row['document_title'],
                'content' => $row['content'],
                'score' => (float) $row['relevance_score'],
                'type' => 'fulltext',
            ];
        }, $results );
    }

    /**
     * Search documents using MySQL FULLTEXT.
     */
    public function searchDocuments( string $query, int $tenantId, int $limit = 20 ): array
    {
        $query = $this->sanitizeQuery( $query );

        if ( empty( $query ) )
        {
            return [];
        }

        $results = ( new Query() )
            ->select( [
                'd.*',
                'MATCH(d.title, d.content) AGAINST(:query IN NATURAL LANGUAGE MODE) AS relevance_score',
            ] )
            ->from( ['d' => '{{%rag_document}}'] )
            ->where( ['d.tenant_id' => $tenantId] )
            ->andWhere( 'MATCH(d.title, d.content) AGAINST(:query IN NATURAL LANGUAGE MODE)' )
            ->orderBy( 'relevance_score DESC' )
            ->limit( $limit )
            ->addParams( [':query' => $query] )
            ->all();

        return $results;
    }

    /**
     * Search with BOOLEAN mode (supports wildcards, +, -, etc.).
     */
    public function searchBoolean( string $query, int $tenantId, int $limit = 20 ): array
    {
        $query = $this->sanitizeQuery( $query );

        if ( empty( $query ) )
        {
            return [];
        }

        // Convert natural query to boolean
        $booleanQuery = $this->toBooleanQuery( $query );

        $results = ( new Query() )
            ->select( [
                'chunk.*',
                'MATCH(content) AGAINST(:query IN BOOLEAN MODE) AS relevance_score',
                'd.title AS document_title',
            ] )
            ->from( ['chunk' => '{{%rag_chunk}}'] )
            ->innerJoin( ['d' => '{{%rag_document}}'], 'chunk.document_id = d.id' )
            ->where( ['chunk.tenant_id' => $tenantId] )
            ->andWhere( 'MATCH(chunk.content) AGAINST(:query IN BOOLEAN MODE)' )
            ->orderBy( 'relevance_score DESC' )
            ->limit( $limit )
            ->addParams( [':query' => $booleanQuery] )
            ->all();

        return array_map( function ( $row ) {
            return [
                'chunk_id' => $row['id'],
                'document_id' => $row['document_id'],
                'document_title' => $row['document_title'],
                'content' => $row['content'],
                'score' => (float) $row['relevance_score'],
                'type' => 'fulltext',
            ];
        }, $results );
    }

    /**
     * Highlight search terms in text.
     */
    public function highlight( string $text, string $query, string $openTag = '<mark>', string $closeTag = '</mark>' ): string
    {
        $words = preg_split( '/\s+/', $this->sanitizeQuery( $query ) );
        $words = array_filter( $words, fn ( $w ) => strlen( $w ) > 2 );

        if ( empty( $words ) )
        {
            return $text;
        }

        $pattern = '/(' . implode( '|', array_map( 'preg_quote', $words ) ) . ')/i';
        return preg_replace( $pattern, $openTag . '$1' . $closeTag, $text );
    }

    /**
     * Get search suggestions.
     */
    public function getSuggestions( string $partial, int $tenantId, int $limit = 5 ): array
    {
        $partial = $this->sanitizeQuery( $partial );

        if ( strlen( $partial ) < 2 )
        {
            return [];
        }

        $results = ( new Query() )
            ->select( 'DISTINCT content' )
            ->from( '{{%rag_chunk}}' )
            ->where( ['tenant_id' => $tenantId] )
            ->andWhere( 'content LIKE :partial' )
            ->andWhere( ['not', ['embedding' => null]] )
            ->limit( $limit )
            ->addParams( [':partial' => "%{$partial}%"] )
            ->column();

        return $results;
    }

    /**
     * Sanitize query for FULLTEXT search.
     */
    private function sanitizeQuery( string $query ): string
    {
        // Remove special FULLTEXT characters
        $query = preg_replace( '/[+\-<>()~*@"]/', ' ', $query );
        $query = preg_replace( '/\s+/', ' ', $query );
        return trim( $query );
    }

    /**
     * Convert natural language query to BOOLEAN mode.
     */
    private function toBooleanQuery( string $query ): string
    {
        $words = preg_split( '/\s+/', $query );
        $booleanWords = [];

        foreach ( $words as $word )
        {
            if ( strlen( $word ) > 2 )
            {
                $booleanWords[] = '+' . $word . '*';
            }
        }

        return implode( ' ', $booleanWords );
    }

    /**
     * Create FULLTEXT index for chunks table
     * Run this migration.
     */
    public static function getMigrationSql(): array
    {
        return [
            'ALTER TABLE {{%rag_chunk}} ADD FULLTEXT INDEX idx_chunk_content_fulltext (content)',
            'ALTER TABLE {{%rag_document}} ADD FULLTEXT INDEX idx_document_title_content_fulltext (title, content)',
        ];
    }
}
