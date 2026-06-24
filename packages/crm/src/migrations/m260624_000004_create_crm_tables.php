<?php

declare(strict_types=1);

namespace packages\crm\src\migrations;

use yii\db\Migration;

class m260624_000004_create_crm_tables extends Migration
{
    public function safeUp(): void
    {
        // Company
        $this->createTable( '{{%crm_company}}', [
            'id' => $this->primaryKey(),
            'tenant_id' => $this->integer()->notNull(),
            'name' => $this->string( 255 )->notNull(),
            'industry' => $this->string( 255 ),
            'website' => $this->string( 255 ),
            'created_at' => $this->timestamp()->defaultExpression( 'CURRENT_TIMESTAMP' ),
            'updated_at' => $this->timestamp()->defaultExpression( 'CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP' ),
        ], 'ENGINE=InnoDB' );
        $this->createIndex( 'idx-crm-company-tenant', '{{%crm_company}}', 'tenant_id' );
        $this->addForeignKey( 'fk-crm-company-tenant', '{{%crm_company}}', 'tenant_id', '{{%tenant}}', 'id', 'CASCADE' );

        // Contact
        $this->createTable( '{{%crm_contact}}', [
            'id' => $this->primaryKey(),
            'tenant_id' => $this->integer()->notNull(),
            'first_name' => $this->string( 100 )->notNull(),
            'last_name' => $this->string( 100 ),
            'email' => $this->string( 100 ),
            'phone' => $this->string( 50 ),
            'position' => $this->string( 100 ),
            'company_id' => $this->integer(),
            'created_by' => $this->integer(),
            'created_at' => $this->timestamp()->defaultExpression( 'CURRENT_TIMESTAMP' ),
            'updated_at' => $this->timestamp()->defaultExpression( 'CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP' ),
        ], 'ENGINE=InnoDB' );
        $this->createIndex( 'idx-crm-contact-tenant', '{{%crm_contact}}', 'tenant_id' );
        $this->createIndex( 'idx-crm-contact-email', '{{%crm_contact}}', ['tenant_id', 'email'], true );
        $this->addForeignKey( 'fk-crm-contact-tenant', '{{%crm_contact}}', 'tenant_id', '{{%tenant}}', 'id', 'CASCADE' );
        $this->addForeignKey( 'fk-crm-contact-company', '{{%crm_contact}}', 'company_id', '{{%crm_company}}', 'id', 'SET NULL' );

        // Pipeline
        $this->createTable( '{{%crm_pipeline}}', [
            'id' => $this->primaryKey(),
            'tenant_id' => $this->integer()->notNull(),
            'name' => $this->string( 100 )->notNull(),
            'is_default' => $this->boolean()->defaultValue( false ),
        ], 'ENGINE=InnoDB' );
        $this->createIndex( 'idx-crm-pipeline-tenant', '{{%crm_pipeline}}', 'tenant_id' );
        $this->addForeignKey( 'fk-crm-pipeline-tenant', '{{%crm_pipeline}}', 'tenant_id', '{{%tenant}}', 'id', 'CASCADE' );

        // Pipeline Stage
        $this->createTable( '{{%crm_pipeline_stage}}', [
            'id' => $this->primaryKey(),
            'pipeline_id' => $this->integer()->notNull(),
            'name' => $this->string( 100 )->notNull(),
            'position' => $this->integer()->defaultValue( 0 ),
            'probability' => $this->integer()->defaultValue( 0 ),
        ], 'ENGINE=InnoDB' );
        $this->createIndex( 'idx-crm-stage-pipeline', '{{%crm_pipeline_stage}}', 'pipeline_id' );
        $this->addForeignKey( 'fk-crm-stage-pipeline', '{{%crm_pipeline_stage}}', 'pipeline_id', '{{%crm_pipeline}}', 'id', 'CASCADE' );

        // Deal
        $this->createTable( '{{%crm_deal}}', [
            'id' => $this->primaryKey(),
            'tenant_id' => $this->integer()->notNull(),
            'title' => $this->string( 255 )->notNull(),
            'amount' => $this->decimal( 12, 2 )->defaultValue( 0 ),
            'pipeline_id' => $this->integer()->notNull(),
            'stage_id' => $this->integer()->notNull(),
            'contact_id' => $this->integer(),
            'company_id' => $this->integer(),
            'status' => $this->string( 20 )->defaultValue( 'open' ),
            'created_at' => $this->timestamp()->defaultExpression( 'CURRENT_TIMESTAMP' ),
            'updated_at' => $this->timestamp()->defaultExpression( 'CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP' ),
        ], 'ENGINE=InnoDB' );
        $this->createIndex( 'idx-crm-deal-tenant', '{{%crm_deal}}', 'tenant_id' );
        $this->createIndex( 'idx-crm-deal-status', '{{%crm_deal}}', ['tenant_id', 'status'] );
        $this->addForeignKey( 'fk-crm-deal-tenant', '{{%crm_deal}}', 'tenant_id', '{{%tenant}}', 'id', 'CASCADE' );
        $this->addForeignKey( 'fk-crm-deal-pipeline', '{{%crm_deal}}', 'pipeline_id', '{{%crm_pipeline}}', 'id' );
        $this->addForeignKey( 'fk-crm-deal-stage', '{{%crm_deal}}', 'stage_id', '{{%crm_pipeline_stage}}', 'id' );
        $this->addForeignKey( 'fk-crm-deal-contact', '{{%crm_deal}}', 'contact_id', '{{%crm_contact}}', 'id', 'SET NULL' );
        $this->addForeignKey( 'fk-crm-deal-company', '{{%crm_deal}}', 'company_id', '{{%crm_company}}', 'id', 'SET NULL' );

        // Activity
        $this->createTable( '{{%crm_activity}}', [
            'id' => $this->primaryKey(),
            'tenant_id' => $this->integer()->notNull(),
            'type' => $this->string( 20 )->notNull(),
            'subject' => $this->string( 255 )->notNull(),
            'body' => $this->text(),
            'contact_id' => $this->integer(),
            'deal_id' => $this->integer(),
            'due_date' => $this->timestamp()->null(),
            'created_by' => $this->integer(),
            'created_at' => $this->timestamp()->defaultExpression( 'CURRENT_TIMESTAMP' ),
            'updated_at' => $this->timestamp()->defaultExpression( 'CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP' ),
        ], 'ENGINE=InnoDB' );
        $this->createIndex( 'idx-crm-activity-tenant', '{{%crm_activity}}', 'tenant_id' );
        $this->createIndex( 'idx-crm-activity-contact', '{{%crm_activity}}', 'contact_id' );
        $this->createIndex( 'idx-crm-activity-deal', '{{%crm_activity}}', 'deal_id' );
        $this->addForeignKey( 'fk-crm-activity-tenant', '{{%crm_activity}}', 'tenant_id', '{{%tenant}}', 'id', 'CASCADE' );
        $this->addForeignKey( 'fk-crm-activity-contact', '{{%crm_activity}}', 'contact_id', '{{%crm_contact}}', 'id', 'SET NULL' );
        $this->addForeignKey( 'fk-crm-activity-deal', '{{%crm_activity}}', 'deal_id', '{{%crm_deal}}', 'id', 'SET NULL' );
    }

