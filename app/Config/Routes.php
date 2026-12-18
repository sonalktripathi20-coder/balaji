<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

// Authentication & Public Endpoints (Single Unified Login Page)
$routes->get('login', 'Auth\LoginController::index');
$routes->get('login/(:segment)', static fn () => redirect()->to(base_url('login')));
$routes->post('login', 'Auth\LoginController::authenticate');
$routes->get('logout', 'Auth\LoginController::logout');

// Public Customer Consent, QR Property Profile & AI Customer Chatbot
$routes->get('consent/(:segment)', 'Admin\LeadController::publicConsent/$1');
$routes->post('consent/(:segment)', 'Admin\LeadController::submitPublicConsent/$1');
$routes->get('property/qr/(:segment)', 'Admin\PropertyController::qrPublic/$1');
$routes->get('chat', 'Admin\SmartController::chatPage');
$routes->post('api/smart/chatbot', 'Admin\SmartController::chatbotAjax');

// Strictly 4 Main Role Dashboards
$routes->get('admin/dashboard', 'Admin\DashboardController::index', ['filter' => 'role:super_admin']);
$routes->get('staff/dashboard', 'Staff\DashboardController::index', ['filter' => 'role:super_admin,staff,telecaller']);
$routes->get('operations/dashboard', 'Operations\DashboardController::index', ['filter' => 'role:super_admin,operations']);
$routes->get('partner/dashboard', 'ChannelPartner\DashboardController::index', ['filter' => 'role:super_admin,channel_partner']);

// Customer Self-Service Portal (Owner & Tenant — NOT a main ERP dashboard)
$routes->get('portal', 'Customer\PortalController::index', ['filter' => 'role:super_admin,owner,tenant']);

// Legacy redirects to keep bookmarks working without separate dashboards
$routes->get('telecaller/dashboard', static fn () => redirect()->to(base_url('staff/dashboard')));
$routes->get('owner/dashboard', static fn () => redirect()->to(base_url('portal')));
$routes->get('tenant/dashboard', static fn () => redirect()->to(base_url('portal')));

// Shared Authenticated Helpers
$routes->group('api', ['filter' => 'auth'], static function ($routes) {
    $routes->get('masters/dependent', 'Admin\MasterController::dependentOptions');
    $routes->get('smart/match', 'Admin\SmartController::matchAjax');
    $routes->post('notifications/mark-read', 'Admin\SmartController::markNotificationsRead');
    $routes->post('notifications/(:num)/read', 'Admin\SmartController::markSingleNotificationRead/$1');
});
$routes->get('smart/matcher', 'Admin\SmartController::matcher', ['filter' => 'perm:properties.view']);

