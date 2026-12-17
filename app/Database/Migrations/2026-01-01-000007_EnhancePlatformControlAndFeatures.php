<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class EnhancePlatformControlAndFeatures extends Migration
{
    public function up()
    {
        $tableAttrs = ['ENGINE' => 'InnoDB', 'DEFAULT CHARSET' => 'utf8mb4', 'COLLATE' => 'utf8mb4_unicode_ci'];

        // 1. modules (Dynamic Module Activation / Deactivation)
        if (! $this->db->tableExists('modules')) {
            $this->forge->addField([
                'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
                'slug'        => ['type' => 'VARCHAR', 'constraint' => 60],
                'name'        => ['type' => 'VARCHAR', 'constraint' => 100],
                'category'    => ['type' => 'VARCHAR', 'constraint' => 60, 'default' => 'Core'],
                'is_active'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
                'sort_order'  => ['type' => 'INT', 'constraint' => 5, 'default' => 1],
                'description' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'created_at'  => ['type' => 'DATETIME', 'null' => true],
                'updated_at'  => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('slug');
            $this->forge->createTable('modules', true, $tableAttrs);
        }

        // 2. commission_rules (Configurable Automated Channel Partner Commission Calculator)
        if (! $this->db->tableExists('commission_rules')) {
            $this->forge->addField([
                'id'                => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
                'name'              => ['type' => 'VARCHAR', 'constraint' => 120],
                'deal_type'         => ['type' => 'ENUM', 'constraint' => ['All', 'Sale', 'Rent'], 'default' => 'All'],
                'calc_type'         => ['type' => 'ENUM', 'constraint' => ['percentage', 'fixed'], 'default' => 'percentage'],
                'rate_or_amount'    => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => '1.50'],
                'min_deal_amount'   => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => '0.00'],
                'eligibility_stage' => ['type' => 'VARCHAR', 'constraint' => 60, 'default' => 'Successful'],
                'release_condition' => ['type' => 'ENUM', 'constraint' => ['On Deal Closure', 'On Payment Realized'], 'default' => 'On Deal Closure'],
                'is_active'         => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
                'created_at'        => ['type' => 'DATETIME', 'null' => true],
                'updated_at'        => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->createTable('commission_rules', true, $tableAttrs);
        }

        // 3. deal_stage_histories (Visual Deal Pipeline audit trail)
        if (! $this->db->tableExists('deal_stage_histories')) {
            $this->forge->addField([
                'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
                'deal_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
                'old_stage'  => ['type' => 'VARCHAR', 'constraint' => 60, 'null' => true],
                'new_stage'  => ['type' => 'VARCHAR', 'constraint' => 60],
                'changed_by' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
                'notes'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('deal_id');
            $this->forge->addForeignKey('deal_id', 'deals', 'id', 'CASCADE', 'CASCADE');
            $this->forge->addForeignKey('changed_by', 'users', 'id', 'SET NULL', 'CASCADE');
            $this->forge->createTable('deal_stage_histories', true, $tableAttrs);
        }

        // 4. Extend deals.stage ENUM to support Visual Pipeline stages cleanly alongside existing stages
        $this->db->query("ALTER TABLE `deals` MODIFY `stage` VARCHAR(60) NOT NULL DEFAULT 'New Inquiry'");

        // 5. Extend call_logs.outcome to support 'No Response' and 'Call Back' cleanly
        $this->db->query("ALTER TABLE `call_logs` MODIFY `outcome` VARCHAR(60) NOT NULL DEFAULT 'Interested'");

        // 6. Extend property_inspections for scheduled inspections, staff assignment, checklist & photos
        $colsToAdd = [];
        if (! $this->db->fieldExists('assigned_to', 'property_inspections')) {
            $colsToAdd['assigned_to'] = ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true, 'after' => 'inspector_id'];
        }
        if (! $this->db->fieldExists('status', 'property_inspections')) {
            $colsToAdd['status'] = ['type' => 'ENUM', 'constraint' => ['Scheduled', 'In Progress', 'Completed'], 'default' => 'Completed', 'after' => 'condition_rating'];
        }
        if (! $this->db->fieldExists('checklist_json', 'property_inspections')) {
            $colsToAdd['checklist_json'] = ['type' => 'LONGTEXT', 'null' => true, 'after' => 'issues_found'];
        }
        if (! $this->db->fieldExists('photos_json', 'property_inspections')) {
            $colsToAdd['photos_json'] = ['type' => 'LONGTEXT', 'null' => true, 'after' => 'checklist_json'];
        }
        if (! empty($colsToAdd)) {
            $this->forge->addColumn('property_inspections', $colsToAdd);
        }

        // 7. Extend staff_profiles with KYC status for Operations Staff KYC management
        if (! $this->db->fieldExists('kyc_status', 'staff_profiles')) {
            $this->forge->addColumn('staff_profiles', [
                'kyc_status' => [
                    'type'       => 'ENUM',
                    'constraint' => ['Pending', 'Submitted', 'Verified', 'Rejected'],
                    'default'    => 'Pending',
                    'after'      => 'is_active',
                ],
                'kyc_verified_by' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                    'after'      => 'kyc_status',
                ],
            ]);
        }

        // 8. Extend kyc_documents entity_type to support 'staff'
        $this->db->query("ALTER TABLE `kyc_documents` MODIFY `entity_type` ENUM('customer', 'channel_partner', 'owner', 'tenant', 'staff') NOT NULL DEFAULT 'customer'");

        // 9. Extend tasks to support team_name / department tag & deadline reminders
        if (! $this->db->fieldExists('team_label', 'tasks')) {
            $this->forge->addColumn('tasks', [
                'team_label' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 80,
                    'null'       => true,
                    'after'      => 'assigned_by',
                ],
            ]);
        }

        // 10. Extend maintenance_requests with deadline for Operations tracker
        if (! $this->db->fieldExists('deadline', 'maintenance_requests')) {
            $this->forge->addColumn('maintenance_requests', [
                'deadline' => [
                    'type'  => 'DATE',
                    'null'  => true,
                    'after' => 'assigned_to',
                ],
            ]);
        }
    }

    public function down()
    {
        $this->forge->dropTable('deal_stage_histories', true);
        $this->forge->dropTable('commission_rules', true);
        $this->forge->dropTable('modules', true);
    }
}
