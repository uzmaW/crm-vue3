<?php

declare(strict_types=1);

namespace packages\aichat\src\migrations;

use yii\db\Migration;

class m260624_000009_create_aichat_tables extends Migration
{
    public function safeUp(): void
    {
        $this->createTable( '{{%aichat_session}}', [
            'id' => $this->primaryKey(),
            'tenant_id' => $this->integer()->notNull(),
            'user_id' => $this->integer()->notNull(),
            'title' => $this->string( 255 ),
            'provider' => $this->string( 100 ),
            'model' => $this->string( 100 ),
            'system_prompt' => $this->text(),
            'settings' => $this->json(),
            'created_at' => $this->timestamp()->defaultExpression( 'CURRENT_TIMESTAMP' ),
            'updated_at' => $this->timestamp()->defaultExpression( 'CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP' ),
        ], 'ENGINE=InnoDB' );
        $this->createIndex( 'idx-aichat-session-tenant', '{{%aichat_session}}', 'tenant_id' );
        $this->createIndex( 'idx-aichat-session-user', '{{%aichat_session}}', 'user_id' );
        $this->addForeignKey( 'fk-aichat-session-tenant', '{{%aichat_session}}', 'tenant_id', '{{%tenant}}', 'id', 'CASCADE' );

        $this->createTable( '{{%aichat_message}}', [
            'id' => $this->primaryKey(),
            'session_id' => $this->integer()->notNull(),
            'role' => $this->string( 20 )->notNull(),
            'content' => $this->text()->notNull(),
            'tokens' => $this->integer(),
            'created_at' => $this->timestamp()->defaultExpression( 'CURRENT_TIMESTAMP' ),
        ], 'ENGINE=InnoDB' );
        $this->createIndex( 'idx-aichat-msg-session', '{{%aichat_message}}', 'session_id' );
        $this->addForeignKey( 'fk-aichat-msg-session', '{{%aichat_message}}', 'session_id', '{{%aichat_session}}', 'id', 'CASCADE' );
    }

    public function safeDown(): void
    {
        $this->dropForeignKey( 'fk-aichat-msg-session', '{{%aichat_message}}' );
        $this->dropTable( '{{%aichat_message}}' );

        $this->dropForeignKey( 'fk-aichat-session-tenant', '{{%aichat_session}}' );
        $this->dropTable( '{{%aichat_session}}' );
    }
}
