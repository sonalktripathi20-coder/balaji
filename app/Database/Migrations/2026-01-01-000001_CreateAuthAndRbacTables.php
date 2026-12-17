<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAuthAndRbacTables extends Migration
{
    public function up()
    {
        $tableAttrs = ['ENGINE' => 'InnoDB', 'DEFAULT CHARSET' => 'utf8mb4', 'COLLATE' => 'utf8mb4_unicode_ci'];

        // 1. roles
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'            => ['type' => 'VARCHAR', 'constraint' => 80],
            'slug'            => ['type' => 'VARCHAR', 'constraint' => 50],
            'description'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'dashboard_route' => ['type' => 'VARCHAR', 'constraint' => 100, 'default' => '/dashboard'],
            'is_system'       => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'is_active'       => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('slug');
        $this->forge->createTable('roles', true, $tableAttrs);

        // 2. permissions
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'module'      => ['type' => 'VARCHAR', 'constraint' => 60],
            'action'      => ['type' => 'VARCHAR', 'constraint' => 60],
            'slug'        => ['type' => 'VARCHAR', 'constraint' => 120],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 120],
            'description' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('slug');
        $this->forge->addKey('module');
        $this->forge->createTable('permissions', true, $tableAttrs);

        // 3. role_permissions
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'role_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'permission_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['role_id', 'permission_id']);
        $this->forge->addForeignKey('role_id', 'roles', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('permission_id', 'permissions', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('role_permissions', true, $tableAttrs);

        // 4. users
        $this->forge->addField([
            'id'                    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'role_id'               => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'user_code'             => ['type' => 'VARCHAR', 'constraint' => 30],
            'full_name'             => ['type' => 'VARCHAR', 'constraint' => 120],
            'email'                 => ['type' => 'VARCHAR', 'constraint' => 150],
            'mobile'                => ['type' => 'VARCHAR', 'constraint' => 25, 'null' => true],
            'password_hash'         => ['type' => 'VARCHAR', 'constraint' => 255],
            'avatar'                => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'is_active'             => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'failed_login_attempts' => ['type' => 'INT', 'constraint' => 5, 'default' => 0],
            'locked_until'          => ['type' => 'DATETIME', 'null' => true],
            'two_factor_enabled'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'last_login_at'         => ['type' => 'DATETIME', 'null' => true],
            'last_login_ip'         => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => true],
            'created_at'            => ['type' => 'DATETIME', 'null' => true],
            'updated_at'            => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'            => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('user_code');
        $this->forge->addUniqueKey('email');
        $this->forge->addKey('role_id');
        $this->forge->addForeignKey('role_id', 'roles', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('users', true, $tableAttrs);

        // 5. user_permissions
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'permission_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'allowed'       => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['user_id', 'permission_id']);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('permission_id', 'permissions', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('user_permissions', true, $tableAttrs);

        // 6. login_histories
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'email'          => ['type' => 'VARCHAR', 'constraint' => 150],
            'role_slug'      => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'status'         => ['type' => 'ENUM', 'constraint' => ['Success', 'Failed', 'Locked'], 'default' => 'Success'],
            'ip_address'     => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => true],
            'user_agent'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'failure_reason' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['user_id', 'created_at']);
        $this->forge->createTable('login_histories', true, $tableAttrs);

        // 7. audit_logs
        $this->forge->addField([
            'id'              => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'auto_increment' => true],
            'user_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'user_name'       => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'role_slug'       => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'action'          => ['type' => 'VARCHAR', 'constraint' => 60],
            'module'          => ['type' => 'VARCHAR', 'constraint' => 60],
            'entity_type'     => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'entity_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'description'     => ['type' => 'TEXT', 'null' => true],
            'old_values_json' => ['type' => 'LONGTEXT', 'null' => true],
            'new_values_json' => ['type' => 'LONGTEXT', 'null' => true],
            'ip_address'      => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => true],
            'user_agent'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['module', 'action']);
        $this->forge->addKey('user_id');
        $this->forge->addKey('created_at');
        $this->forge->createTable('audit_logs', true, $tableAttrs);

        // 8. system_settings
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'setting_group' => ['type' => 'VARCHAR', 'constraint' => 60],
            'setting_key'   => ['type' => 'VARCHAR', 'constraint' => 100],
            'setting_value' => ['type' => 'LONGTEXT', 'null' => true],
            'value_type'    => ['type' => 'ENUM', 'constraint' => ['string', 'number', 'boolean', 'json'], 'default' => 'string'],
            'description'   => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'updated_by'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('setting_key');
        $this->forge->addKey('setting_group');
        $this->forge->createTable('system_settings', true, $tableAttrs);
    }

    public function down()
    {
        $this->forge->dropTable('system_settings', true);
        $this->forge->dropTable('audit_logs', true);
        $this->forge->dropTable('login_histories', true);
        $this->forge->dropTable('user_permissions', true);
        $this->forge->dropTable('users', true);
        $this->forge->dropTable('role_permissions', true);
        $this->forge->dropTable('permissions', true);
        $this->forge->dropTable('roles', true);
    }
}
