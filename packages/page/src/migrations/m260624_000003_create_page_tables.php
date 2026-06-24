<?php

declare(strict_types=1);

namespace packages\page\src\migrations;

use yii\db\Migration;

class m260624_000003_create_page_tables extends Migration
{
    public function safeUp(): void
    {
        // Page template
        $this->createTable( '{{%page_template}}', [
            'id' => $this->primaryKey(),
            'tenant_id' => $this->integer()->notNull(),
            'name' => $this->string( 100 )->notNull(),
            'content' => $this->text(),
            'settings' => $this->json(),
            'created_at' => $this->timestamp()->defaultExpression( 'CURRENT_TIMESTAMP' ),
            'updated_at' => $this->timestamp()->defaultExpression( 'CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP' ),
        ], 'ENGINE=InnoDB' );

        $this->createIndex( 'idx-page-template-tenant', '{{%page_template}}', 'tenant_id' );
        $this->addForeignKey( 'fk-page-template-tenant', '{{%page_template}}', 'tenant_id', '{{%tenant}}', 'id', 'CASCADE' );

        // Page
        $this->createTable( '{{%page}}', [
            'id' => $this->primaryKey(),
            'tenant_id' => $this->integer()->notNull(),
            'title' => $this->string( 255 )->notNull(),
            'slug' => $this->string( 255 )->notNull(),
            'content' => $this->text(),
            'template_id' => $this->integer(),
            'status' => $this->string( 20 )->defaultValue( 'draft' ),
            'meta' => $this->json(),
            'created_at' => $this->timestamp()->defaultExpression( 'CURRENT_TIMESTAMP' ),
            'updated_at' => $this->timestamp()->defaultExpression( 'CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP' ),
        ], 'ENGINE=InnoDB' );

        $this->createIndex( 'idx-page-tenant', '{{%page}}', 'tenant_id' );
        $this->createIndex( 'idx-page-slug', '{{%page}}', ['tenant_id', 'slug'], true );
        $this->addForeignKey( 'fk-page-tenant', '{{%page}}', 'tenant_id', '{{%tenant}}', 'id', 'CASCADE' );
        $this->addForeignKey( 'fk-page-template', '{{%page}}', 'template_id', '{{%page_template}}', 'id', 'SET NULL' );

        // Page block
        $this->createTable( '{{%page_block}}', [
            'id' => $this->primaryKey(),
            'tenant_id' => $this->integer()->notNull(),
            'name' => $this->string( 100 )->notNull(),
            'type' => $this->string( 50 )->notNull(),
            'content' => $this->text(),
            'settings' => $this->json(),
            'created_at' => $this->timestamp()->defaultExpression( 'CURRENT_TIMESTAMP' ),
            'updated_at' => $this->timestamp()->defaultExpression( 'CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP' ),
        ], 'ENGINE=InnoDB' );

        $this->createIndex( 'idx-page-block-tenant', '{{%page_block}}', 'tenant_id' );
        $this->addForeignKey( 'fk-page-block-tenant', '{{%page_block}}', 'tenant_id', '{{%tenant}}', 'id', 'CASCADE' );
    }

    public function safeDown(): void
    {
        $this->dropForeignKey( 'fk-page-block-tenant', '{{%page_block}}' );
        $this->dropTable( '{{%page_block}}' );

        $this->dropForeignKey( 'fk-page-template', '{{%page}}' );
        $this->dropForeignKey( 'fk-page-tenant', '{{%page}}' );
        $this->dropTable( '{{%page}}' );

        $this->dropForeignKey( 'fk-page-template-tenant', '{{%page_template}}' );
        $this->dropTable( '{{%page_template}}' );
    }
}
