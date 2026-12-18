<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class EnhanceOperationsVerificationAndHandover extends Migration
{
    public function up()
    {
        $db = $this->db;

        // 1. Staff KYC verification remarks & timestamp
        if (! $db->fieldExists('kyc_remarks', 'staff_profiles')) {
            $this->forge->addColumn('staff_profiles', [
                'kyc_remarks'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true, 'after' => 'kyc_verified_by'],
                'kyc_verified_at' => ['type' => 'DATETIME', 'null' => true, 'after' => 'kyc_remarks'],
            ]);
        }

        // 2. Property ownership verification & document deduplication
        if (! $db->fieldExists('ownership_verified', 'properties')) {
            $this->forge->addColumn('properties', [
                'ownership_verified'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0, 'after' => 'status'],
                'ownership_verified_by' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true, 'after' => 'ownership_verified'],
                'ownership_verified_at' => ['type' => 'DATETIME', 'null' => true, 'after' => 'ownership_verified_by'],
            ]);
        }
        if (! $db->fieldExists('document_hash', 'property_documents')) {
            $this->forge->addColumn('property_documents', [
                'document_hash'      => ['type' => 'VARCHAR', 'constraint' => 64, 'null' => true, 'after' => 'file_path'],
                'checklist_category' => ['type' => 'VARCHAR', 'constraint' => 60, 'null' => true, 'after' => 'document_hash'],
            ]);
        }

        // 3. Inspections: reinspection link & report notes
        if (! $db->fieldExists('parent_inspection_id', 'property_inspections')) {
            $this->forge->addColumn('property_inspections', [
                'parent_inspection_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true, 'after' => 'assigned_to'],
                'is_reinspection'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0, 'after' => 'parent_inspection_id'],
                'reinspection_reason'  => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true, 'after' => 'is_reinspection'],
            ]);
        }

        // 4. Maintenance: vendor, completion evidence, customer confirmation
        if (! $db->fieldExists('vendor_name', 'maintenance_requests')) {
            $this->forge->addColumn('maintenance_requests', [
                'vendor_name'                 => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true, 'after' => 'assigned_to'],
                'vendor_mobile'               => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true, 'after' => 'vendor_name'],
                'completion_proof_path'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true, 'after' => 'resolution_notes'],
                'customer_confirmed'          => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0, 'after' => 'completion_proof_path'],
                'customer_confirmation_notes' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true, 'after' => 'customer_confirmed'],
                'customer_confirmed_at'       => ['type' => 'DATETIME', 'null' => true, 'after' => 'customer_confirmation_notes'],
            ]);
        }

        // 5. Possession & Handover clearance gates + maker-checker approval
        if (! $db->fieldExists('payment_clearance_verified', 'possession_forms')) {
            $this->forge->addColumn('possession_forms', [
                'payment_clearance_verified'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0, 'after' => 'keys_handed_over'],
                'agreement_verified'            => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0, 'after' => 'payment_clearance_verified'],
                'inspection_clearance_verified' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0, 'after' => 'agreement_verified'],
                'utility_docs_verified'         => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0, 'after' => 'inspection_clearance_verified'],
                'access_cards_count'            => ['type' => 'INT', 'constraint' => 4, 'default' => 2, 'after' => 'utility_docs_verified'],
                'customer_acknowledgement_notes'=> ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true, 'after' => 'signed_by_customer'],
                'acknowledged_at'               => ['type' => 'DATETIME', 'null' => true, 'after' => 'customer_acknowledgement_notes'],
                'approved_by'                   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true, 'after' => 'created_by'],
                'approved_at'                   => ['type' => 'DATETIME', 'null' => true, 'after' => 'approved_by'],
            ]);
        }

        // 6. Invoices cancellation authorization & payments duplicate ref protection
        if (! $db->fieldExists('cancelled_by', 'invoices')) {
            $this->forge->addColumn('invoices', [
                'cancelled_by'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true, 'after' => 'status'],
                'cancelled_at'        => ['type' => 'DATETIME', 'null' => true, 'after' => 'cancelled_by'],
                'cancellation_reason' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true, 'after' => 'cancelled_at'],
            ]);
        }

        $db->query("UPDATE payments SET reference_number = NULL WHERE reference_number = ''");
        $idxExists = $db->query("SHOW INDEX FROM payments WHERE Key_name = 'uq_payments_reference_number'")->getResultArray();
        if (empty($idxExists)) {
            $db->query("ALTER TABLE payments ADD UNIQUE KEY uq_payments_reference_number (reference_number)");
        }
    }

    public function down()
    {
        $db = $this->db;
        $idxExists = $db->query("SHOW INDEX FROM payments WHERE Key_name = 'uq_payments_reference_number'")->getResultArray();
        if (! empty($idxExists)) {
            $db->query("ALTER TABLE payments DROP INDEX uq_payments_reference_number");
        }
        $drops = [
            'staff_profiles'       => ['kyc_remarks', 'kyc_verified_at'],
            'properties'           => ['ownership_verified', 'ownership_verified_by', 'ownership_verified_at'],
            'property_documents'   => ['document_hash', 'checklist_category'],
            'property_inspections' => ['parent_inspection_id', 'is_reinspection', 'reinspection_reason'],
            'maintenance_requests' => ['vendor_name', 'vendor_mobile', 'completion_proof_path', 'customer_confirmed', 'customer_confirmation_notes', 'customer_confirmed_at'],
            'possession_forms'     => ['payment_clearance_verified', 'agreement_verified', 'inspection_clearance_verified', 'utility_docs_verified', 'access_cards_count', 'customer_acknowledgement_notes', 'acknowledged_at', 'approved_by', 'approved_at'],
            'invoices'             => ['cancelled_by', 'cancelled_at', 'cancellation_reason'],
        ];
        foreach ($drops as $table => $cols) {
            foreach ($cols as $col) {
                if ($db->fieldExists($col, $table)) {
                    $this->forge->dropColumn($table, $col);
                }
            }
        }
    }
}
