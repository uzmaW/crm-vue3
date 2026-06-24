<?php

declare(strict_types=1);

namespace packages\realtime\src\migrations;

use yii\db\Migration;

class m260624_000005_create_realtime_tables extends Migration
{
    public function safeUp(): void
    {
        $this->createTable( '{{%rt_channel}}', [
            'id' => $this->primaryKey(),
            'tenant_id' => $this->integer()->notNull(),
            'name' => $this->string( 100 )->notNull(),
            'type' => $this->string( 20 )->defaultValue( 'public' ),
            'settings' => $this->json(),
            'created_at' => $this->timestamp()->defaultExpression( 'CURRENT_TIMESTAMP' ),
            'updated_at' => $this->timestamp()->defaultExpression( 'CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP' ),
        ], 'ENGINE=InnoDB' );
        $this->createIndex( 'idx-rt-channel-tenant', '{{%rt_channel}}', 'tenant_id' );
        $this->createIndex( 'idx-rt-channel-name', '{{%rt_channel}}', ['tenant_id', 'name'], true );
        $this->addForeignKey( 'fk-rt-channel-tenant', '{{%rt_channel}}', 'tenant_id', '{{%tenant}}', 'id', 'CASCADE' );

        $this->createTable( '{{%rt_event}}', [
            'id' => $this->primaryKey(),
            'tenant_id' => $this->integer()->notNull(),
            'channel_id' => $this->integer()->notNull(),
            'event_name' => $this->string( 100 )->notNull(),
            'payload' => $this->text(),
            'created_at' => $this->timestamp()->defaultExpression( 'CURRENT_TIMESTAMP' ),
        ], 'ENGINE=InnoDB' );
        $this->createIndex( 'idx-rt-event-tenant', '{{%rt_event}}', 'tenant_id' );
        $this->createIndex( 'idx-rt-event-channel', '{{%rt_event}}', 'channel_id' );
        $this->addForeignKey( 'fk-rt-event-tenant', '{{%rt_event}}', 'tenant_id', '{{%tenant}}', 'id', 'CASCADE' );
        $this->addForeignKey( 'fk-rt-event-channel', '{{%rt_event}}', 'channel_id', '{{%rt_channel}}', 'id', 'CASCADE' );
    }

    public function safeDown(): void
    {
        $this->dropForeignKey( 'fk-rt-event-channel', '{{%rt_event}}' );
        $this->dropForeignKey( 'fk-rt-event-tenant', '{{%rt_event}}' );
        $this->dropTable( '{{%rt_event}}' );

        $this->dropForeignKey( 'fk-rt-channel-tenant', '{{%rt_channel}}' );
        $this->dropTable( '{{%rt_channel}}' );
    }
}
