<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCreatedByToProperties extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('created_by', 'properties')) {
            $this->forge->addColumn('properties', [
                'created_by' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                    'after'      => 'assigned_staff_id',
                ],
            ]);
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('created_by', 'properties')) {
            $this->forge->dropColumn('properties', 'created_by');
        }
    }
}
