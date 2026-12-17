<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class EnhancementSeeder extends Seeder
{
    public function run()
    {
        $db  = \Config\Database::connect();
        $now = date('Y-m-d H:i:s');

        // 1. Consolidate to strictly 4 main dashboard routes + /portal for Owner/Tenant self-service
        $db->table('roles')->where('slug', 'telecaller')->update([
            'dashboard_route' => '/staff/dashboard',
            'description'     => 'Authorized Telecalling Staff inside Staff Dashboard',
            'updated_at'      => $now,
        ]);
        $db->table('roles')->where('slug', 'owner')->update([
            'dashboard_route' => '/portal',
            'updated_at'      => $now,
        ]);
        $db->table('roles')->where('slug', 'tenant')->update([
            'dashboard_route' => '/portal',
            'updated_at'      => $now,
        ]);

        // 2. Seed global modules for Super Admin Dynamic Feature Access Control
        $modules = [
            ['properties', 'Properties & Inventory', 'Core', 1],
            ['customers', 'Customers & KYC', 'Core', 2],
            ['leads', 'Leads & Inquiries', 'CRM', 3],
            ['telecalling', 'Telecalling Desk', 'CRM', 4],
            ['deals', 'Deals & Pipeline', 'CRM', 5],
            ['agreements', 'Agreements & Vault', 'Legal', 6],
            ['documents', 'Document Verification', 'Legal', 7],
            ['invoices', 'Invoices & Billing', 'Finance', 8],
            ['payments', 'Payments & Receipts', 'Finance', 9],
            ['expenses', 'Expense Management', 'Finance', 10],
            ['tasks', 'Tasks & Escalations', 'Operations', 11],
            ['inspections', 'Property Inspections', 'Operations', 12],
            ['maintenance', 'Maintenance Tracker', 'Operations', 13],
            ['channel_partners', 'Channel Partners', 'Partner', 14],
            ['commissions', 'Commission Ledger', 'Partner', 15],
            ['reports', 'Reports & P&L Analytics', 'Intelligence', 16],
            ['smart_map', 'Interactive Property Map', 'Smart', 17],
            ['smart_matcher', 'Smart Property Matcher', 'Smart', 18],
            ['ai_chatbot', 'AI Realty Chatbot', 'Smart', 19],
        ];
        foreach ($modules as $idx => $m) {
            $exists = $db->table('modules')->where('slug', $m[0])->get()->getRowArray();
            if (! $exists) {
                $db->table('modules')->insert([
                    'slug'       => $m[0],
                    'name'       => $m[1],
                    'category'   => $m[2],
                    'is_active'  => 1,
                    'sort_order' => $m[3],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        // 3. Ensure comprehensive granular permissions (view, create, edit, delete, approve, export, manage)
        $granular = [
            'properties'       => ['view', 'create', 'edit', 'delete', 'approve', 'export', 'manage'],
            'customers'        => ['view', 'create', 'edit', 'delete', 'kyc_verify', 'export'],
            'leads'            => ['view', 'create', 'edit', 'delete', 'assign', 'approve', 'export'],
            'telecalling'      => ['view', 'log_call', 'export', 'manage'],
            'deals'            => ['view', 'create', 'edit', 'delete', 'approve', 'export'],
            'agreements'       => ['view', 'create', 'edit', 'renew', 'terminate', 'approve', 'export'],
            'documents'        => ['view', 'upload', 'verify', 'download', 'delete'],
            'invoices'         => ['view', 'create', 'edit', 'delete', 'approve', 'export'],
            'payments'         => ['view', 'record', 'reconcile', 'export'],
            'expenses'         => ['view', 'create', 'edit', 'approve', 'delete', 'export'],
            'tasks'            => ['view', 'create', 'update', 'delete', 'approve', 'escalate', 'export', 'manage'],
            'inspections'      => ['view', 'create', 'edit', 'approve', 'manage'],
            'maintenance'      => ['view', 'create', 'edit', 'approve', 'manage'],
            'channel_partners' => ['view', 'create', 'edit', 'verify', 'manage', 'approve_commission', 'export'],
            'reports'          => ['view', 'export'],
            'settings'         => ['view', 'manage'],
            'users'            => ['view', 'manage'],
            'audit'            => ['view'],
        ];
        foreach ($granular as $mod => $actions) {
            foreach ($actions as $act) {
                $slug = "{$mod}.{$act}";
                if (! $db->table('permissions')->where('slug', $slug)->get()->getRowArray()) {
                    $db->table('permissions')->insert([
                        'module'      => $mod,
                        'action'      => $act,
                        'slug'        => $slug,
                        'name'        => ucwords(str_replace('_', ' ', "{$mod} - {$act}")),
                        'description' => "Permission to {$act} in {$mod}",
                        'created_at'  => $now,
                        'updated_at'  => $now,
                    ]);
                }
            }
        }

        // Grant Super Admin ALL permissions
        $adminRole = $db->table('roles')->where('slug', 'super_admin')->get()->getRowArray();
        if ($adminRole) {
            foreach ($db->table('permissions')->select('id')->get()->getResultArray() as $permRow) {
                if (! $db->table('role_permissions')->where(['role_id' => $adminRole['id'], 'permission_id' => $permRow['id']])->get()->getRowArray()) {
                    $db->table('role_permissions')->insert(['role_id' => $adminRole['id'], 'permission_id' => $permRow['id'], 'created_at' => $now]);
                }
            }
        }

        // Grant Operations permissions for inspections, maintenance, channel_partners.verify, reports.export
        $opsRole = $db->table('roles')->where('slug', 'operations')->get()->getRowArray();
        if ($opsRole) {
            foreach (['inspections.view', 'inspections.create', 'inspections.edit', 'inspections.manage', 'maintenance.view', 'maintenance.create', 'maintenance.edit', 'maintenance.manage', 'channel_partners.view', 'channel_partners.verify', 'customers.kyc_verify', 'reports.export'] as $pslug) {
                $p = $db->table('permissions')->where('slug', $pslug)->get()->getRowArray();
                if ($p && ! $db->table('role_permissions')->where(['role_id' => $opsRole['id'], 'permission_id' => $p['id']])->get()->getRowArray()) {
                    $db->table('role_permissions')->insert(['role_id' => $opsRole['id'], 'permission_id' => $p['id'], 'created_at' => $now]);
                }
            }
        }
        // Strictly scope default Staff role to Personal Workspace (Leads, Properties, Customers, Deals, Tasks)
        // Super Admin dynamically grants Telecalling, Invoices, Expenses, Agreements, Inspections, Reports per staff member!
        $staffRole = $db->table('roles')->where('slug', 'staff')->get()->getRowArray();
        if ($staffRole) {
            $staffDefaults = [
                'properties.view', 'properties.create', 'properties.edit',
                'customers.view', 'customers.create', 'customers.edit',
                'leads.view', 'leads.create', 'leads.edit',
                'deals.view', 'deals.create', 'deals.edit',
                'tasks.view', 'tasks.update',
            ];
            $db->table('role_permissions')->where('role_id', $staffRole['id'])->delete();
            foreach ($staffDefaults as $pslug) {
                $p = $db->table('permissions')->where('slug', $pslug)->get()->getRowArray();
                if ($p) {
                    $db->table('role_permissions')->insert(['role_id' => $staffRole['id'], 'permission_id' => $p['id'], 'created_at' => $now]);
                }
            }
        }

        // Seed Staff Announcements if empty
        if ($db->tableExists('staff_announcements') && $db->table('staff_announcements')->countAllResults() === 0) {
            $db->table('staff_announcements')->insertBatch([
                ['title' => 'Q4 Site Visit Verification Protocol', 'message' => 'All scheduled site visits must have customer consent captured and a follow-up note logged within 4 hours.', 'target_user_id' => null, 'priority' => 'High', 'created_by' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['title' => 'Bandra West Listing Proof Required', 'message' => 'Rajesh: Please upload signed inspection photos for BRP-2026-001 before 6 PM.', 'target_user_id' => 2, 'priority' => 'Urgent', 'created_by' => 1, 'created_at' => $now, 'updated_at' => $now],
            ]);
        }

        // 4. Seed Configurable Commission Rules
        if ($db->table('commission_rules')->countAllResults() === 0) {
            $db->table('commission_rules')->insertBatch([
                ['name' => 'Standard Residential & Commercial Sale (1.5%)', 'deal_type' => 'Sale', 'calc_type' => 'percentage', 'rate_or_amount' => 1.50, 'min_deal_amount' => 500000, 'eligibility_stage' => 'Deal Successful', 'release_condition' => 'On Deal Closure', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['name' => 'Standard Leasing / Rental Deal (4.0% Annual Rent)', 'deal_type' => 'Rent', 'calc_type' => 'percentage', 'rate_or_amount' => 4.00, 'min_deal_amount' => 100000, 'eligibility_stage' => 'Deal Successful', 'release_condition' => 'On Payment Realized', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ]);
        }

        // 5. Seed Deal Stage Histories for existing deals
        if ($db->table('deal_stage_histories')->countAllResults() === 0) {
            $deals = $db->table('deals')->get()->getResultArray();
            foreach ($deals as $d) {
                $db->table('deal_stage_histories')->insert([
                    'deal_id'    => $d['id'],
                    'old_stage'  => 'New Inquiry',
                    'new_stage'  => $d['stage'],
                    'changed_by' => $d['assigned_staff_id'] ?? 1,
                    'notes'      => 'Initial pipeline stage recorded',
                    'created_at' => $d['created_at'] ?? $now,
                ]);
            }
        }

        // 6. Additional Platform Settings (Dashboard customization, Reminder automation, AI/Map integrations)
        $extraSettings = [
            ['workflow', 'task_priorities', 'Low,Medium,High,Urgent', 'string', 'Configured task priority levels'],
            ['workflow', 'lead_inactivity_hours', '48', 'number', 'Hours without follow-up before smart reminder fires'],
            ['workflow', 'enable_auto_reminders', '1', 'boolean', 'Enable smart follow-up & expiry reminder automation'],
            ['system', 'dashboard_show_charts', '1', 'boolean', 'Show analytics charts on dashboards'],
            ['system', 'dashboard_show_recent_activity', '1', 'boolean', 'Show audit activity feed on Super Admin dashboard'],
            ['notifications', 'ai_api_key', '', 'string', 'External AI API Key (leave empty for Demo Mode)'],
            ['notifications', 'ai_provider', 'Demo Mode', 'string', 'AI provider (OpenAI / Gemini / Demo Mode)'],
            ['system', 'map_api_key', '', 'string', 'Commercial Map API Key (empty = OpenStreetMap Demo Mode)'],
        ];
        foreach ($extraSettings as $es) {
            if (! $db->table('system_settings')->where('setting_key', $es[1])->get()->getRowArray()) {
                $db->table('system_settings')->insert([
                    'setting_group' => $es[0],
                    'setting_key'   => $es[1],
                    'setting_value' => $es[2],
                    'value_type'    => $es[3],
                    'description'   => $es[4],
                    'updated_by'    => 1,
                    'updated_at'    => $now,
                ]);
            }
        }

        // Update staff KYC status on one seeded staff for demo
        $db->table('staff_profiles')->where('user_id', 2)->update(['kyc_status' => 'Verified', 'kyc_verified_by' => 4]);
    }
}