// Super Admin: Platform Control, Settings, RBAC, Dynamic Permissions, Analytics, Masters, Audit
$routes->group('', ['filter' => 'role:super_admin'], static function ($routes) {
    $routes->get('masters', 'Admin\MasterController::index');
    $routes->get('masters/(:segment)', 'Admin\MasterController::index/$1');
    $routes->get('api/masters/(:segment)', 'Admin\MasterController::listAjax/$1');
    $routes->post('api/masters/staff-assign', 'Admin\MasterController::saveStaffAssignment');
    $routes->post('api/masters/possession-form', 'Admin\MasterController::savePossessionForm');
    $routes->post('api/masters/(:segment)/save', 'Admin\MasterController::saveAjax/$1');
    $routes->post('api/masters/(:segment)/toggle/(:num)', 'Admin\MasterController::toggleAjax/$1/$2');
    $routes->post('api/masters/(:segment)/delete/(:num)', 'Admin\MasterController::deleteAjax/$1/$2');

    $routes->get('admin/staff', 'Admin\SettingsController::staffManagement');
    $routes->post('api/admin/staff/announce', 'Admin\SettingsController::saveAnnouncementAjax');
    $routes->get('api/admin/staff/history/(:num)', 'Admin\SettingsController::staffHistoryAjax/$1');

    $routes->get('admin/users', 'Admin\SettingsController::users');
    $routes->post('api/admin/users/save', 'Admin\SettingsController::saveUserAjax');
    $routes->post('api/admin/users/toggle/(:num)', 'Admin\SettingsController::toggleUserAjax/$1');
    $routes->post('api/admin/rbac/save', 'Admin\SettingsController::saveRolePermissionsAjax');

    $routes->get('admin/settings', 'Admin\SettingsController::settings');
    $routes->post('api/admin/modules/toggle/(:num)', 'Admin\SettingsController::toggleModuleAjax/$1');
    $routes->get('api/admin/user-permissions/(:num)', 'Admin\SettingsController::getUserPermissionsAjax/$1');
    $routes->post('api/admin/user-permissions/save', 'Admin\SettingsController::saveUserPermissionsAjax');
    $routes->post('api/admin/departments/save', 'Admin\SettingsController::saveDepartmentAjax');
    $routes->post('api/admin/departments/toggle/(:num)', 'Admin\SettingsController::toggleDepartmentAjax/$1');
    $routes->post('api/admin/stages/save', 'Admin\SettingsController::saveInquiryStageAjax');
    $routes->post('api/admin/stages/toggle/(:num)', 'Admin\SettingsController::toggleInquiryStageAjax/$1');
    $routes->post('api/admin/commission-rules/save', 'Admin\SettingsController::saveCommissionRuleAjax');
    $routes->post('api/admin/settings/save', 'Admin\SettingsController::saveSettingsAjax');
    $routes->post('api/admin/templates/save', 'Admin\SettingsController::saveTemplateAjax');
    $routes->get('admin/backup', 'Admin\SettingsController::backupDatabase');
    $routes->get('admin/audit', 'Admin\SettingsController::audit');

    $routes->get('admin/profit-loss', 'Admin\AnalyticsController::profitLoss');
    $routes->get('admin/scorecard', 'Admin\AnalyticsController::scorecard');
    $routes->post('api/smart/run-automation', 'Admin\SmartController::runAutomationAjax');
});

// Operations Verification & Status Endpoints
$routes->group('', ['filter' => 'role:super_admin,operations'], static function ($routes) {
    $routes->post('api/operations/verify-partner-kyc/(:num)', 'Operations\DashboardController::verifyPartnerKycAjax/$1');
    $routes->post('api/operations/staff-kyc-upload/(:num)', 'Operations\DashboardController::uploadStaffKycAjax/$1');
    $routes->post('api/operations/verify-staff-kyc/(:num)', 'Operations\DashboardController::verifyStaffKycAjax/$1');
    $routes->post('api/operations/verify-prop-doc/(:num)', 'Operations\DashboardController::verifyPropertyDocAjax/$1');
    $routes->post('api/operations/verify-ownership/(:num)', 'Operations\DashboardController::verifyPropertyOwnershipAjax/$1');
    $routes->post('api/operations/property-status/(:num)', 'Operations\DashboardController::updatePropertyStatusAjax/$1');
    $routes->post('api/operations/possession-form', 'Operations\DashboardController::savePossessionAjax');
    $routes->post('api/operations/possession/(:num)/approve', 'Operations\DashboardController::approvePossessionAjax/$1');
    $routes->get('operations/possession-pdf/(:num)', 'Operations\DashboardController::handoverCertificatePdf/$1');
    $routes->get('api/operations/audit-history/(:segment)/(:num)', 'Operations\DashboardController::auditHistoryAjax/$1/$2');
});

// Properties (Enforced dynamically via PermissionFilter)
$routes->get('properties', 'Admin\PropertyController::index', ['filter' => 'perm:properties.view']);
$routes->get('properties/map', 'Admin\PropertyController::map', ['filter' => 'perm:properties.view']);
$routes->get('api/properties', 'Admin\PropertyController::listAjax', ['filter' => 'perm:properties.view']);
$routes->post('api/properties/save', 'Admin\PropertyController::saveAjax', ['filter' => 'perm:properties.create|properties.edit']);
$routes->post('api/properties/(:num)/assign-staff', 'Admin\PropertyController::assignStaffAjax/$1', ['filter' => 'role:super_admin,operations']);
$routes->post('api/properties/deactivate/(:num)', 'Admin\PropertyController::deactivateAjax/$1', ['filter' => 'perm:properties.edit|properties.manage']);
$routes->post('api/properties/(:num)/inspection', 'Admin\PropertyController::addInspectionAjax/$1', ['filter' => 'perm:properties.edit|inspections.create']);
$routes->post('api/properties/(:num)/document', 'Admin\PropertyController::uploadDocumentAjax/$1', ['filter' => 'perm:documents.upload|properties.edit']);
$routes->get('properties/view/(:num)', 'Admin\PropertyController::view/$1', ['filter' => 'role:super_admin,staff,operations,owner']);

