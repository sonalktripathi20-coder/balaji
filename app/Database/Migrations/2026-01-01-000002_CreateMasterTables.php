<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMasterTables extends Migration
{
    public function up()
    {
        $tableAttrs = ['ENGINE' => 'InnoDB', 'DEFAULT CHARSET' => 'utf8mb4', 'COLLATE' => 'utf8mb4_unicode_ci'];

        // zones
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 100],
            'code'        => ['type' => 'VARCHAR', 'constraint' => 30],
            'state'       => ['type' => 'VARCHAR', 'constraint' => 80, 'default' => 'Maharashtra'],
            'description' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'is_active'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('code');
        $this->forge->createTable('zones', true, $tableAttrs);

        // locations
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'zone_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 120],
            'city'       => ['type' => 'VARCHAR', 'constraint' => 80, 'default' => 'Mumbai'],
            'pincode'    => ['type' => 'VARCHAR', 'constraint' => 15, 'null' => true],
            'latitude'   => ['type' => 'DECIMAL', 'constraint' => '10,7', 'null' => true],
            'longitude'  => ['type' => 'DECIMAL', 'constraint' => '10,7', 'null' => true],
            'is_active'  => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('zone_id');
        $this->forge->addForeignKey('zone_id', 'zones', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('locations', true, $tableAttrs);

        // sub_locations
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'location_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 120],
            'landmark'    => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'pincode'     => ['type' => 'VARCHAR', 'constraint' => 15, 'null' => true],
            'is_active'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('location_id');
        $this->forge->addForeignKey('location_id', 'locations', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('sub_locations', true, $tableAttrs);

        // staff_types
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 80],
            'code'        => ['type' => 'VARCHAR', 'constraint' => 30],
            'description' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'is_active'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('code');
        $this->forge->createTable('staff_types', true, $tableAttrs);

        // staff_profiles
        $this->forge->addField([
            'id'                    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'               => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'staff_code'            => ['type' => 'VARCHAR', 'constraint' => 30],
            'staff_type_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'zone_id'               => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'location_id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'assigned_zone_ids'     => ['type' => 'TEXT', 'null' => true],
            'assigned_location_ids' => ['type' => 'TEXT', 'null' => true],
            'designation'           => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'department'            => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'joining_date'          => ['type' => 'DATE', 'null' => true],
            'salary'                => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => '0.00'],
            'commission_eligible'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'reporting_manager_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'is_active'             => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'            => ['type' => 'DATETIME', 'null' => true],
            'updated_at'            => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('user_id');
        $this->forge->addUniqueKey('staff_code');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('staff_type_id', 'staff_types', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('zone_id', 'zones', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('location_id', 'locations', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('staff_profiles', true, $tableAttrs);

        // industry_types
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 100],
            'description' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'is_active'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('industry_types', true, $tableAttrs);

        // property_types
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 80],
            'code'        => ['type' => 'VARCHAR', 'constraint' => 30],
            'description' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'is_active'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('code');
        $this->forge->createTable('property_types', true, $tableAttrs);

        // sub_property_types
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'property_type_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'name'             => ['type' => 'VARCHAR', 'constraint' => 80],
            'code'             => ['type' => 'VARCHAR', 'constraint' => 30],
            'description'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'is_active'        => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('property_type_id');
        $this->forge->addForeignKey('property_type_id', 'property_types', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('sub_property_types', true, $tableAttrs);

        // builders
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'           => ['type' => 'VARCHAR', 'constraint' => 120],
            'code'           => ['type' => 'VARCHAR', 'constraint' => 30],
            'contact_person' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'mobile'         => ['type' => 'VARCHAR', 'constraint' => 25, 'null' => true],
            'email'          => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'rera_number'    => ['type' => 'VARCHAR', 'constraint' => 60, 'null' => true],
            'address'        => ['type' => 'TEXT', 'null' => true],
            'is_active'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('code');
        $this->forge->createTable('builders', true, $tableAttrs);

        // buildings
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'builder_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'zone_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'location_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'sub_location_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'name'            => ['type' => 'VARCHAR', 'constraint' => 140],
            'code'            => ['type' => 'VARCHAR', 'constraint' => 30],
            'total_floors'    => ['type' => 'INT', 'constraint' => 5, 'default' => 1],
            'rera_id'         => ['type' => 'VARCHAR', 'constraint' => 60, 'null' => true],
            'address'         => ['type' => 'TEXT', 'null' => true],
            'completion_year' => ['type' => 'INT', 'constraint' => 4, 'null' => true],
            'amenities_json'  => ['type' => 'TEXT', 'null' => true],
            'is_active'       => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('code');
        $this->forge->addForeignKey('builder_id', 'builders', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('zone_id', 'zones', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('location_id', 'locations', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('sub_location_id', 'sub_locations', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('buildings', true, $tableAttrs);

        // document_types
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'         => ['type' => 'VARCHAR', 'constraint' => 100],
            'code'         => ['type' => 'VARCHAR', 'constraint' => 40],
            'category'     => ['type' => 'VARCHAR', 'constraint' => 60],
            'is_mandatory' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'has_expiry'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'description'  => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'is_active'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('code');
        $this->forge->createTable('document_types', true, $tableAttrs);

        // lead_sources
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 80],
            'code'        => ['type' => 'VARCHAR', 'constraint' => 30],
            'description' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'is_active'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('code');
        $this->forge->createTable('lead_sources', true, $tableAttrs);

        // lead_types
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 80],
            'code'        => ['type' => 'VARCHAR', 'constraint' => 30],
            'description' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'is_active'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('code');
        $this->forge->createTable('lead_types', true, $tableAttrs);

        // service_types
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 60],
            'code'        => ['type' => 'VARCHAR', 'constraint' => 30],
            'description' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'is_active'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('code');
        $this->forge->createTable('service_types', true, $tableAttrs);

        // inquiry_stages
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'             => ['type' => 'VARCHAR', 'constraint' => 80],
            'slug'             => ['type' => 'VARCHAR', 'constraint' => 60],
            'color'            => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'primary'],
            'sort_order'       => ['type' => 'INT', 'constraint' => 5, 'default' => 1],
            'is_default'       => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'is_terminal'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'requires_consent' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'is_active'        => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('slug');
        $this->forge->createTable('inquiry_stages', true, $tableAttrs);

        // tax_types
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 80],
            'code'        => ['type' => 'VARCHAR', 'constraint' => 30],
            'description' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'is_active'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('code');
        $this->forge->createTable('tax_types', true, $tableAttrs);

        // taxes
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'tax_type_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'name'         => ['type' => 'VARCHAR', 'constraint' => 80],
            'rate_percent' => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => '18.00'],
            'cgst_percent' => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => '9.00'],
            'sgst_percent' => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => '9.00'],
            'igst_percent' => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => '18.00'],
            'is_default'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'is_active'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('tax_type_id', 'tax_types', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('taxes', true, $tableAttrs);

        // payment_types
        $this->forge->addField([
            'id'                 => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'               => ['type' => 'VARCHAR', 'constraint' => 80],
            'code'               => ['type' => 'VARCHAR', 'constraint' => 30],
            'requires_reference' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'description'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'is_active'          => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'         => ['type' => 'DATETIME', 'null' => true],
            'updated_at'         => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('code');
        $this->forge->createTable('payment_types', true, $tableAttrs);

        // expense_categories
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 80],
            'code'        => ['type' => 'VARCHAR', 'constraint' => 30],
            'description' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'is_active'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('code');
        $this->forge->createTable('expense_categories', true, $tableAttrs);

        // possession_checklists
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'             => ['type' => 'VARCHAR', 'constraint' => 120],
            'property_type_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'items_json'       => ['type' => 'LONGTEXT'],
            'is_active'        => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('property_type_id', 'property_types', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('possession_checklists', true, $tableAttrs);
    }

    public function down()
    {
        $this->forge->dropTable('possession_checklists', true);
        $this->forge->dropTable('expense_categories', true);
        $this->forge->dropTable('payment_types', true);
        $this->forge->dropTable('taxes', true);
        $this->forge->dropTable('tax_types', true);
        $this->forge->dropTable('inquiry_stages', true);
        $this->forge->dropTable('service_types', true);
        $this->forge->dropTable('lead_types', true);
        $this->forge->dropTable('lead_sources', true);
        $this->forge->dropTable('document_types', true);
        $this->forge->dropTable('buildings', true);
        $this->forge->dropTable('builders', true);
        $this->forge->dropTable('sub_property_types', true);
        $this->forge->dropTable('property_types', true);
        $this->forge->dropTable('industry_types', true);
        $this->forge->dropTable('staff_profiles', true);
        $this->forge->dropTable('staff_types', true);
        $this->forge->dropTable('sub_locations', true);
        $this->forge->dropTable('locations', true);
        $this->forge->dropTable('zones', true);
    }
}
