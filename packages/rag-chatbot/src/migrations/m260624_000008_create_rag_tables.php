<?php

declare(strict_types=1);

namespace packages\rag\src\migrations;

use yii\db\Migration;

class m260624_000008_create_rag_tables extends Migration
{
    public function safeUp(): void
    {
        // Knowledge Base
        $this->createTable( '{{%rag_knowledge_base}}', [
            'id' => $this->primaryKey(),
            'tenant_id' => $this->integer()->notNull(),
            'name' => $this->string( 100 )->notNull(),
            'description' => $this->text(),
            'document_count' => $this->integer()->defaultValue( 0 ),
            'status' => $this->string( 20 )->defaultValue( 'processing' ),
            'settings' => $this->json(),
            'created_at' => $this->timestamp()->defaultExpression( 'CURRENT_TIMESTAMP' ),
            'updated_at' => $this->timestamp()->defaultExpression( 'CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP' ),
        ], 'ENGINE=InnoDB' );
        $this->createIndex( 'idx-rag-kb-tenant', '{{%rag_knowledge_base}}', 'tenant_id' );
        $this->addForeignKey( 'fk-rag-kb-tenant', '{{%rag_knowledge_base}}', 'tenant_id', '{{%tenant}}', 'id', 'CASCADE' );

        // Document
        $this->createTable( '{{%rag_document}}', [
            'id' => $this->primaryKey(),
            'knowledge_base_id' => $this->integer()->notNull(),
            'tenant_id' => $this->integer()->notNull(),
            'title' => $this->string( 255 )->notNull(),
            'content' => $this->text(),
            'type' => $this->string( 20 )->defaultValue( 'text' ),
            'source_path' => $this->string( 500 ),
            'metadata' => $this->json(),
            'chunk_count' => $this->integer()->defaultValue( 0 ),
            'status' => $this->string( 20 )->defaultValue( 'pending' ),
            'created_at' => $this->timestamp()->defaultExpression( 'CURRENT_TIMESTAMP' ),
            'updated_at' => $this->timestamp()->defaultExpression( 'CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP' ),
        ], 'ENGINE=InnoDB' );
        $this->createIndex( 'idx-rag-doc-kb', '{{%rag_document}}', 'knowledge_base_id' );
        $this->createIndex( 'idx-rag-doc-tenant', '{{%rag_document}}', 'tenant_id' );
        $this->addForeignKey( 'fk-rag-doc-kb', '{{%rag_document}}', 'knowledge_base_id', '{{%rag_knowledge_base}}', 'id', 'CASCADE' );
        $this->addForeignKey( 'fk-rag-doc-tenant', '{{%rag_document}}', 'tenant_id', '{{%tenant}}', 'id', 'CASCADE' );

        // Chunk
        $this->createTable( '{{%rag_chunk}}', [
            'id' => $this->primaryKey(),
            'document_id' => $this->integer()->notNull(),
            'tenant_id' => $this->integer()->notNull(),
            'content' => $this->text()->notNull(),
            'chunk_index' => $this->integer()->notNull(),
            'token_count' => $this->integer()->defaultValue( 0 ),
            'embedding' => $this->text(),
            'created_at' => $this->timestamp()->defaultExpression( 'CURRENT_TIMESTAMP' ),
        ], 'ENGINE=InnoDB' );
        $this->createIndex( 'idx-rag-chunk-doc', '{{%rag_chunk}}', 'document_id' );
        $this->createIndex( 'idx-rag-chunk-tenant', '{{%rag_chunk}}', 'tenant_id' );
        $this->addForeignKey( 'fk-rag-chunk-doc', '{{%rag_chunk}}', 'document_id', '{{%rag_document}}', 'id', 'CASCADE' );
        $this->addForeignKey( 'fk-rag-chunk-tenant', '{{%rag_chunk}}', 'tenant_id', '{{%tenant}}', 'id', 'CASCADE' );

        // Chat
        $this->createTable( '{{%rag_chat}}', [
            'id' => $this->primaryKey(),
            'tenant_id' => $this->integer()->notNull(),
            'knowledge_base_id' => $this->integer()->notNull(),
            'user_id' => $this->integer(),
            'title' => $this->string( 255 ),
            'settings' => $this->json(),
            'created_at' => $this->timestamp()->defaultExpression( 'CURRENT_TIMESTAMP' ),
            'updated_at' => $this->timestamp()->defaultExpression( 'CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP' ),
        ], 'ENGINE=InnoDB' );
        $this->createIndex( 'idx-rag-chat-tenant', '{{%rag_chat}}', 'tenant_id' );
        $this->addForeignKey( 'fk-rag-chat-tenant', '{{%rag_chat}}', 'tenant_id', '{{%tenant}}', 'id', 'CASCADE' );
        $this->addForeignKey( 'fk-rag-chat-kb', '{{%rag_chat}}', 'knowledge_base_id', '{{%rag_knowledge_base}}', 'id', 'CASCADE' );

        // Chat Message
        $this->createTable( '{{%rag_chat_message}}', [
            'id' => $this->primaryKey(),
            'chat_id' => $this->integer()->notNull(),
            'role' => $this->string( 20 )->notNull(),
            'content' => $this->text()->notNull(),
            'tokens' => $this->integer(),
            'chunks_used' => $this->integer(),
            'sources' => $this->json(),
            'created_at' => $this->timestamp()->defaultExpression( 'CURRENT_TIMESTAMP' ),
        ], 'ENGINE=InnoDB' );
        $this->createIndex( 'idx-rag-msg-chat', '{{%rag_chat_message}}', 'chat_id' );
        $this->addForeignKey( 'fk-rag-msg-chat', '{{%rag_chat_message}}', 'chat_id', '{{%rag_chat}}', 'id', 'CASCADE' );
    }

    public function safeDown(): void
    {
        $this->dropForeignKey( 'fk-rag-msg-chat', '{{%rag_chat_message}}' );
        $this->dropTable( '{{%rag_chat_message}}' );

        $this->dropForeignKey( 'fk-rag-chat-kb', '{{%rag_chat}}' );
        $this->dropForeignKey( 'fk-rag-chat-tenant', '{{%rag_chat}}' );
        $this->dropTable( '{{%rag_chat}}' );

        $this->dropForeignKey( 'fk-rag-chunk-tenant', '{{%rag_chunk}}' );
        $this->dropForeignKey( 'fk-rag-chunk-doc', '{{%rag_chunk}}' );
        $this->dropTable( '{{%rag_chunk}}' );

        $this->dropForeignKey( 'fk-rag-doc-tenant', '{{%rag_document}}' );
        $this->dropForeignKey( 'fk-rag-doc-kb', '{{%rag_document}}' );
        $this->dropTable( '{{%rag_document}}' );

        $this->dropForeignKey( 'fk-rag-kb-tenant', '{{%rag_knowledge_base}}' );
        $this->dropTable( '{{%rag_knowledge_base}}' );
    }
}