// Customers & KYC (Dynamic PermissionFilter)
$routes->get('customers', 'Admin\CustomerController::index', ['filter' => 'perm:customers.view']);
$routes->get('customers/view/(:num)', 'Admin\CustomerController::view/$1', ['filter' => 'perm:customers.view']);
$routes->get('api/customers', 'Admin\CustomerController::listAjax', ['filter' => 'perm:customers.view']);
$routes->post('api/customers/save', 'Admin\CustomerController::saveAjax', ['filter' => 'perm:customers.create|customers.edit']);
$routes->post('api/customers/(:num)/kyc-upload', 'Admin\CustomerController::uploadKycAjax/$1', ['filter' => 'perm:customers.edit|documents.upload']);
$routes->post('api/customers/(:num)/kyc-verify', 'Admin\CustomerController::verifyKycAjax/$1', ['filter' => 'perm:customers.kyc_verify']);

// Leads & Inquiry Kanban (Dynamic PermissionFilter)
$routes->get('leads', 'Admin\LeadController::index', ['filter' => 'perm:leads.view']);
$routes->get('leads/kanban', 'Admin\LeadController::kanban', ['filter' => 'perm:leads.view']);
$routes->get('api/leads', 'Admin\LeadController::listAjax', ['filter' => 'perm:leads.view']);
$routes->get('api/leads/check-duplicate', 'Admin\LeadController::checkDuplicateAjax', ['filter' => 'perm:leads.view|leads.create']);
$routes->post('api/leads/save', 'Admin\LeadController::saveAjax', ['filter' => 'perm:leads.create|leads.edit']);
$routes->post('api/leads/(:num)/move-stage', 'Admin\LeadController::moveStageAjax/$1', ['filter' => 'perm:leads.edit']);
$routes->post('api/leads/(:num)/quick-update', 'Admin\LeadController::quickUpdateAjax/$1', ['filter' => 'perm:leads.edit']);
$routes->get('api/leads/(:num)/history', 'Admin\LeadController::historyAjax/$1', ['filter' => 'perm:leads.view']);
$routes->post('api/leads/(:num)/consent-invite', 'Admin\LeadController::sendConsentInviteAjax/$1', ['filter' => 'perm:leads.edit']);
$routes->post('api/leads/(:num)/followup', 'Admin\LeadController::addFollowupAjax/$1', ['filter' => 'perm:leads.edit|telecalling.log_call']);
$routes->post('api/leads/(:num)/site-visit', 'Admin\LeadController::addSiteVisitAjax/$1', ['filter' => 'perm:leads.edit']);

// Dedicated Telecalling Module inside Staff Dashboard (Authorized Staff Only)
$routes->get('staff/telecalling', 'Telecaller\TelecallingController::index', ['filter' => 'perm:telecalling.view']);
$routes->get('telecalling', static fn () => redirect()->to(base_url('staff/telecalling')));
$routes->get('api/telecalling/calls', 'Telecaller\TelecallingController::listCallsAjax', ['filter' => 'perm:telecalling.view']);
$routes->post('api/telecalling/log', 'Telecaller\TelecallingController::logCallAjax', ['filter' => 'perm:telecalling.log_call|telecalling.view']);

