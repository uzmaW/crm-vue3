<?php

declare(strict_types=1);

namespace packages\face\src\migrations;

use yii\db\Migration;

class m260624_000007_create_face_tables extends Migration
{
    public function safeUp(): void
    {
        $this->createTable( '{{%face_collection}}', [
            'id' => $this->primaryKey(),
            'tenant_id' => $this->integer()->notNull(),
            'name' => $this->string( 100 )->notNull(),
            'description' => $this->text(),
            'created_at' => $this->timestamp()->defaultExpression( 'CURRENT_TIMESTAMP' ),
            'updated_at' => $this->timestamp()->defaultExpression( 'CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP' ),
        ], 'ENGINE=InnoDB' );
        $this->createIndex( 'idx-face-collection-tenant', '{{%face_collection}}', 'tenant_id' );
        $this->addForeignKey( 'fk-face-collection-tenant', '{{%face_collection}}', 'tenant_id', '{{%tenant}}', 'id', 'CASCADE' );

        $this->createTable( '{{%face}}', [
            'id' => $this->primaryKey(),
            'collection_id' => $this->integer()->notNull(),
            'tenant_id' => $this->integer()->notNull(),
            'label' => $this->string( 100 )->notNull(),
            'image_path' => $this->string( 500 )->notNull(),
            'encoding' => $this->text(),
            'created_at' => $this->timestamp()->defaultExpression( 'CURRENT_TIMESTAMP' ),
            'updated_at' => $this->timestamp()->defaultExpression( 'CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP' ),
        ], 'ENGINE=InnoDB' );
        $this->createIndex( 'idx-face-collection', '{{%face}}', 'collection_id' );
        $this->createIndex( 'idx-face-tenant', '{{%face}}', 'tenant_id' );
        $this->addForeignKey( 'fk-face-collection', '{{%face}}', 'collection_id', '{{%face_collection}}', 'id', 'CASCADE' );
        $this->addForeignKey( 'fk-face-tenant', '{{%face}}', 'tenant_id', '{{%tenant}}', 'id', 'CASCADE' );
    }

    public function safeDown(): void
    {
        $this->dropForeignKey( 'fk-face-tenant', '{{%face}}' );
        $this->dropForeignKey( 'fk-face-collection', '{{%face}}' );
        $this->dropTable( '{{%face}}' );

        $this->dropForeignKey( 'fk-face-collection-tenant', '{{%face_collection}}' );
        $this->dropTable( '{{%face_collection}}' );
    }
}
