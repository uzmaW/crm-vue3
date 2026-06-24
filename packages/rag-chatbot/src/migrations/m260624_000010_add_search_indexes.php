<?php

declare(strict_types=1);

namespace packages\rag\src\migrations;

use yii\db\Migration;

/**
 * Adds FULLTEXT indexes for hybrid search.
 */
class m260624_000010_add_search_indexes extends Migration
{
    public function safeUp(): void
    {
        // Add FULLTEXT index to chunk content
        $this->execute(
            'ALTER TABLE {{%rag_chunk}} ADD FULLTEXT INDEX idx_chunk_content_ft (content)'
        );

        // Add FULLTEXT index to document title and content
        $this->execute(
            'ALTER TABLE {{%rag_document}} ADD FULLTEXT INDEX idx_document_search_ft (title, content)'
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
        $this->execute( 'ALTER TABLE {{%rag_document}} DROP INDEX idx_document_search_ft' );
        $this->execute( 'ALTER TABLE {{%rag_chunk}} DROP INDEX idx_chunk_content_ft' );
    }
}