// Deals & Visual Deal Pipeline (Dynamic PermissionFilter)
$routes->get('deals', 'Admin\DealController::index', ['filter' => 'perm:deals.view']);
$routes->get('deals/kanban', 'Admin\DealController::kanban', ['filter' => 'perm:deals.view']);
$routes->get('api/deals', 'Admin\DealController::listAjax', ['filter' => 'perm:deals.view']);
$routes->post('api/deals/save', 'Admin\DealController::saveAjax', ['filter' => 'perm:deals.create|deals.edit']);
$routes->post('api/deals/(:num)/move-stage', 'Admin\DealController::moveStageAjax/$1', ['filter' => 'perm:deals.edit|deals.approve']);

// Agreements
$routes->get('agreements', 'Admin\AgreementController::index', ['filter' => 'perm:agreements.view']);
$routes->get('api/agreements', 'Admin\AgreementController::listAjax', ['filter' => 'perm:agreements.view']);
$routes->post('api/agreements/save', 'Admin\AgreementController::saveAjax', ['filter' => 'perm:agreements.create']);
$routes->post('api/agreements/(:num)/renew', 'Admin\AgreementController::renewAjax/$1', ['filter' => 'perm:agreements.renew']);
$routes->post('api/agreements/(:num)/terminate', 'Admin\AgreementController::terminateAjax/$1', ['filter' => 'perm:agreements.terminate']);
$routes->post('api/agreements/run-expiry-alerts', 'Admin\AgreementController::runExpiryAlertsAjax', ['filter' => 'perm:agreements.view']);
$routes->get('agreements/pdf/(:num)', 'Admin\AgreementController::pdf/$1', ['filter' => 'role:super_admin,operations,staff,owner,tenant']);

// Invoices, Payments, Expenses & Reports (Dynamic PermissionFilter — unlocks dynamically when Super Admin enables for Staff!)
$routes->get('invoices', 'Admin\FinanceController::invoices', ['filter' => 'perm:invoices.view']);
$routes->get('api/invoices', 'Admin\FinanceController::listInvoicesAjax', ['filter' => 'perm:invoices.view']);
$routes->post('api/invoices/save', 'Admin\FinanceController::saveInvoiceAjax', ['filter' => 'perm:invoices.create']);
$routes->post('api/invoices/(:num)/cancel', 'Admin\FinanceController::cancelInvoiceAjax/$1', ['filter' => 'role:super_admin,operations']);
$routes->get('api/payments', 'Admin\FinanceController::listPaymentsAjax', ['filter' => 'perm:payments.view|invoices.view']);
$routes->post('api/payments/record', 'Admin\FinanceController::recordPaymentAjax', ['filter' => 'perm:payments.record']);
$routes->post('api/payments/(:num)/reconcile', 'Admin\FinanceController::reconcilePaymentAjax/$1', ['filter' => 'role:super_admin,operations']);
$routes->get('invoices/pdf/(:num)', 'Admin\FinanceController::invoicePdf/$1', ['filter' => 'role:super_admin,operations,staff,owner,tenant']);
$routes->get('payments/receipt/(:num)', 'Admin\FinanceController::receiptPdf/$1', ['filter' => 'role:super_admin,operations,staff,owner,tenant']);

$routes->get('expenses', 'Admin\FinanceController::expenses', ['filter' => 'perm:expenses.view']);
$routes->get('api/expenses', 'Admin\FinanceController::listExpensesAjax', ['filter' => 'perm:expenses.view']);
$routes->post('api/expenses/save', 'Admin\FinanceController::saveExpenseAjax', ['filter' => 'perm:expenses.create']);
$routes->post('api/expenses/(:num)/approve', 'Admin\FinanceController::approveExpenseAjax/$1', ['filter' => 'perm:expenses.approve']);
$routes->post('api/expenses/(:num)/delete', 'Admin\FinanceController::deleteExpenseAjax/$1', ['filter' => 'perm:expenses.delete']);

$routes->get('reports', 'Admin\ReportController::index', ['filter' => 'perm:reports.view']);
$routes->get('reports/(:segment)', 'Admin\ReportController::index/$1', ['filter' => 'perm:reports.view']);
$routes->get('reports/export/(:segment)/(:segment)', 'Admin\ReportController::export/$1/$2', ['filter' => 'perm:reports.export|reports.view']);