    public function safeDown(): void
    {
        $this->dropForeignKey( 'fk-crm-activity-deal', '{{%crm_activity}}' );
        $this->dropForeignKey( 'fk-crm-activity-contact', '{{%crm_activity}}' );
        $this->dropForeignKey( 'fk-crm-activity-tenant', '{{%crm_activity}}' );
        $this->dropTable( '{{%crm_activity}}' );

        $this->dropForeignKey( 'fk-crm-deal-company', '{{%crm_deal}}' );
        $this->dropForeignKey( 'fk-crm-deal-contact', '{{%crm_deal}}' );
        $this->dropForeignKey( 'fk-crm-deal-stage', '{{%crm_deal}}' );
        $this->dropForeignKey( 'fk-crm-deal-pipeline', '{{%crm_deal}}' );
        $this->dropForeignKey( 'fk-crm-deal-tenant', '{{%crm_deal}}' );
        $this->dropTable( '{{%crm_deal}}' );

        $this->dropForeignKey( 'fk-crm-stage-pipeline', '{{%crm_pipeline_stage}}' );
        $this->dropTable( '{{%crm_pipeline_stage}}' );

        $this->dropForeignKey( 'fk-crm-pipeline-tenant', '{{%crm_pipeline}}' );
        $this->dropTable( '{{%crm_pipeline}}' );

        $this->dropForeignKey( 'fk-crm-contact-company', '{{%crm_contact}}' );
        $this->dropForeignKey( 'fk-crm-contact-tenant', '{{%crm_contact}}' );
        $this->dropTable( '{{%crm_contact}}' );

        $this->dropForeignKey( 'fk-crm-company-tenant', '{{%crm_company}}' );
        $this->dropTable( '{{%crm_company}}' );
    }
}
