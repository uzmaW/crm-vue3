<?php

declare(strict_types=1);

namespace packages\ai\src\migrations;

use yii\db\Migration;

class m260624_000006_create_ai_tables extends Migration
{
    public function safeUp(): void
    {
        // Agent
        $this->createTable( '{{%ai_agent}}', [
            'id' => $this->primaryKey(),
            'tenant_id' => $this->integer()->notNull(),
            'name' => $this->string( 100 )->notNull(),
            'provider' => $this->string( 20 )->notNull(),
            'model' => $this->string( 100 )->notNull(),
            'system_prompt' => $this->text(),
            'settings' => $this->json(),
            'status' => $this->string( 20 )->defaultValue( 'active' ),
            'created_at' => $this->timestamp()->defaultExpression( 'CURRENT_TIMESTAMP' ),
            'updated_at' => $this->timestamp()->defaultExpression( 'CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP' ),
        ], 'ENGINE=InnoDB' );
        $this->createIndex( 'idx-ai-agent-tenant', '{{%ai_agent}}', 'tenant_id' );
        $this->addForeignKey( 'fk-ai-agent-tenant', '{{%ai_agent}}', 'tenant_id', '{{%tenant}}', 'id', 'CASCADE' );

        // Conversation
        $this->createTable( '{{%ai_conversation}}', [
            'id' => $this->primaryKey(),
            'tenant_id' => $this->integer()->notNull(),
            'agent_id' => $this->integer()->notNull(),
            'user_id' => $this->integer(),
            'title' => $this->string( 255 ),
            'created_at' => $this->timestamp()->defaultExpression( 'CURRENT_TIMESTAMP' ),
            'updated_at' => $this->timestamp()->defaultExpression( 'CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP' ),
        ], 'ENGINE=InnoDB' );
        $this->createIndex( 'idx-ai-conversation-tenant', '{{%ai_conversation}}', 'tenant_id' );
        $this->addForeignKey( 'fk-ai-conversation-tenant', '{{%ai_conversation}}', 'tenant_id', '{{%tenant}}', 'id', 'CASCADE' );
        $this->addForeignKey( 'fk-ai-conversation-agent', '{{%ai_conversation}}', 'agent_id', '{{%ai_agent}}', 'id', 'CASCADE' );

        // Conversation Message
        $this->createTable( '{{%ai_conversation_message}}', [
            'id' => $this->primaryKey(),
            'conversation_id' => $this->integer()->notNull(),
            'role' => $this->string( 20 )->notNull(),
            'content' => $this->text()->notNull(),
            'tokens' => $this->integer(),
            'created_at' => $this->timestamp()->defaultExpression( 'CURRENT_TIMESTAMP' ),
        ], 'ENGINE=InnoDB' );
        $this->createIndex( 'idx-ai-message-conversation', '{{%ai_conversation_message}}', 'conversation_id' );
        $this->addForeignKey( 'fk-ai-message-conversation', '{{%ai_conversation_message}}', 'conversation_id', '{{%ai_conversation}}', 'id', 'CASCADE' );

        // Task
        $this->createTable( '{{%ai_task}}', [
            'id' => $this->primaryKey(),
            'tenant_id' => $this->integer()->notNull(),
            'agent_id' => $this->integer()->notNull(),
            'type' => $this->string( 50 )->notNull(),
            'input' => $this->json(),
            'output' => $this->json(),
            'status' => $this->string( 20 )->defaultValue( 'pending' ),
            'created_at' => $this->timestamp()->defaultExpression( 'CURRENT_TIMESTAMP' ),
            'updated_at' => $this->timestamp()->defaultExpression( 'CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP' ),
        ], 'ENGINE=InnoDB' );
        $this->createIndex( 'idx-ai-task-tenant', '{{%ai_task}}', 'tenant_id' );
        $this->addForeignKey( 'fk-ai-task-tenant', '{{%ai_task}}', 'tenant_id', '{{%tenant}}', 'id', 'CASCADE' );
        $this->addForeignKey( 'fk-ai-task-agent', '{{%ai_task}}', 'agent_id', '{{%ai_agent}}', 'id', 'CASCADE' );
    }

    public function safeDown(): void
    {
        $this->dropForeignKey( 'fk-ai-task-agent', '{{%ai_task}}' );
        $this->dropForeignKey( 'fk-ai-task-tenant', '{{%ai_task}}' );
        $this->dropTable( '{{%ai_task}}' );

        $this->dropForeignKey( 'fk-ai-message-conversation', '{{%ai_conversation_message}}' );
        $this->dropTable( '{{%ai_conversation_message}}' );

        $this->dropForeignKey( 'fk-ai-conversation-agent', '{{%ai_conversation}}' );
        $this->dropForeignKey( 'fk-ai-conversation-tenant', '{{%ai_conversation}}' );
        $this->dropTable( '{{%ai_conversation}}' );

        $this->dropForeignKey( 'fk-ai-agent-tenant', '{{%ai_agent}}' );
        $this->dropTable( '{{%ai_agent}}' );
    }
}