// Tasks, Inspections & Maintenance
$routes->get('tasks', 'Admin\TaskController::index', ['filter' => 'perm:tasks.view']);
$routes->get('api/tasks', 'Admin\TaskController::listAjax', ['filter' => 'perm:tasks.view']);
$routes->get('api/tasks/(:num)', 'Admin\TaskController::detailsAjax/$1', ['filter' => 'perm:tasks.view']);
$routes->post('api/tasks/save', 'Admin\TaskController::saveAjax', ['filter' => 'perm:tasks.create|tasks.view']);
$routes->post('api/tasks/(:num)/status', 'Admin\TaskController::updateStatusAjax/$1', ['filter' => 'perm:tasks.update|tasks.view']);
$routes->post('api/tasks/(:num)/request-reassign', 'Admin\TaskController::requestReassignmentAjax/$1', ['filter' => 'perm:tasks.update|tasks.view']);
$routes->post('api/tasks/(:num)/review', 'Admin\TaskController::reviewTaskAjax/$1', ['filter' => 'role:super_admin,operations']);
$routes->post('api/tasks/escalate', 'Admin\TaskController::runEscalationAjax', ['filter' => 'perm:tasks.escalate']);

$routes->get('inspections', 'Operations\InspectionController::index', ['filter' => 'perm:inspections.view']);
$routes->get('api/inspections', 'Operations\InspectionController::listAjax', ['filter' => 'perm:inspections.view']);
$routes->post('api/inspections/save', 'Operations\InspectionController::saveAjax', ['filter' => 'perm:inspections.create|inspections.edit']);
$routes->post('api/inspections/(:num)/reinspect', 'Operations\InspectionController::reinspectionAjax/$1', ['filter' => 'perm:inspections.create|inspections.edit']);
$routes->get('inspections/pdf/(:num)', 'Operations\InspectionController::reportPdf/$1', ['filter' => 'perm:inspections.view']);

$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('maintenance', 'Admin\TaskController::maintenance');
    $routes->get('api/maintenance', 'Admin\TaskController::listMaintenanceAjax');
    $routes->post('api/maintenance/save', 'Admin\TaskController::saveMaintenanceAjax');
    $routes->post('api/maintenance/(:num)/update', 'Admin\TaskController::updateMaintenanceAjax/$1');
    $routes->post('api/maintenance/(:num)/confirm', 'Admin\TaskController::confirmMaintenanceAjax/$1');
});

// Channel Partners & Tenant Portal Actions
$routes->group('', ['filter' => 'role:super_admin,channel_partner'], static function ($routes) {
    $routes->get('partner/portal', 'ChannelPartner\PartnerPortalController::index');
    $routes->post('api/partners/save', 'ChannelPartner\PartnerPortalController::savePartnerAjax');
    $routes->post('api/partners/kyc-upload', 'ChannelPartner\PartnerPortalController::uploadKycAjax');
    $routes->post('api/partners/agreement-upload', 'ChannelPartner\PartnerPortalController::uploadAgreementAjax');
    $routes->post('api/partners/commission/(:num)', 'ChannelPartner\PartnerPortalController::approveCommissionAjax/$1');
    $routes->post('api/partners/commission/(:num)/request-payout', 'ChannelPartner\PartnerPortalController::requestPayoutAjax/$1');
    $routes->post('api/partners/commission/(:num)/dispute', 'ChannelPartner\PartnerPortalController::disputeCommissionAjax/$1');
    $routes->get('api/partners/check-duplicate', 'Admin\LeadController::checkDuplicateAjax');
    $routes->get('api/partners/lead-history/(:num)', 'Admin\LeadController::historyAjax/$1');
    $routes->post('api/partners/submit-lead', 'Admin\LeadController::saveAjax');
    $routes->get('partner/commission-pdf/(:num)', 'ChannelPartner\PartnerPortalController::statementPdf/$1');
});
$routes->post('tenant/request-renewal/(:num)', 'Customer\PortalActionsController::requestRenewal/$1', ['filter' => 'role:super_admin,tenant']);
