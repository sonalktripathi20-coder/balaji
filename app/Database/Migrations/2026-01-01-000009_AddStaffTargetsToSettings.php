<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddStaffTargetsToSettings extends Migration
{
    public function up()
    {
        if (! $this->db->tableExists('system_settings')) {
            return;
        }
        $now = date('Y-m-d H:i:s');
        $rows = [
            ['workflow', 'staff_monthly_deals_target', '3', 'number', 'Monthly closed deals target per staff member'],
            ['workflow', 'staff_monthly_calls_target', '30', 'number', 'Monthly telecalling / follow-up target per staff member'],
        ];
        foreach ($rows as $r) {
            if (! $this->db->table('system_settings')->where('setting_key', $r[1])->get()->getRowArray()) {
                $this->db->table('system_settings')->insert([
                    'setting_group' => $r[0],
                    'setting_key'   => $r[1],
                    'setting_value' => $r[2],
                    'value_type'    => $r[3],
                    'description'   => $r[4],
                    'updated_by'    => 1,
                    'updated_at'    => $now,
                ]);
            }
        }
    }

    public function down()
    {
        if ($this->db->tableExists('system_settings')) {
            $this->db->table('system_settings')->whereIn('setting_key', ['staff_monthly_deals_target', 'staff_monthly_calls_target'])->delete();
        }
    }
}
