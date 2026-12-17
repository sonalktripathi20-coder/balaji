<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class BalajiRealtySeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();
        $now = date('Y-m-d H:i:s');
        $today = date('Y-m-d');

        // Clear existing data in safe order if re-seeding
        $db->query('SET FOREIGN_KEY_CHECKS = 0');
        $tables = [
            'notifications', 'notification_templates', 'maintenance_requests', 'task_updates', 'tasks',
            'commissions', 'expenses', 'payments', 'invoice_items', 'invoices', 'possession_forms',
            'agreements', 'referrals', 'deals', 'opportunities', 'site_visits', 'call_logs',
            'followups', 'inquiries', 'leads', 'channel_partners', 'document_versions', 'kyc_documents',
            'property_inspections', 'property_documents', 'property_images', 'properties', 'tenants',
            'owners', 'customer_roles', 'customers', 'possession_checklists', 'expense_categories',
            'payment_types', 'taxes', 'tax_types', 'inquiry_stages', 'service_types', 'lead_types',
            'lead_sources', 'document_types', 'buildings', 'builders', 'sub_property_types',
            'property_types', 'industry_types', 'staff_profiles', 'staff_types', 'sub_locations',
            'locations', 'zones', 'system_settings', 'audit_logs', 'login_histories',
            'user_permissions', 'users', 'role_permissions', 'permissions', 'roles'
        ];
        foreach ($tables as $t) {
            $db->table($t)->truncate();
        }
        $db->query('SET FOREIGN_KEY_CHECKS = 1');

        // 1. Roles
        $rolesData = [
            ['id' => 1, 'name' => 'Super Admin', 'slug' => 'super_admin', 'description' => 'Unrestricted administrative control over Balaji Realty ERP', 'dashboard_route' => '/admin/dashboard', 'is_system' => 1, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'name' => 'Staff', 'slug' => 'staff', 'description' => 'Sales & relationship executive managing assigned leads, properties, customers and tasks', 'dashboard_route' => '/staff/dashboard', 'is_system' => 1, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'name' => 'Telecaller', 'slug' => 'telecaller', 'description' => 'Telecalling executive handling lead calls, follow-ups and reminders', 'dashboard_route' => '/telecaller/dashboard', 'is_system' => 1, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'name' => 'Operations Executive', 'slug' => 'operations', 'description' => 'Operations manager overseeing KYC, documents, agreements, property status and invoices', 'dashboard_route' => '/operations/dashboard', 'is_system' => 1, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'name' => 'Channel Partner', 'slug' => 'channel_partner', 'description' => 'External broker/channel partner tracking referrals, deals and commissions', 'dashboard_route' => '/partner/dashboard', 'is_system' => 1, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 6, 'name' => 'Property Owner', 'slug' => 'owner', 'description' => 'Property owner portal for properties, agreements, rental income and expenses', 'dashboard_route' => '/owner/dashboard', 'is_system' => 1, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 7, 'name' => 'Tenant', 'slug' => 'tenant', 'description' => 'Tenant portal for rented property, agreements, rent payments and maintenance', 'dashboard_route' => '/tenant/dashboard', 'is_system' => 1, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ];
        $db->table('roles')->insertBatch($rolesData);

        // 2. Permissions
        $modules = [
            'masters'          => ['view', 'manage'],
            'properties'       => ['view', 'create', 'edit', 'delete'],
            'customers'        => ['view', 'create', 'edit', 'kyc_verify'],
            'leads'            => ['view', 'create', 'edit', 'assign'],
            'deals'            => ['view', 'create', 'edit', 'approve'],
            'agreements'       => ['view', 'create', 'renew', 'terminate'],
            'documents'        => ['view', 'upload', 'verify', 'download'],
            'invoices'         => ['view', 'create', 'edit', 'cancel'],
            'payments'         => ['view', 'record', 'reconcile'],
            'expenses'         => ['view', 'create', 'approve', 'delete'],
            'tasks'            => ['view', 'create', 'update', 'escalate'],
            'telecalling'      => ['view', 'log_call'],
            'channel_partners' => ['view', 'manage', 'approve_commission'],
            'reports'          => ['view', 'export'],
            'settings'         => ['view', 'manage'],
            'users'            => ['view', 'manage'],
            'audit'            => ['view'],
        ];
        $permRows = [];
        $permMap = [];
        $pid = 1;
        foreach ($modules as $mod => $actions) {
            foreach ($actions as $act) {
                $slug = $mod . '.' . $act;
                $permRows[] = [
                    'id'          => $pid,
                    'module'      => $mod,
                    'action'      => $act,
                    'slug'        => $slug,
                    'name'        => ucwords(str_replace('_', ' ', $mod . ' - ' . $act)),
                    'description' => "Permission to {$act} in {$mod}",
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ];
                $permMap[$slug] = $pid;
                $pid++;
            }
        }
        $db->table('permissions')->insertBatch($permRows);

        // Role permissions
        $rolePermMap = [
            1 => array_keys($permMap), // Super Admin gets all
            2 => ['properties.view', 'properties.create', 'properties.edit', 'customers.view', 'customers.create', 'customers.edit', 'leads.view', 'leads.create', 'leads.edit', 'deals.view', 'deals.create', 'deals.edit', 'agreements.view', 'documents.view', 'documents.upload', 'tasks.view', 'tasks.update', 'expenses.view', 'expenses.create'],
            3 => ['leads.view', 'leads.create', 'leads.edit', 'telecalling.view', 'telecalling.log_call', 'properties.view', 'customers.view', 'tasks.view', 'tasks.update'],
            4 => ['properties.view', 'properties.edit', 'customers.view', 'customers.kyc_verify', 'documents.view', 'documents.upload', 'documents.verify', 'documents.download', 'agreements.view', 'agreements.create', 'agreements.renew', 'agreements.terminate', 'invoices.view', 'invoices.create', 'invoices.edit', 'payments.view', 'payments.record', 'payments.reconcile', 'expenses.view', 'expenses.create', 'tasks.view', 'tasks.update', 'reports.view'],
            5 => ['channel_partners.view', 'leads.view', 'leads.create', 'deals.view', 'properties.view'],
            6 => ['properties.view', 'agreements.view', 'documents.view', 'documents.download', 'invoices.view', 'payments.view', 'expenses.view'],
            7 => ['agreements.view', 'documents.view', 'documents.download', 'invoices.view', 'payments.view'],
        ];
        $rpRows = [];
        foreach ($rolePermMap as $rid => $slugs) {
            foreach ($slugs as $slug) {
                if (isset($permMap[$slug])) {
                    $rpRows[] = ['role_id' => $rid, 'permission_id' => $permMap[$slug], 'created_at' => $now];
                }
            }
        }
        $db->table('role_permissions')->insertBatch($rpRows);

        // 3. Users (Demo password for all: Balaji@2026)
        $demoHash = password_hash('Balaji@2026', PASSWORD_BCRYPT);
        $usersData = [
            ['id' => 1, 'role_id' => 1, 'user_code' => 'USR-001', 'full_name' => 'Aarav Deshmukh', 'email' => 'admin@balajirealty.com', 'mobile' => '9820100001', 'password_hash' => $demoHash, 'is_active' => 1, 'last_login_at' => $now, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'role_id' => 2, 'user_code' => 'USR-002', 'full_name' => 'Rajesh Sharma', 'email' => 'staff@balajirealty.com', 'mobile' => '9820100002', 'password_hash' => $demoHash, 'is_active' => 1, 'last_login_at' => $now, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'role_id' => 3, 'user_code' => 'USR-003', 'full_name' => 'Priya Nair', 'email' => 'telecaller@balajirealty.com', 'mobile' => '9820100003', 'password_hash' => $demoHash, 'is_active' => 1, 'last_login_at' => $now, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'role_id' => 4, 'user_code' => 'USR-004', 'full_name' => 'Vikram Kulkarni', 'email' => 'operations@balajirealty.com', 'mobile' => '9820100004', 'password_hash' => $demoHash, 'is_active' => 1, 'last_login_at' => $now, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'role_id' => 5, 'user_code' => 'USR-005', 'full_name' => 'Siddharth Malhotra', 'email' => 'partner@balajirealty.com', 'mobile' => '9820100005', 'password_hash' => $demoHash, 'is_active' => 1, 'last_login_at' => $now, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 6, 'role_id' => 6, 'user_code' => 'USR-006', 'full_name' => 'Arvind Mehta', 'email' => 'owner@balajirealty.com', 'mobile' => '9820100006', 'password_hash' => $demoHash, 'is_active' => 1, 'last_login_at' => $now, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 7, 'role_id' => 7, 'user_code' => 'USR-007', 'full_name' => 'Neha Kapoor', 'email' => 'tenant@balajirealty.com', 'mobile' => '9820100007', 'password_hash' => $demoHash, 'is_active' => 1, 'last_login_at' => $now, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 8, 'role_id' => 2, 'user_code' => 'USR-008', 'full_name' => 'Sneha Patil', 'email' => 'sneha.staff@balajirealty.com', 'mobile' => '9820100008', 'password_hash' => $demoHash, 'is_active' => 1, 'last_login_at' => null, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 9, 'role_id' => 2, 'user_code' => 'USR-009', 'full_name' => 'Rohan Joshi', 'email' => 'rohan.staff@balajirealty.com', 'mobile' => '9820100009', 'password_hash' => $demoHash, 'is_active' => 1, 'last_login_at' => null, 'created_at' => $now, 'updated_at' => $now],
        ];
        $db->table('users')->insertBatch($usersData);

        // 4. Zones, Locations, Sub-locations
        $db->table('zones')->insertBatch([
            ['id' => 1, 'name' => 'Mumbai Western Suburbs', 'code' => 'MUM-W', 'state' => 'Maharashtra', 'description' => 'Bandra to Borivali prime corridor', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'name' => 'Mumbai South & Central', 'code' => 'MUM-SC', 'state' => 'Maharashtra', 'description' => 'Worli, Lower Parel, Dadar and Powai', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'name' => 'Navi Mumbai', 'code' => 'NAVI-M', 'state' => 'Maharashtra', 'description' => 'Vashi, Nerul, Kharghar business nodes', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'name' => 'Pune Metro West', 'code' => 'PUN-W', 'state' => 'Maharashtra', 'description' => 'Baner, Wakad and Hinjewadi IT belt', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        $db->table('locations')->insertBatch([
            ['id' => 1, 'zone_id' => 1, 'name' => 'Bandra West', 'city' => 'Mumbai', 'pincode' => '400050', 'latitude' => 19.0596000, 'longitude' => 72.8295000, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'zone_id' => 1, 'name' => 'Andheri West', 'city' => 'Mumbai', 'pincode' => '400053', 'latitude' => 19.1364000, 'longitude' => 72.8296000, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'zone_id' => 2, 'name' => 'Powai', 'city' => 'Mumbai', 'pincode' => '400076', 'latitude' => 19.1176000, 'longitude' => 72.9060000, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'zone_id' => 2, 'name' => 'Worli', 'city' => 'Mumbai', 'pincode' => '400018', 'latitude' => 19.0176000, 'longitude' => 72.8162000, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'zone_id' => 3, 'name' => 'Vashi', 'city' => 'Navi Mumbai', 'pincode' => '400703', 'latitude' => 19.0771000, 'longitude' => 72.9986000, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 6, 'zone_id' => 4, 'name' => 'Baner', 'city' => 'Pune', 'pincode' => '411045', 'latitude' => 18.5590000, 'longitude' => 73.7868000, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        $db->table('sub_locations')->insertBatch([
            ['id' => 1, 'location_id' => 1, 'name' => 'Pali Hill', 'landmark' => 'Near Carter Road', 'pincode' => '400050', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'location_id' => 2, 'name' => 'Lokhandwala Complex', 'landmark' => 'Infinity Mall Road', 'pincode' => '400053', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'location_id' => 3, 'name' => 'Hiranandani Gardens', 'landmark' => 'Powai Lake Front', 'pincode' => '400076', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'location_id' => 4, 'name' => 'Worli Sea Face', 'landmark' => 'Coastal Promenade', 'pincode' => '400018', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'location_id' => 5, 'name' => 'Sector 17 Vashi', 'landmark' => 'Palm Beach Road', 'pincode' => '400703', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 6, 'location_id' => 6, 'name' => 'Balewadi High Street', 'landmark' => 'Pune IT Corridor', 'pincode' => '411045', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 5. Staff Types & Staff Profiles
        $db->table('staff_types')->insertBatch([
            ['id' => 1, 'name' => 'Senior Relationship Manager', 'code' => 'SRM', 'description' => 'Handles luxury & commercial deals', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'name' => 'Property Consultant', 'code' => 'PC', 'description' => 'Handles residential sales & rentals', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'name' => 'Telecalling Executive', 'code' => 'TC', 'description' => 'Handles inbound/outbound inquiries', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'name' => 'Operations & Compliance Lead', 'code' => 'OPS', 'description' => 'Handles KYC, agreements and billing', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        $db->table('staff_profiles')->insertBatch([
            ['user_id' => 2, 'staff_code' => 'EMP-101', 'staff_type_id' => 1, 'zone_id' => 1, 'location_id' => 1, 'assigned_zone_ids' => '[1,2]', 'assigned_location_ids' => '[1,2,3]', 'designation' => 'Senior Relationship Manager', 'department' => 'Sales & Leasing', 'joining_date' => '2024-04-01', 'salary' => 65000, 'commission_eligible' => 1, 'reporting_manager_id' => 1, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['user_id' => 3, 'staff_code' => 'EMP-102', 'staff_type_id' => 3, 'zone_id' => 1, 'location_id' => 2, 'assigned_zone_ids' => '[1,2,3]', 'assigned_location_ids' => '[1,2,3,4,5]', 'designation' => 'Lead Telecaller', 'department' => 'Inside Sales', 'joining_date' => '2024-06-15', 'salary' => 32000, 'commission_eligible' => 0, 'reporting_manager_id' => 1, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['user_id' => 4, 'staff_code' => 'EMP-103', 'staff_type_id' => 4, 'zone_id' => 2, 'location_id' => 4, 'assigned_zone_ids' => '[1,2,3,4]', 'assigned_location_ids' => '[1,2,3,4,5,6]', 'designation' => 'Operations Executive', 'department' => 'Operations & Finance', 'joining_date' => '2024-03-10', 'salary' => 55000, 'commission_eligible' => 0, 'reporting_manager_id' => 1, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['user_id' => 8, 'staff_code' => 'EMP-104', 'staff_type_id' => 2, 'zone_id' => 2, 'location_id' => 3, 'assigned_zone_ids' => '[2,3]', 'assigned_location_ids' => '[3,4,5]', 'designation' => 'Property Consultant', 'department' => 'Sales & Leasing', 'joining_date' => '2024-08-01', 'salary' => 45000, 'commission_eligible' => 1, 'reporting_manager_id' => 1, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['user_id' => 9, 'staff_code' => 'EMP-105', 'staff_type_id' => 2, 'zone_id' => 4, 'location_id' => 6, 'assigned_zone_ids' => '[4]', 'assigned_location_ids' => '[6]', 'designation' => 'Property Consultant', 'department' => 'Pune Desk', 'joining_date' => '2025-01-10', 'salary' => 42000, 'commission_eligible' => 1, 'reporting_manager_id' => 1, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 6. Industry Types, Property Types, Sub-Property Types, Builders, Buildings
        $db->table('industry_types')->insertBatch([
            ['id' => 1, 'name' => 'Information Technology & SaaS', 'description' => 'Tech executives and corporates', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'name' => 'Banking & Financial Services', 'description' => 'BFSI firms and wealth advisors', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'name' => 'Healthcare & Pharma', 'description' => 'Doctors, clinics and pharma firms', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'name' => 'Retail & E-Commerce', 'description' => 'Showroom and retail tenants', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'name' => 'Individual / HNI Family', 'description' => 'Private residential buyers & investors', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        $db->table('property_types')->insertBatch([
            ['id' => 1, 'name' => 'Residential', 'code' => 'RES', 'description' => 'Apartments, villas and penthouses', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'name' => 'Commercial', 'code' => 'COM', 'description' => 'Offices, retail shops and showrooms', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'name' => 'Industrial', 'code' => 'IND', 'description' => 'Warehouses and logistics units', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'name' => 'Plot / Land', 'code' => 'PLT', 'description' => 'NA plots and development land', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        $db->table('sub_property_types')->insertBatch([
            ['id' => 1, 'property_type_id' => 1, 'name' => '2 BHK Apartment', 'code' => '2BHK', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'property_type_id' => 1, 'name' => '3 BHK Luxury Flat', 'code' => '3BHK', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'property_type_id' => 1, 'name' => '4 BHK / Penthouse', 'code' => 'PH', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'property_type_id' => 2, 'name' => 'Grade-A Office Space', 'code' => 'OFF', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'property_type_id' => 2, 'name' => 'High-Street Retail Shop', 'code' => 'RET', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 6, 'property_type_id' => 3, 'name' => 'Logistics Warehouse', 'code' => 'WH', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 7, 'property_type_id' => 4, 'name' => 'Residential NA Plot', 'code' => 'NAP', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        $db->table('builders')->insertBatch([
            ['id' => 1, 'name' => 'Lodha Group (Macrotech)', 'code' => 'BLD-LODHA', 'contact_person' => 'Karan Oberoi', 'mobile' => '9820011223', 'email' => 'projects@lodha.demo', 'rera_number' => 'P51900001234', 'address' => 'Lodha Excelus, Lower Parel, Mumbai', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'name' => 'Hiranandani Developers', 'code' => 'BLD-HIRA', 'contact_person' => 'Meera Iyer', 'mobile' => '9820022334', 'email' => 'sales@hiranandani.demo', 'rera_number' => 'P51800004567', 'address' => 'Olympia, Hiranandani Gardens, Powai', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'name' => 'Oberoi Realty Ltd', 'code' => 'BLD-OBR', 'contact_person' => 'Nikhil Rao', 'mobile' => '9820033445', 'email' => 'desk@oberoirealty.demo', 'rera_number' => 'P51800007890', 'address' => 'Commerz, Goregaon East, Mumbai', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'name' => 'Godrej Properties', 'code' => 'BLD-GODR', 'contact_person' => 'Ananya Sen', 'mobile' => '9820044556', 'email' => 'channel@godrej.demo', 'rera_number' => 'P52100009911', 'address' => 'Godrej One, Vikhroli, Mumbai', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        $db->table('buildings')->insertBatch([
            ['id' => 1, 'builder_id' => 1, 'zone_id' => 2, 'location_id' => 4, 'sub_location_id' => 4, 'name' => 'Lodha World Crest', 'code' => 'TW-WC01', 'total_floors' => 42, 'rera_id' => 'P51900001234', 'address' => 'Worli Sea Face, Mumbai 400018', 'completion_year' => 2023, 'amenities_json' => '["Clubhouse","Infinity Pool","Valet Parking","24x7 Security","Gym"]', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'builder_id' => 2, 'zone_id' => 2, 'location_id' => 3, 'sub_location_id' => 3, 'name' => 'Hiranandani Regent Hill', 'code' => 'TW-RH02', 'total_floors' => 28, 'rera_id' => 'P51800004567', 'address' => 'Hiranandani Gardens, Powai 400076', 'completion_year' => 2024, 'amenities_json' => '["Swimming Pool","Jogging Track","Power Backup","Visitor Parking"]', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'builder_id' => 3, 'zone_id' => 1, 'location_id' => 1, 'sub_location_id' => 1, 'name' => 'Oberoi Bayview Residences', 'code' => 'TW-OB03', 'total_floors' => 22, 'rera_id' => 'P51800007890', 'address' => 'Pali Hill, Bandra West 400050', 'completion_year' => 2022, 'amenities_json' => '["Sea View Deck","Concierge","EV Charging","Gym"]', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'builder_id' => 4, 'zone_id' => 4, 'location_id' => 6, 'sub_location_id' => 6, 'name' => 'Godrej High Street Suites', 'code' => 'TW-GH04', 'total_floors' => 18, 'rera_id' => 'P52100009911', 'address' => 'Balewadi High Street, Baner, Pune 411045', 'completion_year' => 2025, 'amenities_json' => '["Co-working Lounge","High-Speed Elevators","CCTV","Cafeteria"]', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'builder_id' => 2, 'zone_id' => 3, 'location_id' => 5, 'sub_location_id' => 5, 'name' => 'Balaji Corporate Park', 'code' => 'TW-BC05', 'total_floors' => 14, 'rera_id' => 'P51700003322', 'address' => 'Sector 17, Vashi, Navi Mumbai 400703', 'completion_year' => 2023, 'amenities_json' => '["Central AC","24x7 Security","100% Power Backup","Conference Hall"]', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 7. Document Types, Lead Sources, Lead Types, Service Types, Inquiry Stages
        $db->table('document_types')->insertBatch([
            ['id' => 1, 'name' => 'PAN Card', 'code' => 'DOC-PAN', 'category' => 'KYC Documents', 'is_mandatory' => 1, 'has_expiry' => 0, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'name' => 'Aadhaar Card (Masked)', 'code' => 'DOC-AADHAAR', 'category' => 'KYC Documents', 'is_mandatory' => 1, 'has_expiry' => 0, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'name' => 'Registered Sale Deed / Index II', 'code' => 'DOC-DEED', 'category' => 'Ownership Documents', 'is_mandatory' => 1, 'has_expiry' => 0, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'name' => 'Leave & License / Rent Agreement', 'code' => 'DOC-RENT', 'category' => 'Rent Agreements', 'is_mandatory' => 1, 'has_expiry' => 1, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'name' => 'Society Share Certificate / NOC', 'code' => 'DOC-SOC', 'category' => 'Property Documents', 'is_mandatory' => 0, 'has_expiry' => 0, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 6, 'name' => 'Electricity Bill', 'code' => 'DOC-ELEC', 'category' => 'Electricity Bills', 'is_mandatory' => 0, 'has_expiry' => 0, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 7, 'name' => 'GST Registration Certificate', 'code' => 'DOC-GST', 'category' => 'Tax Documents', 'is_mandatory' => 0, 'has_expiry' => 0, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        $db->table('lead_sources')->insertBatch([
            ['id' => 1, 'name' => 'Website', 'code' => 'WEB', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'name' => 'Email Marketing', 'code' => 'EMAIL', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'name' => 'SMS Marketing', 'code' => 'SMS', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'name' => 'WhatsApp', 'code' => 'WA', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'name' => 'Phone Calls', 'code' => 'CALL', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 6, 'name' => 'BNI', 'code' => 'BNI', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 7, 'name' => 'Channel Partners', 'code' => 'CP', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 8, 'name' => 'Walk-in', 'code' => 'WALKIN', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 9, 'name' => 'Other Sources', 'code' => 'OTHER', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        $db->table('lead_types')->insertBatch([
            ['id' => 1, 'name' => 'End User / Self Use', 'code' => 'ENDUSER', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'name' => 'Investor / Portfolio', 'code' => 'INVESTOR', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'name' => 'Corporate Leasing', 'code' => 'CORP', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'name' => 'NRI Inquiry', 'code' => 'NRI', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        $db->table('service_types')->insertBatch([
            ['id' => 1, 'name' => 'Buy', 'code' => 'BUY', 'description' => 'Property purchase advisory', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'name' => 'Sell', 'code' => 'SELL', 'description' => 'Property sale mandate', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'name' => 'Rent', 'code' => 'RENT', 'description' => 'Residential & commercial leasing', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        $db->table('inquiry_stages')->insertBatch([
            ['id' => 1, 'name' => 'New Lead', 'slug' => 'new-lead', 'color' => 'secondary', 'sort_order' => 1, 'is_default' => 1, 'is_terminal' => 0, 'requires_consent' => 0, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'name' => 'Contacted', 'slug' => 'contacted', 'color' => 'info', 'sort_order' => 2, 'is_default' => 0, 'is_terminal' => 0, 'requires_consent' => 0, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'name' => 'Interested', 'slug' => 'interested', 'color' => 'primary', 'sort_order' => 3, 'is_default' => 0, 'is_terminal' => 0, 'requires_consent' => 0, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'name' => 'Site Visit Scheduled', 'slug' => 'site-visit-scheduled', 'color' => 'warning', 'sort_order' => 4, 'is_default' => 0, 'is_terminal' => 0, 'requires_consent' => 0, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'name' => 'Negotiation', 'slug' => 'negotiation', 'color' => 'indigo', 'sort_order' => 5, 'is_default' => 0, 'is_terminal' => 0, 'requires_consent' => 0, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 6, 'name' => 'Opportunity', 'slug' => 'opportunity', 'color' => 'purple', 'sort_order' => 6, 'is_default' => 0, 'is_terminal' => 0, 'requires_consent' => 1, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 7, 'name' => 'Deal Successful', 'slug' => 'deal-successful', 'color' => 'success', 'sort_order' => 7, 'is_default' => 0, 'is_terminal' => 1, 'requires_consent' => 1, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 8, 'name' => 'On Hold', 'slug' => 'on-hold', 'color' => 'dark', 'sort_order' => 8, 'is_default' => 0, 'is_terminal' => 0, 'requires_consent' => 0, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 9, 'name' => 'Unsuccessful', 'slug' => 'unsuccessful', 'color' => 'danger', 'sort_order' => 9, 'is_default' => 0, 'is_terminal' => 1, 'requires_consent' => 0, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 8. Taxes, Payment Types, Expense Categories, Possession Checklists
        $db->table('tax_types')->insertBatch([
            ['id' => 1, 'name' => 'Goods & Services Tax (GST)', 'code' => 'GST', 'description' => 'Standard Indian GST', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'name' => 'Zero Rated / Exempt', 'code' => 'EXEMPT', 'description' => 'Tax-exempt residential rent / security deposit', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        $db->table('taxes')->insertBatch([
            ['id' => 1, 'tax_type_id' => 1, 'name' => 'GST 18% (Brokerage & Commercial)', 'rate_percent' => 18.00, 'cgst_percent' => 9.00, 'sgst_percent' => 9.00, 'igst_percent' => 18.00, 'is_default' => 1, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'tax_type_id' => 1, 'name' => 'GST 5% (Under-Construction)', 'rate_percent' => 5.00, 'cgst_percent' => 2.50, 'sgst_percent' => 2.50, 'igst_percent' => 5.00, 'is_default' => 0, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'tax_type_id' => 2, 'name' => 'Exempt 0% (Residential Rent)', 'rate_percent' => 0.00, 'cgst_percent' => 0.00, 'sgst_percent' => 0.00, 'igst_percent' => 0.00, 'is_default' => 0, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        $db->table('payment_types')->insertBatch([
            ['id' => 1, 'name' => 'NEFT / RTGS / IMPS', 'code' => 'NEFT', 'requires_reference' => 1, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'name' => 'UPI', 'code' => 'UPI', 'requires_reference' => 1, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'name' => 'Cheque / Demand Draft', 'code' => 'CHEQUE', 'requires_reference' => 1, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'name' => 'Credit / Debit Card', 'code' => 'CARD', 'requires_reference' => 1, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'name' => 'Cash', 'code' => 'CASH', 'requires_reference' => 0, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        $db->table('expense_categories')->insertBatch([
            ['id' => 1, 'name' => 'Property Maintenance & Repairs', 'code' => 'EXP-MAINT', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'name' => 'Society & Municipal Charges', 'code' => 'EXP-SOC', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'name' => 'Legal, Stamp Duty & Registration', 'code' => 'EXP-LEGAL', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'name' => 'Marketing & Lead Generation', 'code' => 'EXP-MKT', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'name' => 'Office & Operations Overhead', 'code' => 'EXP-OPS', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        $db->table('possession_checklists')->insertBatch([
            ['id' => 1, 'name' => 'Residential Flat Handover Checklist', 'property_type_id' => 1, 'items_json' => '["Main Door & Bedroom Keys Set","Electricity Meter Reading Verified","Water Supply & Plumbing Valves","AC & Electrical Switchboards","Wardrobes & Modular Kitchen Fittings","Society Move-in NOC Issued"]', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'name' => 'Commercial Office Handover Checklist', 'property_type_id' => 2, 'items_json' => '["Access Cards & Main Shutter Keys","HVAC & Chiller Unit Test","Fire NOC & Sprinkler Inspection","Three-Phase Meter Reading","Server Room & Fiber Duct Check"]', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 9. Customers, Multi-Roles, Owners, Tenants
        $db->table('customers')->insertBatch([
            ['id' => 1, 'user_id' => 6, 'customer_code' => 'CUST-0001', 'full_name' => 'Arvind Mehta', 'mobile' => '9820100006', 'email' => 'owner@balajirealty.com', 'address' => '1402, Oberoi Bayview, Pali Hill, Bandra West, Mumbai', 'city' => 'Mumbai', 'pan_number' => 'ABCDE1234F', 'aadhaar_last4' => '4521', 'industry_type_id' => 5, 'kyc_status' => 'Verified', 'kyc_verified_by' => 4, 'kyc_verified_at' => $now, 'assigned_staff_id' => 2, 'registration_date' => '2025-01-15', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'user_id' => 7, 'customer_code' => 'CUST-0002', 'full_name' => 'Neha Kapoor', 'mobile' => '9820100007', 'email' => 'tenant@balajirealty.com', 'address' => '904, Hiranandani Regent Hill, Powai, Mumbai', 'city' => 'Mumbai', 'pan_number' => 'FGHIJ5678K', 'aadhaar_last4' => '8890', 'industry_type_id' => 1, 'kyc_status' => 'Verified', 'kyc_verified_by' => 4, 'kyc_verified_at' => $now, 'assigned_staff_id' => 2, 'registration_date' => '2025-02-01', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'user_id' => null, 'customer_code' => 'CUST-0003', 'full_name' => 'Kunal Singhania', 'mobile' => '9820554411', 'email' => 'kunal.singhania@example.com', 'address' => '7B, Worli Sea Face, Mumbai', 'city' => 'Mumbai', 'pan_number' => 'KLMNO9012P', 'aadhaar_last4' => '3312', 'industry_type_id' => 2, 'kyc_status' => 'Verified', 'kyc_verified_by' => 4, 'kyc_verified_at' => $now, 'assigned_staff_id' => 2, 'registration_date' => '2025-03-10', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'user_id' => null, 'customer_code' => 'CUST-0004', 'full_name' => 'Apex FinTech Pvt Ltd (Rep: Vivek Rao)', 'mobile' => '9820554422', 'email' => 'admin@apexfintech.example.com', 'address' => 'Unit 801, Balaji Corporate Park, Vashi', 'city' => 'Navi Mumbai', 'pan_number' => 'AABCA1122C', 'aadhaar_last4' => '7741', 'industry_type_id' => 2, 'kyc_status' => 'Submitted', 'kyc_verified_by' => null, 'kyc_verified_at' => null, 'assigned_staff_id' => 8, 'registration_date' => '2025-05-18', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'user_id' => null, 'customer_code' => 'CUST-0005', 'full_name' => 'Dr. Meenakshi Deshpande', 'mobile' => '9820554433', 'email' => 'meenakshi.d@example.com', 'address' => 'Baner Road, Pune 411045', 'city' => 'Pune', 'pan_number' => 'PQRST3456L', 'aadhaar_last4' => '6605', 'industry_type_id' => 3, 'kyc_status' => 'Verified', 'kyc_verified_by' => 4, 'kyc_verified_at' => $now, 'assigned_staff_id' => 9, 'registration_date' => '2025-06-22', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 6, 'user_id' => null, 'customer_code' => 'CUST-0006', 'full_name' => 'Ritesh Agarwal', 'mobile' => '9820554444', 'email' => 'ritesh.agarwal@example.com', 'address' => 'Lokhandwala Complex, Andheri West, Mumbai', 'city' => 'Mumbai', 'pan_number' => 'UVWXY7890M', 'aadhaar_last4' => '1123', 'industry_type_id' => 4, 'kyc_status' => 'Pending', 'kyc_verified_by' => null, 'kyc_verified_at' => null, 'assigned_staff_id' => 2, 'registration_date' => '2026-01-12', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // Multi-role mapping without duplicate customers!
        $db->table('customer_roles')->insertBatch([
            ['customer_id' => 1, 'role_type' => 'Owner', 'created_at' => $now],
            ['customer_id' => 1, 'role_type' => 'Investor', 'created_at' => $now],
            ['customer_id' => 2, 'role_type' => 'Tenant', 'created_at' => $now],
            ['customer_id' => 3, 'role_type' => 'Buyer', 'created_at' => $now],
            ['customer_id' => 3, 'role_type' => 'Investor', 'created_at' => $now],
            ['customer_id' => 4, 'role_type' => 'Tenant', 'created_at' => $now],
            ['customer_id' => 5, 'role_type' => 'Owner', 'created_at' => $now],
            ['customer_id' => 5, 'role_type' => 'Seller', 'created_at' => $now],
            ['customer_id' => 6, 'role_type' => 'Buyer', 'created_at' => $now],
        ]);

        $db->table('owners')->insertBatch([
            ['id' => 1, 'customer_id' => 1, 'user_id' => 6, 'owner_code' => 'OWN-001', 'bank_name' => 'HDFC Bank', 'account_number' => '50100234567890', 'ifsc_code' => 'HDFC0000240', 'pan_number' => 'ABCDE1234F', 'payout_preference' => 'NEFT', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'customer_id' => 5, 'user_id' => null, 'owner_code' => 'OWN-002', 'bank_name' => 'ICICI Bank', 'account_number' => '000401998877', 'ifsc_code' => 'ICIC0000004', 'pan_number' => 'PQRST3456L', 'payout_preference' => 'NEFT', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        $db->table('tenants')->insertBatch([
            ['id' => 1, 'customer_id' => 2, 'user_id' => 7, 'tenant_code' => 'TEN-001', 'occupation' => 'Senior Product Manager', 'employer_name' => 'Infosys Finacle', 'emergency_contact_name' => 'Sanjay Kapoor', 'emergency_contact_mobile' => '9820998877', 'police_verification_status' => 'Verified', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'customer_id' => 4, 'user_id' => null, 'tenant_code' => 'TEN-002', 'occupation' => 'FinTech Enterprise', 'employer_name' => 'Apex FinTech Pvt Ltd', 'emergency_contact_name' => 'Vivek Rao', 'emergency_contact_mobile' => '9820554422', 'police_verification_status' => 'Verified', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 10. Properties (with real coordinates for interactive map & QR tokens)
        $propertiesData = [
            ['id' => 1, 'property_code' => 'BRP-2026-001', 'title' => 'Sea-Facing 3 BHK Luxury Residence at Oberoi Bayview', 'owner_id' => 1, 'assigned_staff_id' => 2, 'zone_id' => 1, 'location_id' => 1, 'sub_location_id' => 1, 'property_type_id' => 1, 'sub_property_type_id' => 2, 'builder_id' => 3, 'building_id' => 3, 'unit_number' => '1402', 'floor_number' => '14', 'total_floors' => 22, 'carpet_area' => 1480, 'builtup_area' => 1850, 'bhk' => '3 BHK', 'facing' => 'West', 'furnishing_status' => 'Fully Furnished', 'service_category' => 'Both', 'expected_sale_price' => 68500000, 'expected_rent' => 185000, 'security_deposit' => 600000, 'maintenance_charges' => 12500, 'status' => 'Available', 'latitude' => 19.0605, 'longitude' => 72.8275, 'amenities_json' => '["Sea View","2 Covered Parking","Modular Kitchen","Gym","Concierge"]', 'description' => 'Vastu-compliant sea-facing 3 BHK luxury apartment in Pali Hill with private deck and imported marble flooring.', 'qr_token' => 'qr-brp-001-bandra', 'is_featured' => 1, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'property_code' => 'BRP-2026-002', 'title' => 'Hiranandani Regent Hill 2 BHK Lake-View Apartment', 'owner_id' => 1, 'assigned_staff_id' => 2, 'zone_id' => 2, 'location_id' => 3, 'sub_location_id' => 3, 'property_type_id' => 1, 'sub_property_type_id' => 1, 'builder_id' => 2, 'building_id' => 2, 'unit_number' => '904', 'floor_number' => '9', 'total_floors' => 28, 'carpet_area' => 920, 'builtup_area' => 1180, 'bhk' => '2 BHK', 'facing' => 'East', 'furnishing_status' => 'Semi-Furnished', 'service_category' => 'Rent', 'expected_sale_price' => 32000000, 'expected_rent' => 82000, 'security_deposit' => 250000, 'maintenance_charges' => 6500, 'status' => 'Rented', 'latitude' => 19.1192, 'longitude' => 72.9085, 'amenities_json' => '["Swimming Pool","Clubhouse","1 Parking","24x7 Security"]', 'description' => 'Bright 2 BHK apartment overlooking Powai Lake, currently leased to verified corporate tenant.', 'qr_token' => 'qr-brp-002-powai', 'is_featured' => 1, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'property_code' => 'BRP-2026-003', 'title' => 'Lodha World Crest 4 BHK Sky Villa', 'owner_id' => 1, 'assigned_staff_id' => 2, 'zone_id' => 2, 'location_id' => 4, 'sub_location_id' => 4, 'property_type_id' => 1, 'sub_property_type_id' => 3, 'builder_id' => 1, 'building_id' => 1, 'unit_number' => '3201', 'floor_number' => '32', 'total_floors' => 42, 'carpet_area' => 2650, 'builtup_area' => 3300, 'bhk' => '4 BHK', 'facing' => 'North-West', 'furnishing_status' => 'Fully Furnished', 'service_category' => 'Buy', 'expected_sale_price' => 115000000, 'expected_rent' => 320000, 'security_deposit' => 1200000, 'maintenance_charges' => 22000, 'status' => 'Sold', 'latitude' => 19.0155, 'longitude' => 72.8180, 'amenities_json' => '["Private Lift Lobby","Infinity Pool","3 Covered Parking","Sky Lounge"]', 'description' => 'Ultra-luxury 4 BHK residence on the 32nd floor with panoramic Arabian Sea views.', 'qr_token' => 'qr-brp-003-worli', 'is_featured' => 1, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'property_code' => 'BRP-2026-004', 'title' => 'Balaji Corporate Park Grade-A Plug & Play Office', 'owner_id' => 1, 'assigned_staff_id' => 8, 'zone_id' => 3, 'location_id' => 5, 'sub_location_id' => 5, 'property_type_id' => 2, 'sub_property_type_id' => 4, 'builder_id' => 2, 'building_id' => 5, 'unit_number' => '801', 'floor_number' => '8', 'total_floors' => 14, 'carpet_area' => 2400, 'builtup_area' => 3000, 'bhk' => 'Office', 'facing' => 'North', 'furnishing_status' => 'Fully Furnished', 'service_category' => 'Rent', 'expected_sale_price' => 45000000, 'expected_rent' => 195000, 'security_deposit' => 800000, 'maintenance_charges' => 18000, 'status' => 'Rented', 'latitude' => 19.0760, 'longitude' => 72.9995, 'amenities_json' => '["40 Workstations","2 Conference Rooms","Central AC","100% Power Backup"]', 'description' => 'Ready-to-occupy IT/FinTech corporate office in Sector 17 Vashi near Palm Beach Road.', 'qr_token' => 'qr-brp-004-vashi', 'is_featured' => 0, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'property_code' => 'BRP-2026-005', 'title' => 'Godrej High Street Suites Commercial Showroom', 'owner_id' => 2, 'assigned_staff_id' => 9, 'zone_id' => 4, 'location_id' => 6, 'sub_location_id' => 6, 'property_type_id' => 2, 'sub_property_type_id' => 5, 'builder_id' => 4, 'building_id' => 4, 'unit_number' => 'G-04', 'floor_number' => 'Ground', 'total_floors' => 18, 'carpet_area' => 1650, 'builtup_area' => 2050, 'bhk' => 'Retail', 'facing' => 'East', 'furnishing_status' => 'Unfurnished', 'service_category' => 'Both', 'expected_sale_price' => 38000000, 'expected_rent' => 145000, 'security_deposit' => 500000, 'maintenance_charges' => 11000, 'status' => 'Available', 'latitude' => 18.5620, 'longitude' => 73.7840, 'amenities_json' => '["Main Road Frontage","Double Height Ceiling","Visitor Parking"]', 'description' => 'Prime high-street retail showroom on Balewadi High Street ideal for banks, clinics or flagship retail.', 'qr_token' => 'qr-brp-005-baner', 'is_featured' => 1, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 6, 'property_code' => 'BRP-2026-006', 'title' => 'Lokhandwala Classic 3 BHK Garden Apartment', 'owner_id' => 2, 'assigned_staff_id' => 2, 'zone_id' => 1, 'location_id' => 2, 'sub_location_id' => 2, 'property_type_id' => 1, 'sub_property_type_id' => 2, 'builder_id' => 3, 'building_id' => 3, 'unit_number' => '502', 'floor_number' => '5', 'total_floors' => 16, 'carpet_area' => 1220, 'builtup_area' => 1510, 'bhk' => '3 BHK', 'facing' => 'South-East', 'furnishing_status' => 'Semi-Furnished', 'service_category' => 'Buy', 'expected_sale_price' => 42500000, 'expected_rent' => 115000, 'security_deposit' => 350000, 'maintenance_charges' => 8500, 'status' => 'Reserved', 'latitude' => 19.1380, 'longitude' => 72.8265, 'amenities_json' => '["Garden View","Kids Play Area","Covered Parking","Gym"]', 'description' => 'Spacious 3 BHK family residence in Lokhandwala Complex, 5 mins from Infinity Mall and Metro.', 'qr_token' => 'qr-brp-006-andheri', 'is_featured' => 0, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 7, 'property_code' => 'BRP-2026-007', 'title' => 'Baner Corner 2 BHK Smart Home', 'owner_id' => 2, 'assigned_staff_id' => 9, 'zone_id' => 4, 'location_id' => 6, 'sub_location_id' => 6, 'property_type_id' => 1, 'sub_property_type_id' => 1, 'builder_id' => 4, 'building_id' => 4, 'unit_number' => '1103', 'floor_number' => '11', 'total_floors' => 18, 'carpet_area' => 860, 'builtup_area' => 1120, 'bhk' => '2 BHK', 'facing' => 'North', 'furnishing_status' => 'Semi-Furnished', 'service_category' => 'Both', 'expected_sale_price' => 12500000, 'expected_rent' => 38000, 'security_deposit' => 100000, 'maintenance_charges' => 3500, 'status' => 'Available', 'latitude' => 18.5565, 'longitude' => 73.7901, 'amenities_json' => '["Smart Lock","EV Charging","Clubhouse","Solar Water"]', 'description' => 'Modern 2 BHK smart home in Baner with quick access to Mumbai-Pune Expressway.', 'qr_token' => 'qr-brp-007-pune', 'is_featured' => 0, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 8, 'property_code' => 'BRP-2026-008', 'title' => 'Powai Boutique Office Suite 1200 SqFt', 'owner_id' => 1, 'assigned_staff_id' => 8, 'zone_id' => 2, 'location_id' => 3, 'sub_location_id' => 3, 'property_type_id' => 2, 'sub_property_type_id' => 4, 'builder_id' => 2, 'building_id' => 2, 'unit_number' => '305', 'floor_number' => '3', 'total_floors' => 28, 'carpet_area' => 1200, 'builtup_area' => 1500, 'bhk' => 'Office', 'facing' => 'East', 'furnishing_status' => 'Fully Furnished', 'service_category' => 'Rent', 'expected_sale_price' => 28000000, 'expected_rent' => 110000, 'security_deposit' => 400000, 'maintenance_charges' => 9500, 'status' => 'Under Maintenance', 'latitude' => 19.1150, 'longitude' => 72.9040, 'amenities_json' => '["18 Seats","Cabin","Pantry","24x7 Security"]', 'description' => 'Boutique office space undergoing HVAC upgrade; ready for possession next week.', 'qr_token' => 'qr-brp-008-powai-off', 'is_featured' => 0, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ];
        $db->table('properties')->insertBatch($propertiesData);

        // Inspections
        $db->table('property_inspections')->insertBatch([
            ['property_id' => 1, 'inspector_id' => 4, 'inspection_date' => '2026-11-15', 'condition_rating' => 'Excellent', 'summary' => 'All fixtures, marble flooring and sea-facing balcony railing verified in prime condition.', 'issues_found' => null, 'next_inspection_date' => '2027-05-15', 'created_at' => $now],
            ['property_id' => 2, 'inspector_id' => 4, 'inspection_date' => '2026-10-20', 'condition_rating' => 'Good', 'summary' => 'Routine tenant occupancy check completed. Plumbing and kitchen exhaust cleaned.', 'issues_found' => null, 'next_inspection_date' => '2027-04-20', 'created_at' => $now],
            ['property_id' => 8, 'inspector_id' => 4, 'inspection_date' => '2026-12-05', 'condition_rating' => 'Needs Repair', 'summary' => 'AC duct servicing and false ceiling touch-up scheduled before leasing.', 'issues_found' => 'AC duct leakage near conference bay', 'next_inspection_date' => '2026-12-22', 'created_at' => $now],
        ]);

        // 11. Channel Partners
        $db->table('channel_partners')->insertBatch([
            ['id' => 1, 'user_id' => 5, 'partner_code' => 'CP-001', 'referral_code' => 'HORIZON-BR26', 'company_name' => 'Horizon Realty Advisors', 'contact_name' => 'Siddharth Malhotra', 'mobile' => '9820100005', 'email' => 'partner@balajirealty.com', 'address' => 'BKC Tower B, Bandra East, Mumbai', 'city' => 'Mumbai', 'pan_number' => 'AABCH5544K', 'gst_number' => '27AABCH5544K1Z5', 'bank_name' => 'Axis Bank', 'account_number' => '918020045671234', 'ifsc_code' => 'UTIB0000230', 'kyc_status' => 'Verified', 'commission_rate_percent' => 1.50, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'user_id' => null, 'partner_code' => 'CP-002', 'referral_code' => 'PRIME-PUN26', 'company_name' => 'Prime Square Associates', 'contact_name' => 'Aditya Kulkarni', 'mobile' => '9822001199', 'email' => 'aditya@primesquare.demo', 'address' => 'FC Road, Pune', 'city' => 'Pune', 'pan_number' => 'AABCP8899D', 'gst_number' => '27AABCP8899D1Z2', 'bank_name' => 'SBI', 'account_number' => '30011223344', 'ifsc_code' => 'SBIN0000454', 'kyc_status' => 'Verified', 'commission_rate_percent' => 1.25, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 12. Leads, Inquiries, Followups, Call Logs, Site Visits
        $leadsData = [
            ['id' => 1, 'lead_code' => 'LD-2026-001', 'customer_id' => 3, 'customer_name' => 'Kunal Singhania', 'mobile' => '9820554411', 'email' => 'kunal.singhania@example.com', 'lead_source_id' => 7, 'lead_type_id' => 2, 'service_type_id' => 1, 'property_type_id' => 1, 'preferred_zone_id' => 2, 'preferred_location_id' => 4, 'preferred_property_id' => 3, 'budget_min' => 100000000, 'budget_max' => 125000000, 'priority' => 'Hot', 'stage_id' => 7, 'assigned_staff_id' => 2, 'assigned_telecaller_id' => 3, 'channel_partner_id' => 1, 'next_followup_at' => null, 'consent_token' => 'consent-ld-001', 'consent_status' => 'Confirmed', 'consent_responded_at' => $now, 'consent_channel' => 'WhatsApp', 'status' => 'Converted', 'created_by' => 1, 'created_at' => '2026-10-05 11:00:00', 'updated_at' => $now],
            ['id' => 2, 'lead_code' => 'LD-2026-002', 'customer_id' => 6, 'customer_name' => 'Ritesh Agarwal', 'mobile' => '9820554444', 'email' => 'ritesh.agarwal@example.com', 'lead_source_id' => 1, 'lead_type_id' => 1, 'service_type_id' => 1, 'property_type_id' => 1, 'preferred_zone_id' => 1, 'preferred_location_id' => 2, 'preferred_property_id' => 6, 'budget_min' => 38000000, 'budget_max' => 45000000, 'priority' => 'Hot', 'stage_id' => 6, 'assigned_staff_id' => 2, 'assigned_telecaller_id' => 3, 'channel_partner_id' => 1, 'next_followup_at' => date('Y-m-d 11:30:00', strtotime('+1 day')), 'consent_token' => 'consent-ld-002', 'consent_status' => 'Confirmed', 'consent_responded_at' => $now, 'consent_channel' => 'Email', 'status' => 'Active', 'created_by' => 2, 'created_at' => '2026-11-12 10:15:00', 'updated_at' => $now],
            ['id' => 3, 'lead_code' => 'LD-2026-003', 'customer_id' => null, 'customer_name' => 'Sonia Malhotra', 'mobile' => '9820778899', 'email' => 'sonia.m@example.com', 'lead_source_id' => 4, 'lead_type_id' => 1, 'service_type_id' => 1, 'property_type_id' => 1, 'preferred_zone_id' => 1, 'preferred_location_id' => 1, 'preferred_property_id' => 1, 'budget_min' => 60000000, 'budget_max' => 75000000, 'priority' => 'Hot', 'stage_id' => 4, 'assigned_staff_id' => 2, 'assigned_telecaller_id' => 3, 'channel_partner_id' => null, 'next_followup_at' => date('Y-m-d 16:00:00'), 'consent_token' => 'consent-ld-003', 'consent_status' => 'Pending', 'consent_responded_at' => null, 'consent_channel' => null, 'status' => 'Active', 'created_by' => 3, 'created_at' => '2026-12-01 14:20:00', 'updated_at' => $now],
            ['id' => 4, 'lead_code' => 'LD-2026-004', 'customer_id' => null, 'customer_name' => 'Manish Chawla', 'mobile' => '9820661122', 'email' => 'manish.c@example.com', 'lead_source_id' => 6, 'lead_type_id' => 3, 'service_type_id' => 3, 'property_type_id' => 2, 'preferred_zone_id' => 4, 'preferred_location_id' => 6, 'preferred_property_id' => 5, 'budget_min' => 120000, 'budget_max' => 160000, 'priority' => 'Warm', 'stage_id' => 5, 'assigned_staff_id' => 9, 'assigned_telecaller_id' => 3, 'channel_partner_id' => 2, 'next_followup_at' => date('Y-m-d 15:00:00', strtotime('+2 days')), 'consent_token' => 'consent-ld-004', 'consent_status' => 'Confirmed', 'consent_responded_at' => $now, 'consent_channel' => 'WhatsApp', 'status' => 'Active', 'created_by' => 3, 'created_at' => '2026-12-04 09:45:00', 'updated_at' => $now],
            ['id' => 5, 'lead_code' => 'LD-2026-005', 'customer_id' => null, 'customer_name' => 'Tanvi Gokhale', 'mobile' => '9820334455', 'email' => 'tanvi.g@example.com', 'lead_source_id' => 5, 'lead_type_id' => 1, 'service_type_id' => 3, 'property_type_id' => 1, 'preferred_zone_id' => 4, 'preferred_location_id' => 6, 'preferred_property_id' => 7, 'budget_min' => 32000, 'budget_max' => 42000, 'priority' => 'Warm', 'stage_id' => 3, 'assigned_staff_id' => 9, 'assigned_telecaller_id' => 3, 'channel_partner_id' => null, 'next_followup_at' => date('Y-m-d 12:00:00', strtotime('+1 day')), 'consent_token' => 'consent-ld-005', 'consent_status' => 'Pending', 'consent_responded_at' => null, 'consent_channel' => null, 'status' => 'Active', 'created_by' => 3, 'created_at' => '2026-12-10 11:10:00', 'updated_at' => $now],
            ['id' => 6, 'lead_code' => 'LD-2026-006', 'customer_id' => null, 'customer_name' => 'Deepak Bhatia', 'mobile' => '9820449900', 'email' => 'deepak.b@example.com', 'lead_source_id' => 7, 'lead_type_id' => 4, 'service_type_id' => 1, 'property_type_id' => 1, 'preferred_zone_id' => 1, 'preferred_location_id' => 1, 'preferred_property_id' => 1, 'budget_min' => 60000000, 'budget_max' => 70000000, 'priority' => 'Hot', 'stage_id' => 2, 'assigned_staff_id' => 2, 'assigned_telecaller_id' => 3, 'channel_partner_id' => 1, 'next_followup_at' => date('Y-m-d 17:30:00'), 'consent_token' => 'consent-ld-006', 'consent_status' => 'Pending', 'consent_responded_at' => null, 'consent_channel' => null, 'status' => 'Active', 'created_by' => 5, 'created_at' => '2026-12-14 13:05:00', 'updated_at' => $now],
            ['id' => 7, 'lead_code' => 'LD-2026-007', 'customer_id' => null, 'customer_name' => 'Farhan Merchant', 'mobile' => '9820112299', 'email' => 'farhan.m@example.com', 'lead_source_id' => 8, 'lead_type_id' => 3, 'service_type_id' => 3, 'property_type_id' => 2, 'preferred_zone_id' => 2, 'preferred_location_id' => 3, 'preferred_property_id' => 8, 'budget_min' => 95000, 'budget_max' => 125000, 'priority' => 'Cold', 'stage_id' => 1, 'assigned_staff_id' => 8, 'assigned_telecaller_id' => 3, 'channel_partner_id' => null, 'next_followup_at' => date('Y-m-d 10:30:00', strtotime('+3 days')), 'consent_token' => 'consent-ld-007', 'consent_status' => 'Pending', 'consent_responded_at' => null, 'consent_channel' => null, 'status' => 'Active', 'created_by' => 3, 'created_at' => '2026-12-16 16:40:00', 'updated_at' => $now],
        ];
        $db->table('leads')->insertBatch($leadsData);

        $db->table('inquiries')->insertBatch([
            ['inquiry_code' => 'INQ-2026-001', 'lead_id' => 1, 'customer_id' => 3, 'property_id' => 3, 'service_type_id' => 1, 'stage_id' => 7, 'assigned_staff_id' => 2, 'assigned_telecaller_id' => 3, 'channel_partner_id' => 1, 'budget' => 115000000, 'preferred_location' => 'Worli Sea Face', 'requirement_notes' => '4 BHK sea-facing unit on higher floor', 'consent_confirmed' => 1, 'status' => 'Closed Won', 'created_at' => $now, 'updated_at' => $now],
            ['inquiry_code' => 'INQ-2026-002', 'lead_id' => 2, 'customer_id' => 6, 'property_id' => 6, 'service_type_id' => 1, 'stage_id' => 6, 'assigned_staff_id' => 2, 'assigned_telecaller_id' => 3, 'channel_partner_id' => 1, 'budget' => 42500000, 'preferred_location' => 'Lokhandwala, Andheri West', 'requirement_notes' => '3 BHK ready possession for family', 'consent_confirmed' => 1, 'status' => 'Opportunity', 'created_at' => $now, 'updated_at' => $now],
            ['inquiry_code' => 'INQ-2026-003', 'lead_id' => 3, 'customer_id' => null, 'property_id' => 1, 'service_type_id' => 1, 'stage_id' => 4, 'assigned_staff_id' => 2, 'assigned_telecaller_id' => 3, 'channel_partner_id' => null, 'budget' => 68500000, 'preferred_location' => 'Pali Hill, Bandra West', 'requirement_notes' => 'Looking for sea view 3 BHK', 'consent_confirmed' => 0, 'status' => 'Open', 'created_at' => $now, 'updated_at' => $now],
            ['inquiry_code' => 'INQ-2026-004', 'lead_id' => 4, 'customer_id' => null, 'property_id' => 5, 'service_type_id' => 3, 'stage_id' => 5, 'assigned_staff_id' => 9, 'assigned_telecaller_id' => 3, 'channel_partner_id' => 2, 'budget' => 145000, 'preferred_location' => 'Baner High Street, Pune', 'requirement_notes' => 'Ground floor showroom lease', 'consent_confirmed' => 1, 'status' => 'Qualified', 'created_at' => $now, 'updated_at' => $now],
        ]);

        $db->table('followups')->insertBatch([
            ['lead_id' => 2, 'user_id' => 2, 'followup_type' => 'Meeting', 'scheduled_at' => date('Y-m-d 11:30:00', strtotime('+1 day')), 'status' => 'Pending', 'notes' => 'Finalize token cheque and loan sanction letter', 'created_at' => $now, 'updated_at' => $now],
            ['lead_id' => 3, 'user_id' => 3, 'followup_type' => 'Call', 'scheduled_at' => date('Y-m-d 16:00:00'), 'status' => 'Pending', 'notes' => 'Confirm Saturday 4 PM site visit with owner consent', 'created_at' => $now, 'updated_at' => $now],
            ['lead_id' => 6, 'user_id' => 3, 'followup_type' => 'WhatsApp', 'scheduled_at' => date('Y-m-d 17:30:00'), 'status' => 'Pending', 'notes' => 'Share floor plan and consent confirmation link', 'created_at' => $now, 'updated_at' => $now],
        ]);

        $db->table('call_logs')->insertBatch([
            ['lead_id' => 2, 'customer_id' => 6, 'telecaller_id' => 3, 'phone_number' => '9820554444', 'call_direction' => 'Outbound', 'call_type' => 'Inquiry', 'outcome' => 'Site Visit Required', 'duration_seconds' => 245, 'notes' => 'Customer liked Lokhandwala 3 BHK specs and requested family visit.', 'next_callback_at' => null, 'called_at' => date('Y-m-d H:i:s', strtotime('-3 days')), 'created_at' => $now],
            ['lead_id' => 3, 'customer_id' => null, 'telecaller_id' => 3, 'phone_number' => '9820778899', 'call_direction' => 'Outbound', 'call_type' => 'Follow-up', 'outcome' => 'Interested', 'duration_seconds' => 180, 'notes' => 'Confirmed budget up to 7 Cr. Site visit scheduled.', 'next_callback_at' => date('Y-m-d 16:00:00'), 'called_at' => date('Y-m-d H:i:s', strtotime('-1 day')), 'created_at' => $now],
            ['lead_id' => 6, 'customer_id' => null, 'telecaller_id' => 3, 'phone_number' => '9820449900', 'call_direction' => 'Outbound', 'call_type' => 'Inquiry', 'outcome' => 'Call Back Later', 'duration_seconds' => 95, 'notes' => 'NRI client traveling; asked to call evening IST.', 'next_callback_at' => date('Y-m-d 17:30:00'), 'called_at' => date('Y-m-d H:i:s', strtotime('-5 hours')), 'created_at' => $now],
        ]);

        $db->table('site_visits')->insertBatch([
            ['lead_id' => 2, 'property_id' => 6, 'customer_id' => 6, 'staff_id' => 2, 'scheduled_at' => date('Y-m-d 11:00:00', strtotime('-2 days')), 'visited_at' => date('Y-m-d 11:15:00', strtotime('-2 days')), 'status' => 'Completed', 'interest_rating' => 5, 'feedback' => 'Very happy with natural light and parking bay. Moving to booking.', 'created_at' => $now, 'updated_at' => $now],
            ['lead_id' => 3, 'property_id' => 1, 'customer_id' => null, 'staff_id' => 2, 'scheduled_at' => date('Y-m-d 16:30:00', strtotime('+2 days')), 'visited_at' => null, 'status' => 'Scheduled', 'interest_rating' => null, 'feedback' => null, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 13. Opportunities & Deals
        $db->table('opportunities')->insertBatch([
            ['id' => 1, 'opportunity_code' => 'OPP-2026-001', 'lead_id' => 1, 'customer_id' => 3, 'property_id' => 3, 'assigned_staff_id' => 2, 'channel_partner_id' => 1, 'service_type_id' => 1, 'estimated_value' => 115000000, 'probability' => 100, 'stage' => 'Deal Successful', 'expected_close_date' => '2026-10-25', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'opportunity_code' => 'OPP-2026-002', 'lead_id' => 2, 'customer_id' => 6, 'property_id' => 6, 'assigned_staff_id' => 2, 'channel_partner_id' => 1, 'service_type_id' => 1, 'estimated_value' => 42500000, 'probability' => 85, 'stage' => 'Booking', 'expected_close_date' => '2026-12-28', 'created_at' => $now, 'updated_at' => $now],
        ]);

        $db->table('deals')->insertBatch([
            ['id' => 1, 'deal_code' => 'DL-2026-001', 'opportunity_id' => 1, 'lead_id' => 1, 'customer_id' => 3, 'owner_id' => 1, 'property_id' => 3, 'assigned_staff_id' => 2, 'channel_partner_id' => 1, 'deal_type' => 'Sale', 'stage' => 'Deal Successful', 'deal_amount' => 115000000, 'booking_amount' => 5000000, 'security_deposit' => 0, 'brokerage_percent' => 2.00, 'commission_amount' => 2300000, 'partner_commission_amount' => 1725000, 'deal_date' => '2026-10-15', 'closure_date' => '2026-10-28', 'notes' => 'Full sale deed registered at Worli Sub-Registrar.', 'created_by' => 1, 'created_at' => '2026-10-15 10:00:00', 'updated_at' => $now],
            ['id' => 2, 'deal_code' => 'DL-2026-002', 'opportunity_id' => null, 'lead_id' => null, 'customer_id' => 2, 'owner_id' => 1, 'property_id' => 2, 'assigned_staff_id' => 2, 'channel_partner_id' => null, 'deal_type' => 'Rent', 'stage' => 'Deal Successful', 'deal_amount' => 984000, 'booking_amount' => 82000, 'security_deposit' => 250000, 'brokerage_percent' => 8.33, 'commission_amount' => 82000, 'partner_commission_amount' => 0, 'deal_date' => '2026-01-20', 'closure_date' => '2026-01-25', 'notes' => '11-month residential lease closed.', 'created_by' => 2, 'created_at' => '2026-01-20 12:00:00', 'updated_at' => $now],
            ['id' => 3, 'deal_code' => 'DL-2026-003', 'opportunity_id' => null, 'lead_id' => null, 'customer_id' => 4, 'owner_id' => 1, 'property_id' => 4, 'assigned_staff_id' => 8, 'channel_partner_id' => 1, 'deal_type' => 'Rent', 'stage' => 'Deal Successful', 'deal_amount' => 2340000, 'booking_amount' => 195000, 'security_deposit' => 800000, 'brokerage_percent' => 8.33, 'commission_amount' => 195000, 'partner_commission_amount' => 97500, 'deal_date' => '2026-02-01', 'closure_date' => '2026-02-10', 'notes' => 'Corporate office lease for 36 months.', 'created_by' => 8, 'created_at' => '2026-02-01 14:00:00', 'updated_at' => $now],
            ['id' => 4, 'deal_code' => 'DL-2026-004', 'opportunity_id' => 2, 'lead_id' => 2, 'customer_id' => 6, 'owner_id' => 2, 'property_id' => 6, 'assigned_staff_id' => 2, 'channel_partner_id' => 1, 'deal_type' => 'Sale', 'stage' => 'Booking', 'deal_amount' => 42500000, 'booking_amount' => 1500000, 'security_deposit' => 0, 'brokerage_percent' => 2.00, 'commission_amount' => 850000, 'partner_commission_amount' => 637500, 'deal_date' => '2026-12-10', 'closure_date' => null, 'notes' => 'Token received; home loan processing in progress.', 'created_by' => 2, 'created_at' => '2026-12-10 15:00:00', 'updated_at' => $now],
        ]);

        $db->table('referrals')->insertBatch([
            ['channel_partner_id' => 1, 'lead_id' => 1, 'customer_id' => 3, 'property_id' => 3, 'referral_code_used' => 'HORIZON-BR26', 'status' => 'Converted', 'notes' => 'High-value Worli buyer referral', 'created_at' => $now, 'updated_at' => $now],
            ['channel_partner_id' => 1, 'lead_id' => 2, 'customer_id' => 6, 'property_id' => 6, 'referral_code_used' => 'HORIZON-BR26', 'status' => 'Deal Created', 'notes' => 'Andheri West 3 BHK booking', 'created_at' => $now, 'updated_at' => $now],
            ['channel_partner_id' => 1, 'lead_id' => 6, 'customer_id' => null, 'property_id' => 1, 'referral_code_used' => 'HORIZON-BR26', 'status' => 'Qualified', 'notes' => 'NRI buyer inquiry for Bandra West', 'created_at' => $now, 'updated_at' => $now],
            ['channel_partner_id' => 2, 'lead_id' => 4, 'customer_id' => null, 'property_id' => 5, 'referral_code_used' => 'PRIME-PUN26', 'status' => 'Qualified', 'notes' => 'Baner showroom prospect', 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 14. Agreements (one expiring in 12 days so expiry alerts showcase immediately!)
        $expiringSoonDate = date('Y-m-d', strtotime('+12 days'));
        $expiring40Date   = date('Y-m-d', strtotime('+40 days'));
        $db->table('agreements')->insertBatch([
            ['id' => 1, 'agreement_code' => 'AGR-2026-001', 'deal_id' => 2, 'property_id' => 2, 'owner_id' => 1, 'tenant_id' => 1, 'customer_id' => 2, 'agreement_type' => 'Leave & License', 'template_name' => 'Maharashtra Registered Leave & License', 'start_date' => '2026-01-25', 'end_date' => $expiringSoonDate, 'lock_in_months' => 6, 'notice_period_days' => 30, 'monthly_rent' => 82000, 'security_deposit' => 250000, 'escalation_percent' => 5.00, 'rent_due_day' => 5, 'sale_amount' => 0, 'terms_html' => '<p>Standard 11-month Leave and License Agreement between Arvind Mehta (Licensor) and Neha Kapoor (Licensee) for Flat 904, Hiranandani Regent Hill, Powai.</p>', 'status' => 'Expiring Soon', 'alert_60_sent' => 1, 'alert_45_sent' => 1, 'alert_30_sent' => 1, 'alert_15_sent' => 1, 'created_by' => 4, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'agreement_code' => 'AGR-2026-002', 'deal_id' => 3, 'property_id' => 4, 'owner_id' => 1, 'tenant_id' => 2, 'customer_id' => 4, 'agreement_type' => 'Rent Agreement', 'template_name' => 'Commercial Corporate Lease Template', 'start_date' => '2026-02-10', 'end_date' => $expiring40Date, 'lock_in_months' => 12, 'notice_period_days' => 60, 'monthly_rent' => 195000, 'security_deposit' => 800000, 'escalation_percent' => 7.00, 'rent_due_day' => 5, 'sale_amount' => 0, 'terms_html' => '<p>Commercial Office Lease Agreement for Unit 801, Balaji Corporate Park, Vashi.</p>', 'status' => 'Active', 'alert_60_sent' => 1, 'alert_45_sent' => 1, 'alert_30_sent' => 0, 'alert_15_sent' => 0, 'created_by' => 4, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'agreement_code' => 'AGR-2026-003', 'deal_id' => 1, 'property_id' => 3, 'owner_id' => 1, 'tenant_id' => null, 'customer_id' => 3, 'agreement_type' => 'Sale Agreement', 'template_name' => 'Registered Sale Deed', 'start_date' => '2026-10-28', 'end_date' => null, 'lock_in_months' => 0, 'notice_period_days' => 0, 'monthly_rent' => 0, 'security_deposit' => 0, 'escalation_percent' => 0, 'rent_due_day' => 5, 'sale_amount' => 115000000, 'terms_html' => '<p>Registered Sale Deed executed for Unit 3201, Lodha World Crest, Worli.</p>', 'status' => 'Active', 'alert_60_sent' => 0, 'alert_45_sent' => 0, 'alert_30_sent' => 0, 'alert_15_sent' => 0, 'created_by' => 4, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 15. Invoices, Invoice Items & Payments
        $invoicesData = [
            ['id' => 1, 'invoice_number' => 'BR/26-27/0001', 'financial_year' => '2026-27', 'category' => 'Property Sale Invoice', 'deal_id' => 1, 'agreement_id' => 3, 'property_id' => 3, 'customer_id' => 3, 'owner_id' => 1, 'tenant_id' => null, 'issue_date' => '2026-10-28', 'due_date' => '2026-11-10', 'subtotal' => 2300000, 'discount_amount' => 0, 'tax_id' => 1, 'tax_percent' => 18.00, 'tax_amount' => 414000, 'late_fee_amount' => 0, 'total_amount' => 2714000, 'paid_amount' => 2714000, 'balance_amount' => 0, 'status' => 'Paid', 'notes' => '2% Advisory Brokerage on Worli 4 BHK Sale', 'created_by' => 4, 'created_at' => '2026-10-28 11:00:00', 'updated_at' => $now],
            ['id' => 2, 'invoice_number' => 'BR/26-27/0002', 'financial_year' => '2026-27', 'category' => 'Rental Invoice', 'deal_id' => 2, 'agreement_id' => 1, 'property_id' => 2, 'customer_id' => 2, 'owner_id' => 1, 'tenant_id' => 1, 'issue_date' => '2026-11-01', 'due_date' => '2026-11-05', 'subtotal' => 82000, 'discount_amount' => 0, 'tax_id' => 3, 'tax_percent' => 0.00, 'tax_amount' => 0, 'late_fee_amount' => 0, 'total_amount' => 82000, 'paid_amount' => 82000, 'balance_amount' => 0, 'status' => 'Paid', 'notes' => 'Monthly Rent - November 2026 (Flat 904 Powai)', 'created_by' => 4, 'created_at' => '2026-11-01 09:00:00', 'updated_at' => $now],
            ['id' => 3, 'invoice_number' => 'BR/26-27/0003', 'financial_year' => '2026-27', 'category' => 'Rental Invoice', 'deal_id' => 2, 'agreement_id' => 1, 'property_id' => 2, 'customer_id' => 2, 'owner_id' => 1, 'tenant_id' => 1, 'issue_date' => '2026-12-01', 'due_date' => '2026-12-10', 'subtotal' => 82000, 'discount_amount' => 0, 'tax_id' => 3, 'tax_percent' => 0.00, 'tax_amount' => 0, 'late_fee_amount' => 1500, 'total_amount' => 83500, 'paid_amount' => 40000, 'balance_amount' => 43500, 'status' => 'Partially Paid', 'notes' => 'Monthly Rent - December 2026 (Partial payment received)', 'created_by' => 4, 'created_at' => '2026-12-01 09:00:00', 'updated_at' => $now],
            ['id' => 4, 'invoice_number' => 'BR/26-27/0004', 'financial_year' => '2026-27', 'category' => 'Rental Invoice', 'deal_id' => 3, 'agreement_id' => 2, 'property_id' => 4, 'customer_id' => 4, 'owner_id' => 1, 'tenant_id' => 2, 'issue_date' => '2026-12-01', 'due_date' => '2026-12-05', 'subtotal' => 195000, 'discount_amount' => 0, 'tax_id' => 1, 'tax_percent' => 18.00, 'tax_amount' => 35100, 'late_fee_amount' => 0, 'total_amount' => 230100, 'paid_amount' => 0, 'balance_amount' => 230100, 'status' => 'Overdue', 'notes' => 'Commercial Lease Rent + GST - December 2026', 'created_by' => 4, 'created_at' => '2026-12-01 09:30:00', 'updated_at' => $now],
            ['id' => 5, 'invoice_number' => 'BR/26-27/0005', 'financial_year' => '2026-27', 'category' => 'Service Invoice', 'deal_id' => 4, 'agreement_id' => null, 'property_id' => 6, 'customer_id' => 6, 'owner_id' => 2, 'tenant_id' => null, 'issue_date' => '2026-12-12', 'due_date' => '2026-12-26', 'subtotal' => 425000, 'discount_amount' => 25000, 'tax_id' => 1, 'tax_percent' => 18.00, 'tax_amount' => 72000, 'late_fee_amount' => 0, 'total_amount' => 472000, 'paid_amount' => 200000, 'balance_amount' => 272000, 'status' => 'Partially Paid', 'notes' => 'Booking Stage Advisory Fee (50% advance)', 'created_by' => 4, 'created_at' => '2026-12-12 14:00:00', 'updated_at' => $now],
        ];
        $db->table('invoices')->insertBatch($invoicesData);

        $db->table('invoice_items')->insertBatch([
            ['invoice_id' => 1, 'description' => 'Property Sale Brokerage Advisory (2% on Rs. 11.50 Cr)', 'hsn_sac' => '997222', 'quantity' => 1, 'unit_price' => 2300000, 'discount' => 0, 'tax_percent' => 18, 'tax_amount' => 414000, 'line_total' => 2714000, 'created_at' => $now],
            ['invoice_id' => 2, 'description' => 'Residential Monthly Rent - Nov 2026 (Powai 904)', 'hsn_sac' => '997211', 'quantity' => 1, 'unit_price' => 82000, 'discount' => 0, 'tax_percent' => 0, 'tax_amount' => 0, 'line_total' => 82000, 'created_at' => $now],
            ['invoice_id' => 3, 'description' => 'Residential Monthly Rent - Dec 2026 (Powai 904)', 'hsn_sac' => '997211', 'quantity' => 1, 'unit_price' => 82000, 'discount' => 0, 'tax_percent' => 0, 'tax_amount' => 0, 'line_total' => 82000, 'created_at' => $now],
            ['invoice_id' => 4, 'description' => 'Commercial Office Lease - Dec 2026 (Vashi 801)', 'hsn_sac' => '997212', 'quantity' => 1, 'unit_price' => 195000, 'discount' => 0, 'tax_percent' => 18, 'tax_amount' => 35100, 'line_total' => 230100, 'created_at' => $now],
            ['invoice_id' => 5, 'description' => 'Booking Stage Advisory & Documentation Fee', 'hsn_sac' => '997222', 'quantity' => 1, 'unit_price' => 425000, 'discount' => 25000, 'tax_percent' => 18, 'tax_amount' => 72000, 'line_total' => 472000, 'created_at' => $now],
        ]);

        $db->table('payments')->insertBatch([
            ['receipt_number' => 'RCPT-2026-0001', 'invoice_id' => 1, 'customer_id' => 3, 'payment_type_id' => 1, 'payment_date' => '2026-10-30', 'amount' => 2714000, 'is_advance' => 0, 'reference_number' => 'UTR9988776655', 'bank_name' => 'Kotak Mahindra Bank', 'reconciliation_status' => 'Reconciled', 'reconciled_by' => 4, 'reconciled_at' => $now, 'recorded_by' => 4, 'created_at' => '2026-10-30 15:00:00', 'updated_at' => $now],
            ['receipt_number' => 'RCPT-2026-0002', 'invoice_id' => 2, 'customer_id' => 2, 'payment_type_id' => 2, 'payment_date' => '2026-11-04', 'amount' => 82000, 'is_advance' => 0, 'reference_number' => 'UPI4455667788', 'bank_name' => 'HDFC Bank', 'reconciliation_status' => 'Reconciled', 'reconciled_by' => 4, 'reconciled_at' => $now, 'recorded_by' => 4, 'created_at' => '2026-11-04 12:30:00', 'updated_at' => $now],
            ['receipt_number' => 'RCPT-2026-0003', 'invoice_id' => 3, 'customer_id' => 2, 'payment_type_id' => 2, 'payment_date' => '2026-12-05', 'amount' => 40000, 'is_advance' => 0, 'reference_number' => 'UPI9911223344', 'bank_name' => 'HDFC Bank', 'reconciliation_status' => 'Reconciled', 'reconciled_by' => 4, 'reconciled_at' => $now, 'recorded_by' => 4, 'created_at' => '2026-12-05 11:20:00', 'updated_at' => $now],
            ['receipt_number' => 'RCPT-2026-0004', 'invoice_id' => 5, 'customer_id' => 6, 'payment_type_id' => 3, 'payment_date' => '2026-12-13', 'amount' => 200000, 'is_advance' => 1, 'reference_number' => 'CHQ-458912', 'bank_name' => 'ICICI Bank', 'reconciliation_status' => 'Unreconciled', 'reconciled_by' => null, 'reconciled_at' => null, 'recorded_by' => 4, 'created_at' => '2026-12-13 16:10:00', 'updated_at' => $now],
        ]);

        // 16. Expenses & Commissions
        $db->table('expenses')->insertBatch([
            ['expense_code' => 'EXP-2026-001', 'expense_category_id' => 1, 'property_id' => 8, 'customer_id' => 1, 'title' => 'HVAC Duct Servicing & Chiller Repair', 'description' => 'Preventive HVAC duct overhaul for Powai Boutique Office', 'amount' => 42500, 'expense_date' => '2026-12-06', 'vendor_name' => 'CoolAir HVAC Engineers', 'vendor_mobile' => '9820881100', 'payment_status' => 'Paid', 'approval_status' => 'Approved', 'approved_by' => 1, 'approved_at' => $now, 'created_by' => 4, 'created_at' => $now, 'updated_at' => $now],
            ['expense_code' => 'EXP-2026-002', 'expense_category_id' => 2, 'property_id' => 1, 'customer_id' => 1, 'title' => 'Quarterly Society Maintenance - Pali Hill', 'description' => 'Q4 Society & sinking fund charges', 'amount' => 37500, 'expense_date' => '2026-11-18', 'vendor_name' => 'Oberoi Bayview CHS', 'vendor_mobile' => '9820882200', 'payment_status' => 'Paid', 'approval_status' => 'Approved', 'approved_by' => 1, 'approved_at' => $now, 'created_by' => 4, 'created_at' => $now, 'updated_at' => $now],
            ['expense_code' => 'EXP-2026-003', 'expense_category_id' => 4, 'property_id' => null, 'customer_id' => null, 'title' => 'Digital Property Showcase Campaign - Dec', 'description' => 'Meta & Google Ads for South Mumbai luxury listings', 'amount' => 65000, 'expense_date' => '2026-12-08', 'vendor_name' => 'PixelCraft Media LLP', 'vendor_mobile' => '9820883300', 'payment_status' => 'Pending', 'approval_status' => 'Pending', 'approved_by' => null, 'approved_at' => null, 'created_by' => 2, 'created_at' => $now, 'updated_at' => $now],
            ['expense_code' => 'EXP-2026-004', 'expense_category_id' => 3, 'property_id' => 3, 'customer_id' => 3, 'title' => 'Legal Drafting & Document Registration Logistics', 'description' => 'Sale Deed vetting and sub-registrar facilitation', 'amount' => 28000, 'expense_date' => '2026-10-27', 'vendor_name' => 'Desai & Associates Legal', 'vendor_mobile' => '9820884400', 'payment_status' => 'Paid', 'approval_status' => 'Approved', 'approved_by' => 1, 'approved_at' => $now, 'created_by' => 4, 'created_at' => $now, 'updated_at' => $now],
        ]);

        $db->table('commissions')->insertBatch([
            ['commission_code' => 'COM-2026-001', 'channel_partner_id' => 1, 'staff_id' => 2, 'deal_id' => 1, 'property_id' => 3, 'deal_amount' => 115000000, 'commission_percent' => 1.50, 'commission_amount' => 1725000, 'tds_percent' => 5.00, 'tds_amount' => 86250, 'net_payable' => 1638750, 'approval_status' => 'Approved', 'approved_by' => 1, 'approved_at' => $now, 'payout_status' => 'Paid', 'paid_at' => '2026-11-05 15:00:00', 'payment_reference' => 'NEFT-CP-88991', 'notes' => 'Settled after full brokerage realization', 'created_at' => $now, 'updated_at' => $now],
            ['commission_code' => 'COM-2026-002', 'channel_partner_id' => 1, 'staff_id' => 8, 'deal_id' => 3, 'property_id' => 4, 'deal_amount' => 2340000, 'commission_percent' => 4.17, 'commission_amount' => 97500, 'tds_percent' => 5.00, 'tds_amount' => 4875, 'net_payable' => 92625, 'approval_status' => 'Approved', 'approved_by' => 1, 'approved_at' => $now, 'payout_status' => 'Pending', 'paid_at' => null, 'payment_reference' => null, 'notes' => 'Approved; awaiting Dec rent clearance', 'created_at' => $now, 'updated_at' => $now],
            ['commission_code' => 'COM-2026-003', 'channel_partner_id' => 1, 'staff_id' => 2, 'deal_id' => 4, 'property_id' => 6, 'deal_amount' => 42500000, 'commission_percent' => 1.50, 'commission_amount' => 637500, 'tds_percent' => 5.00, 'tds_amount' => 31875, 'net_payable' => 605625, 'approval_status' => 'Pending', 'approved_by' => null, 'approved_at' => null, 'payout_status' => 'Pending', 'paid_at' => null, 'payment_reference' => null, 'notes' => 'Subject to deal registration closure', 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 17. Tasks, Task Updates, Maintenance Requests
        $db->table('tasks')->insertBatch([
            ['id' => 1, 'task_code' => 'TSK-2026-001', 'title' => 'Complete KYC & Loan Sanction Verification for Ritesh Agarwal', 'description' => 'Collect bank sanction letter and verify PAN/Aadhaar for Lokhandwala 3 BHK deal.', 'assigned_to' => 2, 'assigned_by' => 1, 'property_id' => 6, 'customer_id' => 6, 'lead_id' => 2, 'deal_id' => 4, 'priority' => 'High', 'start_date' => '2026-12-12', 'deadline' => date('Y-m-d 18:00:00', strtotime('+2 days')), 'status' => 'In Progress', 'completion_notes' => null, 'completed_at' => null, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'task_code' => 'TSK-2026-002', 'title' => 'Follow up on Overdue Corporate Rent Invoice (Apex FinTech)', 'description' => 'Coordinate with Apex FinTech accounts team for December invoice BR/26-27/0004.', 'assigned_to' => 4, 'assigned_by' => 1, 'property_id' => 4, 'customer_id' => 4, 'lead_id' => null, 'deal_id' => null, 'priority' => 'Urgent', 'start_date' => '2026-12-08', 'deadline' => date('Y-m-d 18:00:00', strtotime('-2 days')), 'status' => 'Overdue', 'completion_notes' => null, 'completed_at' => null, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'task_code' => 'TSK-2026-003', 'title' => 'Initiate Powai Leave & License Renewal Discussion', 'description' => 'Agreement AGR-2026-001 expiring in 12 days. Confirm 5% escalation with owner & tenant.', 'assigned_to' => 4, 'assigned_by' => 1, 'property_id' => 2, 'customer_id' => 2, 'lead_id' => null, 'deal_id' => null, 'priority' => 'High', 'start_date' => '2026-12-14', 'deadline' => date('Y-m-d 18:00:00', strtotime('+3 days')), 'status' => 'Pending', 'completion_notes' => null, 'completed_at' => null, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'task_code' => 'TSK-2026-004', 'title' => 'Call Back NRI Prospect Deepak Bhatia', 'description' => 'Share Bandra West floor plans and schedule virtual walkthrough.', 'assigned_to' => 3, 'assigned_by' => 2, 'property_id' => 1, 'customer_id' => null, 'lead_id' => 6, 'deal_id' => null, 'priority' => 'Medium', 'start_date' => '2026-12-15', 'deadline' => date('Y-m-d 19:00:00'), 'status' => 'Pending', 'completion_notes' => null, 'completed_at' => null, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'task_code' => 'TSK-2026-005', 'title' => 'Upload Worli Registered Sale Deed Archive', 'description' => 'Scan and archive Index II & Sale Deed copy into Document Vault.', 'assigned_to' => 4, 'assigned_by' => 1, 'property_id' => 3, 'customer_id' => null, 'lead_id' => null, 'deal_id' => 1, 'priority' => 'Medium', 'start_date' => '2026-11-01', 'deadline' => '2026-11-05 18:00:00', 'status' => 'Completed', 'completion_notes' => 'Verified and archived in Document Vault v1.', 'completed_at' => '2026-11-04 16:40:00', 'created_at' => $now, 'updated_at' => $now],
        ]);

        $db->table('task_updates')->insertBatch([
            ['task_id' => 1, 'user_id' => 2, 'update_type' => 'Status Change', 'comment' => 'Collected PAN copy; awaiting HDFC sanction letter by tomorrow.', 'old_status' => 'Pending', 'new_status' => 'In Progress', 'created_at' => $now],
            ['task_id' => 5, 'user_id' => 4, 'update_type' => 'Status Change', 'comment' => 'Uploaded certified Index II and stamped receipt.', 'old_status' => 'In Progress', 'new_status' => 'Completed', 'created_at' => $now],
        ]);

        $db->table('maintenance_requests')->insertBatch([
            ['ticket_number' => 'MNT-2026-001', 'property_id' => 2, 'requested_by_user_id' => 7, 'owner_id' => 1, 'tenant_id' => 1, 'category' => 'Plumbing', 'title' => 'Master Bathroom Mixer Tap Leakage', 'description' => 'Slow drip observed in master bathroom hot-water mixer valve.', 'priority' => 'Medium', 'status' => 'In Progress', 'assigned_to' => 4, 'estimated_cost' => 2500, 'actual_cost' => 0, 'resolution_notes' => null, 'resolved_at' => null, 'created_at' => $now, 'updated_at' => $now],
            ['ticket_number' => 'MNT-2026-002', 'property_id' => 4, 'requested_by_user_id' => 6, 'owner_id' => 1, 'tenant_id' => 2, 'category' => 'Electrical', 'title' => 'Server Room UPS Battery Health Check', 'description' => 'Owner requested preventive UPS inspection for Vashi Unit 801.', 'priority' => 'Low', 'status' => 'Resolved', 'assigned_to' => 4, 'estimated_cost' => 3500, 'actual_cost' => 3200, 'resolution_notes' => 'UPS load test passed with 94% battery capacity.', 'resolved_at' => $now, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 18. Notification Templates & Notifications
        $db->table('notification_templates')->insertBatch([
            ['slug' => 'agreement_expiry_alert', 'name' => 'Agreement Expiry Reminder', 'channel' => 'WhatsApp', 'subject' => 'Rental Agreement Expiry Notice - {{agreement_code}}', 'body_template' => 'Dear {{recipient_name}}, your agreement {{agreement_code}} for {{property_title}} is due to expire in {{days_remaining}} days on {{end_date}}. Please contact Balaji Realty for renewal.', 'trigger_event' => 'agreement_expiry', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['slug' => 'payment_due_reminder', 'name' => 'Invoice Payment Due Reminder', 'channel' => 'SMS', 'subject' => 'Payment Reminder - {{invoice_number}}', 'body_template' => 'Dear {{customer_name}}, balance of INR {{balance_amount}} is pending for invoice {{invoice_number}} due on {{due_date}}.', 'trigger_event' => 'payment_due', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['slug' => 'lead_consent_invite', 'name' => 'Customer Inquiry Consent Link', 'channel' => 'Email', 'subject' => 'Confirm Your Property Inquiry with Balaji Realty', 'body_template' => 'Hello {{customer_name}}, please confirm your inquiry {{lead_code}} using this secure link: {{consent_url}}', 'trigger_event' => 'lead_consent', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['slug' => 'task_escalation_alert', 'name' => 'Overdue Task Escalation', 'channel' => 'In-App', 'subject' => 'Task Escalated: {{task_code}}', 'body_template' => 'Task {{task_code}} ({{title}}) assigned to {{staff_name}} is overdue and escalated.', 'trigger_event' => 'task_overdue', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        $db->table('notifications')->insertBatch([
            ['user_id' => 1, 'title' => 'Agreement Expiring in 12 Days', 'message' => 'AGR-2026-001 (Hiranandani Regent Hill 904) expires on ' . $expiringSoonDate . '. Renewal follow-up active.', 'type' => 'Expiry', 'channel' => 'In-App', 'reference_type' => 'agreement', 'reference_id' => 1, 'action_url' => '/agreements', 'is_read' => 0, 'delivery_status' => 'Sent', 'created_at' => $now],
            ['user_id' => 1, 'title' => 'Overdue Invoice Alert', 'message' => 'Invoice BR/26-27/0004 (Apex FinTech Pvt Ltd) for INR 2,30,100 is overdue.', 'type' => 'Payment', 'channel' => 'In-App', 'reference_type' => 'invoice', 'reference_id' => 4, 'action_url' => '/invoices', 'is_read' => 0, 'delivery_status' => 'Sent', 'created_at' => $now],
            ['user_id' => 2, 'title' => 'New Booking Task Assigned', 'message' => 'Complete KYC & Loan Sanction Verification for Ritesh Agarwal (TSK-2026-001).', 'type' => 'Task', 'channel' => 'In-App', 'reference_type' => 'task', 'reference_id' => 1, 'action_url' => '/tasks', 'is_read' => 0, 'delivery_status' => 'Sent', 'created_at' => $now],
            ['user_id' => 6, 'title' => 'Rent Agreement Renewal Reminder', 'message' => 'Your Powai property agreement AGR-2026-001 is expiring in 12 days.', 'type' => 'Expiry', 'channel' => 'In-App', 'reference_type' => 'agreement', 'reference_id' => 1, 'action_url' => '/owner/dashboard', 'is_read' => 0, 'delivery_status' => 'Demo Queued', 'created_at' => $now],
            ['user_id' => 7, 'title' => 'Rent Agreement Expiry & Balance Notice', 'message' => 'Agreement AGR-2026-001 expires in 12 days. Dec rent balance INR 43,500 pending.', 'type' => 'Payment', 'channel' => 'In-App', 'reference_type' => 'invoice', 'reference_id' => 3, 'action_url' => '/tenant/dashboard', 'is_read' => 0, 'delivery_status' => 'Demo Queued', 'created_at' => $now],
        ]);

        // 19. Audit Logs & System Settings
        $db->table('audit_logs')->insertBatch([
            ['user_id' => 1, 'user_name' => 'Aarav Deshmukh', 'role_slug' => 'super_admin', 'action' => 'APPROVE', 'module' => 'commissions', 'entity_type' => 'commission', 'entity_id' => 1, 'description' => 'Approved channel partner commission COM-2026-001 (INR 17,25,000)', 'ip_address' => '127.0.0.1', 'created_at' => $now],
            ['user_id' => 4, 'user_name' => 'Vikram Kulkarni', 'role_slug' => 'operations', 'action' => 'VERIFY', 'module' => 'customers', 'entity_type' => 'customer', 'entity_id' => 1, 'description' => 'Verified KYC documents for Arvind Mehta (CUST-0001)', 'ip_address' => '127.0.0.1', 'created_at' => $now],
            ['user_id' => 2, 'user_name' => 'Rajesh Sharma', 'role_slug' => 'staff', 'action' => 'CREATE', 'module' => 'deals', 'entity_type' => 'deal', 'entity_id' => 4, 'description' => 'Created Booking deal DL-2026-004 for Lokhandwala 3 BHK', 'ip_address' => '127.0.0.1', 'created_at' => $now],
        ]);

        $settings = [
            // Company
            ['company', 'company_name', 'Balaji Realty', 'string', 'Registered company name'],
            ['company', 'company_tagline', 'Smart Real Estate Business Management ERP & CRM', 'string', 'Platform subtitle'],
            ['company', 'company_email', 'desk@balajirealty.com', 'string', 'Official contact email'],
            ['company', 'company_phone', '+91 22 4890 7700', 'string', 'Official helpline'],
            ['company', 'company_address', '1204, Balaji Trade Centre, Bandra Kurla Complex, Mumbai 400051', 'string', 'Registered office address'],
            ['company', 'company_gstin', '27AABCB4455M1Z8', 'string', 'Company GSTIN'],
            ['company', 'financial_year', '2026-27', 'string', 'Active financial year'],
            ['company', 'currency_symbol', 'INR', 'string', 'Display currency code'],
            // Workflow
            ['workflow', 'require_consent_for_opportunity', '1', 'boolean', 'Require customer consent before moving lead to Opportunity'],
            ['workflow', 'auto_escalate_overdue_tasks', '1', 'boolean', 'Automatically flag and escalate overdue tasks'],
            ['workflow', 'task_escalation_hours', '24', 'number', 'Hours after deadline before escalation'],
            ['workflow', 'expense_approval_threshold', '10000', 'number', 'Expenses above threshold require Super Admin approval'],
            // Financial
            ['financial', 'invoice_prefix', 'BR', 'string', 'Invoice number prefix'],
            ['financial', 'default_tax_id', '1', 'number', 'Default tax rule ID'],
            ['financial', 'default_commission_percent', '2.00', 'number', 'Default brokerage percentage'],
            ['financial', 'default_partner_share_percent', '1.50', 'number', 'Default channel partner commission %'],
            ['financial', 'default_tds_percent', '5.00', 'number', 'TDS deduction % on partner commissions'],
            ['financial', 'late_fee_percent', '2.00', 'number', 'Late payment charge percentage'],
            // Notifications (Demo Mode clearly marked)
            ['notifications', 'whatsapp_provider', 'Demo Mode (Not Configured)', 'string', 'WhatsApp API mode'],
            ['notifications', 'sms_provider', 'Demo Mode (Not Configured)', 'string', 'SMS gateway mode'],
            ['notifications', 'smtp_status', 'Demo Mode (Local Log)', 'string', 'SMTP email status'],
            ['notifications', 'ai_chatbot_mode', 'Demo Mode (Rule-Based Realty Assistant)', 'string', 'AI Realty Chatbot mode'],
            ['notifications', 'expiry_alert_days', '[60,45,30,15,7]', 'json', 'Agreement expiry reminder intervals in days'],
            // Security
            ['security', 'password_min_length', '8', 'number', 'Minimum password length'],
            ['security', 'max_login_attempts', '5', 'number', 'Failed attempts before temporary lockout'],
            ['security', 'lockout_minutes', '15', 'number', 'Account lockout duration in minutes'],
            ['security', 'session_timeout_minutes', '120', 'number', 'Idle session timeout'],
            ['security', 'enable_2fa_demo', '0', 'boolean', 'Two-factor authentication enforcement'],
            // System
            ['system', 'maintenance_mode', '0', 'boolean', 'Platform maintenance mode flag'],
            ['system', 'max_upload_mb', '10', 'number', 'Maximum file upload size in MB'],
            ['system', 'allowed_upload_extensions', 'jpg,jpeg,png,webp,pdf,doc,docx,xls,xlsx', 'string', 'Allowed file extensions'],
        ];
        $settingRows = [];
        foreach ($settings as $s) {
            $settingRows[] = [
                'setting_group' => $s[0],
                'setting_key'   => $s[1],
                'setting_value' => $s[2],
                'value_type'    => $s[3],
                'description'   => $s[4],
                'updated_by'    => 1,
                'updated_at'    => $now,
            ];
        }
        $db->table('system_settings')->insertBatch($settingRows);

        $this->call('EnhancementSeeder');
    }
}
