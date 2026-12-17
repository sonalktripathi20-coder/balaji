<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCrmAndDealTables extends Migration
{
    public function up()
    {
        $tableAttrs = ['ENGINE' => 'InnoDB', 'DEFAULT CHARSET' => 'utf8mb4', 'COLLATE' => 'utf8mb4_unicode_ci'];

        // channel_partners
        $this->forge->addField([
            'id'                      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'                 => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'partner_code'            => ['type' => 'VARCHAR', 'constraint' => 30],
            'referral_code'           => ['type' => 'VARCHAR', 'constraint' => 30],
            'company_name'            => ['type' => 'VARCHAR', 'constraint' => 140],
            'contact_name'            => ['type' => 'VARCHAR', 'constraint' => 120],
            'mobile'                  => ['type' => 'VARCHAR', 'constraint' => 25],
            'email'                   => ['type' => 'VARCHAR', 'constraint' => 150],
            'address'                 => ['type' => 'TEXT', 'null' => true],
            'city'                    => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'pan_number'              => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'gst_number'              => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'bank_name'               => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'account_number'          => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'ifsc_code'               => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'kyc_status'              => ['type' => 'ENUM', 'constraint' => ['Pending', 'Verified', 'Rejected'], 'default' => 'Pending'],
            'commission_rate_percent' => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => '2.00'],
            'is_active'               => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'              => ['type' => 'DATETIME', 'null' => true],
            'updated_at'              => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('partner_code');
        $this->forge->addUniqueKey('referral_code');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('channel_partners', true, $tableAttrs);

        // leads
        $this->forge->addField([
            'id'                     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'lead_code'              => ['type' => 'VARCHAR', 'constraint' => 30],
            'customer_id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'customer_name'          => ['type' => 'VARCHAR', 'constraint' => 140],
            'mobile'                 => ['type' => 'VARCHAR', 'constraint' => 25],
            'email'                  => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'lead_source_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'lead_type_id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'service_type_id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'property_type_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'preferred_zone_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'preferred_location_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'preferred_property_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'budget_min'             => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => '0.00'],
            'budget_max'             => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => '0.00'],
            'priority'               => ['type' => 'ENUM', 'constraint' => ['Hot', 'Warm', 'Cold'], 'default' => 'Warm'],
            'stage_id'               => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'assigned_staff_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'assigned_telecaller_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'channel_partner_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'next_followup_at'       => ['type' => 'DATETIME', 'null' => true],
            'consent_token'          => ['type' => 'VARCHAR', 'constraint' => 64, 'null' => true],
            'consent_status'         => ['type' => 'ENUM', 'constraint' => ['Pending', 'Confirmed', 'Declined'], 'default' => 'Pending'],
            'consent_responded_at'   => ['type' => 'DATETIME', 'null' => true],
            'consent_ip'             => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => true],
            'consent_channel'        => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'is_duplicate_flagged'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'duplicate_of_lead_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'remarks'                => ['type' => 'TEXT', 'null' => true],
            'status'                 => ['type' => 'ENUM', 'constraint' => ['Active', 'Converted', 'Lost', 'On Hold'], 'default' => 'Active'],
            'created_by'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'created_at'             => ['type' => 'DATETIME', 'null' => true],
            'updated_at'             => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('lead_code');
        $this->forge->addUniqueKey('consent_token');
        $this->forge->addKey('mobile');
        $this->forge->addKey('email');
        $this->forge->addForeignKey('customer_id', 'customers', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('lead_source_id', 'lead_sources', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('lead_type_id', 'lead_types', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('service_type_id', 'service_types', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('property_type_id', 'property_types', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('preferred_zone_id', 'zones', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('preferred_location_id', 'locations', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('preferred_property_id', 'properties', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('stage_id', 'inquiry_stages', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('assigned_staff_id', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('assigned_telecaller_id', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('channel_partner_id', 'channel_partners', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('leads', true, $tableAttrs);

        // inquiries
        $this->forge->addField([
            'id'                     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'inquiry_code'           => ['type' => 'VARCHAR', 'constraint' => 30],
            'lead_id'                => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'customer_id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'property_id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'service_type_id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'stage_id'               => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'assigned_staff_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'assigned_telecaller_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'channel_partner_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'budget'                 => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => '0.00'],
            'preferred_location'     => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'requirement_notes'      => ['type' => 'TEXT', 'null' => true],
            'consent_confirmed'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'status'                 => ['type' => 'ENUM', 'constraint' => ['Open', 'Qualified', 'Opportunity', 'Closed Won', 'Closed Lost', 'On Hold'], 'default' => 'Open'],
            'created_at'             => ['type' => 'DATETIME', 'null' => true],
            'updated_at'             => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('inquiry_code');
        $this->forge->addForeignKey('lead_id', 'leads', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('customer_id', 'customers', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('property_id', 'properties', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('stage_id', 'inquiry_stages', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('inquiries', true, $tableAttrs);

        // followups
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'lead_id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'inquiry_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'user_id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'followup_type'    => ['type' => 'ENUM', 'constraint' => ['Call', 'WhatsApp', 'Email', 'SMS', 'Meeting', 'Site Visit'], 'default' => 'Call'],
            'scheduled_at'     => ['type' => 'DATETIME'],
            'completed_at'     => ['type' => 'DATETIME', 'null' => true],
            'status'           => ['type' => 'ENUM', 'constraint' => ['Pending', 'Completed', 'Missed', 'Rescheduled'], 'default' => 'Pending'],
            'outcome'          => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'notes'            => ['type' => 'TEXT', 'null' => true],
            'next_followup_at' => ['type' => 'DATETIME', 'null' => true],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('lead_id', 'leads', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('followups', true, $tableAttrs);

        // call_logs
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'lead_id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'inquiry_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'customer_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'telecaller_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'phone_number'     => ['type' => 'VARCHAR', 'constraint' => 25],
            'call_direction'   => ['type' => 'ENUM', 'constraint' => ['Outbound', 'Inbound'], 'default' => 'Outbound'],
            'call_type'        => ['type' => 'ENUM', 'constraint' => ['Inquiry', 'Follow-up', 'Payment Reminder', 'Agreement Expiry'], 'default' => 'Inquiry'],
            'outcome'          => ['type' => 'ENUM', 'constraint' => ['Interested', 'Not Interested', 'No Answer', 'Call Back Later', 'Site Visit Required', 'Converted'], 'default' => 'Interested'],
            'duration_seconds' => ['type' => 'INT', 'constraint' => 8, 'default' => 0],
            'notes'            => ['type' => 'TEXT', 'null' => true],
            'next_callback_at' => ['type' => 'DATETIME', 'null' => true],
            'called_at'        => ['type' => 'DATETIME'],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('lead_id', 'leads', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('telecaller_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('call_logs', true, $tableAttrs);

        // site_visits
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'lead_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'inquiry_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'property_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'customer_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'staff_id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'scheduled_at'    => ['type' => 'DATETIME'],
            'visited_at'      => ['type' => 'DATETIME', 'null' => true],
            'status'          => ['type' => 'ENUM', 'constraint' => ['Scheduled', 'Completed', 'Cancelled', 'No Show'], 'default' => 'Scheduled'],
            'interest_rating' => ['type' => 'TINYINT', 'constraint' => 2, 'null' => true],
            'feedback'        => ['type' => 'TEXT', 'null' => true],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('lead_id', 'leads', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('property_id', 'properties', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('staff_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('site_visits', true, $tableAttrs);

        // opportunities
        $this->forge->addField([
            'id'                  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'opportunity_code'    => ['type' => 'VARCHAR', 'constraint' => 30],
            'lead_id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'inquiry_id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'customer_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'property_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'assigned_staff_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'channel_partner_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'service_type_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'estimated_value'     => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => '0.00'],
            'probability'         => ['type' => 'INT', 'constraint' => 3, 'default' => 50],
            'stage'               => ['type' => 'ENUM', 'constraint' => ['Opportunity Created', 'Negotiation', 'Booking', 'Documentation', 'Deal Successful', 'Deal On Hold', 'Deal Unsuccessful'], 'default' => 'Opportunity Created'],
            'expected_close_date' => ['type' => 'DATE', 'null' => true],
            'notes'               => ['type' => 'TEXT', 'null' => true],
            'created_at'          => ['type' => 'DATETIME', 'null' => true],
            'updated_at'          => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('opportunity_code');
        $this->forge->addForeignKey('lead_id', 'leads', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('customer_id', 'customers', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('property_id', 'properties', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('opportunities', true, $tableAttrs);

        // deals
        $this->forge->addField([
            'id'                        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'deal_code'                 => ['type' => 'VARCHAR', 'constraint' => 30],
            'opportunity_id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'lead_id'                   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'customer_id'               => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'owner_id'                  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'property_id'               => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'assigned_staff_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'channel_partner_id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'deal_type'                 => ['type' => 'ENUM', 'constraint' => ['Sale', 'Rent'], 'default' => 'Sale'],
            'stage'                     => ['type' => 'ENUM', 'constraint' => ['Opportunity Created', 'Negotiation', 'Booking', 'Documentation', 'Deal Successful', 'Deal On Hold', 'Deal Unsuccessful'], 'default' => 'Opportunity Created'],
            'deal_amount'               => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => '0.00'],
            'booking_amount'            => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => '0.00'],
            'security_deposit'          => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => '0.00'],
            'brokerage_percent'         => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => '2.00'],
            'commission_amount'         => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => '0.00'],
            'partner_commission_amount' => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => '0.00'],
            'deal_date'                 => ['type' => 'DATE', 'null' => true],
            'closure_date'              => ['type' => 'DATE', 'null' => true],
            'cancellation_reason'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'notes'                     => ['type' => 'TEXT', 'null' => true],
            'created_by'                => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'created_at'                => ['type' => 'DATETIME', 'null' => true],
            'updated_at'                => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('deal_code');
        $this->forge->addForeignKey('opportunity_id', 'opportunities', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('lead_id', 'leads', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('customer_id', 'customers', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('owner_id', 'owners', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('property_id', 'properties', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('assigned_staff_id', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('channel_partner_id', 'channel_partners', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('deals', true, $tableAttrs);

        // referrals
        $this->forge->addField([
            'id'                 => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'channel_partner_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'lead_id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'customer_id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'property_id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'referral_code_used' => ['type' => 'VARCHAR', 'constraint' => 30],
            'status'             => ['type' => 'ENUM', 'constraint' => ['Submitted', 'Qualified', 'Deal Created', 'Converted', 'Rejected'], 'default' => 'Submitted'],
            'notes'              => ['type' => 'TEXT', 'null' => true],
            'created_at'         => ['type' => 'DATETIME', 'null' => true],
            'updated_at'         => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('channel_partner_id', 'channel_partners', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('lead_id', 'leads', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('referrals', true, $tableAttrs);

        // agreements
        $this->forge->addField([
            'id'                      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'agreement_code'          => ['type' => 'VARCHAR', 'constraint' => 35],
            'deal_id'                 => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'property_id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'owner_id'                => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'tenant_id'               => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'customer_id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'agreement_type'          => ['type' => 'ENUM', 'constraint' => ['Rent Agreement', 'Sale Agreement', 'Leave & License'], 'default' => 'Rent Agreement'],
            'template_name'           => ['type' => 'VARCHAR', 'constraint' => 100, 'default' => 'Standard Residential Leave & License'],
            'start_date'              => ['type' => 'DATE'],
            'end_date'                => ['type' => 'DATE', 'null' => true],
            'lock_in_months'          => ['type' => 'INT', 'constraint' => 4, 'default' => 6],
            'notice_period_days'      => ['type' => 'INT', 'constraint' => 4, 'default' => 30],
            'monthly_rent'            => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => '0.00'],
            'security_deposit'        => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => '0.00'],
            'escalation_percent'      => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => '5.00'],
            'rent_due_day'            => ['type' => 'INT', 'constraint' => 2, 'default' => 5],
            'sale_amount'             => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => '0.00'],
            'terms_html'              => ['type' => 'LONGTEXT', 'null' => true],
            'file_path'               => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'status'                  => ['type' => 'ENUM', 'constraint' => ['Draft', 'Active', 'Expiring Soon', 'Renewed', 'Expired', 'Terminated'], 'default' => 'Active'],
            'renewal_of_agreement_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'termination_reason'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'terminated_at'           => ['type' => 'DATE', 'null' => true],
            'alert_60_sent'           => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'alert_45_sent'           => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'alert_30_sent'           => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'alert_15_sent'           => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'alert_7_sent'            => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'created_by'              => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'created_at'              => ['type' => 'DATETIME', 'null' => true],
            'updated_at'              => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('agreement_code');
        $this->forge->addKey(['end_date', 'status']);
        $this->forge->addForeignKey('deal_id', 'deals', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('property_id', 'properties', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('owner_id', 'owners', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('tenant_id', 'tenants', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('agreements', true, $tableAttrs);

        // possession_forms
        $this->forge->addField([
            'id'                       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'form_code'                => ['type' => 'VARCHAR', 'constraint' => 30],
            'property_id'              => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'deal_id'                  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'agreement_id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'customer_id'              => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'checklist_id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'checklist_responses_json' => ['type' => 'LONGTEXT', 'null' => true],
            'handover_date'            => ['type' => 'DATE', 'null' => true],
            'meter_reading_electric'   => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'meter_reading_water'      => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'keys_handed_over'         => ['type' => 'INT', 'constraint' => 4, 'default' => 2],
            'remarks'                  => ['type' => 'TEXT', 'null' => true],
            'status'                   => ['type' => 'ENUM', 'constraint' => ['Draft', 'Completed'], 'default' => 'Draft'],
            'signed_by_customer'       => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'created_by'               => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'created_at'               => ['type' => 'DATETIME', 'null' => true],
            'updated_at'               => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('form_code');
        $this->forge->addForeignKey('property_id', 'properties', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('checklist_id', 'possession_checklists', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('possession_forms', true, $tableAttrs);
    }

    public function down()
    {
        $this->forge->dropTable('possession_forms', true);
        $this->forge->dropTable('agreements', true);
        $this->forge->dropTable('referrals', true);
        $this->forge->dropTable('deals', true);
        $this->forge->dropTable('opportunities', true);
        $this->forge->dropTable('site_visits', true);
        $this->forge->dropTable('call_logs', true);
        $this->forge->dropTable('followups', true);
        $this->forge->dropTable('inquiries', true);
        $this->forge->dropTable('leads', true);
        $this->forge->dropTable('channel_partners', true);
    }
}
