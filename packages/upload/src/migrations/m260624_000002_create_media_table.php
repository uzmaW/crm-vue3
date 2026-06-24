<?php

declare(strict_types=1);

namespace packages\upload\src\migrations;

use yii\db\Migration;

class m260624_000002_create_media_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable( '{{%media}}', [
            'id' => $this->primaryKey(),
            'tenant_id' => $this->integer()->notNull(),
            'name' => $this->string( 255 )->notNull(),
            'file_name' => $this->string( 255 )->notNull(),
            'disk' => $this->string( 50 )->defaultValue( 'local' ),
            'path' => $this->string( 500 )->notNull(),
            'size' => $this->integer()->defaultValue( 0 ),
            'mime_type' => $this->string( 100 ),
            'settings' => $this->json(),
            'created_at' => $this->timestamp()->defaultExpression( 'CURRENT_TIMESTAMP' ),
            'updated_at' => $this->timestamp()->defaultExpression( 'CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP' ),
        ], 'ENGINE=InnoDB' );

        $this->createIndex( 'idx-media-tenant', '{{%media}}', 'tenant_id' );
        $this->addForeignKey(
            'fk-media-tenant',
            '{{%media}}',
            'tenant_id',
            '{{%tenant}}',
            'id',
            'CASCADE'
        );
    }

    public function safeDown(): void
    {
        $this->dropForeignKey( 'fk-media-tenant', '{{%media}}' );
        $this->dropTable( '{{%media}}' );
    }
}
