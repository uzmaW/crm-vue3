<?php

declare(strict_types=1);

namespace packages\rag\src\migrations;

use yii\db\Migration;

/**
 * Adds GIN indexes for hybrid search (PostgreSQL compatible).
 */
class m260624_000010_add_search_indexes extends Migration
{
    public function safeUp(): void
    {
        // Add GIN index for full-text search on chunk content (PostgreSQL)
        $this->execute(
            'CREATE INDEX idx_chunk_content_ft ON {{%rag_chunk}} USING GIN (to_tsvector(\'english\', content))'
        );

        // Add GIN index for full-text search on document title and content (PostgreSQL)
        $this->execute(
            'CREATE INDEX idx_document_search_ft ON {{%rag_document}} USING GIN (to_tsvector(\'english\', coalesce(title, \'\') || \' \' || coalesce(content, \'\')))'
        );

        // Add index for embedding column (for vector search)
        $this->createIndex(
            'idx-chunk-embedding',
            '{{%rag_chunk}}',
            'tenant_id',
            false
        );

        // Add composite index for common queries
        $this->createIndex(
            'idx-chunk-tenant-doc',
            '{{%rag_chunk}}',
            ['tenant_id', 'document_id'],
            false
        );
    }

    public function safeDown(): void
    {
        $this->dropIndex( 'idx-chunk-tenant-doc', '{{%rag_chunk}}' );
        $this->dropIndex( 'idx-chunk-embedding', '{{%rag_chunk}}' );
        $this->execute( 'DROP INDEX idx_document_search_ft' );
        $this->execute( 'DROP INDEX idx_chunk_content_ft' );
    }
}
