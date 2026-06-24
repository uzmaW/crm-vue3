<?php

declare(strict_types=1);

namespace packages\tenant\src\migrations;

use yii\db\Migration;

class m260624_000001_create_tenant_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable( '{{%tenant}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string( 255 )->notNull(),
            'domain' => $this->string( 255 )->notNull()->unique(),
            'slug' => $this->string( 100 )->notNull()->unique(),
            'status' => $this->smallInteger()->defaultValue( 10 ),
            'settings' => $this->json(),
            'created_at' => $this->timestamp()->defaultExpression( 'CURRENT_TIMESTAMP' ),
            'updated_at' => $this->timestamp()->defaultExpression( 'CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP' ),
        ], 'ENGINE=InnoDB' );

        $this->createIndex( 'idx-tenant-slug', '{{%tenant}}', 'slug' );
        $this->createIndex( 'idx-tenant-status', '{{%tenant}}', 'status' );
    }

    public function safeDown(): void
    {
        $this->dropTable( '{{%tenant}}' );
    }
}
