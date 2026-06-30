<?php

declare(strict_types=1);

use yii\db\Migration;

/**
 * Handles the creation of tables for RBAC (Role-Based Access Control).
 */
class m260701_000001_create_rbac_tables extends Migration
{
    public function safeUp(): void
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        // Roles table
        $this->createTable('{{%role}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(64)->notNull()->unique(),
            'label' => $this->string(128)->notNull(),
            'description' => $this->text()->null(),
            'is_system' => $this->boolean()->notNull()->defaultValue(false),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ], $tableOptions);

        // Permissions table
        $this->createTable('{{%permission}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(128)->notNull()->unique(),
            'label' => $this->string(255)->notNull(),
            'description' => $this->text()->null(),
            'module' => $this->string(64)->notNull()->defaultValue('system'),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ], $tableOptions);

        // Role-Permission junction table
        $this->createTable('{{%role_permission}}', [
            'role_id' => $this->integer()->notNull(),
            'permission_id' => $this->integer()->notNull(),
            'PRIMARY KEY ([[role_id]], [[permission_id]])',
        ], $tableOptions);

        $this->addForeignKey(
            'fk-role_permission-role_id',
            '{{%role_permission}}',
            'role_id',
            '{{%role}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-role_permission-permission_id',
            '{{%role_permission}}',
            'permission_id',
            '{{%permission}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        // User-Role junction table
        $this->createTable('{{%user_role}}', [
            'user_id' => $this->integer()->notNull(),
            'role_id' => $this->integer()->notNull(),
            'PRIMARY KEY ([[user_id]], [[role_id]])',
        ], $tableOptions);

        $this->addForeignKey(
            'fk-user_role-user_id',
            '{{%user_role}}',
            'user_id',
            '{{%user}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-user_role-role_id',
            '{{%user_role}}',
            'role_id',
            '{{%role}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        // Seed default roles
        $time = time();
        $this->insert('{{%role}}', [
            'name' => 'admin',
            'label' => 'Administrator',
            'description' => 'Full system access with all permissions',
            'is_system' => true,
            'created_at' => $time,
            'updated_at' => $time,
        ]);
        $adminRoleId = $this->db->getLastInsertID();

        $this->insert('{{%role}}', [
            'name' => 'manager',
            'label' => 'Manager',
            'description' => 'Can manage CRM, Pages, and most features',
            'is_system' => false,
            'created_at' => $time,
            'updated_at' => $time,
        ]);
        $managerRoleId = $this->db->getLastInsertID();

        $this->insert('{{%role}}', [
            'name' => 'user',
            'label' => 'Regular User',
            'description' => 'Basic access to view and edit own data',
            'is_system' => false,
            'created_at' => $time,
            'updated_at' => $time,
        ]);
        $userRoleId = $this->db->getLastInsertID();

        $this->insert('{{%role}}', [
            'name' => 'viewer',
            'label' => 'Viewer',
            'description' => 'Read-only access',
            'is_system' => false,
            'created_at' => $time,
            'updated_at' => $time,
        ]);
        $viewerRoleId = $this->db->getLastInsertID();

        // Seed permissions by module
        $permissions = [
            // Dashboard
            ['name' => 'dashboard.view', 'label' => 'View Dashboard', 'module' => 'dashboard'],
            ['name' => 'dashboard.stats', 'label' => 'View Dashboard Statistics', 'module' => 'dashboard'],

            // CRM
            ['name' => 'crm.view', 'label' => 'View CRM', 'module' => 'crm'],
            ['name' => 'crm.contacts.create', 'label' => 'Create Contacts', 'module' => 'crm'],
            ['name' => 'crm.contacts.update', 'label' => 'Update Contacts', 'module' => 'crm'],
            ['name' => 'crm.contacts.delete', 'label' => 'Delete Contacts', 'module' => 'crm'],
            ['name' => 'crm.companies.create', 'label' => 'Create Companies', 'module' => 'crm'],
            ['name' => 'crm.companies.update', 'label' => 'Update Companies', 'module' => 'crm'],
            ['name' => 'crm.companies.delete', 'label' => 'Delete Companies', 'module' => 'crm'],
            ['name' => 'crm.deals.create', 'label' => 'Create Deals', 'module' => 'crm'],
            ['name' => 'crm.deals.update', 'label' => 'Update Deals', 'module' => 'crm'],
            ['name' => 'crm.deals.delete', 'label' => 'Delete Deals', 'module' => 'crm'],

            // Pages
            ['name' => 'pages.view', 'label' => 'View Pages', 'module' => 'pages'],
            ['name' => 'pages.create', 'label' => 'Create Pages', 'module' => 'pages'],
            ['name' => 'pages.update', 'label' => 'Update Pages', 'module' => 'pages'],
            ['name' => 'pages.delete', 'label' => 'Delete Pages', 'module' => 'pages'],

            // Media
            ['name' => 'media.view', 'label' => 'View Media', 'module' => 'media'],
            ['name' => 'media.upload', 'label' => 'Upload Media', 'module' => 'media'],
            ['name' => 'media.delete', 'label' => 'Delete Media', 'module' => 'media'],

            // AI
            ['name' => 'ai.view', 'label' => 'View AI', 'module' => 'ai'],
            ['name' => 'ai.agents.create', 'label' => 'Create AI Agents', 'module' => 'ai'],
            ['name' => 'ai.agents.update', 'label' => 'Update AI Agents', 'module' => 'ai'],
            ['name' => 'ai.agents.delete', 'label' => 'Delete AI Agents', 'module' => 'ai'],
            ['name' => 'ai.chat', 'label' => 'Use AI Chat', 'module' => 'ai'],

            // RAG
            ['name' => 'rag.view', 'label' => 'View RAG', 'module' => 'rag'],
            ['name' => 'rag.knowledge-bases.create', 'label' => 'Create Knowledge Bases', 'module' => 'rag'],
            ['name' => 'rag.knowledge-bases.update', 'label' => 'Update Knowledge Bases', 'module' => 'rag'],
            ['name' => 'rag.knowledge-bases.delete', 'label' => 'Delete Knowledge Bases', 'module' => 'rag'],
            ['name' => 'rag.chat', 'label' => 'Use RAG Chat', 'module' => 'rag'],

            // Tenants
            ['name' => 'tenants.view', 'label' => 'View Tenants', 'module' => 'tenants'],
            ['name' => 'tenants.create', 'label' => 'Create Tenants', 'module' => 'tenants'],
            ['name' => 'tenants.update', 'label' => 'Update Tenants', 'module' => 'tenants'],
            ['name' => 'tenants.delete', 'label' => 'Delete Tenants', 'module' => 'tenants'],

            // Users
            ['name' => 'users.view', 'label' => 'View Users', 'module' => 'users'],
            ['name' => 'users.create', 'label' => 'Create Users', 'module' => 'users'],
            ['name' => 'users.update', 'label' => 'Update Users', 'module' => 'users'],
            ['name' => 'users.delete', 'label' => 'Delete Users', 'module' => 'users'],
            ['name' => 'users.assign-roles', 'label' => 'Assign Roles to Users', 'module' => 'users'],

            // Roles
            ['name' => 'roles.view', 'label' => 'View Roles', 'module' => 'roles'],
            ['name' => 'roles.create', 'label' => 'Create Roles', 'module' => 'roles'],
            ['name' => 'roles.update', 'label' => 'Update Roles', 'module' => 'roles'],
            ['name' => 'roles.delete', 'label' => 'Delete Roles', 'module' => 'roles'],
            ['name' => 'roles.assign-permissions', 'label' => 'Assign Permissions to Roles', 'module' => 'roles'],

            // Booking
            ['name' => 'booking.view', 'label' => 'View Bookings', 'module' => 'booking'],
            ['name' => 'booking.create', 'label' => 'Create Bookings', 'module' => 'booking'],
            ['name' => 'booking.update', 'label' => 'Update Bookings', 'module' => 'booking'],
            ['name' => 'booking.delete', 'label' => 'Delete Bookings', 'module' => 'booking'],

            // KPI
            ['name' => 'kpi.view', 'label' => 'View KPIs', 'module' => 'kpi'],

            // Cache
            ['name' => 'cache.manage', 'label' => 'Manage Cache', 'module' => 'cache'],
        ];

        $permissionIds = [];
        foreach ($permissions as $perm) {
            $this->insert('{{%permission}}', array_merge($perm, [
                'created_at' => $time,
                'updated_at' => $time,
            ]));
            $permissionIds[$perm['name']] = $this->db->getLastInsertID();
        }

        // Assign ALL permissions to admin
        foreach ($permissionIds as $permId) {
            $this->insert('{{%role_permission}}', [
                'role_id' => $adminRoleId,
                'permission_id' => $permId,
            ]);
        }

        // Assign manager permissions (all except users/roles management)
        foreach ($permissionIds as $permName => $permId) {
            if (!str_starts_with($permName, 'users.') && !str_starts_with($permName, 'roles.') && !str_starts_with($permName, 'cache.')) {
                $this->insert('{{%role_permission}}', [
                    'role_id' => $managerRoleId,
                    'permission_id' => $permId,
                ]);
            }
        }

        // Assign user permissions (view + own-data editing)
        $userPerms = [
            'dashboard.view', 'dashboard.stats',
            'crm.view', 'crm.contacts.create', 'crm.contacts.update',
            'crm.companies.create', 'crm.companies.update',
            'crm.deals.create', 'crm.deals.update',
            'pages.view', 'pages.create', 'pages.update',
            'media.view', 'media.upload',
            'ai.view', 'ai.chat',
            'rag.view', 'rag.chat',
            'booking.view', 'booking.create', 'booking.update',
            'kpi.view',
        ];
        foreach ($userPerms as $permName) {
            if (isset($permissionIds[$permName])) {
                $this->insert('{{%role_permission}}', [
                    'role_id' => $userRoleId,
                    'permission_id' => $permissionIds[$permName],
                ]);
            }
        }

        // Assign viewer permissions (read-only)
        $viewerPerms = [
            'dashboard.view', 'dashboard.stats',
            'crm.view',
            'pages.view',
            'media.view',
            'ai.view',
            'rag.view',
            'booking.view',
            'kpi.view',
        ];
        foreach ($viewerPerms as $permName) {
            if (isset($permissionIds[$permName])) {
                $this->insert('{{%role_permission}}', [
                    'role_id' => $viewerRoleId,
                    'permission_id' => $permissionIds[$permName],
                ]);
            }
        }

        // Assign admin role to first user
        $this->insert('{{%user_role}}', [
            'user_id' => 1,
            'role_id' => $adminRoleId,
        ]);
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk-user_role-role_id', '{{%user_role}}');
        $this->dropForeignKey('fk-user_role-user_id', '{{%user_role}}');
        $this->dropTable('{{%user_role}}');

        $this->dropForeignKey('fk-role_permission-permission_id', '{{%role_permission}}');
        $this->dropForeignKey('fk-role_permission-role_id', '{{%role_permission}}');
        $this->dropTable('{{%role_permission}}');

        $this->dropTable('{{%permission}}');
        $this->dropTable('{{%role}}');
    }
}
