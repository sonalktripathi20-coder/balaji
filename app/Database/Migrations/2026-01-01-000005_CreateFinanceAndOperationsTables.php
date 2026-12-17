<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFinanceAndOperationsTables extends Migration
{
    public function up()
    {
        $tableAttrs = ['ENGINE' => 'InnoDB', 'DEFAULT CHARSET' => 'utf8mb4', 'COLLATE' => 'utf8mb4_unicode_ci'];

        // invoices
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'invoice_number'  => ['type' => 'VARCHAR', 'constraint' => 45],
            'financial_year'  => ['type' => 'VARCHAR', 'constraint' => 15],
            'category'        => ['type' => 'ENUM', 'constraint' => ['Rental Invoice', 'Property Sale Invoice', 'Maintenance Invoice', 'Expense Invoice', 'Service Invoice', 'Other Charges'], 'default' => 'Rental Invoice'],
            'deal_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'agreement_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'property_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'customer_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'owner_id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'tenant_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'issue_date'      => ['type' => 'DATE'],
            'due_date'        => ['type' => 'DATE'],
            'subtotal'        => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => '0.00'],
            'discount_amount' => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => '0.00'],
            'tax_id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'tax_percent'     => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => '0.00'],
            'tax_amount'      => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => '0.00'],
            'late_fee_amount' => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => '0.00'],
            'total_amount'    => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => '0.00'],
            'paid_amount'     => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => '0.00'],
            'balance_amount'  => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => '0.00'],
            'status'          => ['type' => 'ENUM', 'constraint' => ['Paid', 'Partially Paid', 'Pending', 'Overdue', 'Cancelled', 'Refunded'], 'default' => 'Pending'],
            'notes'           => ['type' => 'TEXT', 'null' => true],
            'created_by'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('invoice_number');
        $this->forge->addKey(['status', 'due_date']);
        $this->forge->addForeignKey('deal_id', 'deals', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('agreement_id', 'agreements', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('property_id', 'properties', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('customer_id', 'customers', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('tax_id', 'taxes', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('invoices', true, $tableAttrs);

        // invoice_items
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'invoice_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'description' => ['type' => 'VARCHAR', 'constraint' => 255],
            'hsn_sac'     => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'quantity'    => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => '1.00'],
            'unit_price'  => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => '0.00'],
            'discount'    => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => '0.00'],
            'tax_percent' => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => '0.00'],
            'tax_amount'  => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => '0.00'],
            'line_total'  => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => '0.00'],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('invoice_id', 'invoices', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('invoice_items', true, $tableAttrs);

        // payments
        $this->forge->addField([
            'id'                    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'receipt_number'        => ['type' => 'VARCHAR', 'constraint' => 40],
            'invoice_id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'customer_id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'payment_type_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'payment_date'          => ['type' => 'DATE'],
            'amount'                => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => '0.00'],
            'is_advance'            => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'is_refund'             => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'reference_number'      => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'bank_name'             => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'reconciliation_status' => ['type' => 'ENUM', 'constraint' => ['Unreconciled', 'Reconciled'], 'default' => 'Reconciled'],
            'reconciled_by'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'reconciled_at'         => ['type' => 'DATETIME', 'null' => true],
            'notes'                 => ['type' => 'TEXT', 'null' => true],
            'recorded_by'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'created_at'            => ['type' => 'DATETIME', 'null' => true],
            'updated_at'            => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('receipt_number');
        $this->forge->addForeignKey('invoice_id', 'invoices', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('customer_id', 'customers', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('payment_type_id', 'payment_types', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('payments', true, $tableAttrs);

        // expenses
        $this->forge->addField([
            'id'                  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'expense_code'        => ['type' => 'VARCHAR', 'constraint' => 30],
            'expense_category_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'property_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'customer_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'title'               => ['type' => 'VARCHAR', 'constraint' => 160],
            'description'         => ['type' => 'TEXT', 'null' => true],
            'amount'              => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => '0.00'],
            'expense_date'        => ['type' => 'DATE'],
            'vendor_name'         => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'vendor_mobile'       => ['type' => 'VARCHAR', 'constraint' => 25, 'null' => true],
            'bill_file_path'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'payment_status'      => ['type' => 'ENUM', 'constraint' => ['Paid', 'Pending'], 'default' => 'Paid'],
            'approval_status'     => ['type' => 'ENUM', 'constraint' => ['Pending', 'Approved', 'Rejected'], 'default' => 'Pending'],
            'approved_by'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'approved_at'         => ['type' => 'DATETIME', 'null' => true],
            'approval_notes'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_by'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'created_at'          => ['type' => 'DATETIME', 'null' => true],
            'updated_at'          => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('expense_code');
        $this->forge->addForeignKey('expense_category_id', 'expense_categories', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('property_id', 'properties', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('customer_id', 'customers', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('expenses', true, $tableAttrs);

        // commissions
        $this->forge->addField([
            'id'                 => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'commission_code'    => ['type' => 'VARCHAR', 'constraint' => 30],
            'channel_partner_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'staff_id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'deal_id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'property_id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'deal_amount'        => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => '0.00'],
            'commission_percent' => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => '2.00'],
            'commission_amount'  => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => '0.00'],
            'tds_percent'        => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => '5.00'],
            'tds_amount'         => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => '0.00'],
            'net_payable'        => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => '0.00'],
            'approval_status'    => ['type' => 'ENUM', 'constraint' => ['Pending', 'Approved', 'Rejected'], 'default' => 'Pending'],
            'approved_by'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'approved_at'        => ['type' => 'DATETIME', 'null' => true],
            'payout_status'      => ['type' => 'ENUM', 'constraint' => ['Pending', 'Paid'], 'default' => 'Pending'],
            'paid_at'            => ['type' => 'DATETIME', 'null' => true],
            'payment_reference'  => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'notes'              => ['type' => 'TEXT', 'null' => true],
            'created_at'         => ['type' => 'DATETIME', 'null' => true],
            'updated_at'         => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('commission_code');
        $this->forge->addForeignKey('channel_partner_id', 'channel_partners', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('staff_id', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('deal_id', 'deals', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('property_id', 'properties', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('commissions', true, $tableAttrs);

        // tasks
        $this->forge->addField([
            'id'                    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'task_code'             => ['type' => 'VARCHAR', 'constraint' => 30],
            'title'                 => ['type' => 'VARCHAR', 'constraint' => 180],
            'description'           => ['type' => 'TEXT', 'null' => true],
            'assigned_to'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'assigned_by'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'property_id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'customer_id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'lead_id'               => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'deal_id'               => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'priority'              => ['type' => 'ENUM', 'constraint' => ['Low', 'Medium', 'High', 'Urgent'], 'default' => 'Medium'],
            'start_date'            => ['type' => 'DATE', 'null' => true],
            'deadline'              => ['type' => 'DATETIME'],
            'status'                => ['type' => 'ENUM', 'constraint' => ['Pending', 'In Progress', 'Completed', 'Overdue', 'Escalated'], 'default' => 'Pending'],
            'escalated_to'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'escalated_at'          => ['type' => 'DATETIME', 'null' => true],
            'completion_notes'      => ['type' => 'TEXT', 'null' => true],
            'completion_proof_path' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'completed_at'          => ['type' => 'DATETIME', 'null' => true],
            'created_at'            => ['type' => 'DATETIME', 'null' => true],
            'updated_at'            => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('task_code');
        $this->forge->addForeignKey('assigned_to', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('assigned_by', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('tasks', true, $tableAttrs);

        // task_updates
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'task_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'user_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'update_type'     => ['type' => 'ENUM', 'constraint' => ['Comment', 'Status Change', 'Attachment', 'Escalation', 'Reassignment'], 'default' => 'Comment'],
            'comment'         => ['type' => 'TEXT'],
            'attachment_path' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'old_status'      => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'new_status'      => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('task_id', 'tasks', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('task_updates', true, $tableAttrs);

        // maintenance_requests
        $this->forge->addField([
            'id'                   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'ticket_number'        => ['type' => 'VARCHAR', 'constraint' => 30],
            'property_id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'requested_by_user_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'owner_id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'tenant_id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'category'             => ['type' => 'VARCHAR', 'constraint' => 60, 'default' => 'Plumbing'],
            'title'                => ['type' => 'VARCHAR', 'constraint' => 160],
            'description'          => ['type' => 'TEXT'],
            'priority'             => ['type' => 'ENUM', 'constraint' => ['Low', 'Medium', 'High', 'Urgent'], 'default' => 'Medium'],
            'status'               => ['type' => 'ENUM', 'constraint' => ['Open', 'Assigned', 'In Progress', 'Resolved', 'Closed'], 'default' => 'Open'],
            'assigned_to'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'estimated_cost'       => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => '0.00'],
            'actual_cost'          => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => '0.00'],
            'resolution_notes'     => ['type' => 'TEXT', 'null' => true],
            'resolved_at'          => ['type' => 'DATETIME', 'null' => true],
            'created_at'           => ['type' => 'DATETIME', 'null' => true],
            'updated_at'           => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('ticket_number');
        $this->forge->addForeignKey('property_id', 'properties', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('requested_by_user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('maintenance_requests', true, $tableAttrs);

        // notification_templates
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'slug'          => ['type' => 'VARCHAR', 'constraint' => 80],
            'name'          => ['type' => 'VARCHAR', 'constraint' => 120],
            'channel'       => ['type' => 'ENUM', 'constraint' => ['In-App', 'Email', 'SMS', 'WhatsApp'], 'default' => 'In-App'],
            'subject'       => ['type' => 'VARCHAR', 'constraint' => 200],
            'body_template' => ['type' => 'TEXT'],
            'trigger_event' => ['type' => 'VARCHAR', 'constraint' => 80],
            'is_active'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('slug');
        $this->forge->createTable('notification_templates', true, $tableAttrs);

        // notifications
        $this->forge->addField([
            'id'              => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'auto_increment' => true],
            'user_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'title'           => ['type' => 'VARCHAR', 'constraint' => 180],
            'message'         => ['type' => 'TEXT'],
            'type'            => ['type' => 'ENUM', 'constraint' => ['Info', 'Success', 'Warning', 'Alert', 'Expiry', 'Task', 'Payment'], 'default' => 'Info'],
            'channel'         => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'In-App'],
            'reference_type'  => ['type' => 'VARCHAR', 'constraint' => 60, 'null' => true],
            'reference_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'action_url'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'is_read'         => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'read_at'         => ['type' => 'DATETIME', 'null' => true],
            'delivery_status' => ['type' => 'ENUM', 'constraint' => ['Sent', 'Demo Queued', 'Failed'], 'default' => 'Sent'],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['user_id', 'is_read']);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('notifications', true, $tableAttrs);
    }

    public function down()
    {
        $this->forge->dropTable('notifications', true);
        $this->forge->dropTable('notification_templates', true);
        $this->forge->dropTable('maintenance_requests', true);
        $this->forge->dropTable('task_updates', true);
        $this->forge->dropTable('tasks', true);
        $this->forge->dropTable('commissions', true);
        $this->forge->dropTable('expenses', true);
        $this->forge->dropTable('payments', true);
        $this->forge->dropTable('invoice_items', true);
        $this->forge->dropTable('invoices', true);
    }
}
