<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class EnhanceChannelPartnerComplianceAndCommissions extends Migration
{
    public function up()
    {
        $db = $this->db;

        // 1. Commission rule versioning
        if (! $db->fieldExists('version', 'commission_rules')) {
            $this->forge->addColumn('commission_rules', [
                'version' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'default'    => 1,
                    'after'      => 'release_condition',
                ],
            ]);
        }

        // 2. Commissions: rule versioning snapshot, breakdown, payout request, disputes, reversal, unique UTR
        $commColumns = [];
        if (! $db->fieldExists('rule_id', 'commissions')) {
            $commColumns['rule_id'] = ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true, 'after' => 'property_id'];
        }
        if (! $db->fieldExists('rule_version', 'commissions')) {
            $commColumns['rule_version'] = ['type' => 'INT', 'constraint' => 11, 'null' => true, 'after' => 'rule_id'];
        }
        if (! $db->fieldExists('calculation_breakdown', 'commissions')) {
            $commColumns['calculation_breakdown'] = ['type' => 'TEXT', 'null' => true, 'after' => 'net_payable'];
        }
        if (! $db->fieldExists('payout_request_status', 'commissions')) {
            $commColumns['payout_request_status'] = ['type' => "ENUM('None','Requested','Approved','Rejected')", 'default' => 'None', 'after' => 'payout_status'];
        }
        if (! $db->fieldExists('payout_requested_at', 'commissions')) {
            $commColumns['payout_requested_at'] = ['type' => 'DATETIME', 'null' => true, 'after' => 'payout_request_status'];
        }
        if (! $db->fieldExists('dispute_status', 'commissions')) {
            $commColumns['dispute_status'] = ['type' => "ENUM('None','Open','Resolved','Rejected')", 'default' => 'None', 'after' => 'payment_reference'];
        }
        if (! $db->fieldExists('dispute_reason', 'commissions')) {
            $commColumns['dispute_reason'] = ['type' => 'TEXT', 'null' => true, 'after' => 'dispute_status'];
        }
        if (! $db->fieldExists('dispute_resolution', 'commissions')) {
            $commColumns['dispute_resolution'] = ['type' => 'TEXT', 'null' => true, 'after' => 'dispute_reason'];
        }
        if (! $db->fieldExists('disputed_at', 'commissions')) {
            $commColumns['disputed_at'] = ['type' => 'DATETIME', 'null' => true, 'after' => 'dispute_resolution'];
        }
        if (! $db->fieldExists('is_reversed', 'commissions')) {
            $commColumns['is_reversed'] = ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0, 'after' => 'disputed_at'];
        }
        if (! $db->fieldExists('reversed_at', 'commissions')) {
            $commColumns['reversed_at'] = ['type' => 'DATETIME', 'null' => true, 'after' => 'is_reversed'];
        }
        if (! $db->fieldExists('reversal_reason', 'commissions')) {
            $commColumns['reversal_reason'] = ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true, 'after' => 'reversed_at'];
        }
        if ($commColumns !== []) {
            $this->forge->addColumn('commissions', $commColumns);
        }

        // Normalize blank payment_reference to NULL before adding unique index
        $db->query("UPDATE commissions SET payment_reference = NULL WHERE payment_reference = ''");
        $idxExists = $db->query("SHOW INDEX FROM commissions WHERE Key_name = 'uq_commissions_payment_reference'")->getResultArray();
        if (empty($idxExists)) {
            $db->query("ALTER TABLE commissions ADD UNIQUE KEY uq_commissions_payment_reference (payment_reference)");
        }

        // Backfill calculation_breakdown and rule_version on existing seeded rows if missing
        $db->query("UPDATE commissions SET rule_version = 1 WHERE rule_version IS NULL");
        $db->query("UPDATE commissions SET calculation_breakdown = CONCAT('Deal ₹', FORMAT(deal_amount, 2), ' × ', commission_percent, '% = Gross ₹', FORMAT(commission_amount, 2), ' | TDS ', tds_percent, '% (-₹', FORMAT(tds_amount, 2), ') = Net ₹', FORMAT(net_payable, 2), ' (Rule v', COALESCE(rule_version, 1), ')') WHERE calculation_breakdown IS NULL OR calculation_breakdown = ''");

        // 3. Channel partner agreement fields
        $cpColumns = [];
        if (! $db->fieldExists('agreement_code', 'channel_partners')) {
            $cpColumns['agreement_code'] = ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true, 'after' => 'kyc_status'];
        }
        if (! $db->fieldExists('agreement_file_path', 'channel_partners')) {
            $cpColumns['agreement_file_path'] = ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true, 'after' => 'agreement_code'];
        }
        if (! $db->fieldExists('agreement_status', 'channel_partners')) {
            $cpColumns['agreement_status'] = ['type' => "ENUM('Pending','Active','Expiring Soon','Expired')", 'default' => 'Pending', 'after' => 'agreement_file_path'];
        }
        if (! $db->fieldExists('agreement_start_date', 'channel_partners')) {
            $cpColumns['agreement_start_date'] = ['type' => 'DATE', 'null' => true, 'after' => 'agreement_status'];
        }
        if (! $db->fieldExists('agreement_expiry_date', 'channel_partners')) {
            $cpColumns['agreement_expiry_date'] = ['type' => 'DATE', 'null' => true, 'after' => 'agreement_start_date'];
        }
        if ($cpColumns !== []) {
            $this->forge->addColumn('channel_partners', $cpColumns);
        }

        // Seed realistic active agreement dates on existing channel partners if blank
        $db->query("UPDATE channel_partners SET agreement_code = CONCAT('CPA-', partner_code), agreement_status = 'Active', agreement_start_date = COALESCE(agreement_start_date, '2026-04-01'), agreement_expiry_date = COALESCE(agreement_expiry_date, '2027-03-31') WHERE agreement_code IS NULL");
    }

    public function down()
    {
        $db = $this->db;
        $idxExists = $db->query("SHOW INDEX FROM commissions WHERE Key_name = 'uq_commissions_payment_reference'")->getResultArray();
        if (! empty($idxExists)) {
            $db->query("ALTER TABLE commissions DROP INDEX uq_commissions_payment_reference");
        }
        foreach (['rule_id','rule_version','calculation_breakdown','payout_request_status','payout_requested_at','dispute_status','dispute_reason','dispute_resolution','disputed_at','is_reversed','reversed_at','reversal_reason'] as $col) {
            if ($db->fieldExists($col, 'commissions')) {
                $this->forge->dropColumn('commissions', $col);
            }
        }
        if ($db->fieldExists('version', 'commission_rules')) {
            $this->forge->dropColumn('commission_rules', 'version');
        }
        foreach (['agreement_code','agreement_file_path','agreement_status','agreement_start_date','agreement_expiry_date'] as $col) {
            if ($db->fieldExists($col, 'channel_partners')) {
                $this->forge->dropColumn('channel_partners', $col);
            }
        }
    }
}
