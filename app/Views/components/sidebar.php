<?php
$role = user_role();
$uri = trim((string) uri_string(), '/');
$isActive = static function (string $prefix) use ($uri): string {
    return ($uri === $prefix || str_starts_with($uri, $prefix . '/')) ? 'active' : '';
};
$dashboardPath = match ($role) {
    'super_admin'          => 'admin/dashboard',
    'staff', 'telecaller'  => 'staff/dashboard',
    'operations'           => 'operations/dashboard',
    'channel_partner'      => 'partner/dashboard',
    default                => 'portal',
};
$brandSub = match ($role) {
    'super_admin'          => 'Super Admin Control Centre',
    'staff', 'telecaller'  => 'Staff Execution Workspace',
    'operations'           => 'Operations & Compliance Hub',
    'channel_partner'      => 'Channel Partner Network',
    default                => 'Customer Self-Service',
};
?>
<aside class="erp-sidebar" id="erpSidebar">
    <div class="brand-box d-flex align-items-center justify-content-between">
        <a href="<?= base_url($dashboardPath) ?>" class="d-flex align-items-center gap-2 text-decoration-none text-white">
            <div class="bg-white rounded-2 d-flex align-items-center justify-content-center" style="width:34px;height:34px;">
                <i class="bi bi-buildings-fill fs-6" style="color:#0f223d;"></i>
            </div>
            <div>
                <div class="fw-bold lh-1" style="font-size:0.95rem;"><?= esc($companyName ?? 'Balaji Realty') ?></div>
                <small class="text-white-50" style="font-size:0.65rem;"><?= esc($brandSub) ?></small>
            </div>
        </a>
        <button class="btn btn-sm text-white d-lg-none" onclick="document.getElementById('erpSidebar').classList.remove('show')">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <div class="flex-grow-1 overflow-y-auto py-2">
    <?php if ($role === 'super_admin'): ?>
        <!-- 1. SUPER ADMIN SIDEBAR -->
        <div class="nav-section">Control Centre</div>
        <a href="<?= base_url('admin/dashboard') ?>" class="nav-link <?= $isActive('admin/dashboard') ?>">
            <i class="bi bi-speedometer2"></i> Executive Dashboard
        </a>
        <a href="<?= base_url('admin/staff') ?>" class="nav-link <?= $isActive('admin/staff') ?>">
            <i class="bi bi-people-fill"></i> Staff Management
        </a>
        <a href="<?= base_url('admin/scorecard') ?>" class="nav-link <?= $isActive('admin/scorecard') ?>">
            <i class="bi bi-award"></i> Staff Performance
        </a>
        <a href="<?= base_url('masters') ?>" class="nav-link <?= $isActive('masters') ?>">
            <i class="bi bi-database-gear"></i> Master Management
        </a>

        <div class="nav-section">Portfolio &amp; CRM</div>
        <a href="<?= base_url('properties') ?>" class="nav-link <?= ($uri === 'properties') ? 'active' : '' ?>">
            <i class="bi bi-building"></i> Property Management
        </a>
        <a href="<?= base_url('properties/map') ?>" class="nav-link <?= $isActive('properties/map') ?>">
            <i class="bi bi-geo-alt"></i> Interactive Map
        </a>
        <a href="<?= base_url('customers') ?>" class="nav-link <?= $isActive('customers') ?>">
            <i class="bi bi-person-vcard"></i> Customer Management
        </a>
        <a href="<?= base_url('leads') ?>" class="nav-link <?= ($uri === 'leads') ? 'active' : '' ?>">
            <i class="bi bi-funnel"></i> Leads &amp; Inquiries
        </a>
        <a href="<?= base_url('leads/kanban') ?>" class="nav-link <?= $isActive('leads/kanban') ?>">
            <i class="bi bi-kanban"></i> Inquiry Pipeline
        </a>
        <a href="<?= base_url('deals') ?>" class="nav-link <?= ($uri === 'deals') ? 'active' : '' ?>">
            <i class="bi bi-briefcase"></i> Deals &amp; Opportunities
        </a>
        <a href="<?= base_url('deals/kanban') ?>" class="nav-link <?= $isActive('deals/kanban') ?>">
            <i class="bi bi-columns-gap"></i> Deal Kanban
        </a>

        <div class="nav-section">Operations &amp; Partners</div>
        <a href="<?= base_url('tasks') ?>" class="nav-link <?= $isActive('tasks') ?>">
            <i class="bi bi-check2-square"></i> Tasks &amp; Escalations
        </a>
        <a href="<?= base_url('staff/telecalling') ?>" class="nav-link <?= $isActive('staff/telecalling') ?>">
            <i class="bi bi-headset"></i> Telecalling Monitoring
        </a>
        <a href="<?= base_url('partner/portal') ?>" class="nav-link <?= $isActive('partner/portal') ?>">
            <i class="bi bi-diagram-3"></i> Channel Partners
        </a>
        <a href="<?= base_url('agreements') ?>" class="nav-link <?= $isActive('agreements') ?>">
            <i class="bi bi-file-earmark-text"></i> Agreements &amp; Vault
        </a>
        <a href="<?= base_url('inspections') ?>" class="nav-link <?= $isActive('inspections') ?>">
            <i class="bi bi-clipboard2-check"></i> Inspections Tracker
        </a>
        <a href="<?= base_url('maintenance') ?>" class="nav-link <?= $isActive('maintenance') ?>">
            <i class="bi bi-tools"></i> Maintenance Tracker
        </a>

        <div class="nav-section">Finance &amp; Analytics</div>
        <a href="<?= base_url('invoices') ?>" class="nav-link <?= $isActive('invoices') ?>">
            <i class="bi bi-receipt"></i> Invoices &amp; Payments
        </a>
        <a href="<?= base_url('expenses') ?>" class="nav-link <?= $isActive('expenses') ?>">
            <i class="bi bi-cash-stack"></i> Expenses &amp; Payouts
        </a>
        <a href="<?= base_url('admin/profit-loss') ?>" class="nav-link <?= $isActive('admin/profit-loss') ?>">
            <i class="bi bi-graph-up-arrow"></i> Profit &amp; Loss
        </a>
        <a href="<?= base_url('reports') ?>" class="nav-link <?= $isActive('reports') ?>">
            <i class="bi bi-bar-chart-line"></i> Reports &amp; Exports
        </a>

        <div class="nav-section">Platform Control</div>
        <a href="<?= base_url('admin/settings') ?>" class="nav-link <?= $isActive('admin/settings') ?>">
            <i class="bi bi-sliders"></i> Platform Settings
        </a>
        <a href="<?= base_url('admin/users') ?>" class="nav-link <?= $isActive('admin/users') ?>">
            <i class="bi bi-shield-lock"></i> Roles &amp; Permissions
        </a>
        <a href="<?= base_url('admin/audit') ?>" class="nav-link <?= $isActive('admin/audit') ?>">
            <i class="bi bi-journal-check"></i> Audit Logs
        </a>

    <?php elseif (in_array($role, ['staff', 'telecaller'], true)): ?>
        <!-- 2. STAFF WORKSPACE SIDEBAR (Personal Work + Authorized Telecalling + Dynamic Modules) -->
        <div class="nav-section">Personal Workspace</div>
        <a href="<?= base_url('staff/dashboard') ?>" class="nav-link <?= $isActive('staff/dashboard') ?>">
            <i class="bi bi-grid-1x2"></i> My Dashboard
        </a>
        <?php if (has_permission('tasks.view')): ?>
            <a href="<?= base_url('tasks') ?>" class="nav-link <?= $isActive('tasks') ?>">
                <i class="bi bi-list-check"></i> My Tasks
            </a>
        <?php endif; ?>
        <a href="<?= base_url('staff/dashboard#my-notifications') ?>" class="nav-link">
            <i class="bi bi-bell"></i> My Notifications
        </a>
        <a href="<?= base_url('staff/dashboard#my-performance') ?>" class="nav-link">
            <i class="bi bi-speedometer"></i> My Performance
        </a>

        <div class="nav-section">Assigned Work &amp; CRM</div>
        <?php if (has_permission('properties.view')): ?>
            <a href="<?= base_url('properties') ?>" class="nav-link <?= ($uri === 'properties') ? 'active' : '' ?>">
                <i class="bi bi-building"></i> My Properties
            </a>
        <?php endif; ?>
        <?php if (has_permission('leads.view')): ?>
            <a href="<?= base_url('leads') ?>" class="nav-link <?= ($uri === 'leads') ? 'active' : '' ?>">
                <i class="bi bi-funnel"></i> My Leads
            </a>
            <a href="<?= base_url('leads/kanban') ?>" class="nav-link <?= $isActive('leads/kanban') ?>">
                <i class="bi bi-calendar-check"></i> Follow-ups &amp; Pipeline
            </a>
        <?php endif; ?>
        <?php if (has_permission('telecalling.view')): ?>
            <a href="<?= base_url('staff/telecalling') ?>" class="nav-link <?= $isActive('staff/telecalling') ?>">
                <i class="bi bi-headset"></i> Telecalling Desk
            </a>
        <?php endif; ?>
        <?php if (has_permission('deals.view')): ?>
            <a href="<?= base_url('deals') ?>" class="nav-link <?= ($uri === 'deals') ? 'active' : '' ?>">
                <i class="bi bi-briefcase"></i> My Deals
            </a>
        <?php endif; ?>

        <?php
        $hasDynamicExtras = has_permission('customers.view') || has_permission('invoices.view') || has_permission('expenses.view') || has_permission('agreements.view') || has_permission('inspections.view') || has_permission('maintenance.view') || has_permission('reports.view');
        ?>
        <?php if ($hasDynamicExtras): ?>
            <div class="nav-section">Authorized Modules</div>
            <?php if (has_permission('customers.view')): ?>
                <a href="<?= base_url('customers') ?>" class="nav-link <?= $isActive('customers') ?>">
                    <i class="bi bi-people"></i> Customers
                </a>
            <?php endif; ?>
            <?php if (has_permission('invoices.view')): ?>
                <a href="<?= base_url('invoices') ?>" class="nav-link <?= $isActive('invoices') ?>">
                    <i class="bi bi-receipt"></i> Invoices &amp; Payments
                </a>
            <?php endif; ?>
            <?php if (has_permission('expenses.view')): ?>
                <a href="<?= base_url('expenses') ?>" class="nav-link <?= $isActive('expenses') ?>">
                    <i class="bi bi-cash-stack"></i> Expenses
                </a>
            <?php endif; ?>
            <?php if (has_permission('agreements.view')): ?>
                <a href="<?= base_url('agreements') ?>" class="nav-link <?= $isActive('agreements') ?>">
                    <i class="bi bi-file-earmark-text"></i> Agreements
                </a>
            <?php endif; ?>
            <?php if (has_permission('inspections.view')): ?>
                <a href="<?= base_url('inspections') ?>" class="nav-link <?= $isActive('inspections') ?>">
                    <i class="bi bi-clipboard2-check"></i> Inspections
                </a>
            <?php endif; ?>
            <?php if (has_permission('maintenance.view')): ?>
                <a href="<?= base_url('maintenance') ?>" class="nav-link <?= $isActive('maintenance') ?>">
                    <i class="bi bi-tools"></i> Maintenance
                </a>
            <?php endif; ?>
            <?php if (has_permission('reports.view')): ?>
                <a href="<?= base_url('reports') ?>" class="nav-link <?= $isActive('reports') ?>">
                    <i class="bi bi-bar-chart-line"></i> Reports
                </a>
            <?php endif; ?>
        <?php endif; ?>

    <?php elseif ($role === 'operations'): ?>
        <!-- 3. OPERATIONS WORKSPACE SIDEBAR (KYC, Verification, Billing, Agreements, Field Execution) -->
        <div class="nav-section">Operations Hub</div>
        <a href="<?= base_url('operations/dashboard') ?>" class="nav-link <?= $isActive('operations/dashboard') ?>">
            <i class="bi bi-clipboard-data"></i> Operations Dashboard
        </a>

        <div class="nav-section">KYC &amp; Compliance</div>
        <a href="<?= base_url('operations/dashboard#customer-kyc') ?>" class="nav-link">
            <i class="bi bi-person-check"></i> Customer KYC
        </a>
        <a href="<?= base_url('operations/dashboard#partner-staff-kyc') ?>" class="nav-link">
            <i class="bi bi-shield-check"></i> Partner &amp; Staff KYC
        </a>
        <a href="<?= base_url('customers') ?>" class="nav-link <?= $isActive('customers') ?>">
            <i class="bi bi-people"></i> KYC Directory
        </a>

        <div class="nav-section">Property Operations</div>
        <a href="<?= base_url('operations/dashboard#prop-docs') ?>" class="nav-link">
            <i class="bi bi-file-check"></i> Property Verification
        </a>
        <a href="<?= base_url('operations/dashboard#prop-status') ?>" class="nav-link">
            <i class="bi bi-toggles"></i> Property Status
        </a>
        <a href="<?= base_url('operations/dashboard#possession') ?>" class="nav-link">
            <i class="bi bi-key"></i> Possession &amp; Handover
        </a>
        <a href="<?= base_url('properties') ?>" class="nav-link <?= ($uri === 'properties') ? 'active' : '' ?>">
            <i class="bi bi-building"></i> Property Registry
        </a>

        <div class="nav-section">Agreements &amp; Billing</div>
        <?php if (has_permission('agreements.view')): ?>
            <a href="<?= base_url('agreements') ?>" class="nav-link <?= $isActive('agreements') ?>">
                <i class="bi bi-file-earmark-text"></i> Agreements
            </a>
        <?php endif; ?>
        <?php if (has_permission('invoices.view')): ?>
            <a href="<?= base_url('invoices') ?>" class="nav-link <?= $isActive('invoices') ?>">
                <i class="bi bi-receipt"></i> Invoices &amp; Payments
            </a>
        <?php endif; ?>
        <?php if (has_permission('expenses.view')): ?>
            <a href="<?= base_url('expenses') ?>" class="nav-link <?= $isActive('expenses') ?>">
                <i class="bi bi-cash-stack"></i> Expense Bills
            </a>
        <?php endif; ?>

        <div class="nav-section">Field Execution &amp; Reports</div>
        <?php if (has_permission('inspections.view')): ?>
            <a href="<?= base_url('inspections') ?>" class="nav-link <?= $isActive('inspections') ?>">
                <i class="bi bi-clipboard2-check"></i> Inspections
            </a>
        <?php endif; ?>
        <?php if (has_permission('maintenance.view')): ?>
            <a href="<?= base_url('maintenance') ?>" class="nav-link <?= $isActive('maintenance') ?>">
                <i class="bi bi-tools"></i> Maintenance
            </a>
        <?php endif; ?>
        <?php if (has_permission('reports.view')): ?>
            <a href="<?= base_url('reports') ?>" class="nav-link <?= $isActive('reports') ?>">
                <i class="bi bi-bar-chart-line"></i> Operational Reports
            </a>
        <?php endif; ?>

    <?php elseif ($role === 'channel_partner'): ?>
        <!-- 4. CHANNEL PARTNER SIDEBAR (Strictly Isolated to Own Partner Data) -->
        <div class="nav-section">Partner Workspace</div>
        <a href="<?= base_url('partner/dashboard') ?>" class="nav-link <?= $isActive('partner/dashboard') ?>">
            <i class="bi bi-speedometer2"></i> My Dashboard
        </a>
        <a href="<?= base_url('partner/dashboard#submit-inquiry') ?>" class="nav-link">
            <i class="bi bi-plus-circle"></i> Submit Inquiry
        </a>

        <div class="nav-section">My Pipeline &amp; Network</div>
        <a href="<?= base_url('partner/dashboard#inquiries') ?>" class="nav-link">
            <i class="bi bi-funnel"></i> My Inquiries
        </a>
        <a href="<?= base_url('partner/dashboard#my-customers') ?>" class="nav-link">
            <i class="bi bi-people"></i> My Customers
        </a>
        <a href="<?= base_url('partner/dashboard#deals') ?>" class="nav-link">
            <i class="bi bi-briefcase"></i> My Deals
        </a>
        <a href="<?= base_url('partner/dashboard#associated-properties') ?>" class="nav-link">
            <i class="bi bi-building"></i> My Properties
        </a>

        <div class="nav-section">Earnings &amp; Compliance</div>
        <a href="<?= base_url('partner/dashboard#commissions') ?>" class="nav-link">
            <i class="bi bi-wallet2"></i> Commission Ledger
        </a>
        <a href="<?= base_url('partner/dashboard#kyc') ?>" class="nav-link">
            <i class="bi bi-file-earmark-check"></i> KYC &amp; Documents
        </a>
        <a href="<?= base_url('partner/dashboard#notifications') ?>" class="nav-link">
            <i class="bi bi-bell"></i> Notifications
        </a>

    <?php else: ?>
        <!-- CUSTOMER SELF-SERVICE PORTAL (Owner / Tenant) -->
        <div class="nav-section">Self-Service Portal</div>
        <a href="<?= base_url('portal') ?>" class="nav-link <?= $isActive('portal') ?>">
            <i class="bi bi-house-heart"></i> My Account Overview
        </a>
        <a href="<?= base_url('portal#portal-agreements') ?>" class="nav-link">
            <i class="bi bi-file-earmark-text"></i> Agreements &amp; Docs
        </a>
        <a href="<?= base_url('portal#portal-invoices') ?>" class="nav-link">
            <i class="bi bi-receipt"></i> Invoices &amp; Receipts
        </a>
        <a href="<?= base_url('portal#portal-maintenance') ?>" class="nav-link">
            <i class="bi bi-tools"></i> Maintenance Requests
        </a>
    <?php endif; ?>
    </div>

    <div class="p-3 border-top border-white border-opacity-10">
        <div class="d-flex align-items-center gap-2">
            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold" style="width:32px;height:32px;font-size:0.8rem;">
                <?= esc(strtoupper(substr((string) ($authUser['full_name'] ?? 'U'), 0, 1))) ?>
            </div>
            <div class="min-w-0 flex-grow-1">
                <div class="text-white fw-semibold text-truncate" style="font-size:0.8rem;"><?= esc($authUser['full_name'] ?? '') ?></div>
                <div class="text-white-50 text-truncate" style="font-size:0.68rem;"><?= esc($authUser['role_name'] ?? '') ?></div>
            </div>
            <a href="<?= base_url('logout') ?>" class="text-white-50 hover-white" title="Sign Out"><i class="bi bi-box-arrow-right"></i></a>
        </div>
    </div>
</aside>
