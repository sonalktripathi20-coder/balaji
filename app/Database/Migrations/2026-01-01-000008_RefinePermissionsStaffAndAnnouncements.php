<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RefinePermissionsStaffAndAnnouncements extends Migration
{
    public function up()
    {
        $now = date('Y-m-d H:i:s');

        // 1. Departments master table (for Super Admin Platform Settings & Staff Management)
        if (! $this->db->tableExists('departments')) {
            $this->forge->addField([
                'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
                'code'         => ['type' => 'VARCHAR', 'constraint' => 30, 'unique' => true],
                'name'         => ['type' => 'VARCHAR', 'constraint' => 120],
                'head_user_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
                'description'  => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'is_active'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
                'created_at'   => ['type' => 'DATETIME', 'null' => true],
                'updated_at'   => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->createTable('departments', true);
        }

        // 2. Staff Instructions & Announcements (Super Admin -> Individual Staff or Broadcast)
        if (! $this->db->tableExists('staff_announcements')) {
            $this->forge->addField([
                'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
                'title'          => ['type' => 'VARCHAR', 'constraint' => 180],
                'message'        => ['type' => 'TEXT'],
                'target_user_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
                'priority'       => ['type' => 'ENUM', 'constraint' => ['Normal', 'High', 'Urgent'], 'default' => 'Normal'],
                'created_by'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
                'created_at'     => ['type' => 'DATETIME', 'null' => true],
                'updated_at'     => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('target_user_id');
            $this->forge->createTable('staff_announcements', true);
        }

        // 3. Task review / admin feedback columns
        if ($this->db->tableExists('tasks')) {
            if (! $this->db->fieldExists('review_status', 'tasks')) {
                $this->forge->addColumn('tasks', [
                    'review_status' => [
                        'type'       => 'ENUM',
                        'constraint' => ['None', 'Pending Review', 'Approved', 'Revision Requested'],
                        'default'    => 'None',
                        'after'      => 'status',
                    ],
                ]);
            }
            if (! $this->db->fieldExists('admin_feedback', 'tasks')) {
                $this->forge->addColumn('tasks', [
                    'admin_feedback' => ['type' => 'TEXT', 'null' => true, 'after' => 'completion_notes'],
                ]);
            }
        }

        // 4. Document verification remarks columns
        if ($this->db->tableExists('kyc_documents') && ! $this->db->fieldExists('remarks', 'kyc_documents')) {
            $this->forge->addColumn('kyc_documents', [
                'remarks' => ['type' => 'TEXT', 'null' => true, 'after' => 'verification_status'],
            ]);
        }
        if ($this->db->tableExists('property_documents') && ! $this->db->fieldExists('verification_remarks', 'property_documents')) {
            $this->forge->addColumn('property_documents', [
                'verification_remarks' => ['type' => 'TEXT', 'null' => true, 'after' => 'status'],
            ]);
        }

        // 5. Seed initial Departments if empty
        if ($this->db->tableExists('departments') && $this->db->table('departments')->countAllResults() === 0) {
            $this->db->table('departments')->insertBatch([
                ['code' => 'DEPT-SALES', 'name' => 'Sales & Leasing', 'head_user_id' => 1, 'description' => 'Property sourcing, client advisory & deal closures', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['code' => 'DEPT-CALL', 'name' => 'Telecalling & CRM', 'head_user_id' => 1, 'description' => 'Outbound lead qualification, callbacks & reminders', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['code' => 'DEPT-OPS', 'name' => 'Operations & Compliance', 'head_user_id' => 4, 'description' => 'KYC verification, agreements, inspections & handover', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['code' => 'DEPT-FIN', 'name' => 'Finance & Billing', 'head_user_id' => 1, 'description' => 'Invoices, GST tax billing, payments & partner payouts', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['code' => 'DEPT-CP', 'name' => 'Channel Partner Network', 'head_user_id' => 1, 'description' => 'External broker referrals & commission settlements', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ]);
        }

        // 6. Seed AI API configuration keys if absent
        if ($this->db->tableExists('system_settings')) {
            $aiSettings = [
                ['notifications', 'ai_api_key', '', 'string', 'Optional OpenAI-compatible API key (leave empty for DB-grounded Demo Mode)'],
                ['notifications', 'ai_api_url', 'https://api.openai.com/v1/chat/completions', 'string', 'External AI chat completions endpoint'],
                ['notifications', 'ai_model', 'gpt-4o-mini', 'string', 'External AI model identifier when API key is configured'],
            ];
            foreach ($aiSettings as $as) {
                if (! $this->db->table('system_settings')->where('setting_key', $as[1])->get()->getRowArray()) {
                    $this->db->table('system_settings')->insert([
                        'setting_group' => $as[0],
                        'setting_key'   => $as[1],
                        'setting_value' => $as[2],
                        'value_type'    => $as[3],
                        'description'   => $as[4],
                        'updated_by'    => 1,
                        'updated_at'    => $now,
                    ]);
                }
            }
        }
    }

    public function down()
    {
        $this->forge->dropTable('staff_announcements', true);
        $this->forge->dropTable('departments', true);
    }
}
