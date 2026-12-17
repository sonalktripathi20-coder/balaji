<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCustomerAndPropertyTables extends Migration
{
    public function up()
    {
        $tableAttrs = ['ENGINE' => 'InnoDB', 'DEFAULT CHARSET' => 'utf8mb4', 'COLLATE' => 'utf8mb4_unicode_ci'];

        // customers
        $this->forge->addField([
            'id'                => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'customer_code'     => ['type' => 'VARCHAR', 'constraint' => 30],
            'full_name'         => ['type' => 'VARCHAR', 'constraint' => 140],
            'mobile'            => ['type' => 'VARCHAR', 'constraint' => 25],
            'alt_mobile'        => ['type' => 'VARCHAR', 'constraint' => 25, 'null' => true],
            'email'             => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'address'           => ['type' => 'TEXT', 'null' => true],
            'city'              => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'dob'               => ['type' => 'DATE', 'null' => true],
            'pan_number'        => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'aadhaar_last4'     => ['type' => 'VARCHAR', 'constraint' => 8, 'null' => true],
            'industry_type_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'kyc_status'        => ['type' => 'ENUM', 'constraint' => ['Pending', 'Submitted', 'Verified', 'Rejected'], 'default' => 'Pending'],
            'kyc_verified_by'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'kyc_verified_at'   => ['type' => 'DATETIME', 'null' => true],
            'kyc_remarks'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'assigned_staff_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'registration_date' => ['type' => 'DATE', 'null' => true],
            'notes'             => ['type' => 'TEXT', 'null' => true],
            'is_active'         => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
            'updated_at'        => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('customer_code');
        $this->forge->addKey('mobile');
        $this->forge->addKey('email');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('industry_type_id', 'industry_types', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('assigned_staff_id', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('customers', true, $tableAttrs);

        // customer_roles
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'customer_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'role_type'   => ['type' => 'ENUM', 'constraint' => ['Buyer', 'Seller', 'Owner', 'Tenant', 'Investor']],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['customer_id', 'role_type']);
        $this->forge->addForeignKey('customer_id', 'customers', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('customer_roles', true, $tableAttrs);

        // owners
        $this->forge->addField([
            'id'                => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'customer_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'user_id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'owner_code'        => ['type' => 'VARCHAR', 'constraint' => 30],
            'bank_name'         => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'account_number'    => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'ifsc_code'         => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'pan_number'        => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'gst_number'        => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'payout_preference' => ['type' => 'VARCHAR', 'constraint' => 40, 'default' => 'Bank Transfer'],
            'notes'             => ['type' => 'TEXT', 'null' => true],
            'is_active'         => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
            'updated_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('customer_id');
        $this->forge->addUniqueKey('owner_code');
        $this->forge->addForeignKey('customer_id', 'customers', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('owners', true, $tableAttrs);

        // tenants
        $this->forge->addField([
            'id'                         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'customer_id'                => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'user_id'                    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'tenant_code'                => ['type' => 'VARCHAR', 'constraint' => 30],
            'occupation'                 => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'employer_name'              => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'emergency_contact_name'     => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'emergency_contact_mobile'   => ['type' => 'VARCHAR', 'constraint' => 25, 'null' => true],
            'police_verification_status' => ['type' => 'ENUM', 'constraint' => ['Pending', 'Submitted', 'Verified'], 'default' => 'Pending'],
            'notes'                      => ['type' => 'TEXT', 'null' => true],
            'is_active'                  => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'                 => ['type' => 'DATETIME', 'null' => true],
            'updated_at'                 => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('customer_id');
        $this->forge->addUniqueKey('tenant_code');
        $this->forge->addForeignKey('customer_id', 'customers', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('tenants', true, $tableAttrs);

        // properties
        $this->forge->addField([
            'id'                   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'property_code'        => ['type' => 'VARCHAR', 'constraint' => 35],
            'title'                => ['type' => 'VARCHAR', 'constraint' => 180],
            'owner_id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'assigned_staff_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'zone_id'              => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'location_id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'sub_location_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'property_type_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'sub_property_type_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'builder_id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'building_id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'unit_number'          => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'floor_number'         => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'total_floors'         => ['type' => 'INT', 'constraint' => 5, 'null' => true],
            'carpet_area'          => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => '0.00'],
            'builtup_area'         => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => '0.00'],
            'area_unit'            => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'Sq.Ft.'],
            'bhk'                  => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'facing'               => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'furnishing_status'    => ['type' => 'ENUM', 'constraint' => ['Unfurnished', 'Semi-Furnished', 'Fully Furnished'], 'default' => 'Semi-Furnished'],
            'service_category'     => ['type' => 'ENUM', 'constraint' => ['Buy', 'Rent', 'Both'], 'default' => 'Buy'],
            'expected_sale_price'  => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => '0.00'],
            'expected_rent'        => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => '0.00'],
            'security_deposit'     => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => '0.00'],
            'maintenance_charges'  => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => '0.00'],
            'possession_status'    => ['type' => 'VARCHAR', 'constraint' => 40, 'default' => 'Ready to Move'],
            'status'               => ['type' => 'ENUM', 'constraint' => ['Available', 'Reserved', 'Rented', 'Sold', 'Under Maintenance', 'Inactive'], 'default' => 'Available'],
            'latitude'             => ['type' => 'DECIMAL', 'constraint' => '10,7', 'null' => true],
            'longitude'            => ['type' => 'DECIMAL', 'constraint' => '10,7', 'null' => true],
            'amenities_json'       => ['type' => 'TEXT', 'null' => true],
            'description'          => ['type' => 'TEXT', 'null' => true],
            'qr_token'             => ['type' => 'VARCHAR', 'constraint' => 64, 'null' => true],
            'qr_code_path'         => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'is_featured'          => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'is_active'            => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'           => ['type' => 'DATETIME', 'null' => true],
            'updated_at'           => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'           => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('property_code');
        $this->forge->addUniqueKey('qr_token');
        $this->forge->addKey('status');
        $this->forge->addKey(['zone_id', 'location_id']);
        $this->forge->addForeignKey('owner_id', 'owners', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('assigned_staff_id', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('zone_id', 'zones', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('location_id', 'locations', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('sub_location_id', 'sub_locations', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('property_type_id', 'property_types', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('sub_property_type_id', 'sub_property_types', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('builder_id', 'builders', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('building_id', 'buildings', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('properties', true, $tableAttrs);

        // property_images
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'property_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'file_name'   => ['type' => 'VARCHAR', 'constraint' => 180],
            'file_path'   => ['type' => 'VARCHAR', 'constraint' => 255],
            'caption'     => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'is_primary'  => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'sort_order'  => ['type' => 'INT', 'constraint' => 5, 'default' => 1],
            'uploaded_by' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('property_id', 'properties', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('property_images', true, $tableAttrs);

        // property_documents
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'property_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'document_type_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'title'            => ['type' => 'VARCHAR', 'constraint' => 150],
            'file_name'        => ['type' => 'VARCHAR', 'constraint' => 180],
            'file_path'        => ['type' => 'VARCHAR', 'constraint' => 255],
            'version'          => ['type' => 'INT', 'constraint' => 5, 'default' => 1],
            'status'           => ['type' => 'ENUM', 'constraint' => ['Pending', 'Verified', 'Rejected', 'Expired'], 'default' => 'Pending'],
            'uploaded_by'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'verified_by'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'verified_at'      => ['type' => 'DATETIME', 'null' => true],
            'expiry_date'      => ['type' => 'DATE', 'null' => true],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('property_id', 'properties', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('document_type_id', 'document_types', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('property_documents', true, $tableAttrs);

        // property_inspections
        $this->forge->addField([
            'id'                   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'property_id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'inspector_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'inspection_date'      => ['type' => 'DATE'],
            'condition_rating'     => ['type' => 'ENUM', 'constraint' => ['Excellent', 'Good', 'Fair', 'Needs Repair'], 'default' => 'Good'],
            'summary'              => ['type' => 'TEXT'],
            'issues_found'         => ['type' => 'TEXT', 'null' => true],
            'next_inspection_date' => ['type' => 'DATE', 'null' => true],
            'created_at'           => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('property_id', 'properties', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('property_inspections', true, $tableAttrs);

        // kyc_documents
        $this->forge->addField([
            'id'                  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'entity_type'         => ['type' => 'ENUM', 'constraint' => ['customer', 'channel_partner', 'owner', 'tenant'], 'default' => 'customer'],
            'entity_id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'document_type_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'document_number'     => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'file_name'           => ['type' => 'VARCHAR', 'constraint' => 180],
            'file_path'           => ['type' => 'VARCHAR', 'constraint' => 255],
            'verification_status' => ['type' => 'ENUM', 'constraint' => ['Pending', 'Verified', 'Rejected'], 'default' => 'Pending'],
            'verified_by'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'verified_at'         => ['type' => 'DATETIME', 'null' => true],
            'rejection_reason'    => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'expiry_date'         => ['type' => 'DATE', 'null' => true],
            'uploaded_by'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'created_at'          => ['type' => 'DATETIME', 'null' => true],
            'updated_at'          => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['entity_type', 'entity_id']);
        $this->forge->addForeignKey('document_type_id', 'document_types', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('kyc_documents', true, $tableAttrs);

        // document_versions
        $this->forge->addField([
            'id'                => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'document_category' => ['type' => 'VARCHAR', 'constraint' => 50],
            'document_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'version_number'    => ['type' => 'INT', 'constraint' => 5, 'default' => 1],
            'file_path'         => ['type' => 'VARCHAR', 'constraint' => 255],
            'uploaded_by'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'change_note'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['document_category', 'document_id']);
        $this->forge->createTable('document_versions', true, $tableAttrs);
    }

    public function down()
    {
        $this->forge->dropTable('document_versions', true);
        $this->forge->dropTable('kyc_documents', true);
        $this->forge->dropTable('property_inspections', true);
        $this->forge->dropTable('property_documents', true);
        $this->forge->dropTable('property_images', true);
        $this->forge->dropTable('properties', true);
        $this->forge->dropTable('tenants', true);
        $this->forge->dropTable('owners', true);
        $this->forge->dropTable('customer_roles', true);
        $this->forge->dropTable('customers', true);
    }
}
