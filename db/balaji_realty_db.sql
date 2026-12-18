-- Balaji Realty Database Export
-- Generated: 2026-12-18 12:27:27

CREATE DATABASE IF NOT EXISTS `balaji_realty_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `balaji_realty_db`;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `agreements`;
CREATE TABLE `agreements` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `agreement_code` varchar(35) NOT NULL,
  `deal_id` int(11) unsigned DEFAULT NULL,
  `property_id` int(11) unsigned NOT NULL,
  `owner_id` int(11) unsigned DEFAULT NULL,
  `tenant_id` int(11) unsigned DEFAULT NULL,
  `customer_id` int(11) unsigned DEFAULT NULL,
  `agreement_type` enum('Rent Agreement','Sale Agreement','Leave & License') NOT NULL DEFAULT 'Rent Agreement',
  `template_name` varchar(100) NOT NULL DEFAULT 'Standard Residential Leave & License',
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `lock_in_months` int(4) NOT NULL DEFAULT 6,
  `notice_period_days` int(4) NOT NULL DEFAULT 30,
  `monthly_rent` decimal(12,2) NOT NULL DEFAULT 0.00,
  `security_deposit` decimal(12,2) NOT NULL DEFAULT 0.00,
  `escalation_percent` decimal(5,2) NOT NULL DEFAULT 5.00,
  `rent_due_day` int(2) NOT NULL DEFAULT 5,
  `sale_amount` decimal(14,2) NOT NULL DEFAULT 0.00,
  `terms_html` longtext DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `status` enum('Draft','Active','Expiring Soon','Renewed','Expired','Terminated') NOT NULL DEFAULT 'Active',
  `renewal_of_agreement_id` int(11) unsigned DEFAULT NULL,
  `termination_reason` varchar(255) DEFAULT NULL,
  `terminated_at` date DEFAULT NULL,
  `alert_60_sent` tinyint(1) NOT NULL DEFAULT 0,
  `alert_45_sent` tinyint(1) NOT NULL DEFAULT 0,
  `alert_30_sent` tinyint(1) NOT NULL DEFAULT 0,
  `alert_15_sent` tinyint(1) NOT NULL DEFAULT 0,
  `alert_7_sent` tinyint(1) NOT NULL DEFAULT 0,
  `created_by` int(11) unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `agreement_code` (`agreement_code`),
  KEY `agreements_deal_id_foreign` (`deal_id`),
  KEY `agreements_property_id_foreign` (`property_id`),
  KEY `agreements_owner_id_foreign` (`owner_id`),
  KEY `agreements_tenant_id_foreign` (`tenant_id`),
  KEY `end_date_status` (`end_date`,`status`),
  CONSTRAINT `agreements_deal_id_foreign` FOREIGN KEY (`deal_id`) REFERENCES `deals` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `agreements_owner_id_foreign` FOREIGN KEY (`owner_id`) REFERENCES `owners` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `agreements_property_id_foreign` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE,
  CONSTRAINT `agreements_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `agreements` (`id`, `agreement_code`, `deal_id`, `property_id`, `owner_id`, `tenant_id`, `customer_id`, `agreement_type`, `template_name`, `start_date`, `end_date`, `lock_in_months`, `notice_period_days`, `monthly_rent`, `security_deposit`, `escalation_percent`, `rent_due_day`, `sale_amount`, `terms_html`, `file_path`, `status`, `renewal_of_agreement_id`, `termination_reason`, `terminated_at`, `alert_60_sent`, `alert_45_sent`, `alert_30_sent`, `alert_15_sent`, `alert_7_sent`, `created_by`, `created_at`, `updated_at`) VALUES ('1', 'AGR-2026-001', '2', '2', '1', '1', '2', 'Leave & License', 'Maharashtra Registered Leave & License', '2026-01-25', '2026-12-29', '6', '30', '82000.00', '250000.00', '5.00', '5', '0.00', '<p>Standard 11-month Leave and License Agreement between Arvind Mehta (Licensor) and Neha Kapoor (Licensee) for Flat 904, Hiranandani Regent Hill, Powai.</p>', NULL, 'Expiring Soon', NULL, NULL, NULL, '1', '1', '1', '1', '0', '4', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `agreements` (`id`, `agreement_code`, `deal_id`, `property_id`, `owner_id`, `tenant_id`, `customer_id`, `agreement_type`, `template_name`, `start_date`, `end_date`, `lock_in_months`, `notice_period_days`, `monthly_rent`, `security_deposit`, `escalation_percent`, `rent_due_day`, `sale_amount`, `terms_html`, `file_path`, `status`, `renewal_of_agreement_id`, `termination_reason`, `terminated_at`, `alert_60_sent`, `alert_45_sent`, `alert_30_sent`, `alert_15_sent`, `alert_7_sent`, `created_by`, `created_at`, `updated_at`) VALUES ('2', 'AGR-2026-002', '3', '4', '1', '2', '4', 'Rent Agreement', 'Commercial Corporate Lease Template', '2026-02-10', '2027-01-26', '12', '60', '195000.00', '800000.00', '7.00', '5', '0.00', '<p>Commercial Office Lease Agreement for Unit 801, Balaji Corporate Park, Vashi.</p>', NULL, 'Expiring Soon', NULL, NULL, NULL, '1', '1', '0', '0', '0', '4', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `agreements` (`id`, `agreement_code`, `deal_id`, `property_id`, `owner_id`, `tenant_id`, `customer_id`, `agreement_type`, `template_name`, `start_date`, `end_date`, `lock_in_months`, `notice_period_days`, `monthly_rent`, `security_deposit`, `escalation_percent`, `rent_due_day`, `sale_amount`, `terms_html`, `file_path`, `status`, `renewal_of_agreement_id`, `termination_reason`, `terminated_at`, `alert_60_sent`, `alert_45_sent`, `alert_30_sent`, `alert_15_sent`, `alert_7_sent`, `created_by`, `created_at`, `updated_at`) VALUES ('3', 'AGR-2026-003', '1', '3', '1', NULL, '3', 'Sale Agreement', 'Registered Sale Deed', '2026-10-28', NULL, '0', '0', '0.00', '0.00', '0.00', '5', '115000000.00', '<p>Registered Sale Deed executed for Unit 3201, Lodha World Crest, Worli.</p>', NULL, 'Active', NULL, NULL, NULL, '0', '0', '0', '0', '0', '4', '2026-12-17 16:13:55', '2026-12-17 16:13:55');

DROP TABLE IF EXISTS `audit_logs`;
CREATE TABLE `audit_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) unsigned DEFAULT NULL,
  `user_name` varchar(120) DEFAULT NULL,
  `role_slug` varchar(50) DEFAULT NULL,
  `action` varchar(60) NOT NULL,
  `module` varchar(60) NOT NULL,
  `entity_type` varchar(80) DEFAULT NULL,
  `entity_id` int(11) unsigned DEFAULT NULL,
  `description` text DEFAULT NULL,
  `old_values_json` longtext DEFAULT NULL,
  `new_values_json` longtext DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `module_action` (`module`,`action`),
  KEY `user_id` (`user_id`),
  KEY `created_at` (`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=243 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('1', '1', 'Aarav Deshmukh', 'super_admin', 'APPROVE', 'commissions', 'commission', '1', 'Approved channel partner commission COM-2026-001 (INR 17,25,000)', NULL, NULL, '127.0.0.1', NULL, '2026-12-17 16:13:55');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('2', '4', 'Vikram Kulkarni', 'operations', 'VERIFY', 'customers', 'customer', '1', 'Verified KYC documents for Arvind Mehta (CUST-0001)', NULL, NULL, '127.0.0.1', NULL, '2026-12-17 16:13:55');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('3', '2', 'Rajesh Sharma', 'staff', 'CREATE', 'deals', 'deal', '4', 'Created Booking deal DL-2026-004 for Lokhandwala 3 BHK', NULL, NULL, '127.0.0.1', NULL, '2026-12-17 16:13:55');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('4', '1', 'Aarav Deshmukh', 'super_admin', 'LOGIN', 'auth', 'user', '1', 'User Aarav Deshmukh (Super Admin) logged in', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-17 16:14:00');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('5', '1', 'Aarav Deshmukh', 'super_admin', 'LOGOUT', 'auth', 'user', '1', 'User Aarav Deshmukh signed out', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-17 16:14:35');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('6', '3', 'Priya Nair', 'telecaller', 'LOGIN', 'auth', 'user', '3', 'User Priya Nair (Telecaller) logged in', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-17 16:14:40');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('7', '1', 'Aarav Deshmukh', 'super_admin', 'LOGIN', 'auth', 'user', '1', 'User Aarav Deshmukh (Super Admin) logged in', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-IN) WindowsPowerShell/5.1.26100.10248', '2026-12-17 20:52:37');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('8', '1', 'Aarav Deshmukh', 'super_admin', 'LOGIN', 'auth', 'user', '1', 'User Aarav Deshmukh (Super Admin) logged in', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-17 20:53:38');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('9', '1', 'Aarav Deshmukh', 'super_admin', 'LOGOUT', 'auth', 'user', '1', 'User Aarav Deshmukh signed out', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-17 20:58:51');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('10', '2', 'Rajesh Sharma', 'staff', 'LOGIN', 'auth', 'user', '2', 'User Rajesh Sharma (Staff) logged in', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-17 20:59:08');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('11', '2', 'Rajesh Sharma', 'staff', 'LOGOUT', 'auth', 'user', '2', 'User Rajesh Sharma signed out', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-17 21:01:17');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('12', '1', 'Aarav Deshmukh', 'super_admin', 'LOGIN', 'auth', 'user', '1', 'User Aarav Deshmukh (Super Admin) logged in', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-17 21:01:22');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('13', '1', 'Aarav Deshmukh', 'super_admin', 'LOGOUT', 'auth', 'user', '1', 'User Aarav Deshmukh signed out', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-17 21:02:01');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('14', '2', 'Rajesh Sharma', 'staff', 'LOGIN', 'auth', 'user', '2', 'User Rajesh Sharma (Staff) logged in', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-17 21:02:07');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('15', '2', 'Rajesh Sharma', 'staff', 'LOGOUT', 'auth', 'user', '2', 'User Rajesh Sharma signed out', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-17 21:02:44');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('16', '3', 'Priya Nair', 'telecaller', 'LOGIN', 'auth', 'user', '3', 'User Priya Nair (Telecaller) logged in', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-17 21:02:49');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('17', '3', 'Priya Nair', 'telecaller', 'LOGOUT', 'auth', 'user', '3', 'User Priya Nair signed out', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-17 21:03:01');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('18', '4', 'Vikram Kulkarni', 'operations', 'LOGIN', 'auth', 'user', '4', 'User Vikram Kulkarni (Operations Executive) logged in', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-17 21:03:09');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('19', '4', 'Vikram Kulkarni', 'operations', 'LOGOUT', 'auth', 'user', '4', 'User Vikram Kulkarni signed out', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-17 21:03:53');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('20', '7', 'Neha Kapoor', 'tenant', 'LOGIN', 'auth', 'user', '7', 'User Neha Kapoor (Tenant) logged in', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-17 21:04:03');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('21', '7', 'Neha Kapoor', 'tenant', 'LOGOUT', 'auth', 'user', '7', 'User Neha Kapoor signed out', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-17 21:04:11');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('22', '1', 'Aarav Deshmukh', 'super_admin', 'LOGIN', 'auth', 'user', '1', 'User Aarav Deshmukh (Super Admin) logged in', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-17 21:04:17');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('23', '1', 'Aarav Deshmukh', 'super_admin', 'LOGIN', 'auth', 'user', '1', 'User Aarav Deshmukh (Super Admin) logged in', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-IN) WindowsPowerShell/5.1.26100.10248', '2026-12-17 21:18:01');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('24', '1', 'Aarav Deshmukh', 'super_admin', 'LOGIN', 'auth', 'user', '1', 'User Aarav Deshmukh (Super Admin) logged in', NULL, NULL, '::1', '', '2026-12-17 21:27:48');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('25', '1', 'Aarav Deshmukh', 'super_admin', 'ASSIGN_STAFF', 'properties', 'property', '8', 'Assigned BRP-2026-008 to staff user #2', NULL, NULL, '::1', '', '2026-12-17 21:27:49');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('26', '1', 'Aarav Deshmukh', 'super_admin', 'ANNOUNCEMENT', 'staff', 'staff_announcement', '3', 'Sent staff instruction \'Live Check Instruction\'', NULL, NULL, '::1', '', '2026-12-17 21:27:49');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('27', '2', 'Rajesh Sharma', 'staff', 'LOGIN', 'auth', 'user', '2', 'User Rajesh Sharma (Staff) logged in', NULL, NULL, '::1', '', '2026-12-17 21:27:50');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('28', '2', 'Rajesh Sharma', 'staff', 'UPDATE', 'tasks', 'task', '1', 'Task TSK-2026-001 marked Completed', NULL, NULL, '::1', '', '2026-12-17 21:27:51');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('29', '1', 'Aarav Deshmukh', 'super_admin', 'USER_PERMS_UPDATE', 'settings', 'user', '2', 'Updated user-specific feature permissions for Rajesh Sharma', NULL, NULL, '::1', '', '2026-12-17 21:27:51');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('30', '1', 'Aarav Deshmukh', 'super_admin', 'USER_PERMS_UPDATE', 'settings', 'user', '2', 'Updated user-specific feature permissions for Rajesh Sharma', NULL, NULL, '::1', '', '2026-12-17 21:27:52');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('31', '3', 'Priya Nair', 'telecaller', 'LOGIN', 'auth', 'user', '3', 'User Priya Nair (Telecaller) logged in', NULL, NULL, '::1', '', '2026-12-17 21:27:52');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('32', '4', 'Vikram Kulkarni', 'operations', 'LOGIN', 'auth', 'user', '4', 'User Vikram Kulkarni (Operations Executive) logged in', NULL, NULL, '::1', '', '2026-12-17 21:27:53');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('33', '1', 'Aarav Deshmukh', 'super_admin', 'LOGIN', 'auth', 'user', '1', 'User Aarav Deshmukh (Super Admin) logged in', NULL, NULL, '::1', '', '2026-12-17 21:28:25');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('34', '1', 'Aarav Deshmukh', 'super_admin', 'ASSIGN_STAFF', 'properties', 'property', '8', 'Assigned BRP-2026-008 to staff user #2', NULL, NULL, '::1', '', '2026-12-17 21:28:26');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('35', '1', 'Aarav Deshmukh', 'super_admin', 'ANNOUNCEMENT', 'staff', 'staff_announcement', '4', 'Sent staff instruction \'Live Check Instruction\'', NULL, NULL, '::1', '', '2026-12-17 21:28:26');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('36', '2', 'Rajesh Sharma', 'staff', 'LOGIN', 'auth', 'user', '2', 'User Rajesh Sharma (Staff) logged in', NULL, NULL, '::1', '', '2026-12-17 21:28:27');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('37', '2', 'Rajesh Sharma', 'staff', 'UPDATE', 'tasks', 'task', '1', 'Task TSK-2026-001 marked Completed', NULL, NULL, '::1', '', '2026-12-17 21:28:28');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('38', '1', 'Aarav Deshmukh', 'super_admin', 'USER_PERMS_UPDATE', 'settings', 'user', '2', 'Updated user-specific feature permissions for Rajesh Sharma', NULL, NULL, '::1', '', '2026-12-17 21:28:28');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('39', '1', 'Aarav Deshmukh', 'super_admin', 'USER_PERMS_UPDATE', 'settings', 'user', '2', 'Updated user-specific feature permissions for Rajesh Sharma', NULL, NULL, '::1', '', '2026-12-17 21:28:29');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('40', '3', 'Priya Nair', 'telecaller', 'LOGIN', 'auth', 'user', '3', 'User Priya Nair (Telecaller) logged in', NULL, NULL, '::1', '', '2026-12-17 21:28:29');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('41', '4', 'Vikram Kulkarni', 'operations', 'LOGIN', 'auth', 'user', '4', 'User Vikram Kulkarni (Operations Executive) logged in', NULL, NULL, '::1', '', '2026-12-17 21:28:30');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('42', '4', 'Vikram Kulkarni', 'operations', 'VERIFY_KYC', 'customers', 'customer', '6', 'Marked Customer #6 KYC as Verified', NULL, NULL, '::1', '', '2026-12-17 21:28:31');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('43', '5', 'Siddharth Malhotra', 'channel_partner', 'LOGIN', 'auth', 'user', '5', 'User Siddharth Malhotra (Channel Partner) logged in', NULL, NULL, '::1', '', '2026-12-17 21:28:31');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('44', '1', 'Aarav Deshmukh', 'super_admin', 'LOGIN', 'auth', 'user', '1', 'User Aarav Deshmukh (Super Admin) logged in', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-17 21:30:03');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('45', '1', 'Aarav Deshmukh', 'super_admin', 'CREATE', 'tasks', 'task', '8', 'Assigned task TSK-2026-006 to user #1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-17 21:32:16');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('46', '1', 'Aarav Deshmukh', 'super_admin', 'LOGOUT', 'auth', 'user', '1', 'User Aarav Deshmukh signed out', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-17 21:32:35');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('47', '2', 'Rajesh Sharma', 'staff', 'LOGIN', 'auth', 'user', '2', 'User Rajesh Sharma (Staff) logged in', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-17 21:32:40');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('48', '2', 'Rajesh Sharma', 'staff', 'LOGOUT', 'auth', 'user', '2', 'User Rajesh Sharma signed out', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-17 21:33:28');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('49', '1', 'Aarav Deshmukh', 'super_admin', 'LOGIN', 'auth', 'user', '1', 'User Aarav Deshmukh (Super Admin) logged in', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-17 21:33:55');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('50', '1', 'Aarav Deshmukh', 'super_admin', 'LOGIN', 'auth', 'user', '1', 'User Aarav Deshmukh (Super Admin) logged in', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-IN) WindowsPowerShell/5.1.26100.10248', '2026-12-18 15:16:11');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('51', '1', 'Aarav Deshmukh', 'super_admin', 'LOGIN', 'auth', 'user', '1', 'User Aarav Deshmukh (Super Admin) logged in', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-18 15:17:10');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('52', '1', 'Aarav Deshmukh', 'super_admin', 'LOGOUT', 'auth', 'user', '1', 'User Aarav Deshmukh signed out', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-18 15:17:43');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('53', '1', 'Aarav Deshmukh', 'super_admin', 'LOGIN', 'auth', 'user', '1', 'User Aarav Deshmukh (Super Admin) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:29:37');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('54', '2', 'Rajesh Sharma', 'staff', 'LOGIN', 'auth', 'user', '2', 'User Rajesh Sharma (Staff) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:29:39');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('55', '3', 'Priya Nair', 'telecaller', 'LOGIN', 'auth', 'user', '3', 'User Priya Nair (Telecaller) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:29:41');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('56', '5', 'Siddharth Malhotra', 'channel_partner', 'LOGIN', 'auth', 'user', '5', 'User Siddharth Malhotra (Channel Partner) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:29:43');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('57', '4', 'Vikram Kulkarni', 'operations', 'LOGIN', 'auth', 'user', '4', 'User Vikram Kulkarni (Operations Executive) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:29:45');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('58', '6', 'Arvind Mehta', 'owner', 'LOGIN', 'auth', 'user', '6', 'User Arvind Mehta (Property Owner) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:29:47');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('59', '7', 'Neha Kapoor', 'tenant', 'LOGIN', 'auth', 'user', '7', 'User Neha Kapoor (Tenant) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:29:49');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('60', '1', 'Aarav Deshmukh', 'super_admin', 'LOGIN', 'auth', 'user', '1', 'User Aarav Deshmukh (Super Admin) logged in', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-18 15:33:40');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('61', '1', 'Aarav Deshmukh', 'super_admin', 'LOGOUT', 'auth', 'user', '1', 'User Aarav Deshmukh signed out', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-18 15:34:45');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('62', '2', 'Rajesh Sharma', 'staff', 'LOGIN', 'auth', 'user', '2', 'User Rajesh Sharma (Staff) logged in', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-18 15:34:58');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('63', '2', 'Rajesh Sharma', 'staff', 'LOGOUT', 'auth', 'user', '2', 'User Rajesh Sharma signed out', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-18 15:35:47');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('64', '5', 'Siddharth Malhotra', 'channel_partner', 'LOGIN', 'auth', 'user', '5', 'User Siddharth Malhotra (Channel Partner) logged in', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-18 15:36:02');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('65', '5', 'Siddharth Malhotra', 'channel_partner', 'LOGOUT', 'auth', 'user', '5', 'User Siddharth Malhotra signed out', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-18 15:37:03');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('66', '4', 'Vikram Kulkarni', 'operations', 'LOGIN', 'auth', 'user', '4', 'User Vikram Kulkarni (Operations Executive) logged in', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-18 15:37:14');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('67', '1', 'Aarav Deshmukh', 'super_admin', 'LOGIN', 'auth', 'user', '1', 'User Aarav Deshmukh (Super Admin) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:47:16');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('68', '1', 'Aarav Deshmukh', 'super_admin', 'CREATE', 'tasks', 'task', '9', 'Assigned task TSK-2026-009 to user #2', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:47:17');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('69', '2', 'Rajesh Sharma', 'staff', 'LOGIN', 'auth', 'user', '2', 'User Rajesh Sharma (Staff) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:47:20');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('70', '2', 'Rajesh Sharma', 'staff', 'UPDATE', 'tasks', 'task', '9', 'Task TSK-2026-009 marked Completed', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:47:22');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('71', '1', 'Aarav Deshmukh', 'super_admin', 'TASK_REVIEW', 'tasks', 'task', '9', 'Marked task TSK-2026-009 review as Approved', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:47:22');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('72', '3', 'Priya Nair', 'telecaller', 'LOGIN', 'auth', 'user', '3', 'User Priya Nair (Telecaller) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:47:23');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('73', '1', 'Aarav Deshmukh', 'super_admin', 'LOGIN', 'auth', 'user', '1', 'User Aarav Deshmukh (Super Admin) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:48:18');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('74', '1', 'Aarav Deshmukh', 'super_admin', 'CREATE', 'tasks', 'task', '10', 'Assigned task TSK-2026-010 to user #2', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:48:20');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('75', '2', 'Rajesh Sharma', 'staff', 'LOGIN', 'auth', 'user', '2', 'User Rajesh Sharma (Staff) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:48:22');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('76', '2', 'Rajesh Sharma', 'staff', 'UPDATE', 'tasks', 'task', '10', 'Task TSK-2026-010 marked Completed', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:48:24');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('77', '1', 'Aarav Deshmukh', 'super_admin', 'TASK_REVIEW', 'tasks', 'task', '10', 'Marked task TSK-2026-010 review as Approved', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:48:25');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('78', '3', 'Priya Nair', 'telecaller', 'LOGIN', 'auth', 'user', '3', 'User Priya Nair (Telecaller) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:48:26');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('79', '3', 'Priya Nair', 'telecaller', 'CALL_LOG', 'telecalling', 'call_log', '5', 'Logged Call Back call to 9820990011', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:48:27');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('80', '5', 'Siddharth Malhotra', 'channel_partner', 'LOGIN', 'auth', 'user', '5', 'User Siddharth Malhotra (Channel Partner) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:48:28');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('81', '5', 'Siddharth Malhotra', 'channel_partner', 'CREATE', 'leads', 'lead', '8', 'Created lead LD-2026-008 (Audit Partner Prospect)', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:48:29');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('82', '1', 'Aarav Deshmukh', 'super_admin', 'CREATE', 'deals', 'deal', '5', 'Created deal DL-2026-005 (Negotiation)', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:48:29');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('83', '1', 'Aarav Deshmukh', 'super_admin', 'DEAL_STAGE', 'deals', 'deal', '5', 'Moved DL-2026-005 from Negotiation to Deal Successful', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:48:29');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('84', '1', 'Aarav Deshmukh', 'super_admin', 'DEAL_STAGE', 'deals', 'deal', '5', 'Moved DL-2026-005 from Deal Successful to Deal Successful', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:48:30');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('85', '1', 'Aarav Deshmukh', 'super_admin', 'LOGIN', 'auth', 'user', '1', 'User Aarav Deshmukh (Super Admin) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:52:11');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('86', '1', 'Aarav Deshmukh', 'super_admin', 'CREATE', 'tasks', 'task', '11', 'Assigned task TSK-2026-009 to user #2', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:52:12');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('87', '2', 'Rajesh Sharma', 'staff', 'LOGIN', 'auth', 'user', '2', 'User Rajesh Sharma (Staff) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:52:15');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('88', '2', 'Rajesh Sharma', 'staff', 'UPDATE', 'tasks', 'task', '11', 'Task TSK-2026-009 marked Completed', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:52:17');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('89', '1', 'Aarav Deshmukh', 'super_admin', 'TASK_REVIEW', 'tasks', 'task', '11', 'Marked task TSK-2026-009 review as Approved', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:52:17');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('90', '3', 'Priya Nair', 'telecaller', 'LOGIN', 'auth', 'user', '3', 'User Priya Nair (Telecaller) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:52:18');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('91', '3', 'Priya Nair', 'telecaller', 'CALL_LOG', 'telecalling', 'call_log', '6', 'Logged Call Back call to 9820990011', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:52:20');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('92', '5', 'Siddharth Malhotra', 'channel_partner', 'LOGIN', 'auth', 'user', '5', 'User Siddharth Malhotra (Channel Partner) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:52:20');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('93', '5', 'Siddharth Malhotra', 'channel_partner', 'CREATE', 'leads', 'lead', '9', 'Created lead LD-2026-008 (Audit Partner Prospect)', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:52:21');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('94', '1', 'Aarav Deshmukh', 'super_admin', 'CREATE', 'deals', 'deal', '6', 'Created deal DL-2026-005 (Negotiation)', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:52:22');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('95', '1', 'Aarav Deshmukh', 'super_admin', 'DEAL_STAGE', 'deals', 'deal', '6', 'Moved DL-2026-005 from Negotiation to Deal Successful', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:52:22');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('96', '1', 'Aarav Deshmukh', 'super_admin', 'DEAL_STAGE', 'deals', 'deal', '6', 'Moved DL-2026-005 from Deal Successful to Deal Successful', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:52:22');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('97', '1', 'Aarav Deshmukh', 'super_admin', 'APPROVE', 'commissions', 'commission', '5', 'Approved commission #5', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:52:23');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('98', '1', 'Aarav Deshmukh', 'super_admin', 'PAYOUT', 'commissions', 'commission', '5', 'Marked commission #5 Paid (UTR-AUDIT-999)', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:52:23');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('99', '4', 'Vikram Kulkarni', 'operations', 'LOGIN', 'auth', 'user', '4', 'User Vikram Kulkarni (Operations Executive) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:52:25');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('100', '4', 'Vikram Kulkarni', 'operations', 'VERIFY_KYC', 'customers', 'customer', '6', 'Marked Customer #6 KYC as Rejected', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:52:26');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('101', '4', 'Vikram Kulkarni', 'operations', 'VERIFY_KYC', 'customers', 'customer', '6', 'Marked Customer #6 KYC as Verified', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:52:26');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('102', '4', 'Vikram Kulkarni', 'operations', 'CREATE', 'invoices', 'invoice', '6', 'Generated invoice BR/26-27/0006 for ₹10,000', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:52:27');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('103', '4', 'Vikram Kulkarni', 'operations', 'PAYMENT', 'payments', 'payment', '5', 'Recorded RCPT-2026-0005 (₹4,000) against BR/26-27/0006', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:52:27');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('104', '4', 'Vikram Kulkarni', 'operations', 'CREATE', 'inspections', 'property_inspection', '4', 'Scheduled inspection #4 for property #1', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:52:27');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('105', '4', 'Vikram Kulkarni', 'operations', 'CREATE', 'maintenance', 'maintenance_request', '3', 'Created maintenance ticket MNT-2026-003', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:52:28');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('106', '4', 'Vikram Kulkarni', 'operations', 'UPDATE', 'maintenance', 'maintenance_request', '3', 'Updated maintenance ticket #3 to Resolved', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:52:28');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('107', '4', 'Vikram Kulkarni', 'operations', 'CREATE', 'masters', 'possession_form', '1', 'Created Possession Form POS-2026-0001', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:52:29');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('108', '1', 'Aarav Deshmukh', 'super_admin', 'AUTOMATION_RUN', 'smart', 'automation', NULL, 'Dispatched 4 follow-up reminders, 0 agreement expiry alerts, 0 overdue task flags', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:52:30');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('109', '7', 'Neha Kapoor', 'tenant', 'LOGIN', 'auth', 'user', '7', 'User Neha Kapoor (Tenant) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:52:31');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('110', '6', 'Arvind Mehta', 'owner', 'LOGIN', 'auth', 'user', '6', 'User Arvind Mehta (Property Owner) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:52:33');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('111', '1', 'Aarav Deshmukh', 'super_admin', 'LOGIN', 'auth', 'user', '1', 'User Aarav Deshmukh (Super Admin) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:52:59');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('112', '1', 'Aarav Deshmukh', 'super_admin', 'CREATE', 'tasks', 'task', '12', 'Assigned task TSK-2026-009 to user #2', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:53:01');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('113', '2', 'Rajesh Sharma', 'staff', 'LOGIN', 'auth', 'user', '2', 'User Rajesh Sharma (Staff) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:53:03');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('114', '2', 'Rajesh Sharma', 'staff', 'UPDATE', 'tasks', 'task', '12', 'Task TSK-2026-009 marked Completed', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:53:05');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('115', '1', 'Aarav Deshmukh', 'super_admin', 'TASK_REVIEW', 'tasks', 'task', '12', 'Marked task TSK-2026-009 review as Approved', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:53:05');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('116', '3', 'Priya Nair', 'telecaller', 'LOGIN', 'auth', 'user', '3', 'User Priya Nair (Telecaller) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:53:06');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('117', '3', 'Priya Nair', 'telecaller', 'CALL_LOG', 'telecalling', 'call_log', '7', 'Logged Call Back call to 9820990011', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:53:07');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('118', '5', 'Siddharth Malhotra', 'channel_partner', 'LOGIN', 'auth', 'user', '5', 'User Siddharth Malhotra (Channel Partner) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:53:08');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('119', '5', 'Siddharth Malhotra', 'channel_partner', 'CREATE', 'leads', 'lead', '10', 'Created lead LD-2026-008 (Audit Partner Prospect)', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:53:09');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('120', '1', 'Aarav Deshmukh', 'super_admin', 'CREATE', 'deals', 'deal', '7', 'Created deal DL-2026-005 (Negotiation)', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:53:09');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('121', '1', 'Aarav Deshmukh', 'super_admin', 'DEAL_STAGE', 'deals', 'deal', '7', 'Moved DL-2026-005 from Negotiation to Deal Successful', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:53:10');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('122', '1', 'Aarav Deshmukh', 'super_admin', 'DEAL_STAGE', 'deals', 'deal', '7', 'Moved DL-2026-005 from Deal Successful to Deal Successful', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:53:10');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('123', '1', 'Aarav Deshmukh', 'super_admin', 'APPROVE', 'commissions', 'commission', '6', 'Approved commission #6', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:53:11');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('124', '1', 'Aarav Deshmukh', 'super_admin', 'PAYOUT', 'commissions', 'commission', '6', 'Marked commission #6 Paid (UTR-AUDIT-999)', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:53:11');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('125', '4', 'Vikram Kulkarni', 'operations', 'LOGIN', 'auth', 'user', '4', 'User Vikram Kulkarni (Operations Executive) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:53:13');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('126', '4', 'Vikram Kulkarni', 'operations', 'VERIFY_KYC', 'customers', 'customer', '6', 'Marked Customer #6 KYC as Rejected', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:53:14');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('127', '4', 'Vikram Kulkarni', 'operations', 'VERIFY_KYC', 'customers', 'customer', '6', 'Marked Customer #6 KYC as Verified', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:53:14');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('128', '4', 'Vikram Kulkarni', 'operations', 'CREATE', 'invoices', 'invoice', '7', 'Generated invoice BR/26-27/0006 for ₹10,000', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:53:14');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('129', '4', 'Vikram Kulkarni', 'operations', 'PAYMENT', 'payments', 'payment', '6', 'Recorded RCPT-2026-0005 (₹4,000) against BR/26-27/0006', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:53:15');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('130', '4', 'Vikram Kulkarni', 'operations', 'CREATE', 'inspections', 'property_inspection', '5', 'Scheduled inspection #5 for property #1', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:53:15');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('131', '4', 'Vikram Kulkarni', 'operations', 'CREATE', 'maintenance', 'maintenance_request', '4', 'Created maintenance ticket MNT-2026-003', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:53:16');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('132', '4', 'Vikram Kulkarni', 'operations', 'UPDATE', 'maintenance', 'maintenance_request', '4', 'Updated maintenance ticket #4 to Resolved', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:53:16');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('133', '4', 'Vikram Kulkarni', 'operations', 'CREATE', 'masters', 'possession_form', '2', 'Created Possession Form POS-2026-0001', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:53:16');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('134', '1', 'Aarav Deshmukh', 'super_admin', 'AUTOMATION_RUN', 'smart', 'automation', NULL, 'Dispatched 4 follow-up reminders, 0 agreement expiry alerts, 0 overdue task flags', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:53:18');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('135', '7', 'Neha Kapoor', 'tenant', 'LOGIN', 'auth', 'user', '7', 'User Neha Kapoor (Tenant) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:53:19');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('136', '6', 'Arvind Mehta', 'owner', 'LOGIN', 'auth', 'user', '6', 'User Arvind Mehta (Property Owner) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 15:53:21');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('137', '4', 'Vikram Kulkarni', 'operations', 'LOGOUT', 'auth', 'user', '4', 'User Vikram Kulkarni signed out', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-18 15:55:11');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('138', '1', 'Aarav Deshmukh', 'super_admin', 'LOGIN', 'auth', 'user', '1', 'User Aarav Deshmukh (Super Admin) logged in', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-18 15:55:55');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('139', '1', 'Aarav Deshmukh', 'super_admin', 'LOGOUT', 'auth', 'user', '1', 'User Aarav Deshmukh signed out', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-18 15:56:35');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('140', '2', 'Rajesh Sharma', 'staff', 'LOGIN', 'auth', 'user', '2', 'User Rajesh Sharma (Staff) logged in', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-18 15:56:41');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('141', '2', 'Rajesh Sharma', 'staff', 'LOGOUT', 'auth', 'user', '2', 'User Rajesh Sharma signed out', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-18 15:57:05');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('142', '1', 'Aarav Deshmukh', 'super_admin', 'LOGIN', 'auth', 'user', '1', 'User Aarav Deshmukh (Super Admin) logged in', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-18 15:57:11');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('143', '1', 'Aarav Deshmukh', 'super_admin', 'LOGOUT', 'auth', 'user', '1', 'User Aarav Deshmukh signed out', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-18 15:57:45');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('144', '2', 'Rajesh Sharma', 'staff', 'LOGIN', 'auth', 'user', '2', 'User Rajesh Sharma (Staff) logged in', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-18 15:57:50');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('145', '1', 'Aarav Deshmukh', 'super_admin', 'LOGIN', 'auth', 'user', '1', 'User Aarav Deshmukh (Super Admin) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 16:02:27');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('146', '2', 'Rajesh Sharma', 'staff', 'LOGIN', 'auth', 'user', '2', 'User Rajesh Sharma (Staff) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 16:14:33');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('147', '2', 'Rajesh Sharma', 'staff', 'REASSIGN_REQUEST', 'tasks', 'task', '1', 'Requested reassignment for TSK-2026-001: Audit reassign test', NULL, NULL, '127.0.0.1', '', '2026-12-18 16:14:37');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('148', '2', 'Rajesh Sharma', 'staff', 'FOLLOWUP', 'leads', 'lead', '1', 'Logged WhatsApp (Completed) for LD-2026-001', NULL, NULL, '127.0.0.1', '', '2026-12-18 16:14:37');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('149', '2', 'Rajesh Sharma', 'staff', 'SITE_VISIT', 'leads', 'lead', '1', 'Logged site visit (Scheduled) for LD-2026-001', NULL, NULL, '127.0.0.1', '', '2026-12-18 16:14:38');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('150', '2', 'Rajesh Sharma', 'staff', 'LEAD_UPDATE', 'leads', 'lead', '1', 'Updated lead LD-2026-001', NULL, NULL, '127.0.0.1', '', '2026-12-18 16:14:38');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('151', '2', 'Rajesh Sharma', 'staff', 'LOGOUT', 'auth', 'user', '2', 'User Rajesh Sharma signed out', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-18 16:15:38');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('152', '5', 'Siddharth Malhotra', 'channel_partner', 'LOGIN', 'auth', 'user', '5', 'User Siddharth Malhotra (Channel Partner) logged in', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-18 16:15:56');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('153', '5', 'Siddharth Malhotra', 'channel_partner', 'LOGOUT', 'auth', 'user', '5', 'User Siddharth Malhotra signed out', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-18 16:21:29');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('154', '4', 'Vikram Kulkarni', 'operations', 'LOGIN', 'auth', 'user', '4', 'User Vikram Kulkarni (Operations Executive) logged in', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-18 16:21:43');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('155', '1', 'Aarav Deshmukh', 'super_admin', 'LOGIN', 'auth', 'user', '1', 'User Aarav Deshmukh (Super Admin) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 16:32:40');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('156', '5', 'Siddharth Malhotra', 'channel_partner', 'LOGIN', 'auth', 'user', '5', 'User Siddharth Malhotra (Channel Partner) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 16:32:41');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('157', '4', 'Vikram Kulkarni', 'operations', 'LOGIN', 'auth', 'user', '4', 'User Vikram Kulkarni (Operations Executive) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 16:32:42');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('158', '1', 'Aarav Deshmukh', 'super_admin', 'LOGIN', 'auth', 'user', '1', 'User Aarav Deshmukh (Super Admin) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 16:38:59');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('159', '5', 'Siddharth Malhotra', 'channel_partner', 'LOGIN', 'auth', 'user', '5', 'User Siddharth Malhotra (Channel Partner) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 16:39:00');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('160', '4', 'Vikram Kulkarni', 'operations', 'LOGIN', 'auth', 'user', '4', 'User Vikram Kulkarni (Operations Executive) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 16:39:01');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('161', '1', 'Aarav Deshmukh', 'super_admin', 'LOGIN', 'auth', 'user', '1', 'User Aarav Deshmukh (Super Admin) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 16:40:44');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('162', '5', 'Siddharth Malhotra', 'channel_partner', 'LOGIN', 'auth', 'user', '5', 'User Siddharth Malhotra (Channel Partner) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 16:40:45');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('163', '4', 'Vikram Kulkarni', 'operations', 'LOGIN', 'auth', 'user', '4', 'User Vikram Kulkarni (Operations Executive) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 16:40:46');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('164', '5', 'Siddharth Malhotra', 'channel_partner', 'DUPLICATE_INQUIRY_BLOCKED', 'leads', 'lead', '3', 'Channel partner #1 blocked from duplicate inquiry matching LD-2026-003', NULL, NULL, '127.0.0.1', '', '2026-12-18 16:40:50');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('165', '5', 'Siddharth Malhotra', 'channel_partner', 'CREATE', 'leads', 'lead', '11', 'Created lead LD-2026-008 (Verification Prospect CP)', NULL, NULL, '127.0.0.1', '', '2026-12-18 16:40:50');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('166', '1', 'Aarav Deshmukh', 'super_admin', 'UPDATE_COMMISSION_RULE', 'settings', 'commission_rule', '2', 'Updated commission rule \'Standard Leasing / Rental Deal (4.0% Annual Rent)\' to v2', NULL, NULL, '127.0.0.1', '', '2026-12-18 16:40:52');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('167', '1', 'Aarav Deshmukh', 'super_admin', 'CREATE', 'deals', 'deal', '8', 'Created deal DL-2026-005 (Deal Successful)', NULL, NULL, '127.0.0.1', '', '2026-12-18 16:40:53');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('168', '1', 'Aarav Deshmukh', 'super_admin', 'CREATE_COMMISSION', 'commissions', 'commission', '7', 'Generated commission for deal #8 (Rule v1, Net ₹285,000.00)', NULL, NULL, '127.0.0.1', '', '2026-12-18 16:40:53');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('169', '1', 'Aarav Deshmukh', 'super_admin', 'UPDATE', 'deals', 'deal', '8', 'Updated deal #8 stage to Deal Successful', NULL, NULL, '127.0.0.1', '', '2026-12-18 16:40:53');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('170', '1', 'Aarav Deshmukh', 'super_admin', 'LOGIN', 'auth', 'user', '1', 'User Aarav Deshmukh (Super Admin) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 16:42:36');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('171', '5', 'Siddharth Malhotra', 'channel_partner', 'LOGIN', 'auth', 'user', '5', 'User Siddharth Malhotra (Channel Partner) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 16:42:37');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('172', '4', 'Vikram Kulkarni', 'operations', 'LOGIN', 'auth', 'user', '4', 'User Vikram Kulkarni (Operations Executive) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 16:42:38');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('173', '5', 'Siddharth Malhotra', 'channel_partner', 'DUPLICATE_INQUIRY_BLOCKED', 'leads', 'lead', '3', 'Channel partner #1 blocked from duplicate inquiry matching LD-2026-003', NULL, NULL, '127.0.0.1', '', '2026-12-18 16:42:41');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('174', '5', 'Siddharth Malhotra', 'channel_partner', 'CREATE', 'leads', 'lead', '12', 'Created lead LD-2026-012 (Verification Prospect CP)', NULL, NULL, '127.0.0.1', '', '2026-12-18 16:42:42');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('175', '1', 'Aarav Deshmukh', 'super_admin', 'UPDATE_COMMISSION_RULE', 'settings', 'commission_rule', '2', 'Updated commission rule \'Standard Leasing / Rental Deal (4.0% Annual Rent)\' to v3', NULL, NULL, '127.0.0.1', '', '2026-12-18 16:42:44');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('176', '1', 'Aarav Deshmukh', 'super_admin', 'LOGIN', 'auth', 'user', '1', 'User Aarav Deshmukh (Super Admin) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 16:43:52');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('177', '5', 'Siddharth Malhotra', 'channel_partner', 'LOGIN', 'auth', 'user', '5', 'User Siddharth Malhotra (Channel Partner) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 16:43:53');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('178', '4', 'Vikram Kulkarni', 'operations', 'LOGIN', 'auth', 'user', '4', 'User Vikram Kulkarni (Operations Executive) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 16:43:54');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('179', '5', 'Siddharth Malhotra', 'channel_partner', 'DUPLICATE_INQUIRY_BLOCKED', 'leads', 'lead', '3', 'Channel partner #1 blocked from duplicate inquiry matching LD-2026-003', NULL, NULL, '127.0.0.1', '', '2026-12-18 16:43:58');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('181', '1', 'Aarav Deshmukh', 'super_admin', 'UPDATE_COMMISSION_RULE', 'settings', 'commission_rule', '1', 'Updated commission rule \'Standard Residential & Commercial Sale (1.5%)\' to v2', NULL, NULL, '127.0.0.1', '', '2026-12-18 16:44:01');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('194', '5', 'Siddharth Malhotra', 'channel_partner', 'UPLOAD_PARTNER_AGREEMENT', 'channel_partners', 'channel_partner', '1', 'Uploaded Partner Agreement CPA-CP-001 (Expiring Soon)', NULL, NULL, '127.0.0.1', '', '2026-12-18 16:44:11');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('195', '1', 'Aarav Deshmukh', 'super_admin', 'LOGIN', 'auth', 'user', '1', 'User Aarav Deshmukh (Super Admin) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 16:53:50');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('196', '4', 'Vikram Kulkarni', 'operations', 'LOGIN', 'auth', 'user', '4', 'User Vikram Kulkarni (Operations Executive) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 16:53:51');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('197', '2', 'Rajesh Sharma', 'staff', 'LOGIN', 'auth', 'user', '2', 'User Rajesh Sharma (Staff) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 16:53:52');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('198', '1', 'Aarav Deshmukh', 'super_admin', 'LOGIN', 'auth', 'user', '1', 'User Aarav Deshmukh (Super Admin) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 16:55:15');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('199', '4', 'Vikram Kulkarni', 'operations', 'LOGIN', 'auth', 'user', '4', 'User Vikram Kulkarni (Operations Executive) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 16:55:16');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('200', '2', 'Rajesh Sharma', 'staff', 'LOGIN', 'auth', 'user', '2', 'User Rajesh Sharma (Staff) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 16:55:18');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('207', '4', 'Vikram Kulkarni', 'operations', 'VERIFY_DOC', 'operations', 'property_document', '2', 'Marked property document #2 (v2) as Verified: Verified title deed v2', NULL, NULL, '127.0.0.1', '', '2026-12-18 16:55:28');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('209', '4', 'Vikram Kulkarni', 'operations', 'CREATE', 'agreements', 'agreement', '4', 'Generated agreement AGR-2026-004', NULL, NULL, '127.0.0.1', '', '2026-12-18 16:55:29');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('213', '4', 'Vikram Kulkarni', 'operations', 'PAYMENT', 'payments', 'payment', '8', 'Recorded RCPT-2026-0008 (₹5,900) against BR/26-27/0006', NULL, NULL, '127.0.0.1', '', '2026-12-18 16:55:33');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('216', '1', 'Aarav Deshmukh', 'super_admin', 'LOGIN', 'auth', 'user', '1', 'User Aarav Deshmukh (Super Admin) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 16:56:42');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('217', '4', 'Vikram Kulkarni', 'operations', 'LOGIN', 'auth', 'user', '4', 'User Vikram Kulkarni (Operations Executive) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 16:56:44');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('218', '2', 'Rajesh Sharma', 'staff', 'LOGIN', 'auth', 'user', '2', 'User Rajesh Sharma (Staff) logged in', NULL, NULL, '127.0.0.1', '', '2026-12-18 16:56:45');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('225', '4', 'Vikram Kulkarni', 'operations', 'VERIFY_DOC', 'operations', 'property_document', '4', 'Marked property document #4 (v2) as Verified: Verified title deed v2', NULL, NULL, '127.0.0.1', '', '2026-12-18 16:56:55');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('227', '4', 'Vikram Kulkarni', 'operations', 'CREATE', 'agreements', 'agreement', '5', 'Generated agreement AGR-2026-004', NULL, NULL, '127.0.0.1', '', '2026-12-18 16:56:56');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `role_slug`, `action`, `module`, `entity_type`, `entity_id`, `description`, `old_values_json`, `new_values_json`, `ip_address`, `user_agent`, `created_at`) VALUES ('231', '4', 'Vikram Kulkarni', 'operations', 'PAYMENT', 'payments', 'payment', '10', 'Recorded RCPT-2026-0010 (₹5,900) against BR/26-27/0006', NULL, NULL, '127.0.0.1', '', '2026-12-18 16:57:00');

DROP TABLE IF EXISTS `builders`;
CREATE TABLE `builders` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `code` varchar(30) NOT NULL,
  `contact_person` varchar(100) DEFAULT NULL,
  `mobile` varchar(25) DEFAULT NULL,
  `email` varchar(120) DEFAULT NULL,
  `rera_number` varchar(60) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `builders` (`id`, `name`, `code`, `contact_person`, `mobile`, `email`, `rera_number`, `address`, `is_active`, `created_at`, `updated_at`) VALUES ('1', 'Lodha Group (Macrotech)', 'BLD-LODHA', 'Karan Oberoi', '9820011223', 'projects@lodha.demo', 'P51900001234', 'Lodha Excelus, Lower Parel, Mumbai', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `builders` (`id`, `name`, `code`, `contact_person`, `mobile`, `email`, `rera_number`, `address`, `is_active`, `created_at`, `updated_at`) VALUES ('2', 'Hiranandani Developers', 'BLD-HIRA', 'Meera Iyer', '9820022334', 'sales@hiranandani.demo', 'P51800004567', 'Olympia, Hiranandani Gardens, Powai', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `builders` (`id`, `name`, `code`, `contact_person`, `mobile`, `email`, `rera_number`, `address`, `is_active`, `created_at`, `updated_at`) VALUES ('3', 'Oberoi Realty Ltd', 'BLD-OBR', 'Nikhil Rao', '9820033445', 'desk@oberoirealty.demo', 'P51800007890', 'Commerz, Goregaon East, Mumbai', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `builders` (`id`, `name`, `code`, `contact_person`, `mobile`, `email`, `rera_number`, `address`, `is_active`, `created_at`, `updated_at`) VALUES ('4', 'Godrej Properties', 'BLD-GODR', 'Ananya Sen', '9820044556', 'channel@godrej.demo', 'P52100009911', 'Godrej One, Vikhroli, Mumbai', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');

DROP TABLE IF EXISTS `buildings`;
CREATE TABLE `buildings` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `builder_id` int(11) unsigned DEFAULT NULL,
  `zone_id` int(11) unsigned DEFAULT NULL,
  `location_id` int(11) unsigned DEFAULT NULL,
  `sub_location_id` int(11) unsigned DEFAULT NULL,
  `name` varchar(140) NOT NULL,
  `code` varchar(30) NOT NULL,
  `total_floors` int(5) NOT NULL DEFAULT 1,
  `rera_id` varchar(60) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `completion_year` int(4) DEFAULT NULL,
  `amenities_json` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`),
  KEY `buildings_builder_id_foreign` (`builder_id`),
  KEY `buildings_zone_id_foreign` (`zone_id`),
  KEY `buildings_location_id_foreign` (`location_id`),
  KEY `buildings_sub_location_id_foreign` (`sub_location_id`),
  CONSTRAINT `buildings_builder_id_foreign` FOREIGN KEY (`builder_id`) REFERENCES `builders` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `buildings_location_id_foreign` FOREIGN KEY (`location_id`) REFERENCES `locations` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `buildings_sub_location_id_foreign` FOREIGN KEY (`sub_location_id`) REFERENCES `sub_locations` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `buildings_zone_id_foreign` FOREIGN KEY (`zone_id`) REFERENCES `zones` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `buildings` (`id`, `builder_id`, `zone_id`, `location_id`, `sub_location_id`, `name`, `code`, `total_floors`, `rera_id`, `address`, `completion_year`, `amenities_json`, `is_active`, `created_at`, `updated_at`) VALUES ('1', '1', '2', '4', '4', 'Lodha World Crest', 'TW-WC01', '42', 'P51900001234', 'Worli Sea Face, Mumbai 400018', '2023', '[\"Clubhouse\",\"Infinity Pool\",\"Valet Parking\",\"24x7 Security\",\"Gym\"]', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `buildings` (`id`, `builder_id`, `zone_id`, `location_id`, `sub_location_id`, `name`, `code`, `total_floors`, `rera_id`, `address`, `completion_year`, `amenities_json`, `is_active`, `created_at`, `updated_at`) VALUES ('2', '2', '2', '3', '3', 'Hiranandani Regent Hill', 'TW-RH02', '28', 'P51800004567', 'Hiranandani Gardens, Powai 400076', '2024', '[\"Swimming Pool\",\"Jogging Track\",\"Power Backup\",\"Visitor Parking\"]', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `buildings` (`id`, `builder_id`, `zone_id`, `location_id`, `sub_location_id`, `name`, `code`, `total_floors`, `rera_id`, `address`, `completion_year`, `amenities_json`, `is_active`, `created_at`, `updated_at`) VALUES ('3', '3', '1', '1', '1', 'Oberoi Bayview Residences', 'TW-OB03', '22', 'P51800007890', 'Pali Hill, Bandra West 400050', '2022', '[\"Sea View Deck\",\"Concierge\",\"EV Charging\",\"Gym\"]', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `buildings` (`id`, `builder_id`, `zone_id`, `location_id`, `sub_location_id`, `name`, `code`, `total_floors`, `rera_id`, `address`, `completion_year`, `amenities_json`, `is_active`, `created_at`, `updated_at`) VALUES ('4', '4', '4', '6', '6', 'Godrej High Street Suites', 'TW-GH04', '18', 'P52100009911', 'Balewadi High Street, Baner, Pune 411045', '2025', '[\"Co-working Lounge\",\"High-Speed Elevators\",\"CCTV\",\"Cafeteria\"]', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `buildings` (`id`, `builder_id`, `zone_id`, `location_id`, `sub_location_id`, `name`, `code`, `total_floors`, `rera_id`, `address`, `completion_year`, `amenities_json`, `is_active`, `created_at`, `updated_at`) VALUES ('5', '2', '3', '5', '5', 'Balaji Corporate Park', 'TW-BC05', '14', 'P51700003322', 'Sector 17, Vashi, Navi Mumbai 400703', '2023', '[\"Central AC\",\"24x7 Security\",\"100% Power Backup\",\"Conference Hall\"]', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');

DROP TABLE IF EXISTS `call_logs`;
CREATE TABLE `call_logs` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `lead_id` int(11) unsigned DEFAULT NULL,
  `inquiry_id` int(11) unsigned DEFAULT NULL,
  `customer_id` int(11) unsigned DEFAULT NULL,
  `telecaller_id` int(11) unsigned NOT NULL,
  `phone_number` varchar(25) NOT NULL,
  `call_direction` enum('Outbound','Inbound') NOT NULL DEFAULT 'Outbound',
  `call_type` enum('Inquiry','Follow-up','Payment Reminder','Agreement Expiry') NOT NULL DEFAULT 'Inquiry',
  `outcome` varchar(60) NOT NULL DEFAULT 'Interested',
  `duration_seconds` int(8) NOT NULL DEFAULT 0,
  `notes` text DEFAULT NULL,
  `next_callback_at` datetime DEFAULT NULL,
  `called_at` datetime NOT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `call_logs_lead_id_foreign` (`lead_id`),
  KEY `call_logs_telecaller_id_foreign` (`telecaller_id`),
  CONSTRAINT `call_logs_lead_id_foreign` FOREIGN KEY (`lead_id`) REFERENCES `leads` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `call_logs_telecaller_id_foreign` FOREIGN KEY (`telecaller_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `call_logs` (`id`, `lead_id`, `inquiry_id`, `customer_id`, `telecaller_id`, `phone_number`, `call_direction`, `call_type`, `outcome`, `duration_seconds`, `notes`, `next_callback_at`, `called_at`, `created_at`) VALUES ('1', '2', NULL, '6', '3', '9820554444', 'Outbound', 'Inquiry', 'Site Visit Required', '245', 'Customer liked Lokhandwala 3 BHK specs and requested family visit.', NULL, '2026-12-14 16:13:57', '2026-12-17 16:13:55');
INSERT INTO `call_logs` (`id`, `lead_id`, `inquiry_id`, `customer_id`, `telecaller_id`, `phone_number`, `call_direction`, `call_type`, `outcome`, `duration_seconds`, `notes`, `next_callback_at`, `called_at`, `created_at`) VALUES ('2', '3', NULL, NULL, '3', '9820778899', 'Outbound', 'Follow-up', 'Interested', '180', 'Confirmed budget up to 7 Cr. Site visit scheduled.', '2026-12-17 16:00:00', '2026-12-16 16:13:57', '2026-12-17 16:13:55');
INSERT INTO `call_logs` (`id`, `lead_id`, `inquiry_id`, `customer_id`, `telecaller_id`, `phone_number`, `call_direction`, `call_type`, `outcome`, `duration_seconds`, `notes`, `next_callback_at`, `called_at`, `created_at`) VALUES ('3', '6', NULL, NULL, '3', '9820449900', 'Outbound', 'Inquiry', 'Call Back Later', '95', 'NRI client traveling; asked to call evening IST.', '2026-12-17 17:30:00', '2026-12-17 11:13:57', '2026-12-17 16:13:55');

DROP TABLE IF EXISTS `channel_partners`;
CREATE TABLE `channel_partners` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) unsigned DEFAULT NULL,
  `partner_code` varchar(30) NOT NULL,
  `referral_code` varchar(30) NOT NULL,
  `company_name` varchar(140) NOT NULL,
  `contact_name` varchar(120) NOT NULL,
  `mobile` varchar(25) NOT NULL,
  `email` varchar(150) NOT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(80) DEFAULT NULL,
  `pan_number` varchar(20) DEFAULT NULL,
  `gst_number` varchar(30) DEFAULT NULL,
  `bank_name` varchar(100) DEFAULT NULL,
  `account_number` varchar(40) DEFAULT NULL,
  `ifsc_code` varchar(20) DEFAULT NULL,
  `kyc_status` enum('Pending','Verified','Rejected') NOT NULL DEFAULT 'Pending',
  `agreement_code` varchar(40) DEFAULT NULL,
  `agreement_file_path` varchar(255) DEFAULT NULL,
  `agreement_status` enum('Pending','Active','Expiring Soon','Expired') DEFAULT 'Pending',
  `agreement_start_date` date DEFAULT NULL,
  `agreement_expiry_date` date DEFAULT NULL,
  `commission_rate_percent` decimal(5,2) NOT NULL DEFAULT 2.00,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `partner_code` (`partner_code`),
  UNIQUE KEY `referral_code` (`referral_code`),
  KEY `channel_partners_user_id_foreign` (`user_id`),
  CONSTRAINT `channel_partners_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `channel_partners` (`id`, `user_id`, `partner_code`, `referral_code`, `company_name`, `contact_name`, `mobile`, `email`, `address`, `city`, `pan_number`, `gst_number`, `bank_name`, `account_number`, `ifsc_code`, `kyc_status`, `agreement_code`, `agreement_file_path`, `agreement_status`, `agreement_start_date`, `agreement_expiry_date`, `commission_rate_percent`, `is_active`, `created_at`, `updated_at`) VALUES ('1', '5', 'CP-001', 'HORIZON-BR26', 'Horizon Realty Advisors', 'Siddharth Malhotra', '9820100005', 'partner@balajirealty.com', 'BKC Tower B, Bandra East, Mumbai', 'Mumbai', 'AABCH5544K', '27AABCH5544K1Z5', 'Axis Bank', '918020045671234', 'UTIB0000230', 'Verified', 'CPA-CP-001', NULL, 'Active', '2026-04-01', '2027-03-31', '1.50', '1', '2026-12-17 16:13:55', '2026-12-18 16:44:11');
INSERT INTO `channel_partners` (`id`, `user_id`, `partner_code`, `referral_code`, `company_name`, `contact_name`, `mobile`, `email`, `address`, `city`, `pan_number`, `gst_number`, `bank_name`, `account_number`, `ifsc_code`, `kyc_status`, `agreement_code`, `agreement_file_path`, `agreement_status`, `agreement_start_date`, `agreement_expiry_date`, `commission_rate_percent`, `is_active`, `created_at`, `updated_at`) VALUES ('2', NULL, 'CP-002', 'PRIME-PUN26', 'Prime Square Associates', 'Aditya Kulkarni', '9822001199', 'aditya@primesquare.demo', 'FC Road, Pune', 'Pune', 'AABCP8899D', '27AABCP8899D1Z2', 'SBI', '30011223344', 'SBIN0000454', 'Verified', 'CPA-CP-002', NULL, 'Active', '2026-04-01', '2027-03-31', '1.25', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');

DROP TABLE IF EXISTS `commission_rules`;
CREATE TABLE `commission_rules` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `deal_type` enum('All','Sale','Rent') NOT NULL DEFAULT 'All',
  `calc_type` enum('percentage','fixed') NOT NULL DEFAULT 'percentage',
  `rate_or_amount` decimal(14,2) NOT NULL DEFAULT 1.50,
  `min_deal_amount` decimal(14,2) NOT NULL DEFAULT 0.00,
  `eligibility_stage` varchar(60) NOT NULL DEFAULT 'Successful',
  `release_condition` enum('On Deal Closure','On Payment Realized') NOT NULL DEFAULT 'On Deal Closure',
  `version` int(11) DEFAULT 1,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `commission_rules` (`id`, `name`, `deal_type`, `calc_type`, `rate_or_amount`, `min_deal_amount`, `eligibility_stage`, `release_condition`, `version`, `is_active`, `created_at`, `updated_at`) VALUES ('1', 'Standard Residential & Commercial Sale (1.5%)', 'Sale', 'percentage', '1.50', '500000.00', 'Deal Successful', 'On Deal Closure', '1', '1', '2026-12-17 20:37:34', '2026-12-18 16:44:01');
INSERT INTO `commission_rules` (`id`, `name`, `deal_type`, `calc_type`, `rate_or_amount`, `min_deal_amount`, `eligibility_stage`, `release_condition`, `version`, `is_active`, `created_at`, `updated_at`) VALUES ('2', 'Standard Leasing / Rental Deal (4.0% Annual Rent)', 'Rent', 'percentage', '4.00', '100000.00', 'Deal Successful', 'On Payment Realized', '1', '1', '2026-12-17 20:37:34', '2026-12-18 16:42:44');

DROP TABLE IF EXISTS `commissions`;
CREATE TABLE `commissions` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `commission_code` varchar(30) NOT NULL,
  `channel_partner_id` int(11) unsigned DEFAULT NULL,
  `staff_id` int(11) unsigned DEFAULT NULL,
  `deal_id` int(11) unsigned NOT NULL,
  `property_id` int(11) unsigned NOT NULL,
  `rule_id` int(11) unsigned DEFAULT NULL,
  `rule_version` int(11) DEFAULT NULL,
  `deal_amount` decimal(14,2) NOT NULL DEFAULT 0.00,
  `commission_percent` decimal(5,2) NOT NULL DEFAULT 2.00,
  `commission_amount` decimal(14,2) NOT NULL DEFAULT 0.00,
  `tds_percent` decimal(5,2) NOT NULL DEFAULT 5.00,
  `tds_amount` decimal(14,2) NOT NULL DEFAULT 0.00,
  `net_payable` decimal(14,2) NOT NULL DEFAULT 0.00,
  `calculation_breakdown` text DEFAULT NULL,
  `approval_status` enum('Pending','Approved','Rejected') NOT NULL DEFAULT 'Pending',
  `approved_by` int(11) unsigned DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `payout_status` enum('Pending','Paid') NOT NULL DEFAULT 'Pending',
  `payout_request_status` enum('None','Requested','Approved','Rejected') DEFAULT 'None',
  `payout_requested_at` datetime DEFAULT NULL,
  `paid_at` datetime DEFAULT NULL,
  `payment_reference` varchar(80) DEFAULT NULL,
  `dispute_status` enum('None','Open','Resolved','Rejected') DEFAULT 'None',
  `dispute_reason` text DEFAULT NULL,
  `dispute_resolution` text DEFAULT NULL,
  `disputed_at` datetime DEFAULT NULL,
  `is_reversed` tinyint(1) DEFAULT 0,
  `reversed_at` datetime DEFAULT NULL,
  `reversal_reason` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `commission_code` (`commission_code`),
  UNIQUE KEY `uq_commissions_payment_reference` (`payment_reference`),
  KEY `commissions_channel_partner_id_foreign` (`channel_partner_id`),
  KEY `commissions_staff_id_foreign` (`staff_id`),
  KEY `commissions_deal_id_foreign` (`deal_id`),
  KEY `commissions_property_id_foreign` (`property_id`),
  CONSTRAINT `commissions_channel_partner_id_foreign` FOREIGN KEY (`channel_partner_id`) REFERENCES `channel_partners` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `commissions_deal_id_foreign` FOREIGN KEY (`deal_id`) REFERENCES `deals` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `commissions_property_id_foreign` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `commissions_staff_id_foreign` FOREIGN KEY (`staff_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `commissions` (`id`, `commission_code`, `channel_partner_id`, `staff_id`, `deal_id`, `property_id`, `rule_id`, `rule_version`, `deal_amount`, `commission_percent`, `commission_amount`, `tds_percent`, `tds_amount`, `net_payable`, `calculation_breakdown`, `approval_status`, `approved_by`, `approved_at`, `payout_status`, `payout_request_status`, `payout_requested_at`, `paid_at`, `payment_reference`, `dispute_status`, `dispute_reason`, `dispute_resolution`, `disputed_at`, `is_reversed`, `reversed_at`, `reversal_reason`, `notes`, `created_at`, `updated_at`) VALUES ('1', 'COM-2026-001', '1', '2', '1', '3', NULL, '1', '115000000.00', '1.50', '1725000.00', '5.00', '86250.00', '1638750.00', 'Deal ₹115,000,000.00 × 1.50% = Gross ₹1,725,000.00 | TDS 5.00% (-₹86,250.00) = Net ₹1,638,750.00 (Rule v1)', 'Approved', '1', '2026-12-17 16:13:55', 'Paid', 'None', NULL, '2026-11-05 15:00:00', 'NEFT-CP-88991', 'None', NULL, NULL, NULL, '0', NULL, NULL, 'Settled after full brokerage realization', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `commissions` (`id`, `commission_code`, `channel_partner_id`, `staff_id`, `deal_id`, `property_id`, `rule_id`, `rule_version`, `deal_amount`, `commission_percent`, `commission_amount`, `tds_percent`, `tds_amount`, `net_payable`, `calculation_breakdown`, `approval_status`, `approved_by`, `approved_at`, `payout_status`, `payout_request_status`, `payout_requested_at`, `paid_at`, `payment_reference`, `dispute_status`, `dispute_reason`, `dispute_resolution`, `disputed_at`, `is_reversed`, `reversed_at`, `reversal_reason`, `notes`, `created_at`, `updated_at`) VALUES ('2', 'COM-2026-002', '1', '8', '3', '4', NULL, '1', '2340000.00', '4.17', '97500.00', '5.00', '4875.00', '92625.00', 'Deal ₹2,340,000.00 × 4.17% = Gross ₹97,500.00 | TDS 5.00% (-₹4,875.00) = Net ₹92,625.00 (Rule v1)', 'Approved', '1', '2026-12-17 16:13:55', 'Pending', 'None', NULL, NULL, NULL, 'None', NULL, NULL, NULL, '0', NULL, NULL, 'Approved; awaiting Dec rent clearance', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `commissions` (`id`, `commission_code`, `channel_partner_id`, `staff_id`, `deal_id`, `property_id`, `rule_id`, `rule_version`, `deal_amount`, `commission_percent`, `commission_amount`, `tds_percent`, `tds_amount`, `net_payable`, `calculation_breakdown`, `approval_status`, `approved_by`, `approved_at`, `payout_status`, `payout_request_status`, `payout_requested_at`, `paid_at`, `payment_reference`, `dispute_status`, `dispute_reason`, `dispute_resolution`, `disputed_at`, `is_reversed`, `reversed_at`, `reversal_reason`, `notes`, `created_at`, `updated_at`) VALUES ('3', 'COM-2026-003', '1', '2', '4', '6', NULL, '1', '42500000.00', '1.50', '637500.00', '5.00', '31875.00', '605625.00', 'Deal ₹42,500,000.00 × 1.50% = Gross ₹637,500.00 | TDS 5.00% (-₹31,875.00) = Net ₹605,625.00 (Rule v1)', 'Pending', NULL, NULL, 'Pending', 'None', NULL, NULL, NULL, 'None', NULL, NULL, NULL, '0', NULL, NULL, 'Subject to deal registration closure', '2026-12-17 16:13:55', '2026-12-17 16:13:55');

DROP TABLE IF EXISTS `customer_roles`;
CREATE TABLE `customer_roles` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `customer_id` int(11) unsigned NOT NULL,
  `role_type` enum('Buyer','Seller','Owner','Tenant','Investor') NOT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `customer_id_role_type` (`customer_id`,`role_type`),
  CONSTRAINT `customer_roles_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `customer_roles` (`id`, `customer_id`, `role_type`, `created_at`) VALUES ('1', '1', 'Owner', '2026-12-17 16:13:55');
INSERT INTO `customer_roles` (`id`, `customer_id`, `role_type`, `created_at`) VALUES ('2', '1', 'Investor', '2026-12-17 16:13:55');
INSERT INTO `customer_roles` (`id`, `customer_id`, `role_type`, `created_at`) VALUES ('3', '2', 'Tenant', '2026-12-17 16:13:55');
INSERT INTO `customer_roles` (`id`, `customer_id`, `role_type`, `created_at`) VALUES ('4', '3', 'Buyer', '2026-12-17 16:13:55');
INSERT INTO `customer_roles` (`id`, `customer_id`, `role_type`, `created_at`) VALUES ('5', '3', 'Investor', '2026-12-17 16:13:55');
INSERT INTO `customer_roles` (`id`, `customer_id`, `role_type`, `created_at`) VALUES ('6', '4', 'Tenant', '2026-12-17 16:13:55');
INSERT INTO `customer_roles` (`id`, `customer_id`, `role_type`, `created_at`) VALUES ('7', '5', 'Owner', '2026-12-17 16:13:55');
INSERT INTO `customer_roles` (`id`, `customer_id`, `role_type`, `created_at`) VALUES ('8', '5', 'Seller', '2026-12-17 16:13:55');
INSERT INTO `customer_roles` (`id`, `customer_id`, `role_type`, `created_at`) VALUES ('9', '6', 'Buyer', '2026-12-17 16:13:55');

DROP TABLE IF EXISTS `customers`;
CREATE TABLE `customers` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) unsigned DEFAULT NULL,
  `customer_code` varchar(30) NOT NULL,
  `full_name` varchar(140) NOT NULL,
  `mobile` varchar(25) NOT NULL,
  `alt_mobile` varchar(25) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(80) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `pan_number` varchar(20) DEFAULT NULL,
  `aadhaar_last4` varchar(8) DEFAULT NULL,
  `industry_type_id` int(11) unsigned DEFAULT NULL,
  `kyc_status` enum('Pending','Submitted','Verified','Rejected') NOT NULL DEFAULT 'Pending',
  `kyc_verified_by` int(11) unsigned DEFAULT NULL,
  `kyc_verified_at` datetime DEFAULT NULL,
  `kyc_remarks` varchar(255) DEFAULT NULL,
  `assigned_staff_id` int(11) unsigned DEFAULT NULL,
  `registration_date` date DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `customer_code` (`customer_code`),
  KEY `customers_user_id_foreign` (`user_id`),
  KEY `customers_industry_type_id_foreign` (`industry_type_id`),
  KEY `customers_assigned_staff_id_foreign` (`assigned_staff_id`),
  KEY `mobile` (`mobile`),
  KEY `email` (`email`),
  CONSTRAINT `customers_assigned_staff_id_foreign` FOREIGN KEY (`assigned_staff_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `customers_industry_type_id_foreign` FOREIGN KEY (`industry_type_id`) REFERENCES `industry_types` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `customers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `customers` (`id`, `user_id`, `customer_code`, `full_name`, `mobile`, `alt_mobile`, `email`, `address`, `city`, `dob`, `pan_number`, `aadhaar_last4`, `industry_type_id`, `kyc_status`, `kyc_verified_by`, `kyc_verified_at`, `kyc_remarks`, `assigned_staff_id`, `registration_date`, `notes`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES ('1', '6', 'CUST-0001', 'Arvind Mehta', '9820100006', NULL, 'owner@balajirealty.com', '1402, Oberoi Bayview, Pali Hill, Bandra West, Mumbai', 'Mumbai', NULL, 'ABCDE1234F', '4521', '5', 'Verified', '4', '2026-12-17 16:13:55', NULL, '2', '2025-01-15', NULL, '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55', NULL);
INSERT INTO `customers` (`id`, `user_id`, `customer_code`, `full_name`, `mobile`, `alt_mobile`, `email`, `address`, `city`, `dob`, `pan_number`, `aadhaar_last4`, `industry_type_id`, `kyc_status`, `kyc_verified_by`, `kyc_verified_at`, `kyc_remarks`, `assigned_staff_id`, `registration_date`, `notes`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES ('2', '7', 'CUST-0002', 'Neha Kapoor', '9820100007', NULL, 'tenant@balajirealty.com', '904, Hiranandani Regent Hill, Powai, Mumbai', 'Mumbai', NULL, 'FGHIJ5678K', '8890', '1', 'Verified', '4', '2026-12-17 16:13:55', NULL, '2', '2025-02-01', NULL, '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55', NULL);
INSERT INTO `customers` (`id`, `user_id`, `customer_code`, `full_name`, `mobile`, `alt_mobile`, `email`, `address`, `city`, `dob`, `pan_number`, `aadhaar_last4`, `industry_type_id`, `kyc_status`, `kyc_verified_by`, `kyc_verified_at`, `kyc_remarks`, `assigned_staff_id`, `registration_date`, `notes`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES ('3', NULL, 'CUST-0003', 'Kunal Singhania', '9820554411', NULL, 'kunal.singhania@example.com', '7B, Worli Sea Face, Mumbai', 'Mumbai', NULL, 'KLMNO9012P', '3312', '2', 'Verified', '4', '2026-12-17 16:13:55', NULL, '2', '2025-03-10', NULL, '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55', NULL);
INSERT INTO `customers` (`id`, `user_id`, `customer_code`, `full_name`, `mobile`, `alt_mobile`, `email`, `address`, `city`, `dob`, `pan_number`, `aadhaar_last4`, `industry_type_id`, `kyc_status`, `kyc_verified_by`, `kyc_verified_at`, `kyc_remarks`, `assigned_staff_id`, `registration_date`, `notes`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES ('4', NULL, 'CUST-0004', 'Apex FinTech Pvt Ltd (Rep: Vivek Rao)', '9820554422', NULL, 'admin@apexfintech.example.com', 'Unit 801, Balaji Corporate Park, Vashi', 'Navi Mumbai', NULL, 'AABCA1122C', '7741', '2', 'Submitted', NULL, NULL, NULL, '8', '2025-05-18', NULL, '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55', NULL);
INSERT INTO `customers` (`id`, `user_id`, `customer_code`, `full_name`, `mobile`, `alt_mobile`, `email`, `address`, `city`, `dob`, `pan_number`, `aadhaar_last4`, `industry_type_id`, `kyc_status`, `kyc_verified_by`, `kyc_verified_at`, `kyc_remarks`, `assigned_staff_id`, `registration_date`, `notes`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES ('5', NULL, 'CUST-0005', 'Dr. Meenakshi Deshpande', '9820554433', NULL, 'meenakshi.d@example.com', 'Baner Road, Pune 411045', 'Pune', NULL, 'PQRST3456L', '6605', '3', 'Verified', '4', '2026-12-17 16:13:55', NULL, '9', '2025-06-22', NULL, '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55', NULL);
INSERT INTO `customers` (`id`, `user_id`, `customer_code`, `full_name`, `mobile`, `alt_mobile`, `email`, `address`, `city`, `dob`, `pan_number`, `aadhaar_last4`, `industry_type_id`, `kyc_status`, `kyc_verified_by`, `kyc_verified_at`, `kyc_remarks`, `assigned_staff_id`, `registration_date`, `notes`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES ('6', NULL, 'CUST-0006', 'Ritesh Agarwal', '9820554444', NULL, 'ritesh.agarwal@example.com', 'Lokhandwala Complex, Andheri West, Mumbai', 'Mumbai', NULL, 'UVWXY7890M', '1123', '4', 'Pending', '4', '2026-12-18 15:53:14', NULL, '2', '2026-01-12', NULL, '1', '2026-12-17 16:13:55', '2026-12-18 15:53:14', NULL);

DROP TABLE IF EXISTS `deal_stage_histories`;
CREATE TABLE `deal_stage_histories` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `deal_id` int(11) unsigned NOT NULL,
  `old_stage` varchar(60) DEFAULT NULL,
  `new_stage` varchar(60) NOT NULL,
  `changed_by` int(11) unsigned DEFAULT NULL,
  `notes` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `deal_stage_histories_changed_by_foreign` (`changed_by`),
  KEY `deal_id` (`deal_id`),
  CONSTRAINT `deal_stage_histories_changed_by_foreign` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `deal_stage_histories_deal_id_foreign` FOREIGN KEY (`deal_id`) REFERENCES `deals` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `deal_stage_histories` (`id`, `deal_id`, `old_stage`, `new_stage`, `changed_by`, `notes`, `created_at`) VALUES ('1', '1', 'New Inquiry', 'Deal Successful', '2', 'Initial pipeline stage recorded', '2026-10-15 10:00:00');
INSERT INTO `deal_stage_histories` (`id`, `deal_id`, `old_stage`, `new_stage`, `changed_by`, `notes`, `created_at`) VALUES ('2', '2', 'New Inquiry', 'Deal Successful', '2', 'Initial pipeline stage recorded', '2026-01-20 12:00:00');
INSERT INTO `deal_stage_histories` (`id`, `deal_id`, `old_stage`, `new_stage`, `changed_by`, `notes`, `created_at`) VALUES ('3', '3', 'New Inquiry', 'Deal Successful', '8', 'Initial pipeline stage recorded', '2026-02-01 14:00:00');
INSERT INTO `deal_stage_histories` (`id`, `deal_id`, `old_stage`, `new_stage`, `changed_by`, `notes`, `created_at`) VALUES ('4', '4', 'New Inquiry', 'Booking', '2', 'Initial pipeline stage recorded', '2026-12-10 15:00:00');

DROP TABLE IF EXISTS `deals`;
CREATE TABLE `deals` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `deal_code` varchar(30) NOT NULL,
  `opportunity_id` int(11) unsigned DEFAULT NULL,
  `lead_id` int(11) unsigned DEFAULT NULL,
  `customer_id` int(11) unsigned NOT NULL,
  `owner_id` int(11) unsigned DEFAULT NULL,
  `property_id` int(11) unsigned NOT NULL,
  `assigned_staff_id` int(11) unsigned DEFAULT NULL,
  `channel_partner_id` int(11) unsigned DEFAULT NULL,
  `deal_type` enum('Sale','Rent') NOT NULL DEFAULT 'Sale',
  `stage` varchar(60) NOT NULL DEFAULT 'New Inquiry',
  `deal_amount` decimal(14,2) NOT NULL DEFAULT 0.00,
  `booking_amount` decimal(14,2) NOT NULL DEFAULT 0.00,
  `security_deposit` decimal(14,2) NOT NULL DEFAULT 0.00,
  `brokerage_percent` decimal(5,2) NOT NULL DEFAULT 2.00,
  `commission_amount` decimal(14,2) NOT NULL DEFAULT 0.00,
  `partner_commission_amount` decimal(14,2) NOT NULL DEFAULT 0.00,
  `deal_date` date DEFAULT NULL,
  `closure_date` date DEFAULT NULL,
  `cancellation_reason` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_by` int(11) unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `deal_code` (`deal_code`),
  KEY `deals_opportunity_id_foreign` (`opportunity_id`),
  KEY `deals_lead_id_foreign` (`lead_id`),
  KEY `deals_customer_id_foreign` (`customer_id`),
  KEY `deals_owner_id_foreign` (`owner_id`),
  KEY `deals_property_id_foreign` (`property_id`),
  KEY `deals_assigned_staff_id_foreign` (`assigned_staff_id`),
  KEY `deals_channel_partner_id_foreign` (`channel_partner_id`),
  CONSTRAINT `deals_assigned_staff_id_foreign` FOREIGN KEY (`assigned_staff_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `deals_channel_partner_id_foreign` FOREIGN KEY (`channel_partner_id`) REFERENCES `channel_partners` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `deals_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `deals_lead_id_foreign` FOREIGN KEY (`lead_id`) REFERENCES `leads` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `deals_opportunity_id_foreign` FOREIGN KEY (`opportunity_id`) REFERENCES `opportunities` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `deals_owner_id_foreign` FOREIGN KEY (`owner_id`) REFERENCES `owners` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `deals_property_id_foreign` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `deals` (`id`, `deal_code`, `opportunity_id`, `lead_id`, `customer_id`, `owner_id`, `property_id`, `assigned_staff_id`, `channel_partner_id`, `deal_type`, `stage`, `deal_amount`, `booking_amount`, `security_deposit`, `brokerage_percent`, `commission_amount`, `partner_commission_amount`, `deal_date`, `closure_date`, `cancellation_reason`, `notes`, `created_by`, `created_at`, `updated_at`) VALUES ('1', 'DL-2026-001', '1', '1', '3', '1', '3', '2', '1', 'Sale', 'Deal Successful', '115000000.00', '5000000.00', '0.00', '2.00', '2300000.00', '1725000.00', '2026-10-15', '2026-10-28', NULL, 'Full sale deed registered at Worli Sub-Registrar.', '1', '2026-10-15 10:00:00', '2026-12-17 16:13:55');
INSERT INTO `deals` (`id`, `deal_code`, `opportunity_id`, `lead_id`, `customer_id`, `owner_id`, `property_id`, `assigned_staff_id`, `channel_partner_id`, `deal_type`, `stage`, `deal_amount`, `booking_amount`, `security_deposit`, `brokerage_percent`, `commission_amount`, `partner_commission_amount`, `deal_date`, `closure_date`, `cancellation_reason`, `notes`, `created_by`, `created_at`, `updated_at`) VALUES ('2', 'DL-2026-002', NULL, NULL, '2', '1', '2', '2', NULL, 'Rent', 'Deal Successful', '984000.00', '82000.00', '250000.00', '8.33', '82000.00', '0.00', '2026-01-20', '2026-01-25', NULL, '11-month residential lease closed.', '2', '2026-01-20 12:00:00', '2026-12-17 16:13:55');
INSERT INTO `deals` (`id`, `deal_code`, `opportunity_id`, `lead_id`, `customer_id`, `owner_id`, `property_id`, `assigned_staff_id`, `channel_partner_id`, `deal_type`, `stage`, `deal_amount`, `booking_amount`, `security_deposit`, `brokerage_percent`, `commission_amount`, `partner_commission_amount`, `deal_date`, `closure_date`, `cancellation_reason`, `notes`, `created_by`, `created_at`, `updated_at`) VALUES ('3', 'DL-2026-003', NULL, NULL, '4', '1', '4', '8', '1', 'Rent', 'Deal Successful', '2340000.00', '195000.00', '800000.00', '8.33', '195000.00', '97500.00', '2026-02-01', '2026-02-10', NULL, 'Corporate office lease for 36 months.', '8', '2026-02-01 14:00:00', '2026-12-17 16:13:55');
INSERT INTO `deals` (`id`, `deal_code`, `opportunity_id`, `lead_id`, `customer_id`, `owner_id`, `property_id`, `assigned_staff_id`, `channel_partner_id`, `deal_type`, `stage`, `deal_amount`, `booking_amount`, `security_deposit`, `brokerage_percent`, `commission_amount`, `partner_commission_amount`, `deal_date`, `closure_date`, `cancellation_reason`, `notes`, `created_by`, `created_at`, `updated_at`) VALUES ('4', 'DL-2026-004', '2', '2', '6', '2', '6', '2', '1', 'Sale', 'Booking', '42500000.00', '1500000.00', '0.00', '2.00', '850000.00', '637500.00', '2026-12-10', NULL, NULL, 'Token received; home loan processing in progress.', '2', '2026-12-10 15:00:00', '2026-12-17 16:13:55');

DROP TABLE IF EXISTS `departments`;
CREATE TABLE `departments` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(30) NOT NULL,
  `name` varchar(120) NOT NULL,
  `head_user_id` int(11) unsigned DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `departments` (`id`, `code`, `name`, `head_user_id`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('1', 'DEPT-SALES', 'Sales & Leasing', '1', 'Property sourcing, client advisory & deal closures', '1', '2026-12-17 21:19:43', '2026-12-17 21:19:43');
INSERT INTO `departments` (`id`, `code`, `name`, `head_user_id`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('2', 'DEPT-CALL', 'Telecalling & CRM', '1', 'Outbound lead qualification, callbacks & reminders', '1', '2026-12-17 21:19:43', '2026-12-17 21:19:43');
INSERT INTO `departments` (`id`, `code`, `name`, `head_user_id`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('3', 'DEPT-OPS', 'Operations & Compliance', '4', 'KYC verification, agreements, inspections & handover', '1', '2026-12-17 21:19:43', '2026-12-17 21:19:43');
INSERT INTO `departments` (`id`, `code`, `name`, `head_user_id`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('4', 'DEPT-FIN', 'Finance & Billing', '1', 'Invoices, GST tax billing, payments & partner payouts', '1', '2026-12-17 21:19:43', '2026-12-17 21:19:43');
INSERT INTO `departments` (`id`, `code`, `name`, `head_user_id`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('5', 'DEPT-CP', 'Channel Partner Network', '1', 'External broker referrals & commission settlements', '1', '2026-12-17 21:19:43', '2026-12-17 21:19:43');

DROP TABLE IF EXISTS `document_types`;
CREATE TABLE `document_types` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `code` varchar(40) NOT NULL,
  `category` varchar(60) NOT NULL,
  `is_mandatory` tinyint(1) NOT NULL DEFAULT 0,
  `has_expiry` tinyint(1) NOT NULL DEFAULT 0,
  `description` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `document_types` (`id`, `name`, `code`, `category`, `is_mandatory`, `has_expiry`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('1', 'PAN Card', 'DOC-PAN', 'KYC Documents', '1', '0', NULL, '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `document_types` (`id`, `name`, `code`, `category`, `is_mandatory`, `has_expiry`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('2', 'Aadhaar Card (Masked)', 'DOC-AADHAAR', 'KYC Documents', '1', '0', NULL, '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `document_types` (`id`, `name`, `code`, `category`, `is_mandatory`, `has_expiry`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('3', 'Registered Sale Deed / Index II', 'DOC-DEED', 'Ownership Documents', '1', '0', NULL, '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `document_types` (`id`, `name`, `code`, `category`, `is_mandatory`, `has_expiry`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('4', 'Leave & License / Rent Agreement', 'DOC-RENT', 'Rent Agreements', '1', '1', NULL, '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `document_types` (`id`, `name`, `code`, `category`, `is_mandatory`, `has_expiry`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('5', 'Society Share Certificate / NOC', 'DOC-SOC', 'Property Documents', '0', '0', NULL, '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `document_types` (`id`, `name`, `code`, `category`, `is_mandatory`, `has_expiry`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('6', 'Electricity Bill', 'DOC-ELEC', 'Electricity Bills', '0', '0', NULL, '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `document_types` (`id`, `name`, `code`, `category`, `is_mandatory`, `has_expiry`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('7', 'GST Registration Certificate', 'DOC-GST', 'Tax Documents', '0', '0', NULL, '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');

DROP TABLE IF EXISTS `document_versions`;
CREATE TABLE `document_versions` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `document_category` varchar(50) NOT NULL,
  `document_id` int(11) unsigned NOT NULL,
  `version_number` int(5) NOT NULL DEFAULT 1,
  `file_path` varchar(255) NOT NULL,
  `uploaded_by` int(11) unsigned DEFAULT NULL,
  `change_note` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `document_category_document_id` (`document_category`,`document_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `expense_categories`;
CREATE TABLE `expense_categories` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(80) NOT NULL,
  `code` varchar(30) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `expense_categories` (`id`, `name`, `code`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('1', 'Property Maintenance & Repairs', 'EXP-MAINT', NULL, '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `expense_categories` (`id`, `name`, `code`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('2', 'Society & Municipal Charges', 'EXP-SOC', NULL, '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `expense_categories` (`id`, `name`, `code`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('3', 'Legal, Stamp Duty & Registration', 'EXP-LEGAL', NULL, '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `expense_categories` (`id`, `name`, `code`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('4', 'Marketing & Lead Generation', 'EXP-MKT', NULL, '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `expense_categories` (`id`, `name`, `code`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('5', 'Office & Operations Overhead', 'EXP-OPS', NULL, '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');

DROP TABLE IF EXISTS `expenses`;
CREATE TABLE `expenses` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `expense_code` varchar(30) NOT NULL,
  `expense_category_id` int(11) unsigned DEFAULT NULL,
  `property_id` int(11) unsigned DEFAULT NULL,
  `customer_id` int(11) unsigned DEFAULT NULL,
  `title` varchar(160) NOT NULL,
  `description` text DEFAULT NULL,
  `amount` decimal(14,2) NOT NULL DEFAULT 0.00,
  `expense_date` date NOT NULL,
  `vendor_name` varchar(120) DEFAULT NULL,
  `vendor_mobile` varchar(25) DEFAULT NULL,
  `bill_file_path` varchar(255) DEFAULT NULL,
  `payment_status` enum('Paid','Pending') NOT NULL DEFAULT 'Paid',
  `approval_status` enum('Pending','Approved','Rejected') NOT NULL DEFAULT 'Pending',
  `approved_by` int(11) unsigned DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `approval_notes` varchar(255) DEFAULT NULL,
  `created_by` int(11) unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `expense_code` (`expense_code`),
  KEY `expenses_expense_category_id_foreign` (`expense_category_id`),
  KEY `expenses_property_id_foreign` (`property_id`),
  KEY `expenses_customer_id_foreign` (`customer_id`),
  CONSTRAINT `expenses_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `expenses_expense_category_id_foreign` FOREIGN KEY (`expense_category_id`) REFERENCES `expense_categories` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `expenses_property_id_foreign` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `expenses` (`id`, `expense_code`, `expense_category_id`, `property_id`, `customer_id`, `title`, `description`, `amount`, `expense_date`, `vendor_name`, `vendor_mobile`, `bill_file_path`, `payment_status`, `approval_status`, `approved_by`, `approved_at`, `approval_notes`, `created_by`, `created_at`, `updated_at`) VALUES ('1', 'EXP-2026-001', '1', '8', '1', 'HVAC Duct Servicing & Chiller Repair', 'Preventive HVAC duct overhaul for Powai Boutique Office', '42500.00', '2026-12-06', 'CoolAir HVAC Engineers', '9820881100', NULL, 'Paid', 'Approved', '1', '2026-12-17 16:13:55', NULL, '4', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `expenses` (`id`, `expense_code`, `expense_category_id`, `property_id`, `customer_id`, `title`, `description`, `amount`, `expense_date`, `vendor_name`, `vendor_mobile`, `bill_file_path`, `payment_status`, `approval_status`, `approved_by`, `approved_at`, `approval_notes`, `created_by`, `created_at`, `updated_at`) VALUES ('2', 'EXP-2026-002', '2', '1', '1', 'Quarterly Society Maintenance - Pali Hill', 'Q4 Society & sinking fund charges', '37500.00', '2026-11-18', 'Oberoi Bayview CHS', '9820882200', NULL, 'Paid', 'Approved', '1', '2026-12-17 16:13:55', NULL, '4', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `expenses` (`id`, `expense_code`, `expense_category_id`, `property_id`, `customer_id`, `title`, `description`, `amount`, `expense_date`, `vendor_name`, `vendor_mobile`, `bill_file_path`, `payment_status`, `approval_status`, `approved_by`, `approved_at`, `approval_notes`, `created_by`, `created_at`, `updated_at`) VALUES ('3', 'EXP-2026-003', '4', NULL, NULL, 'Digital Property Showcase Campaign - Dec', 'Meta & Google Ads for South Mumbai luxury listings', '65000.00', '2026-12-08', 'PixelCraft Media LLP', '9820883300', NULL, 'Pending', 'Pending', NULL, NULL, NULL, '2', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `expenses` (`id`, `expense_code`, `expense_category_id`, `property_id`, `customer_id`, `title`, `description`, `amount`, `expense_date`, `vendor_name`, `vendor_mobile`, `bill_file_path`, `payment_status`, `approval_status`, `approved_by`, `approved_at`, `approval_notes`, `created_by`, `created_at`, `updated_at`) VALUES ('4', 'EXP-2026-004', '3', '3', '3', 'Legal Drafting & Document Registration Logistics', 'Sale Deed vetting and sub-registrar facilitation', '28000.00', '2026-10-27', 'Desai & Associates Legal', '9820884400', NULL, 'Paid', 'Approved', '1', '2026-12-17 16:13:55', NULL, '4', '2026-12-17 16:13:55', '2026-12-17 16:13:55');

DROP TABLE IF EXISTS `followups`;
CREATE TABLE `followups` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `lead_id` int(11) unsigned NOT NULL,
  `inquiry_id` int(11) unsigned DEFAULT NULL,
  `user_id` int(11) unsigned NOT NULL,
  `followup_type` enum('Call','WhatsApp','Email','SMS','Meeting','Site Visit') NOT NULL DEFAULT 'Call',
  `scheduled_at` datetime NOT NULL,
  `completed_at` datetime DEFAULT NULL,
  `status` enum('Pending','Completed','Missed','Rescheduled') NOT NULL DEFAULT 'Pending',
  `outcome` varchar(100) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `next_followup_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `followups_lead_id_foreign` (`lead_id`),
  KEY `followups_user_id_foreign` (`user_id`),
  CONSTRAINT `followups_lead_id_foreign` FOREIGN KEY (`lead_id`) REFERENCES `leads` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `followups_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `followups` (`id`, `lead_id`, `inquiry_id`, `user_id`, `followup_type`, `scheduled_at`, `completed_at`, `status`, `outcome`, `notes`, `next_followup_at`, `created_at`, `updated_at`) VALUES ('1', '2', NULL, '2', 'Meeting', '2026-12-18 11:30:00', NULL, 'Pending', NULL, 'Finalize token cheque and loan sanction letter', NULL, '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `followups` (`id`, `lead_id`, `inquiry_id`, `user_id`, `followup_type`, `scheduled_at`, `completed_at`, `status`, `outcome`, `notes`, `next_followup_at`, `created_at`, `updated_at`) VALUES ('2', '3', NULL, '3', 'Call', '2026-12-17 16:00:00', NULL, 'Pending', NULL, 'Confirm Saturday 4 PM site visit with owner consent', NULL, '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `followups` (`id`, `lead_id`, `inquiry_id`, `user_id`, `followup_type`, `scheduled_at`, `completed_at`, `status`, `outcome`, `notes`, `next_followup_at`, `created_at`, `updated_at`) VALUES ('3', '6', NULL, '3', 'WhatsApp', '2026-12-17 17:30:00', NULL, 'Pending', NULL, 'Share floor plan and consent confirmation link', NULL, '2026-12-17 16:13:55', '2026-12-17 16:13:55');

DROP TABLE IF EXISTS `industry_types`;
CREATE TABLE `industry_types` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `industry_types` (`id`, `name`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('1', 'Information Technology & SaaS', 'Tech executives and corporates', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `industry_types` (`id`, `name`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('2', 'Banking & Financial Services', 'BFSI firms and wealth advisors', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `industry_types` (`id`, `name`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('3', 'Healthcare & Pharma', 'Doctors, clinics and pharma firms', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `industry_types` (`id`, `name`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('4', 'Retail & E-Commerce', 'Showroom and retail tenants', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `industry_types` (`id`, `name`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('5', 'Individual / HNI Family', 'Private residential buyers & investors', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');

DROP TABLE IF EXISTS `inquiries`;
CREATE TABLE `inquiries` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `inquiry_code` varchar(30) NOT NULL,
  `lead_id` int(11) unsigned NOT NULL,
  `customer_id` int(11) unsigned DEFAULT NULL,
  `property_id` int(11) unsigned DEFAULT NULL,
  `service_type_id` int(11) unsigned DEFAULT NULL,
  `stage_id` int(11) unsigned DEFAULT NULL,
  `assigned_staff_id` int(11) unsigned DEFAULT NULL,
  `assigned_telecaller_id` int(11) unsigned DEFAULT NULL,
  `channel_partner_id` int(11) unsigned DEFAULT NULL,
  `budget` decimal(14,2) NOT NULL DEFAULT 0.00,
  `preferred_location` varchar(150) DEFAULT NULL,
  `requirement_notes` text DEFAULT NULL,
  `consent_confirmed` tinyint(1) NOT NULL DEFAULT 0,
  `status` enum('Open','Qualified','Opportunity','Closed Won','Closed Lost','On Hold') NOT NULL DEFAULT 'Open',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `inquiry_code` (`inquiry_code`),
  KEY `inquiries_lead_id_foreign` (`lead_id`),
  KEY `inquiries_customer_id_foreign` (`customer_id`),
  KEY `inquiries_property_id_foreign` (`property_id`),
  KEY `inquiries_stage_id_foreign` (`stage_id`),
  CONSTRAINT `inquiries_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `inquiries_lead_id_foreign` FOREIGN KEY (`lead_id`) REFERENCES `leads` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `inquiries_property_id_foreign` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `inquiries_stage_id_foreign` FOREIGN KEY (`stage_id`) REFERENCES `inquiry_stages` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `inquiries` (`id`, `inquiry_code`, `lead_id`, `customer_id`, `property_id`, `service_type_id`, `stage_id`, `assigned_staff_id`, `assigned_telecaller_id`, `channel_partner_id`, `budget`, `preferred_location`, `requirement_notes`, `consent_confirmed`, `status`, `created_at`, `updated_at`) VALUES ('1', 'INQ-2026-001', '1', '3', '3', '1', '7', '2', '3', '1', '115000000.00', 'Worli Sea Face', '4 BHK sea-facing unit on higher floor', '1', 'Closed Won', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `inquiries` (`id`, `inquiry_code`, `lead_id`, `customer_id`, `property_id`, `service_type_id`, `stage_id`, `assigned_staff_id`, `assigned_telecaller_id`, `channel_partner_id`, `budget`, `preferred_location`, `requirement_notes`, `consent_confirmed`, `status`, `created_at`, `updated_at`) VALUES ('2', 'INQ-2026-002', '2', '6', '6', '1', '6', '2', '3', '1', '42500000.00', 'Lokhandwala, Andheri West', '3 BHK ready possession for family', '1', 'Opportunity', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `inquiries` (`id`, `inquiry_code`, `lead_id`, `customer_id`, `property_id`, `service_type_id`, `stage_id`, `assigned_staff_id`, `assigned_telecaller_id`, `channel_partner_id`, `budget`, `preferred_location`, `requirement_notes`, `consent_confirmed`, `status`, `created_at`, `updated_at`) VALUES ('3', 'INQ-2026-003', '3', NULL, '1', '1', '4', '2', '3', NULL, '68500000.00', 'Pali Hill, Bandra West', 'Looking for sea view 3 BHK', '0', 'Open', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `inquiries` (`id`, `inquiry_code`, `lead_id`, `customer_id`, `property_id`, `service_type_id`, `stage_id`, `assigned_staff_id`, `assigned_telecaller_id`, `channel_partner_id`, `budget`, `preferred_location`, `requirement_notes`, `consent_confirmed`, `status`, `created_at`, `updated_at`) VALUES ('4', 'INQ-2026-004', '4', NULL, '5', '3', '5', '9', '3', '2', '145000.00', 'Baner High Street, Pune', 'Ground floor showroom lease', '1', 'Qualified', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `inquiries` (`id`, `inquiry_code`, `lead_id`, `customer_id`, `property_id`, `service_type_id`, `stage_id`, `assigned_staff_id`, `assigned_telecaller_id`, `channel_partner_id`, `budget`, `preferred_location`, `requirement_notes`, `consent_confirmed`, `status`, `created_at`, `updated_at`) VALUES ('8', 'INQ-2026-005', '11', NULL, '1', '1', '1', '9', '3', '1', '0.00', NULL, 'Interested in verification check', '0', 'Open', '2026-12-18 16:40:50', '2026-12-18 16:40:50');

DROP TABLE IF EXISTS `inquiry_stages`;
CREATE TABLE `inquiry_stages` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(80) NOT NULL,
  `slug` varchar(60) NOT NULL,
  `color` varchar(30) NOT NULL DEFAULT 'primary',
  `sort_order` int(5) NOT NULL DEFAULT 1,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `is_terminal` tinyint(1) NOT NULL DEFAULT 0,
  `requires_consent` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `inquiry_stages` (`id`, `name`, `slug`, `color`, `sort_order`, `is_default`, `is_terminal`, `requires_consent`, `is_active`, `created_at`, `updated_at`) VALUES ('1', 'New Lead', 'new-lead', 'secondary', '1', '1', '0', '0', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `inquiry_stages` (`id`, `name`, `slug`, `color`, `sort_order`, `is_default`, `is_terminal`, `requires_consent`, `is_active`, `created_at`, `updated_at`) VALUES ('2', 'Contacted', 'contacted', 'info', '2', '0', '0', '0', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `inquiry_stages` (`id`, `name`, `slug`, `color`, `sort_order`, `is_default`, `is_terminal`, `requires_consent`, `is_active`, `created_at`, `updated_at`) VALUES ('3', 'Interested', 'interested', 'primary', '3', '0', '0', '0', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `inquiry_stages` (`id`, `name`, `slug`, `color`, `sort_order`, `is_default`, `is_terminal`, `requires_consent`, `is_active`, `created_at`, `updated_at`) VALUES ('4', 'Site Visit Scheduled', 'site-visit-scheduled', 'warning', '4', '0', '0', '0', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `inquiry_stages` (`id`, `name`, `slug`, `color`, `sort_order`, `is_default`, `is_terminal`, `requires_consent`, `is_active`, `created_at`, `updated_at`) VALUES ('5', 'Negotiation', 'negotiation', 'indigo', '5', '0', '0', '0', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `inquiry_stages` (`id`, `name`, `slug`, `color`, `sort_order`, `is_default`, `is_terminal`, `requires_consent`, `is_active`, `created_at`, `updated_at`) VALUES ('6', 'Opportunity', 'opportunity', 'purple', '6', '0', '0', '1', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `inquiry_stages` (`id`, `name`, `slug`, `color`, `sort_order`, `is_default`, `is_terminal`, `requires_consent`, `is_active`, `created_at`, `updated_at`) VALUES ('7', 'Deal Successful', 'deal-successful', 'success', '7', '0', '1', '1', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `inquiry_stages` (`id`, `name`, `slug`, `color`, `sort_order`, `is_default`, `is_terminal`, `requires_consent`, `is_active`, `created_at`, `updated_at`) VALUES ('8', 'On Hold', 'on-hold', 'dark', '8', '0', '0', '0', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `inquiry_stages` (`id`, `name`, `slug`, `color`, `sort_order`, `is_default`, `is_terminal`, `requires_consent`, `is_active`, `created_at`, `updated_at`) VALUES ('9', 'Unsuccessful', 'unsuccessful', 'danger', '9', '0', '1', '0', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');

DROP TABLE IF EXISTS `invoice_items`;
CREATE TABLE `invoice_items` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `invoice_id` int(11) unsigned NOT NULL,
  `description` varchar(255) NOT NULL,
  `hsn_sac` varchar(30) DEFAULT NULL,
  `quantity` decimal(10,2) NOT NULL DEFAULT 1.00,
  `unit_price` decimal(14,2) NOT NULL DEFAULT 0.00,
  `discount` decimal(14,2) NOT NULL DEFAULT 0.00,
  `tax_percent` decimal(5,2) NOT NULL DEFAULT 0.00,
  `tax_amount` decimal(14,2) NOT NULL DEFAULT 0.00,
  `line_total` decimal(14,2) NOT NULL DEFAULT 0.00,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `invoice_items_invoice_id_foreign` (`invoice_id`),
  CONSTRAINT `invoice_items_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `invoice_items` (`id`, `invoice_id`, `description`, `hsn_sac`, `quantity`, `unit_price`, `discount`, `tax_percent`, `tax_amount`, `line_total`, `created_at`) VALUES ('1', '1', 'Property Sale Brokerage Advisory (2% on Rs. 11.50 Cr)', '997222', '1.00', '2300000.00', '0.00', '18.00', '414000.00', '2714000.00', '2026-12-17 16:13:55');
INSERT INTO `invoice_items` (`id`, `invoice_id`, `description`, `hsn_sac`, `quantity`, `unit_price`, `discount`, `tax_percent`, `tax_amount`, `line_total`, `created_at`) VALUES ('2', '2', 'Residential Monthly Rent - Nov 2026 (Powai 904)', '997211', '1.00', '82000.00', '0.00', '0.00', '0.00', '82000.00', '2026-12-17 16:13:55');
INSERT INTO `invoice_items` (`id`, `invoice_id`, `description`, `hsn_sac`, `quantity`, `unit_price`, `discount`, `tax_percent`, `tax_amount`, `line_total`, `created_at`) VALUES ('3', '3', 'Residential Monthly Rent - Dec 2026 (Powai 904)', '997211', '1.00', '82000.00', '0.00', '0.00', '0.00', '82000.00', '2026-12-17 16:13:55');
INSERT INTO `invoice_items` (`id`, `invoice_id`, `description`, `hsn_sac`, `quantity`, `unit_price`, `discount`, `tax_percent`, `tax_amount`, `line_total`, `created_at`) VALUES ('4', '4', 'Commercial Office Lease - Dec 2026 (Vashi 801)', '997212', '1.00', '195000.00', '0.00', '18.00', '35100.00', '230100.00', '2026-12-17 16:13:55');
INSERT INTO `invoice_items` (`id`, `invoice_id`, `description`, `hsn_sac`, `quantity`, `unit_price`, `discount`, `tax_percent`, `tax_amount`, `line_total`, `created_at`) VALUES ('5', '5', 'Booking Stage Advisory & Documentation Fee', '997222', '1.00', '425000.00', '25000.00', '18.00', '72000.00', '472000.00', '2026-12-17 16:13:55');

DROP TABLE IF EXISTS `invoices`;
CREATE TABLE `invoices` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `invoice_number` varchar(45) NOT NULL,
  `financial_year` varchar(15) NOT NULL,
  `category` enum('Rental Invoice','Property Sale Invoice','Maintenance Invoice','Expense Invoice','Service Invoice','Other Charges') NOT NULL DEFAULT 'Rental Invoice',
  `deal_id` int(11) unsigned DEFAULT NULL,
  `agreement_id` int(11) unsigned DEFAULT NULL,
  `property_id` int(11) unsigned DEFAULT NULL,
  `customer_id` int(11) unsigned NOT NULL,
  `owner_id` int(11) unsigned DEFAULT NULL,
  `tenant_id` int(11) unsigned DEFAULT NULL,
  `issue_date` date NOT NULL,
  `due_date` date NOT NULL,
  `subtotal` decimal(14,2) NOT NULL DEFAULT 0.00,
  `discount_amount` decimal(14,2) NOT NULL DEFAULT 0.00,
  `tax_id` int(11) unsigned DEFAULT NULL,
  `tax_percent` decimal(5,2) NOT NULL DEFAULT 0.00,
  `tax_amount` decimal(14,2) NOT NULL DEFAULT 0.00,
  `late_fee_amount` decimal(14,2) NOT NULL DEFAULT 0.00,
  `total_amount` decimal(14,2) NOT NULL DEFAULT 0.00,
  `paid_amount` decimal(14,2) NOT NULL DEFAULT 0.00,
  `balance_amount` decimal(14,2) NOT NULL DEFAULT 0.00,
  `status` enum('Paid','Partially Paid','Pending','Overdue','Cancelled','Refunded') NOT NULL DEFAULT 'Pending',
  `cancelled_by` int(11) unsigned DEFAULT NULL,
  `cancelled_at` datetime DEFAULT NULL,
  `cancellation_reason` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_by` int(11) unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `invoice_number` (`invoice_number`),
  KEY `invoices_deal_id_foreign` (`deal_id`),
  KEY `invoices_agreement_id_foreign` (`agreement_id`),
  KEY `invoices_property_id_foreign` (`property_id`),
  KEY `invoices_customer_id_foreign` (`customer_id`),
  KEY `invoices_tax_id_foreign` (`tax_id`),
  KEY `status_due_date` (`status`,`due_date`),
  CONSTRAINT `invoices_agreement_id_foreign` FOREIGN KEY (`agreement_id`) REFERENCES `agreements` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `invoices_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `invoices_deal_id_foreign` FOREIGN KEY (`deal_id`) REFERENCES `deals` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `invoices_property_id_foreign` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `invoices_tax_id_foreign` FOREIGN KEY (`tax_id`) REFERENCES `taxes` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `invoices` (`id`, `invoice_number`, `financial_year`, `category`, `deal_id`, `agreement_id`, `property_id`, `customer_id`, `owner_id`, `tenant_id`, `issue_date`, `due_date`, `subtotal`, `discount_amount`, `tax_id`, `tax_percent`, `tax_amount`, `late_fee_amount`, `total_amount`, `paid_amount`, `balance_amount`, `status`, `cancelled_by`, `cancelled_at`, `cancellation_reason`, `notes`, `created_by`, `created_at`, `updated_at`) VALUES ('1', 'BR/26-27/0001', '2026-27', 'Property Sale Invoice', '1', '3', '3', '3', '1', NULL, '2026-10-28', '2026-11-10', '2300000.00', '0.00', '1', '18.00', '414000.00', '0.00', '2714000.00', '2714000.00', '0.00', 'Paid', NULL, NULL, NULL, '2% Advisory Brokerage on Worli 4 BHK Sale', '4', '2026-10-28 11:00:00', '2026-12-17 16:13:55');
INSERT INTO `invoices` (`id`, `invoice_number`, `financial_year`, `category`, `deal_id`, `agreement_id`, `property_id`, `customer_id`, `owner_id`, `tenant_id`, `issue_date`, `due_date`, `subtotal`, `discount_amount`, `tax_id`, `tax_percent`, `tax_amount`, `late_fee_amount`, `total_amount`, `paid_amount`, `balance_amount`, `status`, `cancelled_by`, `cancelled_at`, `cancellation_reason`, `notes`, `created_by`, `created_at`, `updated_at`) VALUES ('2', 'BR/26-27/0002', '2026-27', 'Rental Invoice', '2', '1', '2', '2', '1', '1', '2026-11-01', '2026-11-05', '82000.00', '0.00', '3', '0.00', '0.00', '0.00', '82000.00', '82000.00', '0.00', 'Paid', NULL, NULL, NULL, 'Monthly Rent - November 2026 (Flat 904 Powai)', '4', '2026-11-01 09:00:00', '2026-12-17 16:13:55');
INSERT INTO `invoices` (`id`, `invoice_number`, `financial_year`, `category`, `deal_id`, `agreement_id`, `property_id`, `customer_id`, `owner_id`, `tenant_id`, `issue_date`, `due_date`, `subtotal`, `discount_amount`, `tax_id`, `tax_percent`, `tax_amount`, `late_fee_amount`, `total_amount`, `paid_amount`, `balance_amount`, `status`, `cancelled_by`, `cancelled_at`, `cancellation_reason`, `notes`, `created_by`, `created_at`, `updated_at`) VALUES ('3', 'BR/26-27/0003', '2026-27', 'Rental Invoice', '2', '1', '2', '2', '1', '1', '2026-12-01', '2026-12-10', '82000.00', '0.00', '3', '0.00', '0.00', '1500.00', '83500.00', '40000.00', '43500.00', 'Partially Paid', NULL, NULL, NULL, 'Monthly Rent - December 2026 (Partial payment received)', '4', '2026-12-01 09:00:00', '2026-12-17 16:13:55');
INSERT INTO `invoices` (`id`, `invoice_number`, `financial_year`, `category`, `deal_id`, `agreement_id`, `property_id`, `customer_id`, `owner_id`, `tenant_id`, `issue_date`, `due_date`, `subtotal`, `discount_amount`, `tax_id`, `tax_percent`, `tax_amount`, `late_fee_amount`, `total_amount`, `paid_amount`, `balance_amount`, `status`, `cancelled_by`, `cancelled_at`, `cancellation_reason`, `notes`, `created_by`, `created_at`, `updated_at`) VALUES ('4', 'BR/26-27/0004', '2026-27', 'Rental Invoice', '3', '2', '4', '4', '1', '2', '2026-12-01', '2026-12-05', '195000.00', '0.00', '1', '18.00', '35100.00', '0.00', '230100.00', '0.00', '230100.00', 'Overdue', NULL, NULL, NULL, 'Commercial Lease Rent + GST - December 2026', '4', '2026-12-01 09:30:00', '2026-12-17 16:13:55');
INSERT INTO `invoices` (`id`, `invoice_number`, `financial_year`, `category`, `deal_id`, `agreement_id`, `property_id`, `customer_id`, `owner_id`, `tenant_id`, `issue_date`, `due_date`, `subtotal`, `discount_amount`, `tax_id`, `tax_percent`, `tax_amount`, `late_fee_amount`, `total_amount`, `paid_amount`, `balance_amount`, `status`, `cancelled_by`, `cancelled_at`, `cancellation_reason`, `notes`, `created_by`, `created_at`, `updated_at`) VALUES ('5', 'BR/26-27/0005', '2026-27', 'Service Invoice', '4', NULL, '6', '6', '2', NULL, '2026-12-12', '2026-12-26', '425000.00', '25000.00', '1', '18.00', '72000.00', '0.00', '472000.00', '200000.00', '272000.00', 'Partially Paid', NULL, NULL, NULL, 'Booking Stage Advisory Fee (50% advance)', '4', '2026-12-12 14:00:00', '2026-12-17 16:13:55');

DROP TABLE IF EXISTS `kyc_documents`;
CREATE TABLE `kyc_documents` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `entity_type` enum('customer','channel_partner','owner','tenant','staff') NOT NULL DEFAULT 'customer',
  `entity_id` int(11) unsigned NOT NULL,
  `document_type_id` int(11) unsigned DEFAULT NULL,
  `document_number` varchar(80) DEFAULT NULL,
  `file_name` varchar(180) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `verification_status` enum('Pending','Verified','Rejected') NOT NULL DEFAULT 'Pending',
  `remarks` text DEFAULT NULL,
  `verified_by` int(11) unsigned DEFAULT NULL,
  `verified_at` datetime DEFAULT NULL,
  `rejection_reason` varchar(255) DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `uploaded_by` int(11) unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `kyc_documents_document_type_id_foreign` (`document_type_id`),
  KEY `entity_type_entity_id` (`entity_type`,`entity_id`),
  CONSTRAINT `kyc_documents_document_type_id_foreign` FOREIGN KEY (`document_type_id`) REFERENCES `document_types` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `lead_sources`;
CREATE TABLE `lead_sources` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(80) NOT NULL,
  `code` varchar(30) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `lead_sources` (`id`, `name`, `code`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('1', 'Website', 'WEB', NULL, '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `lead_sources` (`id`, `name`, `code`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('2', 'Email Marketing', 'EMAIL', NULL, '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `lead_sources` (`id`, `name`, `code`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('3', 'SMS Marketing', 'SMS', NULL, '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `lead_sources` (`id`, `name`, `code`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('4', 'WhatsApp', 'WA', NULL, '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `lead_sources` (`id`, `name`, `code`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('5', 'Phone Calls', 'CALL', NULL, '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `lead_sources` (`id`, `name`, `code`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('6', 'BNI', 'BNI', NULL, '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `lead_sources` (`id`, `name`, `code`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('7', 'Channel Partners', 'CP', NULL, '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `lead_sources` (`id`, `name`, `code`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('8', 'Walk-in', 'WALKIN', NULL, '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `lead_sources` (`id`, `name`, `code`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('9', 'Other Sources', 'OTHER', NULL, '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');

DROP TABLE IF EXISTS `lead_types`;
CREATE TABLE `lead_types` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(80) NOT NULL,
  `code` varchar(30) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `lead_types` (`id`, `name`, `code`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('1', 'End User / Self Use', 'ENDUSER', NULL, '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `lead_types` (`id`, `name`, `code`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('2', 'Investor / Portfolio', 'INVESTOR', NULL, '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `lead_types` (`id`, `name`, `code`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('3', 'Corporate Leasing', 'CORP', NULL, '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `lead_types` (`id`, `name`, `code`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('4', 'NRI Inquiry', 'NRI', NULL, '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');

DROP TABLE IF EXISTS `leads`;
CREATE TABLE `leads` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `lead_code` varchar(30) NOT NULL,
  `customer_id` int(11) unsigned DEFAULT NULL,
  `customer_name` varchar(140) NOT NULL,
  `mobile` varchar(25) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `lead_source_id` int(11) unsigned DEFAULT NULL,
  `lead_type_id` int(11) unsigned DEFAULT NULL,
  `service_type_id` int(11) unsigned DEFAULT NULL,
  `property_type_id` int(11) unsigned DEFAULT NULL,
  `preferred_zone_id` int(11) unsigned DEFAULT NULL,
  `preferred_location_id` int(11) unsigned DEFAULT NULL,
  `preferred_property_id` int(11) unsigned DEFAULT NULL,
  `budget_min` decimal(14,2) NOT NULL DEFAULT 0.00,
  `budget_max` decimal(14,2) NOT NULL DEFAULT 0.00,
  `priority` enum('Hot','Warm','Cold') NOT NULL DEFAULT 'Warm',
  `stage_id` int(11) unsigned DEFAULT NULL,
  `assigned_staff_id` int(11) unsigned DEFAULT NULL,
  `assigned_telecaller_id` int(11) unsigned DEFAULT NULL,
  `channel_partner_id` int(11) unsigned DEFAULT NULL,
  `next_followup_at` datetime DEFAULT NULL,
  `consent_token` varchar(64) DEFAULT NULL,
  `consent_status` enum('Pending','Confirmed','Declined') NOT NULL DEFAULT 'Pending',
  `consent_responded_at` datetime DEFAULT NULL,
  `consent_ip` varchar(45) DEFAULT NULL,
  `consent_channel` varchar(30) DEFAULT NULL,
  `is_duplicate_flagged` tinyint(1) NOT NULL DEFAULT 0,
  `duplicate_of_lead_id` int(11) unsigned DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `status` enum('Active','Converted','Lost','On Hold') NOT NULL DEFAULT 'Active',
  `created_by` int(11) unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `lead_code` (`lead_code`),
  UNIQUE KEY `consent_token` (`consent_token`),
  KEY `leads_customer_id_foreign` (`customer_id`),
  KEY `leads_lead_source_id_foreign` (`lead_source_id`),
  KEY `leads_lead_type_id_foreign` (`lead_type_id`),
  KEY `leads_service_type_id_foreign` (`service_type_id`),
  KEY `leads_property_type_id_foreign` (`property_type_id`),
  KEY `leads_preferred_zone_id_foreign` (`preferred_zone_id`),
  KEY `leads_preferred_location_id_foreign` (`preferred_location_id`),
  KEY `leads_preferred_property_id_foreign` (`preferred_property_id`),
  KEY `leads_stage_id_foreign` (`stage_id`),
  KEY `leads_assigned_staff_id_foreign` (`assigned_staff_id`),
  KEY `leads_assigned_telecaller_id_foreign` (`assigned_telecaller_id`),
  KEY `leads_channel_partner_id_foreign` (`channel_partner_id`),
  KEY `mobile` (`mobile`),
  KEY `email` (`email`),
  CONSTRAINT `leads_assigned_staff_id_foreign` FOREIGN KEY (`assigned_staff_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `leads_assigned_telecaller_id_foreign` FOREIGN KEY (`assigned_telecaller_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `leads_channel_partner_id_foreign` FOREIGN KEY (`channel_partner_id`) REFERENCES `channel_partners` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `leads_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `leads_lead_source_id_foreign` FOREIGN KEY (`lead_source_id`) REFERENCES `lead_sources` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `leads_lead_type_id_foreign` FOREIGN KEY (`lead_type_id`) REFERENCES `lead_types` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `leads_preferred_location_id_foreign` FOREIGN KEY (`preferred_location_id`) REFERENCES `locations` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `leads_preferred_property_id_foreign` FOREIGN KEY (`preferred_property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `leads_preferred_zone_id_foreign` FOREIGN KEY (`preferred_zone_id`) REFERENCES `zones` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `leads_property_type_id_foreign` FOREIGN KEY (`property_type_id`) REFERENCES `property_types` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `leads_service_type_id_foreign` FOREIGN KEY (`service_type_id`) REFERENCES `service_types` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `leads_stage_id_foreign` FOREIGN KEY (`stage_id`) REFERENCES `inquiry_stages` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `leads` (`id`, `lead_code`, `customer_id`, `customer_name`, `mobile`, `email`, `lead_source_id`, `lead_type_id`, `service_type_id`, `property_type_id`, `preferred_zone_id`, `preferred_location_id`, `preferred_property_id`, `budget_min`, `budget_max`, `priority`, `stage_id`, `assigned_staff_id`, `assigned_telecaller_id`, `channel_partner_id`, `next_followup_at`, `consent_token`, `consent_status`, `consent_responded_at`, `consent_ip`, `consent_channel`, `is_duplicate_flagged`, `duplicate_of_lead_id`, `remarks`, `status`, `created_by`, `created_at`, `updated_at`) VALUES ('1', 'LD-2026-001', '3', 'Kunal Singhania', '9820554411', 'kunal.singhania@example.com', '7', '2', '1', '1', '2', '4', '3', '100000000.00', '125000000.00', 'Hot', '7', '2', '3', '1', '2026-12-26 11:30:00', 'consent-ld-001', 'Confirmed', '2026-12-17 16:13:55', NULL, 'WhatsApp', '0', NULL, NULL, 'Converted', '1', '2026-10-05 11:00:00', '2026-12-18 16:14:38');
INSERT INTO `leads` (`id`, `lead_code`, `customer_id`, `customer_name`, `mobile`, `email`, `lead_source_id`, `lead_type_id`, `service_type_id`, `property_type_id`, `preferred_zone_id`, `preferred_location_id`, `preferred_property_id`, `budget_min`, `budget_max`, `priority`, `stage_id`, `assigned_staff_id`, `assigned_telecaller_id`, `channel_partner_id`, `next_followup_at`, `consent_token`, `consent_status`, `consent_responded_at`, `consent_ip`, `consent_channel`, `is_duplicate_flagged`, `duplicate_of_lead_id`, `remarks`, `status`, `created_by`, `created_at`, `updated_at`) VALUES ('2', 'LD-2026-002', '6', 'Ritesh Agarwal', '9820554444', 'ritesh.agarwal@example.com', '1', '1', '1', '1', '1', '2', '6', '38000000.00', '45000000.00', 'Hot', '6', '2', '3', '1', '2026-12-18 11:30:00', 'consent-ld-002', 'Confirmed', '2026-12-17 16:13:55', NULL, 'Email', '0', NULL, NULL, 'Active', '2', '2026-11-12 10:15:00', '2026-12-17 16:13:55');
INSERT INTO `leads` (`id`, `lead_code`, `customer_id`, `customer_name`, `mobile`, `email`, `lead_source_id`, `lead_type_id`, `service_type_id`, `property_type_id`, `preferred_zone_id`, `preferred_location_id`, `preferred_property_id`, `budget_min`, `budget_max`, `priority`, `stage_id`, `assigned_staff_id`, `assigned_telecaller_id`, `channel_partner_id`, `next_followup_at`, `consent_token`, `consent_status`, `consent_responded_at`, `consent_ip`, `consent_channel`, `is_duplicate_flagged`, `duplicate_of_lead_id`, `remarks`, `status`, `created_by`, `created_at`, `updated_at`) VALUES ('3', 'LD-2026-003', NULL, 'Sonia Malhotra', '9820778899', 'sonia.m@example.com', '4', '1', '1', '1', '1', '1', '1', '60000000.00', '75000000.00', 'Hot', '4', '2', '3', NULL, '2026-12-17 16:00:00', 'consent-ld-003', 'Pending', NULL, NULL, NULL, '0', NULL, NULL, 'Active', '3', '2026-12-01 14:20:00', '2026-12-17 16:13:55');
INSERT INTO `leads` (`id`, `lead_code`, `customer_id`, `customer_name`, `mobile`, `email`, `lead_source_id`, `lead_type_id`, `service_type_id`, `property_type_id`, `preferred_zone_id`, `preferred_location_id`, `preferred_property_id`, `budget_min`, `budget_max`, `priority`, `stage_id`, `assigned_staff_id`, `assigned_telecaller_id`, `channel_partner_id`, `next_followup_at`, `consent_token`, `consent_status`, `consent_responded_at`, `consent_ip`, `consent_channel`, `is_duplicate_flagged`, `duplicate_of_lead_id`, `remarks`, `status`, `created_by`, `created_at`, `updated_at`) VALUES ('4', 'LD-2026-004', NULL, 'Manish Chawla', '9820661122', 'manish.c@example.com', '6', '3', '3', '2', '4', '6', '5', '120000.00', '160000.00', 'Warm', '5', '9', '3', '2', '2026-12-19 15:00:00', 'consent-ld-004', 'Confirmed', '2026-12-17 16:13:55', NULL, 'WhatsApp', '0', NULL, NULL, 'Active', '3', '2026-12-04 09:45:00', '2026-12-17 16:13:55');
INSERT INTO `leads` (`id`, `lead_code`, `customer_id`, `customer_name`, `mobile`, `email`, `lead_source_id`, `lead_type_id`, `service_type_id`, `property_type_id`, `preferred_zone_id`, `preferred_location_id`, `preferred_property_id`, `budget_min`, `budget_max`, `priority`, `stage_id`, `assigned_staff_id`, `assigned_telecaller_id`, `channel_partner_id`, `next_followup_at`, `consent_token`, `consent_status`, `consent_responded_at`, `consent_ip`, `consent_channel`, `is_duplicate_flagged`, `duplicate_of_lead_id`, `remarks`, `status`, `created_by`, `created_at`, `updated_at`) VALUES ('5', 'LD-2026-005', NULL, 'Tanvi Gokhale', '9820334455', 'tanvi.g@example.com', '5', '1', '3', '1', '4', '6', '7', '32000.00', '42000.00', 'Warm', '3', '9', '3', NULL, '2026-12-18 12:00:00', 'consent-ld-005', 'Pending', NULL, NULL, NULL, '0', NULL, NULL, 'Active', '3', '2026-12-10 11:10:00', '2026-12-17 16:13:55');
INSERT INTO `leads` (`id`, `lead_code`, `customer_id`, `customer_name`, `mobile`, `email`, `lead_source_id`, `lead_type_id`, `service_type_id`, `property_type_id`, `preferred_zone_id`, `preferred_location_id`, `preferred_property_id`, `budget_min`, `budget_max`, `priority`, `stage_id`, `assigned_staff_id`, `assigned_telecaller_id`, `channel_partner_id`, `next_followup_at`, `consent_token`, `consent_status`, `consent_responded_at`, `consent_ip`, `consent_channel`, `is_duplicate_flagged`, `duplicate_of_lead_id`, `remarks`, `status`, `created_by`, `created_at`, `updated_at`) VALUES ('6', 'LD-2026-006', NULL, 'Deepak Bhatia', '9820449900', 'deepak.b@example.com', '7', '4', '1', '1', '1', '1', '1', '60000000.00', '70000000.00', 'Hot', '2', '2', '3', '1', '2026-12-17 17:30:00', 'consent-ld-006', 'Pending', NULL, NULL, NULL, '0', NULL, NULL, 'Active', '5', '2026-12-14 13:05:00', '2026-12-17 16:13:55');
INSERT INTO `leads` (`id`, `lead_code`, `customer_id`, `customer_name`, `mobile`, `email`, `lead_source_id`, `lead_type_id`, `service_type_id`, `property_type_id`, `preferred_zone_id`, `preferred_location_id`, `preferred_property_id`, `budget_min`, `budget_max`, `priority`, `stage_id`, `assigned_staff_id`, `assigned_telecaller_id`, `channel_partner_id`, `next_followup_at`, `consent_token`, `consent_status`, `consent_responded_at`, `consent_ip`, `consent_channel`, `is_duplicate_flagged`, `duplicate_of_lead_id`, `remarks`, `status`, `created_by`, `created_at`, `updated_at`) VALUES ('7', 'LD-2026-007', NULL, 'Farhan Merchant', '9820112299', 'farhan.m@example.com', '8', '3', '3', '2', '2', '3', '8', '95000.00', '125000.00', 'Cold', '1', '8', '3', NULL, '2026-12-20 10:30:00', 'consent-ld-007', 'Pending', NULL, NULL, NULL, '0', NULL, NULL, 'Active', '3', '2026-12-16 16:40:00', '2026-12-17 16:13:55');
INSERT INTO `leads` (`id`, `lead_code`, `customer_id`, `customer_name`, `mobile`, `email`, `lead_source_id`, `lead_type_id`, `service_type_id`, `property_type_id`, `preferred_zone_id`, `preferred_location_id`, `preferred_property_id`, `budget_min`, `budget_max`, `priority`, `stage_id`, `assigned_staff_id`, `assigned_telecaller_id`, `channel_partner_id`, `next_followup_at`, `consent_token`, `consent_status`, `consent_responded_at`, `consent_ip`, `consent_channel`, `is_duplicate_flagged`, `duplicate_of_lead_id`, `remarks`, `status`, `created_by`, `created_at`, `updated_at`) VALUES ('11', 'LD-2026-008', NULL, 'Verification Prospect CP', '9899199672', 'cp.verify.481@example.com', '7', NULL, '1', NULL, NULL, NULL, '1', '0.00', '0.00', 'Warm', '1', '9', '3', '1', NULL, 'cns-33ca128156549674', 'Pending', NULL, NULL, NULL, '0', NULL, 'Interested in verification check', 'Active', '5', '2026-12-18 16:40:50', '2026-12-18 16:40:50');

DROP TABLE IF EXISTS `locations`;
CREATE TABLE `locations` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `zone_id` int(11) unsigned NOT NULL,
  `name` varchar(120) NOT NULL,
  `city` varchar(80) NOT NULL DEFAULT 'Mumbai',
  `pincode` varchar(15) DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `zone_id` (`zone_id`),
  CONSTRAINT `locations_zone_id_foreign` FOREIGN KEY (`zone_id`) REFERENCES `zones` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `locations` (`id`, `zone_id`, `name`, `city`, `pincode`, `latitude`, `longitude`, `is_active`, `created_at`, `updated_at`) VALUES ('1', '1', 'Bandra West', 'Mumbai', '400050', '19.0596000', '72.8295000', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `locations` (`id`, `zone_id`, `name`, `city`, `pincode`, `latitude`, `longitude`, `is_active`, `created_at`, `updated_at`) VALUES ('2', '1', 'Andheri West', 'Mumbai', '400053', '19.1364000', '72.8296000', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `locations` (`id`, `zone_id`, `name`, `city`, `pincode`, `latitude`, `longitude`, `is_active`, `created_at`, `updated_at`) VALUES ('3', '2', 'Powai', 'Mumbai', '400076', '19.1176000', '72.9060000', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `locations` (`id`, `zone_id`, `name`, `city`, `pincode`, `latitude`, `longitude`, `is_active`, `created_at`, `updated_at`) VALUES ('4', '2', 'Worli', 'Mumbai', '400018', '19.0176000', '72.8162000', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `locations` (`id`, `zone_id`, `name`, `city`, `pincode`, `latitude`, `longitude`, `is_active`, `created_at`, `updated_at`) VALUES ('5', '3', 'Vashi', 'Navi Mumbai', '400703', '19.0771000', '72.9986000', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `locations` (`id`, `zone_id`, `name`, `city`, `pincode`, `latitude`, `longitude`, `is_active`, `created_at`, `updated_at`) VALUES ('6', '4', 'Baner', 'Pune', '411045', '18.5590000', '73.7868000', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');

DROP TABLE IF EXISTS `login_histories`;
CREATE TABLE `login_histories` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) unsigned DEFAULT NULL,
  `email` varchar(150) NOT NULL,
  `role_slug` varchar(50) DEFAULT NULL,
  `status` enum('Success','Failed','Locked') NOT NULL DEFAULT 'Success',
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `failure_reason` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id_created_at` (`user_id`,`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=94 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('1', '1', 'admin@balajirealty.com', 'super_admin', 'Success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', NULL, '2026-12-17 16:14:00');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('2', '3', 'telecaller@balajirealty.com', 'telecaller', 'Success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', NULL, '2026-12-17 16:14:40');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('3', '1', 'admin@balajirealty.com', 'super_admin', 'Success', '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-IN) WindowsPowerShell/5.1.26100.10248', NULL, '2026-12-17 20:52:37');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('4', '1', 'admin@balajirealty.com', 'super_admin', 'Success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', NULL, '2026-12-17 20:53:38');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('5', '2', 'staff@balajirealty.com', 'staff', 'Success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', NULL, '2026-12-17 20:59:08');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('6', '1', 'admin@balajirealty.com', 'super_admin', 'Success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', NULL, '2026-12-17 21:01:22');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('7', '2', 'staff@balajirealty.com', 'staff', 'Success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', NULL, '2026-12-17 21:02:07');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('8', '3', 'telecaller@balajirealty.com', 'telecaller', 'Success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', NULL, '2026-12-17 21:02:49');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('9', '4', 'operations@balajirealty.com', 'operations', 'Success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', NULL, '2026-12-17 21:03:09');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('10', '7', 'tenant@balajirealty.com', 'tenant', 'Success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', NULL, '2026-12-17 21:04:03');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('11', '1', 'admin@balajirealty.com', 'super_admin', 'Success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', NULL, '2026-12-17 21:04:17');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('12', '1', 'admin@balajirealty.com', 'super_admin', 'Success', '::1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-IN) WindowsPowerShell/5.1.26100.10248', NULL, '2026-12-17 21:18:01');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('13', '1', 'admin@balajirealty.com', 'super_admin', 'Success', '::1', '', NULL, '2026-12-17 21:27:48');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('14', '2', 'staff@balajirealty.com', 'staff', 'Success', '::1', '', NULL, '2026-12-17 21:27:50');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('15', '3', 'telecaller@balajirealty.com', 'telecaller', 'Success', '::1', '', NULL, '2026-12-17 21:27:52');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('16', '4', 'operations@balajirealty.com', 'operations', 'Success', '::1', '', NULL, '2026-12-17 21:27:53');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('17', '1', 'admin@balajirealty.com', 'super_admin', 'Success', '::1', '', NULL, '2026-12-17 21:28:25');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('18', '2', 'staff@balajirealty.com', 'staff', 'Success', '::1', '', NULL, '2026-12-17 21:28:27');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('19', '3', 'telecaller@balajirealty.com', 'telecaller', 'Success', '::1', '', NULL, '2026-12-17 21:28:29');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('20', '4', 'operations@balajirealty.com', 'operations', 'Success', '::1', '', NULL, '2026-12-17 21:28:30');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('21', '5', 'partner@balajirealty.com', 'channel_partner', 'Success', '::1', '', NULL, '2026-12-17 21:28:31');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('22', '1', 'admin@balajirealty.com', 'super_admin', 'Success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', NULL, '2026-12-17 21:30:03');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('23', '2', 'staff@balajirealty.com', 'staff', 'Success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', NULL, '2026-12-17 21:32:40');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('24', '1', 'admin@balajirealty.com', 'super_admin', 'Success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', NULL, '2026-12-17 21:33:55');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('25', '1', 'admin@balajirealty.com', 'super_admin', 'Success', '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-IN) WindowsPowerShell/5.1.26100.10248', NULL, '2026-12-18 15:16:11');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('26', NULL, 'superadmin@evalora.local', NULL, 'Failed', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 'Account not found', '2026-12-18 15:17:04');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('27', NULL, 'superadmin@evalora.local', NULL, 'Failed', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 'Account not found', '2026-12-18 15:17:06');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('28', '1', 'admin@balajirealty.com', 'super_admin', 'Success', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', NULL, '2026-12-18 15:17:10');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('29', '1', 'admin@balajirealty.com', 'super_admin', 'Success', '127.0.0.1', '', NULL, '2026-12-18 15:29:37');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('30', '2', 'staff@balajirealty.com', 'staff', 'Success', '127.0.0.1', '', NULL, '2026-12-18 15:29:39');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('31', '3', 'telecaller@balajirealty.com', 'telecaller', 'Success', '127.0.0.1', '', NULL, '2026-12-18 15:29:41');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('32', '5', 'partner@balajirealty.com', 'channel_partner', 'Success', '127.0.0.1', '', NULL, '2026-12-18 15:29:43');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('33', '4', 'operations@balajirealty.com', 'operations', 'Success', '127.0.0.1', '', NULL, '2026-12-18 15:29:45');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('34', '6', 'owner@balajirealty.com', 'owner', 'Success', '127.0.0.1', '', NULL, '2026-12-18 15:29:47');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('35', '7', 'tenant@balajirealty.com', 'tenant', 'Success', '127.0.0.1', '', NULL, '2026-12-18 15:29:49');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('36', '1', 'admin@balajirealty.com', 'super_admin', 'Failed', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 'Invalid password', '2026-12-18 15:32:55');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('37', '1', 'admin@balajirealty.com', 'super_admin', 'Success', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', NULL, '2026-12-18 15:33:40');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('38', '2', 'staff@balajirealty.com', 'staff', 'Success', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', NULL, '2026-12-18 15:34:58');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('39', '5', 'partner@balajirealty.com', 'channel_partner', 'Success', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', NULL, '2026-12-18 15:36:02');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('40', '4', 'operations@balajirealty.com', 'operations', 'Success', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', NULL, '2026-12-18 15:37:14');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('41', '1', 'admin@balajirealty.com', 'super_admin', 'Success', '127.0.0.1', '', NULL, '2026-12-18 15:47:16');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('42', '2', 'staff@balajirealty.com', 'staff', 'Success', '127.0.0.1', '', NULL, '2026-12-18 15:47:20');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('43', '3', 'telecaller@balajirealty.com', 'telecaller', 'Success', '127.0.0.1', '', NULL, '2026-12-18 15:47:23');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('44', '1', 'admin@balajirealty.com', 'super_admin', 'Success', '127.0.0.1', '', NULL, '2026-12-18 15:48:18');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('45', '2', 'staff@balajirealty.com', 'staff', 'Success', '127.0.0.1', '', NULL, '2026-12-18 15:48:22');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('46', '3', 'telecaller@balajirealty.com', 'telecaller', 'Success', '127.0.0.1', '', NULL, '2026-12-18 15:48:26');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('47', '5', 'partner@balajirealty.com', 'channel_partner', 'Success', '127.0.0.1', '', NULL, '2026-12-18 15:48:28');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('48', '1', 'admin@balajirealty.com', 'super_admin', 'Success', '127.0.0.1', '', NULL, '2026-12-18 15:52:11');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('49', '2', 'staff@balajirealty.com', 'staff', 'Success', '127.0.0.1', '', NULL, '2026-12-18 15:52:15');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('50', '3', 'telecaller@balajirealty.com', 'telecaller', 'Success', '127.0.0.1', '', NULL, '2026-12-18 15:52:18');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('51', '5', 'partner@balajirealty.com', 'channel_partner', 'Success', '127.0.0.1', '', NULL, '2026-12-18 15:52:20');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('52', '4', 'operations@balajirealty.com', 'operations', 'Success', '127.0.0.1', '', NULL, '2026-12-18 15:52:25');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('53', '7', 'tenant@balajirealty.com', 'tenant', 'Success', '127.0.0.1', '', NULL, '2026-12-18 15:52:31');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('54', '6', 'owner@balajirealty.com', 'owner', 'Success', '127.0.0.1', '', NULL, '2026-12-18 15:52:33');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('55', '1', 'admin@balajirealty.com', 'super_admin', 'Success', '127.0.0.1', '', NULL, '2026-12-18 15:52:59');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('56', '2', 'staff@balajirealty.com', 'staff', 'Success', '127.0.0.1', '', NULL, '2026-12-18 15:53:03');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('57', '3', 'telecaller@balajirealty.com', 'telecaller', 'Success', '127.0.0.1', '', NULL, '2026-12-18 15:53:06');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('58', '5', 'partner@balajirealty.com', 'channel_partner', 'Success', '127.0.0.1', '', NULL, '2026-12-18 15:53:08');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('59', '4', 'operations@balajirealty.com', 'operations', 'Success', '127.0.0.1', '', NULL, '2026-12-18 15:53:13');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('60', '7', 'tenant@balajirealty.com', 'tenant', 'Success', '127.0.0.1', '', NULL, '2026-12-18 15:53:19');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('61', '6', 'owner@balajirealty.com', 'owner', 'Success', '127.0.0.1', '', NULL, '2026-12-18 15:53:21');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('62', '1', 'admin@balajirealty.com', 'super_admin', 'Success', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', NULL, '2026-12-18 15:55:55');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('63', '2', 'staff@balajirealty.com', 'staff', 'Success', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', NULL, '2026-12-18 15:56:41');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('64', '1', 'admin@balajirealty.com', 'super_admin', 'Success', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', NULL, '2026-12-18 15:57:11');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('65', '2', 'staff@balajirealty.com', 'staff', 'Success', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', NULL, '2026-12-18 15:57:50');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('66', '1', 'admin@balajirealty.com', 'super_admin', 'Success', '127.0.0.1', '', NULL, '2026-12-18 16:02:27');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('67', '2', 'staff@balajirealty.com', 'staff', 'Success', '127.0.0.1', '', NULL, '2026-12-18 16:14:33');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('68', '5', 'partner@balajirealty.com', 'channel_partner', 'Success', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', NULL, '2026-12-18 16:15:56');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('69', '4', 'operations@balajirealty.com', 'operations', 'Success', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', NULL, '2026-12-18 16:21:43');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('70', '1', 'admin@balajirealty.com', 'super_admin', 'Success', '127.0.0.1', '', NULL, '2026-12-18 16:32:40');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('71', '5', 'partner@balajirealty.com', 'channel_partner', 'Success', '127.0.0.1', '', NULL, '2026-12-18 16:32:41');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('72', '4', 'operations@balajirealty.com', 'operations', 'Success', '127.0.0.1', '', NULL, '2026-12-18 16:32:42');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('73', '1', 'admin@balajirealty.com', 'super_admin', 'Success', '127.0.0.1', '', NULL, '2026-12-18 16:38:59');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('74', '5', 'partner@balajirealty.com', 'channel_partner', 'Success', '127.0.0.1', '', NULL, '2026-12-18 16:39:00');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('75', '4', 'operations@balajirealty.com', 'operations', 'Success', '127.0.0.1', '', NULL, '2026-12-18 16:39:01');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('76', '1', 'admin@balajirealty.com', 'super_admin', 'Success', '127.0.0.1', '', NULL, '2026-12-18 16:40:44');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('77', '5', 'partner@balajirealty.com', 'channel_partner', 'Success', '127.0.0.1', '', NULL, '2026-12-18 16:40:45');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('78', '4', 'operations@balajirealty.com', 'operations', 'Success', '127.0.0.1', '', NULL, '2026-12-18 16:40:46');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('79', '1', 'admin@balajirealty.com', 'super_admin', 'Success', '127.0.0.1', '', NULL, '2026-12-18 16:42:36');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('80', '5', 'partner@balajirealty.com', 'channel_partner', 'Success', '127.0.0.1', '', NULL, '2026-12-18 16:42:37');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('81', '4', 'operations@balajirealty.com', 'operations', 'Success', '127.0.0.1', '', NULL, '2026-12-18 16:42:38');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('82', '1', 'admin@balajirealty.com', 'super_admin', 'Success', '127.0.0.1', '', NULL, '2026-12-18 16:43:52');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('83', '5', 'partner@balajirealty.com', 'channel_partner', 'Success', '127.0.0.1', '', NULL, '2026-12-18 16:43:53');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('84', '4', 'operations@balajirealty.com', 'operations', 'Success', '127.0.0.1', '', NULL, '2026-12-18 16:43:54');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('85', '1', 'admin@balajirealty.com', 'super_admin', 'Success', '127.0.0.1', '', NULL, '2026-12-18 16:53:50');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('86', '4', 'operations@balajirealty.com', 'operations', 'Success', '127.0.0.1', '', NULL, '2026-12-18 16:53:51');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('87', '2', 'staff@balajirealty.com', 'staff', 'Success', '127.0.0.1', '', NULL, '2026-12-18 16:53:52');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('88', '1', 'admin@balajirealty.com', 'super_admin', 'Success', '127.0.0.1', '', NULL, '2026-12-18 16:55:15');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('89', '4', 'operations@balajirealty.com', 'operations', 'Success', '127.0.0.1', '', NULL, '2026-12-18 16:55:16');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('90', '2', 'staff@balajirealty.com', 'staff', 'Success', '127.0.0.1', '', NULL, '2026-12-18 16:55:18');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('91', '1', 'admin@balajirealty.com', 'super_admin', 'Success', '127.0.0.1', '', NULL, '2026-12-18 16:56:42');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('92', '4', 'operations@balajirealty.com', 'operations', 'Success', '127.0.0.1', '', NULL, '2026-12-18 16:56:44');
INSERT INTO `login_histories` (`id`, `user_id`, `email`, `role_slug`, `status`, `ip_address`, `user_agent`, `failure_reason`, `created_at`) VALUES ('93', '2', 'staff@balajirealty.com', 'staff', 'Success', '127.0.0.1', '', NULL, '2026-12-18 16:56:45');

DROP TABLE IF EXISTS `maintenance_requests`;
CREATE TABLE `maintenance_requests` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `ticket_number` varchar(30) NOT NULL,
  `property_id` int(11) unsigned NOT NULL,
  `requested_by_user_id` int(11) unsigned NOT NULL,
  `owner_id` int(11) unsigned DEFAULT NULL,
  `tenant_id` int(11) unsigned DEFAULT NULL,
  `category` varchar(60) NOT NULL DEFAULT 'Plumbing',
  `title` varchar(160) NOT NULL,
  `description` text NOT NULL,
  `priority` enum('Low','Medium','High','Urgent') NOT NULL DEFAULT 'Medium',
  `status` enum('Open','Assigned','In Progress','Resolved','Closed') NOT NULL DEFAULT 'Open',
  `assigned_to` int(11) unsigned DEFAULT NULL,
  `vendor_name` varchar(120) DEFAULT NULL,
  `vendor_mobile` varchar(30) DEFAULT NULL,
  `deadline` date DEFAULT NULL,
  `estimated_cost` decimal(12,2) NOT NULL DEFAULT 0.00,
  `actual_cost` decimal(12,2) NOT NULL DEFAULT 0.00,
  `resolution_notes` text DEFAULT NULL,
  `completion_proof_path` varchar(255) DEFAULT NULL,
  `customer_confirmed` tinyint(1) DEFAULT 0,
  `customer_confirmation_notes` varchar(255) DEFAULT NULL,
  `customer_confirmed_at` datetime DEFAULT NULL,
  `resolved_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ticket_number` (`ticket_number`),
  KEY `maintenance_requests_property_id_foreign` (`property_id`),
  KEY `maintenance_requests_requested_by_user_id_foreign` (`requested_by_user_id`),
  CONSTRAINT `maintenance_requests_property_id_foreign` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `maintenance_requests_requested_by_user_id_foreign` FOREIGN KEY (`requested_by_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `maintenance_requests` (`id`, `ticket_number`, `property_id`, `requested_by_user_id`, `owner_id`, `tenant_id`, `category`, `title`, `description`, `priority`, `status`, `assigned_to`, `vendor_name`, `vendor_mobile`, `deadline`, `estimated_cost`, `actual_cost`, `resolution_notes`, `completion_proof_path`, `customer_confirmed`, `customer_confirmation_notes`, `customer_confirmed_at`, `resolved_at`, `created_at`, `updated_at`) VALUES ('1', 'MNT-2026-001', '2', '7', '1', '1', 'Plumbing', 'Master Bathroom Mixer Tap Leakage', 'Slow drip observed in master bathroom hot-water mixer valve.', 'Medium', 'In Progress', '4', NULL, NULL, NULL, '2500.00', '0.00', NULL, NULL, '0', NULL, NULL, NULL, '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `maintenance_requests` (`id`, `ticket_number`, `property_id`, `requested_by_user_id`, `owner_id`, `tenant_id`, `category`, `title`, `description`, `priority`, `status`, `assigned_to`, `vendor_name`, `vendor_mobile`, `deadline`, `estimated_cost`, `actual_cost`, `resolution_notes`, `completion_proof_path`, `customer_confirmed`, `customer_confirmation_notes`, `customer_confirmed_at`, `resolved_at`, `created_at`, `updated_at`) VALUES ('2', 'MNT-2026-002', '4', '6', '1', '2', 'Electrical', 'Server Room UPS Battery Health Check', 'Owner requested preventive UPS inspection for Vashi Unit 801.', 'Low', 'Resolved', '4', NULL, NULL, NULL, '3500.00', '3200.00', 'UPS load test passed with 94% battery capacity.', NULL, '0', NULL, NULL, '2026-12-17 16:13:55', '2026-12-17 16:13:55', '2026-12-17 16:13:55');

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES ('1', '2026-01-01-000001', 'App\\Database\\Migrations\\CreateAuthAndRbacTables', 'default', 'App', '1797504233', '1');
INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES ('2', '2026-01-01-000002', 'App\\Database\\Migrations\\CreateMasterTables', 'default', 'App', '1797504233', '1');
INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES ('3', '2026-01-01-000003', 'App\\Database\\Migrations\\CreateCustomerAndPropertyTables', 'default', 'App', '1797504234', '1');
INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES ('4', '2026-01-01-000004', 'App\\Database\\Migrations\\CreateCrmAndDealTables', 'default', 'App', '1797504234', '1');
INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES ('5', '2026-01-01-000005', 'App\\Database\\Migrations\\CreateFinanceAndOperationsTables', 'default', 'App', '1797504234', '1');
INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES ('6', '2026-01-01-000006', 'App\\Database\\Migrations\\AddCreatedByToProperties', 'default', 'App', '1797504234', '1');
INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES ('7', '2026-01-01-000007', 'App\\Database\\Migrations\\EnhancePlatformControlAndFeatures', 'default', 'App', '1797520031', '2');
INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES ('8', '2026-01-01-000008', 'App\\Database\\Migrations\\RefinePermissionsStaffAndAnnouncements', 'default', 'App', '1797522583', '3');
INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES ('9', '2026-01-01-000009', 'App\\Database\\Migrations\\AddStaffTargetsToSettings', 'default', 'App', '1797590460', '4');
INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES ('10', '2026-01-01-000010', 'App\\Database\\Migrations\\EnhanceChannelPartnerComplianceAndCommissions', 'default', 'App', '1797591154', '5');
INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES ('11', '2026-01-01-000011', 'App\\Database\\Migrations\\EnhanceOperationsVerificationAndHandover', 'default', 'App', '1797592677', '6');

DROP TABLE IF EXISTS `modules`;
CREATE TABLE `modules` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(60) NOT NULL,
  `name` varchar(100) NOT NULL,
  `category` varchar(60) NOT NULL DEFAULT 'Core',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(5) NOT NULL DEFAULT 1,
  `description` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `modules` (`id`, `slug`, `name`, `category`, `is_active`, `sort_order`, `description`, `created_at`, `updated_at`) VALUES ('1', 'properties', 'Properties & Inventory', 'Core', '1', '1', NULL, '2026-12-17 20:37:34', '2026-12-17 20:37:34');
INSERT INTO `modules` (`id`, `slug`, `name`, `category`, `is_active`, `sort_order`, `description`, `created_at`, `updated_at`) VALUES ('2', 'customers', 'Customers & KYC', 'Core', '1', '2', NULL, '2026-12-17 20:37:34', '2026-12-17 20:37:34');
INSERT INTO `modules` (`id`, `slug`, `name`, `category`, `is_active`, `sort_order`, `description`, `created_at`, `updated_at`) VALUES ('3', 'leads', 'Leads & Inquiries', 'CRM', '1', '3', NULL, '2026-12-17 20:37:34', '2026-12-17 20:37:34');
INSERT INTO `modules` (`id`, `slug`, `name`, `category`, `is_active`, `sort_order`, `description`, `created_at`, `updated_at`) VALUES ('4', 'telecalling', 'Telecalling Desk', 'CRM', '1', '4', NULL, '2026-12-17 20:37:34', '2026-12-17 20:37:34');
INSERT INTO `modules` (`id`, `slug`, `name`, `category`, `is_active`, `sort_order`, `description`, `created_at`, `updated_at`) VALUES ('5', 'deals', 'Deals & Pipeline', 'CRM', '1', '5', NULL, '2026-12-17 20:37:34', '2026-12-17 20:37:34');
INSERT INTO `modules` (`id`, `slug`, `name`, `category`, `is_active`, `sort_order`, `description`, `created_at`, `updated_at`) VALUES ('6', 'agreements', 'Agreements & Vault', 'Legal', '1', '6', NULL, '2026-12-17 20:37:34', '2026-12-17 20:37:34');
INSERT INTO `modules` (`id`, `slug`, `name`, `category`, `is_active`, `sort_order`, `description`, `created_at`, `updated_at`) VALUES ('7', 'documents', 'Document Verification', 'Legal', '1', '7', NULL, '2026-12-17 20:37:34', '2026-12-17 20:37:34');
INSERT INTO `modules` (`id`, `slug`, `name`, `category`, `is_active`, `sort_order`, `description`, `created_at`, `updated_at`) VALUES ('8', 'invoices', 'Invoices & Billing', 'Finance', '1', '8', NULL, '2026-12-17 20:37:34', '2026-12-17 20:37:34');
INSERT INTO `modules` (`id`, `slug`, `name`, `category`, `is_active`, `sort_order`, `description`, `created_at`, `updated_at`) VALUES ('9', 'payments', 'Payments & Receipts', 'Finance', '1', '9', NULL, '2026-12-17 20:37:34', '2026-12-17 20:37:34');
INSERT INTO `modules` (`id`, `slug`, `name`, `category`, `is_active`, `sort_order`, `description`, `created_at`, `updated_at`) VALUES ('10', 'expenses', 'Expense Management', 'Finance', '1', '10', NULL, '2026-12-17 20:37:34', '2026-12-17 20:37:34');
INSERT INTO `modules` (`id`, `slug`, `name`, `category`, `is_active`, `sort_order`, `description`, `created_at`, `updated_at`) VALUES ('11', 'tasks', 'Tasks & Escalations', 'Operations', '1', '11', NULL, '2026-12-17 20:37:34', '2026-12-17 20:37:34');
INSERT INTO `modules` (`id`, `slug`, `name`, `category`, `is_active`, `sort_order`, `description`, `created_at`, `updated_at`) VALUES ('12', 'inspections', 'Property Inspections', 'Operations', '1', '12', NULL, '2026-12-17 20:37:34', '2026-12-17 20:37:34');
INSERT INTO `modules` (`id`, `slug`, `name`, `category`, `is_active`, `sort_order`, `description`, `created_at`, `updated_at`) VALUES ('13', 'maintenance', 'Maintenance Tracker', 'Operations', '1', '13', NULL, '2026-12-17 20:37:34', '2026-12-17 20:37:34');
INSERT INTO `modules` (`id`, `slug`, `name`, `category`, `is_active`, `sort_order`, `description`, `created_at`, `updated_at`) VALUES ('14', 'channel_partners', 'Channel Partners', 'Partner', '1', '14', NULL, '2026-12-17 20:37:34', '2026-12-17 20:37:34');
INSERT INTO `modules` (`id`, `slug`, `name`, `category`, `is_active`, `sort_order`, `description`, `created_at`, `updated_at`) VALUES ('15', 'commissions', 'Commission Ledger', 'Partner', '1', '15', NULL, '2026-12-17 20:37:34', '2026-12-17 20:37:34');
INSERT INTO `modules` (`id`, `slug`, `name`, `category`, `is_active`, `sort_order`, `description`, `created_at`, `updated_at`) VALUES ('16', 'reports', 'Reports & P&L Analytics', 'Intelligence', '1', '16', NULL, '2026-12-17 20:37:34', '2026-12-17 20:37:34');
INSERT INTO `modules` (`id`, `slug`, `name`, `category`, `is_active`, `sort_order`, `description`, `created_at`, `updated_at`) VALUES ('17', 'smart_map', 'Interactive Property Map', 'Smart', '1', '17', NULL, '2026-12-17 20:37:34', '2026-12-17 20:37:34');
INSERT INTO `modules` (`id`, `slug`, `name`, `category`, `is_active`, `sort_order`, `description`, `created_at`, `updated_at`) VALUES ('18', 'smart_matcher', 'Smart Property Matcher', 'Smart', '1', '18', NULL, '2026-12-17 20:37:34', '2026-12-17 20:37:34');
INSERT INTO `modules` (`id`, `slug`, `name`, `category`, `is_active`, `sort_order`, `description`, `created_at`, `updated_at`) VALUES ('19', 'ai_chatbot', 'AI Realty Chatbot', 'Smart', '1', '19', NULL, '2026-12-17 20:37:34', '2026-12-17 20:37:34');

DROP TABLE IF EXISTS `notification_templates`;
CREATE TABLE `notification_templates` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(80) NOT NULL,
  `name` varchar(120) NOT NULL,
  `channel` enum('In-App','Email','SMS','WhatsApp') NOT NULL DEFAULT 'In-App',
  `subject` varchar(200) NOT NULL,
  `body_template` text NOT NULL,
  `trigger_event` varchar(80) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `notification_templates` (`id`, `slug`, `name`, `channel`, `subject`, `body_template`, `trigger_event`, `is_active`, `created_at`, `updated_at`) VALUES ('1', 'agreement_expiry_alert', 'Agreement Expiry Reminder', 'WhatsApp', 'Rental Agreement Expiry Notice - {{agreement_code}}', 'Dear {{recipient_name}}, your agreement {{agreement_code}} for {{property_title}} is due to expire in {{days_remaining}} days on {{end_date}}. Please contact Balaji Realty for renewal.', 'agreement_expiry', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `notification_templates` (`id`, `slug`, `name`, `channel`, `subject`, `body_template`, `trigger_event`, `is_active`, `created_at`, `updated_at`) VALUES ('2', 'payment_due_reminder', 'Invoice Payment Due Reminder', 'SMS', 'Payment Reminder - {{invoice_number}}', 'Dear {{customer_name}}, balance of INR {{balance_amount}} is pending for invoice {{invoice_number}} due on {{due_date}}.', 'payment_due', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `notification_templates` (`id`, `slug`, `name`, `channel`, `subject`, `body_template`, `trigger_event`, `is_active`, `created_at`, `updated_at`) VALUES ('3', 'lead_consent_invite', 'Customer Inquiry Consent Link', 'Email', 'Confirm Your Property Inquiry with Balaji Realty', 'Hello {{customer_name}}, please confirm your inquiry {{lead_code}} using this secure link: {{consent_url}}', 'lead_consent', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `notification_templates` (`id`, `slug`, `name`, `channel`, `subject`, `body_template`, `trigger_event`, `is_active`, `created_at`, `updated_at`) VALUES ('4', 'task_escalation_alert', 'Overdue Task Escalation', 'In-App', 'Task Escalated: {{task_code}}', 'Task {{task_code}} ({{title}}) assigned to {{staff_name}} is overdue and escalated.', 'task_overdue', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');

DROP TABLE IF EXISTS `notifications`;
CREATE TABLE `notifications` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) unsigned NOT NULL,
  `title` varchar(180) NOT NULL,
  `message` text NOT NULL,
  `type` enum('Info','Success','Warning','Alert','Expiry','Task','Payment') NOT NULL DEFAULT 'Info',
  `channel` varchar(30) NOT NULL DEFAULT 'In-App',
  `reference_type` varchar(60) DEFAULT NULL,
  `reference_id` int(11) unsigned DEFAULT NULL,
  `action_url` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `read_at` datetime DEFAULT NULL,
  `delivery_status` enum('Sent','Demo Queued','Failed') NOT NULL DEFAULT 'Sent',
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id_is_read` (`user_id`,`is_read`),
  CONSTRAINT `notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=70 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('1', '1', 'Agreement Expiring in 12 Days', 'AGR-2026-001 (Hiranandani Regent Hill 904) expires on 2026-12-29. Renewal follow-up active.', 'Expiry', 'In-App', 'agreement', '1', '/agreements', '1', '2026-12-18 15:56:12', 'Sent', '2026-12-17 16:13:55');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('2', '1', 'Overdue Invoice Alert', 'Invoice BR/26-27/0004 (Apex FinTech Pvt Ltd) for INR 2,30,100 is overdue.', 'Payment', 'In-App', 'invoice', '4', '/invoices', '1', '2026-12-18 15:56:12', 'Sent', '2026-12-17 16:13:55');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('3', '2', 'New Booking Task Assigned', 'Complete KYC & Loan Sanction Verification for Ritesh Agarwal (TSK-2026-001).', 'Task', 'In-App', 'task', '1', '/tasks', '1', '2026-12-18 16:14:39', 'Sent', '2026-12-17 16:13:55');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('4', '6', 'Rent Agreement Renewal Reminder', 'Your Powai property agreement AGR-2026-001 is expiring in 12 days.', 'Expiry', 'In-App', 'agreement', '1', '/owner/dashboard', '0', NULL, 'Demo Queued', '2026-12-17 16:13:55');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('5', '7', 'Rent Agreement Expiry & Balance Notice', 'Agreement AGR-2026-001 expires in 12 days. Dec rent balance INR 43,500 pending.', 'Payment', 'In-App', 'invoice', '3', '/tenant/dashboard', '0', NULL, 'Demo Queued', '2026-12-17 16:13:55');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('6', '2', 'Work Assigned: BRP-2026-008', 'Live Verify Task — Property \'Powai Boutique Office Suite 1200 SqFt\' has been assigned to you.', 'Task', 'In-App', 'property', '8', '/staff/dashboard', '0', NULL, 'Sent', '2026-12-17 21:27:49');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('7', '2', 'Instruction: Live Check Instruction', 'Complete Live Verify Task today.', 'Alert', 'In-App', 'announcement', '3', '/staff/dashboard', '0', NULL, 'Sent', '2026-12-17 21:27:49');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('8', '1', 'Task Update: TSK-2026-001', 'Staff updated \'Complete KYC & Loan Sanction Verification for Ritesh Agarwal\' to Completed.', 'Task', 'In-App', 'task', '1', '/admin/staff', '1', '2026-12-18 15:56:12', 'Sent', '2026-12-17 21:27:51');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('9', '2', 'Work Assigned: BRP-2026-008', 'Live Verify Task — Property \'Powai Boutique Office Suite 1200 SqFt\' has been assigned to you.', 'Task', 'In-App', 'property', '8', '/staff/dashboard', '0', NULL, 'Sent', '2026-12-17 21:28:26');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('10', '2', 'Instruction: Live Check Instruction', 'Complete Live Verify Task today.', 'Alert', 'In-App', 'announcement', '4', '/staff/dashboard', '0', NULL, 'Sent', '2026-12-17 21:28:26');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('11', '1', 'Task Update: TSK-2026-001', 'Staff updated \'Complete KYC & Loan Sanction Verification for Ritesh Agarwal\' to Completed.', 'Task', 'In-App', 'task', '1', '/admin/staff', '1', '2026-12-18 15:56:12', 'Sent', '2026-12-17 21:28:28');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('12', '1', 'New Task: TSK-2026-006', 'rtr', 'Task', 'In-App', 'task', '8', '/tasks', '1', '2026-12-18 15:56:12', 'Sent', '2026-12-17 21:32:16');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('13', '2', 'New Task: TSK-2026-009', 'Audit Proof Task', 'Task', 'In-App', 'task', '9', '/tasks', '0', NULL, 'Sent', '2026-12-18 15:47:17');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('14', '4', 'Task Escalated: TSK-2026-002', 'Task \'Follow up on Overdue Corporate Rent Invoice (Apex FinTech)\' missed its deadline and was escalated.', 'Alert', 'In-App', 'task', '2', '/tasks', '0', NULL, 'Sent', '2026-12-18 15:47:17');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('15', '1', 'Manager Escalation: TSK-2026-002', 'Overdue task \'Follow up on Overdue Corporate Rent Invoice (Apex FinTech)\' escalated to Super Admin.', 'Alert', 'In-App', 'task', '2', '/tasks', '1', '2026-12-18 15:56:12', 'Sent', '2026-12-18 15:47:18');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('16', '3', 'Task Escalated: TSK-2026-004', 'Task \'Call Back NRI Prospect Deepak Bhatia\' missed its deadline and was escalated.', 'Alert', 'In-App', 'task', '4', '/tasks', '0', NULL, 'Sent', '2026-12-18 15:47:18');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('17', '1', 'Manager Escalation: TSK-2026-004', 'Overdue task \'Call Back NRI Prospect Deepak Bhatia\' escalated to Super Admin.', 'Alert', 'In-App', 'task', '4', '/tasks', '1', '2026-12-18 15:56:12', 'Sent', '2026-12-18 15:47:18');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('18', '1', 'Task Update: TSK-2026-009', 'Staff updated \'Audit Proof Task\' to Completed.', 'Task', 'In-App', 'task', '9', '/admin/staff', '1', '2026-12-18 15:56:12', 'Sent', '2026-12-18 15:47:22');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('19', '2', 'Task Approved: TSK-2026-009', 'Audit approved', 'Task', 'In-App', 'task', '9', '/tasks', '0', NULL, 'Sent', '2026-12-18 15:47:22');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('20', '2', 'New Task: TSK-2026-010', 'Audit Proof Task', 'Task', 'In-App', 'task', '10', '/tasks', '0', NULL, 'Sent', '2026-12-18 15:48:20');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('21', '1', 'Task Update: TSK-2026-010', 'Staff updated \'Audit Proof Task\' to Completed.', 'Task', 'In-App', 'task', '10', '/admin/staff', '1', '2026-12-18 15:56:12', 'Sent', '2026-12-18 15:48:24');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('22', '2', 'Task Approved: TSK-2026-010', 'Audit approved', 'Task', 'In-App', 'task', '10', '/tasks', '0', NULL, 'Sent', '2026-12-18 15:48:25');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('23', '2', 'New Lead Assigned: LD-2026-008', 'Lead Audit Partner Prospect (Warm) assigned to you.', 'Info', 'In-App', 'lead', '8', '/leads', '0', NULL, 'Sent', '2026-12-18 15:48:29');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('24', '5', 'Commission Generated', 'Commission of ₹1,50,000 generated for deal #5.', 'Success', 'In-App', 'deal', '5', '/partner/dashboard', '0', NULL, 'Sent', '2026-12-18 15:48:29');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('25', '2', 'New Task: TSK-2026-009', 'Audit Proof Task', 'Task', 'In-App', 'task', '11', '/tasks', '0', NULL, 'Sent', '2026-12-18 15:52:12');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('26', '1', 'Task Update: TSK-2026-009', 'Staff updated \'Audit Proof Task\' to Completed.', 'Task', 'In-App', 'task', '11', '/admin/staff', '1', '2026-12-18 15:56:12', 'Sent', '2026-12-18 15:52:17');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('27', '2', 'Task Approved: TSK-2026-009', 'Audit approved', 'Task', 'In-App', 'task', '11', '/tasks', '0', NULL, 'Sent', '2026-12-18 15:52:17');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('28', '9', 'New Lead Assigned: LD-2026-008', 'Lead Audit Partner Prospect (Warm) assigned to you.', 'Info', 'In-App', 'lead', '9', '/leads', '0', NULL, 'Sent', '2026-12-18 15:52:21');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('29', '5', 'Commission Generated', 'Commission of ₹1,50,000 generated for deal #6.', 'Success', 'In-App', 'deal', '6', '/partner/dashboard', '0', NULL, 'Sent', '2026-12-18 15:52:22');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('30', '5', 'Commission Approved: COM-2026-004', 'Commission of ₹1,42,500 has been approved for payout.', 'Info', 'In-App', 'commission', '5', '/partner/dashboard', '0', NULL, 'Sent', '2026-12-18 15:52:23');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('31', '5', 'Commission Paid: COM-2026-004', 'Payout of ₹1,42,500 released (Ref: UTR-AUDIT-999).', 'Success', 'In-App', 'commission', '5', '/partner/dashboard', '0', NULL, 'Sent', '2026-12-18 15:52:23');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('32', '2', 'Property Inspection Scheduled', 'Inspection assigned for property #1 on 2026-12-18.', 'Task', 'In-App', 'inspection', '4', '/inspections', '0', NULL, 'Sent', '2026-12-18 15:52:27');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('33', '4', 'New Maintenance Ticket MNT-2026-003', 'Audit Tap Leak (BRP-2026-002)', 'Warning', 'In-App', 'maintenance', '3', '/maintenance', '0', NULL, 'Sent', '2026-12-18 15:52:28');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('34', '4', 'Maintenance Assigned #3', 'Maintenance ticket #3 assigned to you (Resolved).', 'Task', 'In-App', 'maintenance', '3', '/maintenance', '0', NULL, 'Sent', '2026-12-18 15:52:28');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('35', '2', 'Follow-up Reminder: LD-2026-002', 'Lead Ritesh Agarwal (9820554444) needs follow-up.', 'Warning', 'In-App', 'lead', '2', '/leads', '0', NULL, 'Sent', '2026-12-18 15:52:30');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('36', '2', 'Follow-up Reminder: LD-2026-003', 'Lead Sonia Malhotra (9820778899) needs follow-up.', 'Warning', 'In-App', 'lead', '3', '/leads', '0', NULL, 'Sent', '2026-12-18 15:52:30');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('37', '9', 'Follow-up Reminder: LD-2026-005', 'Lead Tanvi Gokhale (9820334455) needs follow-up.', 'Warning', 'In-App', 'lead', '5', '/leads', '0', NULL, 'Sent', '2026-12-18 15:52:30');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('38', '2', 'Follow-up Reminder: LD-2026-006', 'Lead Deepak Bhatia (9820449900) needs follow-up.', 'Warning', 'In-App', 'lead', '6', '/leads', '0', NULL, 'Sent', '2026-12-18 15:52:30');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('39', '2', 'New Task: TSK-2026-009', 'Audit Proof Task', 'Task', 'In-App', 'task', '12', '/tasks', '0', NULL, 'Sent', '2026-12-18 15:53:01');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('40', '1', 'Task Update: TSK-2026-009', 'Staff updated \'Audit Proof Task\' to Completed.', 'Task', 'In-App', 'task', '12', '/admin/staff', '1', '2026-12-18 15:56:12', 'Sent', '2026-12-18 15:53:05');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('41', '2', 'Task Approved: TSK-2026-009', 'Audit approved', 'Task', 'In-App', 'task', '12', '/tasks', '0', NULL, 'Sent', '2026-12-18 15:53:05');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('42', '8', 'New Lead Assigned: LD-2026-008', 'Lead Audit Partner Prospect (Warm) assigned to you.', 'Info', 'In-App', 'lead', '10', '/leads', '0', NULL, 'Sent', '2026-12-18 15:53:09');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('43', '5', 'Commission Generated', 'Commission of ₹1,50,000 generated for deal #7.', 'Success', 'In-App', 'deal', '7', '/partner/dashboard', '0', NULL, 'Sent', '2026-12-18 15:53:10');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('44', '5', 'Commission Approved: COM-2026-004', 'Commission of ₹1,42,500 has been approved for payout.', 'Info', 'In-App', 'commission', '6', '/partner/dashboard', '0', NULL, 'Sent', '2026-12-18 15:53:11');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('45', '5', 'Commission Paid: COM-2026-004', 'Payout of ₹1,42,500 released (Ref: UTR-AUDIT-999).', 'Success', 'In-App', 'commission', '6', '/partner/dashboard', '0', NULL, 'Sent', '2026-12-18 15:53:11');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('46', '2', 'Property Inspection Scheduled', 'Inspection assigned for property #1 on 2026-12-18.', 'Task', 'In-App', 'inspection', '5', '/inspections', '0', NULL, 'Sent', '2026-12-18 15:53:15');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('47', '4', 'New Maintenance Ticket MNT-2026-003', 'Audit Tap Leak (BRP-2026-002)', 'Warning', 'In-App', 'maintenance', '4', '/maintenance', '0', NULL, 'Sent', '2026-12-18 15:53:16');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('48', '4', 'Maintenance Assigned #4', 'Maintenance ticket #4 assigned to you (Resolved).', 'Task', 'In-App', 'maintenance', '4', '/maintenance', '0', NULL, 'Sent', '2026-12-18 15:53:16');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('49', '2', 'Follow-up Reminder: LD-2026-002', 'Lead Ritesh Agarwal (9820554444) needs follow-up.', 'Warning', 'In-App', 'lead', '2', '/leads', '0', NULL, 'Sent', '2026-12-18 15:53:18');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('50', '2', 'Follow-up Reminder: LD-2026-003', 'Lead Sonia Malhotra (9820778899) needs follow-up.', 'Warning', 'In-App', 'lead', '3', '/leads', '0', NULL, 'Sent', '2026-12-18 15:53:18');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('51', '9', 'Follow-up Reminder: LD-2026-005', 'Lead Tanvi Gokhale (9820334455) needs follow-up.', 'Warning', 'In-App', 'lead', '5', '/leads', '0', NULL, 'Sent', '2026-12-18 15:53:18');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('52', '2', 'Follow-up Reminder: LD-2026-006', 'Lead Deepak Bhatia (9820449900) needs follow-up.', 'Warning', 'In-App', 'lead', '6', '/leads', '0', NULL, 'Sent', '2026-12-18 15:53:18');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('53', '1', 'Reassignment Request: TSK-2026-001', 'Rajesh Sharma requested reassignment of \'Complete KYC & Loan Sanction Verification for Ritesh Agarwal\'. Reason: Audit reassign test', 'Alert', 'In-App', 'task', '1', '/admin/staff', '0', NULL, 'Sent', '2026-12-18 16:14:37');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('54', '9', 'New Lead Assigned: LD-2026-008', 'Lead Verification Prospect CP (Warm) assigned to you.', 'Info', 'In-App', 'lead', '11', '/leads', '0', NULL, 'Sent', '2026-12-18 16:40:50');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('55', '5', 'Commission Generated', 'Commission of ₹3,00,000 (Rule v1) generated for deal #8.', 'Success', 'In-App', 'deal', '8', '/partner/dashboard', '0', NULL, 'Sent', '2026-12-18 16:40:53');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `channel`, `reference_type`, `reference_id`, `action_url`, `is_read`, `read_at`, `delivery_status`, `created_at`) VALUES ('56', '9', 'New Lead Assigned: LD-2026-012', 'Lead Verification Prospect CP (Warm) assigned to you.', 'Info', 'In-App', 'lead', '12', '/leads', '0', NULL, 'Sent', '2026-12-18 16:42:42');

DROP TABLE IF EXISTS `opportunities`;
CREATE TABLE `opportunities` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `opportunity_code` varchar(30) NOT NULL,
  `lead_id` int(11) unsigned DEFAULT NULL,
  `inquiry_id` int(11) unsigned DEFAULT NULL,
  `customer_id` int(11) unsigned NOT NULL,
  `property_id` int(11) unsigned DEFAULT NULL,
  `assigned_staff_id` int(11) unsigned DEFAULT NULL,
  `channel_partner_id` int(11) unsigned DEFAULT NULL,
  `service_type_id` int(11) unsigned DEFAULT NULL,
  `estimated_value` decimal(14,2) NOT NULL DEFAULT 0.00,
  `probability` int(3) NOT NULL DEFAULT 50,
  `stage` enum('Opportunity Created','Negotiation','Booking','Documentation','Deal Successful','Deal On Hold','Deal Unsuccessful') NOT NULL DEFAULT 'Opportunity Created',
  `expected_close_date` date DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `opportunity_code` (`opportunity_code`),
  KEY `opportunities_lead_id_foreign` (`lead_id`),
  KEY `opportunities_customer_id_foreign` (`customer_id`),
  KEY `opportunities_property_id_foreign` (`property_id`),
  CONSTRAINT `opportunities_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `opportunities_lead_id_foreign` FOREIGN KEY (`lead_id`) REFERENCES `leads` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `opportunities_property_id_foreign` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `opportunities` (`id`, `opportunity_code`, `lead_id`, `inquiry_id`, `customer_id`, `property_id`, `assigned_staff_id`, `channel_partner_id`, `service_type_id`, `estimated_value`, `probability`, `stage`, `expected_close_date`, `notes`, `created_at`, `updated_at`) VALUES ('1', 'OPP-2026-001', '1', NULL, '3', '3', '2', '1', '1', '115000000.00', '100', 'Deal Successful', '2026-10-25', NULL, '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `opportunities` (`id`, `opportunity_code`, `lead_id`, `inquiry_id`, `customer_id`, `property_id`, `assigned_staff_id`, `channel_partner_id`, `service_type_id`, `estimated_value`, `probability`, `stage`, `expected_close_date`, `notes`, `created_at`, `updated_at`) VALUES ('2', 'OPP-2026-002', '2', NULL, '6', '6', '2', '1', '1', '42500000.00', '85', 'Booking', '2026-12-28', NULL, '2026-12-17 16:13:55', '2026-12-17 16:13:55');

DROP TABLE IF EXISTS `owners`;
CREATE TABLE `owners` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `customer_id` int(11) unsigned NOT NULL,
  `user_id` int(11) unsigned DEFAULT NULL,
  `owner_code` varchar(30) NOT NULL,
  `bank_name` varchar(100) DEFAULT NULL,
  `account_number` varchar(40) DEFAULT NULL,
  `ifsc_code` varchar(20) DEFAULT NULL,
  `pan_number` varchar(20) DEFAULT NULL,
  `gst_number` varchar(30) DEFAULT NULL,
  `payout_preference` varchar(40) NOT NULL DEFAULT 'Bank Transfer',
  `notes` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `customer_id` (`customer_id`),
  UNIQUE KEY `owner_code` (`owner_code`),
  KEY `owners_user_id_foreign` (`user_id`),
  CONSTRAINT `owners_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `owners_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `owners` (`id`, `customer_id`, `user_id`, `owner_code`, `bank_name`, `account_number`, `ifsc_code`, `pan_number`, `gst_number`, `payout_preference`, `notes`, `is_active`, `created_at`, `updated_at`) VALUES ('1', '1', '6', 'OWN-001', 'HDFC Bank', '50100234567890', 'HDFC0000240', 'ABCDE1234F', NULL, 'NEFT', NULL, '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `owners` (`id`, `customer_id`, `user_id`, `owner_code`, `bank_name`, `account_number`, `ifsc_code`, `pan_number`, `gst_number`, `payout_preference`, `notes`, `is_active`, `created_at`, `updated_at`) VALUES ('2', '5', NULL, 'OWN-002', 'ICICI Bank', '000401998877', 'ICIC0000004', 'PQRST3456L', NULL, 'NEFT', NULL, '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');

DROP TABLE IF EXISTS `payment_types`;
CREATE TABLE `payment_types` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(80) NOT NULL,
  `code` varchar(30) NOT NULL,
  `requires_reference` tinyint(1) NOT NULL DEFAULT 1,
  `description` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `payment_types` (`id`, `name`, `code`, `requires_reference`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('1', 'NEFT / RTGS / IMPS', 'NEFT', '1', NULL, '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `payment_types` (`id`, `name`, `code`, `requires_reference`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('2', 'UPI', 'UPI', '1', NULL, '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `payment_types` (`id`, `name`, `code`, `requires_reference`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('3', 'Cheque / Demand Draft', 'CHEQUE', '1', NULL, '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `payment_types` (`id`, `name`, `code`, `requires_reference`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('4', 'Credit / Debit Card', 'CARD', '1', NULL, '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `payment_types` (`id`, `name`, `code`, `requires_reference`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('5', 'Cash', 'CASH', '0', NULL, '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');

DROP TABLE IF EXISTS `payments`;
CREATE TABLE `payments` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `receipt_number` varchar(40) NOT NULL,
  `invoice_id` int(11) unsigned NOT NULL,
  `customer_id` int(11) unsigned NOT NULL,
  `payment_type_id` int(11) unsigned DEFAULT NULL,
  `payment_date` date NOT NULL,
  `amount` decimal(14,2) NOT NULL DEFAULT 0.00,
  `is_advance` tinyint(1) NOT NULL DEFAULT 0,
  `is_refund` tinyint(1) NOT NULL DEFAULT 0,
  `reference_number` varchar(80) DEFAULT NULL,
  `bank_name` varchar(100) DEFAULT NULL,
  `reconciliation_status` enum('Unreconciled','Reconciled') NOT NULL DEFAULT 'Reconciled',
  `reconciled_by` int(11) unsigned DEFAULT NULL,
  `reconciled_at` datetime DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `recorded_by` int(11) unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `receipt_number` (`receipt_number`),
  UNIQUE KEY `uq_payments_reference_number` (`reference_number`),
  KEY `payments_invoice_id_foreign` (`invoice_id`),
  KEY `payments_customer_id_foreign` (`customer_id`),
  KEY `payments_payment_type_id_foreign` (`payment_type_id`),
  CONSTRAINT `payments_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `payments_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE,
  CONSTRAINT `payments_payment_type_id_foreign` FOREIGN KEY (`payment_type_id`) REFERENCES `payment_types` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `payments` (`id`, `receipt_number`, `invoice_id`, `customer_id`, `payment_type_id`, `payment_date`, `amount`, `is_advance`, `is_refund`, `reference_number`, `bank_name`, `reconciliation_status`, `reconciled_by`, `reconciled_at`, `notes`, `recorded_by`, `created_at`, `updated_at`) VALUES ('1', 'RCPT-2026-0001', '1', '3', '1', '2026-10-30', '2714000.00', '0', '0', 'UTR9988776655', 'Kotak Mahindra Bank', 'Reconciled', '4', '2026-12-17 16:13:55', NULL, '4', '2026-10-30 15:00:00', '2026-12-17 16:13:55');
INSERT INTO `payments` (`id`, `receipt_number`, `invoice_id`, `customer_id`, `payment_type_id`, `payment_date`, `amount`, `is_advance`, `is_refund`, `reference_number`, `bank_name`, `reconciliation_status`, `reconciled_by`, `reconciled_at`, `notes`, `recorded_by`, `created_at`, `updated_at`) VALUES ('2', 'RCPT-2026-0002', '2', '2', '2', '2026-11-04', '82000.00', '0', '0', 'UPI4455667788', 'HDFC Bank', 'Reconciled', '4', '2026-12-17 16:13:55', NULL, '4', '2026-11-04 12:30:00', '2026-12-17 16:13:55');
INSERT INTO `payments` (`id`, `receipt_number`, `invoice_id`, `customer_id`, `payment_type_id`, `payment_date`, `amount`, `is_advance`, `is_refund`, `reference_number`, `bank_name`, `reconciliation_status`, `reconciled_by`, `reconciled_at`, `notes`, `recorded_by`, `created_at`, `updated_at`) VALUES ('3', 'RCPT-2026-0003', '3', '2', '2', '2026-12-05', '40000.00', '0', '0', 'UPI9911223344', 'HDFC Bank', 'Reconciled', '4', '2026-12-17 16:13:55', NULL, '4', '2026-12-05 11:20:00', '2026-12-17 16:13:55');
INSERT INTO `payments` (`id`, `receipt_number`, `invoice_id`, `customer_id`, `payment_type_id`, `payment_date`, `amount`, `is_advance`, `is_refund`, `reference_number`, `bank_name`, `reconciliation_status`, `reconciled_by`, `reconciled_at`, `notes`, `recorded_by`, `created_at`, `updated_at`) VALUES ('4', 'RCPT-2026-0004', '5', '6', '3', '2026-12-13', '200000.00', '1', '0', 'CHQ-458912', 'ICICI Bank', 'Unreconciled', NULL, NULL, NULL, '4', '2026-12-13 16:10:00', '2026-12-17 16:13:55');

DROP TABLE IF EXISTS `permissions`;
CREATE TABLE `permissions` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `module` varchar(60) NOT NULL,
  `action` varchar(60) NOT NULL,
  `slug` varchar(120) NOT NULL,
  `name` varchar(120) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `module` (`module`)
) ENGINE=InnoDB AUTO_INCREMENT=94 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('1', 'masters', 'view', 'masters.view', 'Masters - View', 'Permission to view in masters', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('2', 'masters', 'manage', 'masters.manage', 'Masters - Manage', 'Permission to manage in masters', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('3', 'properties', 'view', 'properties.view', 'Properties - View', 'Permission to view in properties', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('4', 'properties', 'create', 'properties.create', 'Properties - Create', 'Permission to create in properties', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('5', 'properties', 'edit', 'properties.edit', 'Properties - Edit', 'Permission to edit in properties', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('6', 'properties', 'delete', 'properties.delete', 'Properties - Delete', 'Permission to delete in properties', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('7', 'customers', 'view', 'customers.view', 'Customers - View', 'Permission to view in customers', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('8', 'customers', 'create', 'customers.create', 'Customers - Create', 'Permission to create in customers', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('9', 'customers', 'edit', 'customers.edit', 'Customers - Edit', 'Permission to edit in customers', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('10', 'customers', 'kyc_verify', 'customers.kyc_verify', 'Customers - Kyc Verify', 'Permission to kyc_verify in customers', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('11', 'leads', 'view', 'leads.view', 'Leads - View', 'Permission to view in leads', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('12', 'leads', 'create', 'leads.create', 'Leads - Create', 'Permission to create in leads', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('13', 'leads', 'edit', 'leads.edit', 'Leads - Edit', 'Permission to edit in leads', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('14', 'leads', 'assign', 'leads.assign', 'Leads - Assign', 'Permission to assign in leads', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('15', 'deals', 'view', 'deals.view', 'Deals - View', 'Permission to view in deals', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('16', 'deals', 'create', 'deals.create', 'Deals - Create', 'Permission to create in deals', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('17', 'deals', 'edit', 'deals.edit', 'Deals - Edit', 'Permission to edit in deals', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('18', 'deals', 'approve', 'deals.approve', 'Deals - Approve', 'Permission to approve in deals', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('19', 'agreements', 'view', 'agreements.view', 'Agreements - View', 'Permission to view in agreements', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('20', 'agreements', 'create', 'agreements.create', 'Agreements - Create', 'Permission to create in agreements', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('21', 'agreements', 'renew', 'agreements.renew', 'Agreements - Renew', 'Permission to renew in agreements', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('22', 'agreements', 'terminate', 'agreements.terminate', 'Agreements - Terminate', 'Permission to terminate in agreements', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('23', 'documents', 'view', 'documents.view', 'Documents - View', 'Permission to view in documents', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('24', 'documents', 'upload', 'documents.upload', 'Documents - Upload', 'Permission to upload in documents', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('25', 'documents', 'verify', 'documents.verify', 'Documents - Verify', 'Permission to verify in documents', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('26', 'documents', 'download', 'documents.download', 'Documents - Download', 'Permission to download in documents', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('27', 'invoices', 'view', 'invoices.view', 'Invoices - View', 'Permission to view in invoices', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('28', 'invoices', 'create', 'invoices.create', 'Invoices - Create', 'Permission to create in invoices', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('29', 'invoices', 'edit', 'invoices.edit', 'Invoices - Edit', 'Permission to edit in invoices', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('30', 'invoices', 'cancel', 'invoices.cancel', 'Invoices - Cancel', 'Permission to cancel in invoices', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('31', 'payments', 'view', 'payments.view', 'Payments - View', 'Permission to view in payments', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('32', 'payments', 'record', 'payments.record', 'Payments - Record', 'Permission to record in payments', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('33', 'payments', 'reconcile', 'payments.reconcile', 'Payments - Reconcile', 'Permission to reconcile in payments', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('34', 'expenses', 'view', 'expenses.view', 'Expenses - View', 'Permission to view in expenses', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('35', 'expenses', 'create', 'expenses.create', 'Expenses - Create', 'Permission to create in expenses', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('36', 'expenses', 'approve', 'expenses.approve', 'Expenses - Approve', 'Permission to approve in expenses', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('37', 'expenses', 'delete', 'expenses.delete', 'Expenses - Delete', 'Permission to delete in expenses', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('38', 'tasks', 'view', 'tasks.view', 'Tasks - View', 'Permission to view in tasks', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('39', 'tasks', 'create', 'tasks.create', 'Tasks - Create', 'Permission to create in tasks', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('40', 'tasks', 'update', 'tasks.update', 'Tasks - Update', 'Permission to update in tasks', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('41', 'tasks', 'escalate', 'tasks.escalate', 'Tasks - Escalate', 'Permission to escalate in tasks', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('42', 'telecalling', 'view', 'telecalling.view', 'Telecalling - View', 'Permission to view in telecalling', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('43', 'telecalling', 'log_call', 'telecalling.log_call', 'Telecalling - Log Call', 'Permission to log_call in telecalling', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('44', 'channel_partners', 'view', 'channel_partners.view', 'Channel Partners - View', 'Permission to view in channel_partners', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('45', 'channel_partners', 'manage', 'channel_partners.manage', 'Channel Partners - Manage', 'Permission to manage in channel_partners', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('46', 'channel_partners', 'approve_commission', 'channel_partners.approve_commission', 'Channel Partners - Approve Commission', 'Permission to approve_commission in channel_partners', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('47', 'reports', 'view', 'reports.view', 'Reports - View', 'Permission to view in reports', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('48', 'reports', 'export', 'reports.export', 'Reports - Export', 'Permission to export in reports', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('49', 'settings', 'view', 'settings.view', 'Settings - View', 'Permission to view in settings', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('50', 'settings', 'manage', 'settings.manage', 'Settings - Manage', 'Permission to manage in settings', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('51', 'users', 'view', 'users.view', 'Users - View', 'Permission to view in users', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('52', 'users', 'manage', 'users.manage', 'Users - Manage', 'Permission to manage in users', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('53', 'audit', 'view', 'audit.view', 'Audit - View', 'Permission to view in audit', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('54', 'properties', 'export', 'properties.export', 'Properties - Export', 'Permission to export in properties', '2026-12-17 20:37:34', '2026-12-17 20:37:34');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('55', 'properties', 'manage', 'properties.manage', 'Properties - Manage', 'Permission to manage in properties', '2026-12-17 20:37:34', '2026-12-17 20:37:34');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('56', 'customers', 'delete', 'customers.delete', 'Customers - Delete', 'Permission to delete in customers', '2026-12-17 20:37:34', '2026-12-17 20:37:34');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('57', 'customers', 'export', 'customers.export', 'Customers - Export', 'Permission to export in customers', '2026-12-17 20:37:34', '2026-12-17 20:37:34');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('58', 'leads', 'delete', 'leads.delete', 'Leads - Delete', 'Permission to delete in leads', '2026-12-17 20:37:34', '2026-12-17 20:37:34');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('59', 'leads', 'export', 'leads.export', 'Leads - Export', 'Permission to export in leads', '2026-12-17 20:37:34', '2026-12-17 20:37:34');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('60', 'telecalling', 'manage', 'telecalling.manage', 'Telecalling - Manage', 'Permission to manage in telecalling', '2026-12-17 20:37:34', '2026-12-17 20:37:34');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('61', 'deals', 'delete', 'deals.delete', 'Deals - Delete', 'Permission to delete in deals', '2026-12-17 20:37:34', '2026-12-17 20:37:34');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('62', 'deals', 'export', 'deals.export', 'Deals - Export', 'Permission to export in deals', '2026-12-17 20:37:34', '2026-12-17 20:37:34');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('63', 'agreements', 'edit', 'agreements.edit', 'Agreements - Edit', 'Permission to edit in agreements', '2026-12-17 20:37:34', '2026-12-17 20:37:34');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('64', 'agreements', 'export', 'agreements.export', 'Agreements - Export', 'Permission to export in agreements', '2026-12-17 20:37:34', '2026-12-17 20:37:34');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('65', 'documents', 'delete', 'documents.delete', 'Documents - Delete', 'Permission to delete in documents', '2026-12-17 20:37:34', '2026-12-17 20:37:34');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('66', 'invoices', 'delete', 'invoices.delete', 'Invoices - Delete', 'Permission to delete in invoices', '2026-12-17 20:37:34', '2026-12-17 20:37:34');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('67', 'invoices', 'approve', 'invoices.approve', 'Invoices - Approve', 'Permission to approve in invoices', '2026-12-17 20:37:34', '2026-12-17 20:37:34');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('68', 'invoices', 'export', 'invoices.export', 'Invoices - Export', 'Permission to export in invoices', '2026-12-17 20:37:34', '2026-12-17 20:37:34');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('69', 'payments', 'export', 'payments.export', 'Payments - Export', 'Permission to export in payments', '2026-12-17 20:37:34', '2026-12-17 20:37:34');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('70', 'expenses', 'edit', 'expenses.edit', 'Expenses - Edit', 'Permission to edit in expenses', '2026-12-17 20:37:34', '2026-12-17 20:37:34');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('71', 'expenses', 'export', 'expenses.export', 'Expenses - Export', 'Permission to export in expenses', '2026-12-17 20:37:34', '2026-12-17 20:37:34');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('72', 'tasks', 'delete', 'tasks.delete', 'Tasks - Delete', 'Permission to delete in tasks', '2026-12-17 20:37:34', '2026-12-17 20:37:34');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('73', 'tasks', 'manage', 'tasks.manage', 'Tasks - Manage', 'Permission to manage in tasks', '2026-12-17 20:37:34', '2026-12-17 20:37:34');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('74', 'inspections', 'view', 'inspections.view', 'Inspections - View', 'Permission to view in inspections', '2026-12-17 20:37:34', '2026-12-17 20:37:34');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('75', 'inspections', 'create', 'inspections.create', 'Inspections - Create', 'Permission to create in inspections', '2026-12-17 20:37:34', '2026-12-17 20:37:34');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('76', 'inspections', 'edit', 'inspections.edit', 'Inspections - Edit', 'Permission to edit in inspections', '2026-12-17 20:37:34', '2026-12-17 20:37:34');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('77', 'inspections', 'manage', 'inspections.manage', 'Inspections - Manage', 'Permission to manage in inspections', '2026-12-17 20:37:34', '2026-12-17 20:37:34');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('78', 'maintenance', 'view', 'maintenance.view', 'Maintenance - View', 'Permission to view in maintenance', '2026-12-17 20:37:34', '2026-12-17 20:37:34');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('79', 'maintenance', 'create', 'maintenance.create', 'Maintenance - Create', 'Permission to create in maintenance', '2026-12-17 20:37:34', '2026-12-17 20:37:34');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('80', 'maintenance', 'edit', 'maintenance.edit', 'Maintenance - Edit', 'Permission to edit in maintenance', '2026-12-17 20:37:34', '2026-12-17 20:37:34');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('81', 'maintenance', 'manage', 'maintenance.manage', 'Maintenance - Manage', 'Permission to manage in maintenance', '2026-12-17 20:37:34', '2026-12-17 20:37:34');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('82', 'channel_partners', 'create', 'channel_partners.create', 'Channel Partners - Create', 'Permission to create in channel_partners', '2026-12-17 20:37:34', '2026-12-17 20:37:34');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('83', 'channel_partners', 'edit', 'channel_partners.edit', 'Channel Partners - Edit', 'Permission to edit in channel_partners', '2026-12-17 20:37:34', '2026-12-17 20:37:34');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('84', 'channel_partners', 'verify', 'channel_partners.verify', 'Channel Partners - Verify', 'Permission to verify in channel_partners', '2026-12-17 20:37:34', '2026-12-17 20:37:34');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('85', 'properties', 'approve', 'properties.approve', 'Properties - Approve', 'Permission to approve in properties', '2026-12-17 21:19:44', '2026-12-17 21:19:44');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('86', 'leads', 'approve', 'leads.approve', 'Leads - Approve', 'Permission to approve in leads', '2026-12-17 21:19:44', '2026-12-17 21:19:44');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('87', 'telecalling', 'export', 'telecalling.export', 'Telecalling - Export', 'Permission to export in telecalling', '2026-12-17 21:19:44', '2026-12-17 21:19:44');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('88', 'agreements', 'approve', 'agreements.approve', 'Agreements - Approve', 'Permission to approve in agreements', '2026-12-17 21:19:44', '2026-12-17 21:19:44');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('89', 'tasks', 'approve', 'tasks.approve', 'Tasks - Approve', 'Permission to approve in tasks', '2026-12-17 21:19:44', '2026-12-17 21:19:44');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('90', 'tasks', 'export', 'tasks.export', 'Tasks - Export', 'Permission to export in tasks', '2026-12-17 21:19:44', '2026-12-17 21:19:44');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('91', 'inspections', 'approve', 'inspections.approve', 'Inspections - Approve', 'Permission to approve in inspections', '2026-12-17 21:19:44', '2026-12-17 21:19:44');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('92', 'maintenance', 'approve', 'maintenance.approve', 'Maintenance - Approve', 'Permission to approve in maintenance', '2026-12-17 21:19:44', '2026-12-17 21:19:44');
INSERT INTO `permissions` (`id`, `module`, `action`, `slug`, `name`, `description`, `created_at`, `updated_at`) VALUES ('93', 'channel_partners', 'export', 'channel_partners.export', 'Channel Partners - Export', 'Permission to export in channel_partners', '2026-12-17 21:19:44', '2026-12-17 21:19:44');

DROP TABLE IF EXISTS `possession_checklists`;
CREATE TABLE `possession_checklists` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `property_type_id` int(11) unsigned DEFAULT NULL,
  `items_json` longtext NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `possession_checklists_property_type_id_foreign` (`property_type_id`),
  CONSTRAINT `possession_checklists_property_type_id_foreign` FOREIGN KEY (`property_type_id`) REFERENCES `property_types` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `possession_checklists` (`id`, `name`, `property_type_id`, `items_json`, `is_active`, `created_at`, `updated_at`) VALUES ('1', 'Residential Flat Handover Checklist', '1', '[\"Main Door & Bedroom Keys Set\",\"Electricity Meter Reading Verified\",\"Water Supply & Plumbing Valves\",\"AC & Electrical Switchboards\",\"Wardrobes & Modular Kitchen Fittings\",\"Society Move-in NOC Issued\"]', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `possession_checklists` (`id`, `name`, `property_type_id`, `items_json`, `is_active`, `created_at`, `updated_at`) VALUES ('2', 'Commercial Office Handover Checklist', '2', '[\"Access Cards & Main Shutter Keys\",\"HVAC & Chiller Unit Test\",\"Fire NOC & Sprinkler Inspection\",\"Three-Phase Meter Reading\",\"Server Room & Fiber Duct Check\"]', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');

DROP TABLE IF EXISTS `possession_forms`;
CREATE TABLE `possession_forms` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `form_code` varchar(30) NOT NULL,
  `property_id` int(11) unsigned NOT NULL,
  `deal_id` int(11) unsigned DEFAULT NULL,
  `agreement_id` int(11) unsigned DEFAULT NULL,
  `customer_id` int(11) unsigned DEFAULT NULL,
  `checklist_id` int(11) unsigned DEFAULT NULL,
  `checklist_responses_json` longtext DEFAULT NULL,
  `handover_date` date DEFAULT NULL,
  `meter_reading_electric` varchar(50) DEFAULT NULL,
  `meter_reading_water` varchar(50) DEFAULT NULL,
  `keys_handed_over` int(4) NOT NULL DEFAULT 2,
  `payment_clearance_verified` tinyint(1) DEFAULT 0,
  `agreement_verified` tinyint(1) DEFAULT 0,
  `inspection_clearance_verified` tinyint(1) DEFAULT 0,
  `utility_docs_verified` tinyint(1) DEFAULT 0,
  `access_cards_count` int(4) DEFAULT 2,
  `remarks` text DEFAULT NULL,
  `status` enum('Draft','Completed') NOT NULL DEFAULT 'Draft',
  `signed_by_customer` tinyint(1) NOT NULL DEFAULT 0,
  `customer_acknowledgement_notes` varchar(255) DEFAULT NULL,
  `acknowledged_at` datetime DEFAULT NULL,
  `created_by` int(11) unsigned DEFAULT NULL,
  `approved_by` int(11) unsigned DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `form_code` (`form_code`),
  KEY `possession_forms_property_id_foreign` (`property_id`),
  KEY `possession_forms_checklist_id_foreign` (`checklist_id`),
  CONSTRAINT `possession_forms_checklist_id_foreign` FOREIGN KEY (`checklist_id`) REFERENCES `possession_checklists` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `possession_forms_property_id_foreign` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `properties`;
CREATE TABLE `properties` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `property_code` varchar(35) NOT NULL,
  `title` varchar(180) NOT NULL,
  `owner_id` int(11) unsigned DEFAULT NULL,
  `assigned_staff_id` int(11) unsigned DEFAULT NULL,
  `created_by` int(11) unsigned DEFAULT NULL,
  `zone_id` int(11) unsigned DEFAULT NULL,
  `location_id` int(11) unsigned DEFAULT NULL,
  `sub_location_id` int(11) unsigned DEFAULT NULL,
  `property_type_id` int(11) unsigned DEFAULT NULL,
  `sub_property_type_id` int(11) unsigned DEFAULT NULL,
  `builder_id` int(11) unsigned DEFAULT NULL,
  `building_id` int(11) unsigned DEFAULT NULL,
  `unit_number` varchar(40) DEFAULT NULL,
  `floor_number` varchar(20) DEFAULT NULL,
  `total_floors` int(5) DEFAULT NULL,
  `carpet_area` decimal(10,2) NOT NULL DEFAULT 0.00,
  `builtup_area` decimal(10,2) NOT NULL DEFAULT 0.00,
  `area_unit` varchar(20) NOT NULL DEFAULT 'Sq.Ft.',
  `bhk` varchar(20) DEFAULT NULL,
  `facing` varchar(30) DEFAULT NULL,
  `furnishing_status` enum('Unfurnished','Semi-Furnished','Fully Furnished') NOT NULL DEFAULT 'Semi-Furnished',
  `service_category` enum('Buy','Rent','Both') NOT NULL DEFAULT 'Buy',
  `expected_sale_price` decimal(14,2) NOT NULL DEFAULT 0.00,
  `expected_rent` decimal(12,2) NOT NULL DEFAULT 0.00,
  `security_deposit` decimal(12,2) NOT NULL DEFAULT 0.00,
  `maintenance_charges` decimal(10,2) NOT NULL DEFAULT 0.00,
  `possession_status` varchar(40) NOT NULL DEFAULT 'Ready to Move',
  `status` enum('Available','Reserved','Rented','Sold','Under Maintenance','Inactive') NOT NULL DEFAULT 'Available',
  `ownership_verified` tinyint(1) DEFAULT 0,
  `ownership_verified_by` int(11) unsigned DEFAULT NULL,
  `ownership_verified_at` datetime DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `amenities_json` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `qr_token` varchar(64) DEFAULT NULL,
  `qr_code_path` varchar(255) DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `property_code` (`property_code`),
  UNIQUE KEY `qr_token` (`qr_token`),
  KEY `properties_owner_id_foreign` (`owner_id`),
  KEY `properties_assigned_staff_id_foreign` (`assigned_staff_id`),
  KEY `properties_location_id_foreign` (`location_id`),
  KEY `properties_sub_location_id_foreign` (`sub_location_id`),
  KEY `properties_property_type_id_foreign` (`property_type_id`),
  KEY `properties_sub_property_type_id_foreign` (`sub_property_type_id`),
  KEY `properties_builder_id_foreign` (`builder_id`),
  KEY `properties_building_id_foreign` (`building_id`),
  KEY `status` (`status`),
  KEY `zone_id_location_id` (`zone_id`,`location_id`),
  CONSTRAINT `properties_assigned_staff_id_foreign` FOREIGN KEY (`assigned_staff_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `properties_builder_id_foreign` FOREIGN KEY (`builder_id`) REFERENCES `builders` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `properties_building_id_foreign` FOREIGN KEY (`building_id`) REFERENCES `buildings` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `properties_location_id_foreign` FOREIGN KEY (`location_id`) REFERENCES `locations` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `properties_owner_id_foreign` FOREIGN KEY (`owner_id`) REFERENCES `owners` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `properties_property_type_id_foreign` FOREIGN KEY (`property_type_id`) REFERENCES `property_types` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `properties_sub_location_id_foreign` FOREIGN KEY (`sub_location_id`) REFERENCES `sub_locations` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `properties_sub_property_type_id_foreign` FOREIGN KEY (`sub_property_type_id`) REFERENCES `sub_property_types` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `properties_zone_id_foreign` FOREIGN KEY (`zone_id`) REFERENCES `zones` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `properties` (`id`, `property_code`, `title`, `owner_id`, `assigned_staff_id`, `created_by`, `zone_id`, `location_id`, `sub_location_id`, `property_type_id`, `sub_property_type_id`, `builder_id`, `building_id`, `unit_number`, `floor_number`, `total_floors`, `carpet_area`, `builtup_area`, `area_unit`, `bhk`, `facing`, `furnishing_status`, `service_category`, `expected_sale_price`, `expected_rent`, `security_deposit`, `maintenance_charges`, `possession_status`, `status`, `ownership_verified`, `ownership_verified_by`, `ownership_verified_at`, `latitude`, `longitude`, `amenities_json`, `description`, `qr_token`, `qr_code_path`, `is_featured`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES ('1', 'BRP-2026-001', 'Sea-Facing 3 BHK Luxury Residence at Oberoi Bayview', '1', '2', NULL, '1', '1', '1', '1', '2', '3', '3', '1402', '14', '22', '1480.00', '1850.00', 'Sq.Ft.', '3 BHK', 'West', 'Fully Furnished', 'Both', '68500000.00', '185000.00', '600000.00', '12500.00', 'Ready to Move', 'Available', '0', NULL, NULL, '19.0605000', '72.8275000', '[\"Sea View\",\"2 Covered Parking\",\"Modular Kitchen\",\"Gym\",\"Concierge\"]', 'Vastu-compliant sea-facing 3 BHK luxury apartment in Pali Hill with private deck and imported marble flooring.', 'qr-brp-001-bandra', NULL, '1', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55', NULL);
INSERT INTO `properties` (`id`, `property_code`, `title`, `owner_id`, `assigned_staff_id`, `created_by`, `zone_id`, `location_id`, `sub_location_id`, `property_type_id`, `sub_property_type_id`, `builder_id`, `building_id`, `unit_number`, `floor_number`, `total_floors`, `carpet_area`, `builtup_area`, `area_unit`, `bhk`, `facing`, `furnishing_status`, `service_category`, `expected_sale_price`, `expected_rent`, `security_deposit`, `maintenance_charges`, `possession_status`, `status`, `ownership_verified`, `ownership_verified_by`, `ownership_verified_at`, `latitude`, `longitude`, `amenities_json`, `description`, `qr_token`, `qr_code_path`, `is_featured`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES ('2', 'BRP-2026-002', 'Hiranandani Regent Hill 2 BHK Lake-View Apartment', '1', '2', NULL, '2', '3', '3', '1', '1', '2', '2', '904', '9', '28', '920.00', '1180.00', 'Sq.Ft.', '2 BHK', 'East', 'Semi-Furnished', 'Rent', '32000000.00', '82000.00', '250000.00', '6500.00', 'Ready to Move', 'Rented', '0', NULL, NULL, '19.1192000', '72.9085000', '[\"Swimming Pool\",\"Clubhouse\",\"1 Parking\",\"24x7 Security\"]', 'Bright 2 BHK apartment overlooking Powai Lake, currently leased to verified corporate tenant.', 'qr-brp-002-powai', NULL, '1', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55', NULL);
INSERT INTO `properties` (`id`, `property_code`, `title`, `owner_id`, `assigned_staff_id`, `created_by`, `zone_id`, `location_id`, `sub_location_id`, `property_type_id`, `sub_property_type_id`, `builder_id`, `building_id`, `unit_number`, `floor_number`, `total_floors`, `carpet_area`, `builtup_area`, `area_unit`, `bhk`, `facing`, `furnishing_status`, `service_category`, `expected_sale_price`, `expected_rent`, `security_deposit`, `maintenance_charges`, `possession_status`, `status`, `ownership_verified`, `ownership_verified_by`, `ownership_verified_at`, `latitude`, `longitude`, `amenities_json`, `description`, `qr_token`, `qr_code_path`, `is_featured`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES ('3', 'BRP-2026-003', 'Lodha World Crest 4 BHK Sky Villa', '1', '2', NULL, '2', '4', '4', '1', '3', '1', '1', '3201', '32', '42', '2650.00', '3300.00', 'Sq.Ft.', '4 BHK', 'North-West', 'Fully Furnished', 'Buy', '115000000.00', '320000.00', '1200000.00', '22000.00', 'Ready to Move', 'Sold', '0', NULL, NULL, '19.0155000', '72.8180000', '[\"Private Lift Lobby\",\"Infinity Pool\",\"3 Covered Parking\",\"Sky Lounge\"]', 'Ultra-luxury 4 BHK residence on the 32nd floor with panoramic Arabian Sea views.', 'qr-brp-003-worli', NULL, '1', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55', NULL);
INSERT INTO `properties` (`id`, `property_code`, `title`, `owner_id`, `assigned_staff_id`, `created_by`, `zone_id`, `location_id`, `sub_location_id`, `property_type_id`, `sub_property_type_id`, `builder_id`, `building_id`, `unit_number`, `floor_number`, `total_floors`, `carpet_area`, `builtup_area`, `area_unit`, `bhk`, `facing`, `furnishing_status`, `service_category`, `expected_sale_price`, `expected_rent`, `security_deposit`, `maintenance_charges`, `possession_status`, `status`, `ownership_verified`, `ownership_verified_by`, `ownership_verified_at`, `latitude`, `longitude`, `amenities_json`, `description`, `qr_token`, `qr_code_path`, `is_featured`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES ('4', 'BRP-2026-004', 'Balaji Corporate Park Grade-A Plug & Play Office', '1', '8', NULL, '3', '5', '5', '2', '4', '2', '5', '801', '8', '14', '2400.00', '3000.00', 'Sq.Ft.', 'Office', 'North', 'Fully Furnished', 'Rent', '45000000.00', '195000.00', '800000.00', '18000.00', 'Ready to Move', 'Rented', '0', NULL, NULL, '19.0760000', '72.9995000', '[\"40 Workstations\",\"2 Conference Rooms\",\"Central AC\",\"100% Power Backup\"]', 'Ready-to-occupy IT/FinTech corporate office in Sector 17 Vashi near Palm Beach Road.', 'qr-brp-004-vashi', NULL, '0', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55', NULL);
INSERT INTO `properties` (`id`, `property_code`, `title`, `owner_id`, `assigned_staff_id`, `created_by`, `zone_id`, `location_id`, `sub_location_id`, `property_type_id`, `sub_property_type_id`, `builder_id`, `building_id`, `unit_number`, `floor_number`, `total_floors`, `carpet_area`, `builtup_area`, `area_unit`, `bhk`, `facing`, `furnishing_status`, `service_category`, `expected_sale_price`, `expected_rent`, `security_deposit`, `maintenance_charges`, `possession_status`, `status`, `ownership_verified`, `ownership_verified_by`, `ownership_verified_at`, `latitude`, `longitude`, `amenities_json`, `description`, `qr_token`, `qr_code_path`, `is_featured`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES ('5', 'BRP-2026-005', 'Godrej High Street Suites Commercial Showroom', '2', '9', NULL, '4', '6', '6', '2', '5', '4', '4', 'G-04', 'Ground', '18', '1650.00', '2050.00', 'Sq.Ft.', 'Retail', 'East', 'Unfurnished', 'Both', '38000000.00', '145000.00', '500000.00', '11000.00', 'Ready to Move', 'Available', '0', NULL, NULL, '18.5620000', '73.7840000', '[\"Main Road Frontage\",\"Double Height Ceiling\",\"Visitor Parking\"]', 'Prime high-street retail showroom on Balewadi High Street ideal for banks, clinics or flagship retail.', 'qr-brp-005-baner', NULL, '1', '1', '2026-12-17 16:13:55', '2026-12-18 15:53:10', NULL);
INSERT INTO `properties` (`id`, `property_code`, `title`, `owner_id`, `assigned_staff_id`, `created_by`, `zone_id`, `location_id`, `sub_location_id`, `property_type_id`, `sub_property_type_id`, `builder_id`, `building_id`, `unit_number`, `floor_number`, `total_floors`, `carpet_area`, `builtup_area`, `area_unit`, `bhk`, `facing`, `furnishing_status`, `service_category`, `expected_sale_price`, `expected_rent`, `security_deposit`, `maintenance_charges`, `possession_status`, `status`, `ownership_verified`, `ownership_verified_by`, `ownership_verified_at`, `latitude`, `longitude`, `amenities_json`, `description`, `qr_token`, `qr_code_path`, `is_featured`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES ('6', 'BRP-2026-006', 'Lokhandwala Classic 3 BHK Garden Apartment', '2', '2', NULL, '1', '2', '2', '1', '2', '3', '3', '502', '5', '16', '1220.00', '1510.00', 'Sq.Ft.', '3 BHK', 'South-East', 'Semi-Furnished', 'Buy', '42500000.00', '115000.00', '350000.00', '8500.00', 'Ready to Move', 'Reserved', '0', NULL, NULL, '19.1380000', '72.8265000', '[\"Garden View\",\"Kids Play Area\",\"Covered Parking\",\"Gym\"]', 'Spacious 3 BHK family residence in Lokhandwala Complex, 5 mins from Infinity Mall and Metro.', 'qr-brp-006-andheri', NULL, '0', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55', NULL);
INSERT INTO `properties` (`id`, `property_code`, `title`, `owner_id`, `assigned_staff_id`, `created_by`, `zone_id`, `location_id`, `sub_location_id`, `property_type_id`, `sub_property_type_id`, `builder_id`, `building_id`, `unit_number`, `floor_number`, `total_floors`, `carpet_area`, `builtup_area`, `area_unit`, `bhk`, `facing`, `furnishing_status`, `service_category`, `expected_sale_price`, `expected_rent`, `security_deposit`, `maintenance_charges`, `possession_status`, `status`, `ownership_verified`, `ownership_verified_by`, `ownership_verified_at`, `latitude`, `longitude`, `amenities_json`, `description`, `qr_token`, `qr_code_path`, `is_featured`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES ('7', 'BRP-2026-007', 'Baner Corner 2 BHK Smart Home', '2', '9', NULL, '4', '6', '6', '1', '1', '4', '4', '1103', '11', '18', '860.00', '1120.00', 'Sq.Ft.', '2 BHK', 'North', 'Semi-Furnished', 'Both', '12500000.00', '38000.00', '100000.00', '3500.00', 'Ready to Move', 'Available', '0', NULL, NULL, '18.5565000', '73.7901000', '[\"Smart Lock\",\"EV Charging\",\"Clubhouse\",\"Solar Water\"]', 'Modern 2 BHK smart home in Baner with quick access to Mumbai-Pune Expressway.', 'qr-brp-007-pune', NULL, '0', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55', NULL);
INSERT INTO `properties` (`id`, `property_code`, `title`, `owner_id`, `assigned_staff_id`, `created_by`, `zone_id`, `location_id`, `sub_location_id`, `property_type_id`, `sub_property_type_id`, `builder_id`, `building_id`, `unit_number`, `floor_number`, `total_floors`, `carpet_area`, `builtup_area`, `area_unit`, `bhk`, `facing`, `furnishing_status`, `service_category`, `expected_sale_price`, `expected_rent`, `security_deposit`, `maintenance_charges`, `possession_status`, `status`, `ownership_verified`, `ownership_verified_by`, `ownership_verified_at`, `latitude`, `longitude`, `amenities_json`, `description`, `qr_token`, `qr_code_path`, `is_featured`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES ('8', 'BRP-2026-008', 'Powai Boutique Office Suite 1200 SqFt', '1', '4', NULL, '2', '3', '3', '2', '4', '2', '2', '305', '3', '28', '1200.00', '1500.00', 'Sq.Ft.', 'Office', 'East', 'Fully Furnished', 'Rent', '28000000.00', '110000.00', '400000.00', '9500.00', 'Ready to Move', 'Under Maintenance', '0', NULL, NULL, '19.1150000', '72.9040000', '[\"18 Seats\",\"Cabin\",\"Pantry\",\"24x7 Security\"]', 'Boutique office space undergoing HVAC upgrade; ready for possession next week.', 'qr-brp-008-powai-off', NULL, '0', '1', '2026-12-17 16:13:55', '2026-12-17 21:28:26', NULL);

DROP TABLE IF EXISTS `property_documents`;
CREATE TABLE `property_documents` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `property_id` int(11) unsigned NOT NULL,
  `document_type_id` int(11) unsigned DEFAULT NULL,
  `title` varchar(150) NOT NULL,
  `file_name` varchar(180) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `document_hash` varchar(64) DEFAULT NULL,
  `checklist_category` varchar(60) DEFAULT NULL,
  `version` int(5) NOT NULL DEFAULT 1,
  `status` enum('Pending','Verified','Rejected','Expired') NOT NULL DEFAULT 'Pending',
  `verification_remarks` text DEFAULT NULL,
  `uploaded_by` int(11) unsigned DEFAULT NULL,
  `verified_by` int(11) unsigned DEFAULT NULL,
  `verified_at` datetime DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `property_documents_property_id_foreign` (`property_id`),
  KEY `property_documents_document_type_id_foreign` (`document_type_id`),
  CONSTRAINT `property_documents_document_type_id_foreign` FOREIGN KEY (`document_type_id`) REFERENCES `document_types` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `property_documents_property_id_foreign` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `property_images`;
CREATE TABLE `property_images` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `property_id` int(11) unsigned NOT NULL,
  `file_name` varchar(180) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `caption` varchar(150) DEFAULT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT 0,
  `sort_order` int(5) NOT NULL DEFAULT 1,
  `uploaded_by` int(11) unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `property_images_property_id_foreign` (`property_id`),
  CONSTRAINT `property_images_property_id_foreign` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `property_inspections`;
CREATE TABLE `property_inspections` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `property_id` int(11) unsigned NOT NULL,
  `inspector_id` int(11) unsigned DEFAULT NULL,
  `assigned_to` int(11) unsigned DEFAULT NULL,
  `parent_inspection_id` int(11) unsigned DEFAULT NULL,
  `is_reinspection` tinyint(1) DEFAULT 0,
  `reinspection_reason` varchar(255) DEFAULT NULL,
  `inspection_date` date NOT NULL,
  `condition_rating` enum('Excellent','Good','Fair','Needs Repair') NOT NULL DEFAULT 'Good',
  `status` enum('Scheduled','In Progress','Completed') DEFAULT 'Completed',
  `summary` text NOT NULL,
  `issues_found` text DEFAULT NULL,
  `checklist_json` longtext DEFAULT NULL,
  `photos_json` longtext DEFAULT NULL,
  `next_inspection_date` date DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `property_inspections_property_id_foreign` (`property_id`),
  CONSTRAINT `property_inspections_property_id_foreign` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `property_inspections` (`id`, `property_id`, `inspector_id`, `assigned_to`, `parent_inspection_id`, `is_reinspection`, `reinspection_reason`, `inspection_date`, `condition_rating`, `status`, `summary`, `issues_found`, `checklist_json`, `photos_json`, `next_inspection_date`, `created_at`) VALUES ('1', '1', '4', NULL, NULL, '0', NULL, '2026-11-15', 'Excellent', 'Completed', 'All fixtures, marble flooring and sea-facing balcony railing verified in prime condition.', NULL, NULL, NULL, '2027-05-15', '2026-12-17 16:13:55');
INSERT INTO `property_inspections` (`id`, `property_id`, `inspector_id`, `assigned_to`, `parent_inspection_id`, `is_reinspection`, `reinspection_reason`, `inspection_date`, `condition_rating`, `status`, `summary`, `issues_found`, `checklist_json`, `photos_json`, `next_inspection_date`, `created_at`) VALUES ('2', '2', '4', NULL, NULL, '0', NULL, '2026-10-20', 'Good', 'Completed', 'Routine tenant occupancy check completed. Plumbing and kitchen exhaust cleaned.', NULL, NULL, NULL, '2027-04-20', '2026-12-17 16:13:55');
INSERT INTO `property_inspections` (`id`, `property_id`, `inspector_id`, `assigned_to`, `parent_inspection_id`, `is_reinspection`, `reinspection_reason`, `inspection_date`, `condition_rating`, `status`, `summary`, `issues_found`, `checklist_json`, `photos_json`, `next_inspection_date`, `created_at`) VALUES ('3', '8', '4', NULL, NULL, '0', NULL, '2026-12-05', 'Needs Repair', 'Completed', 'AC duct servicing and false ceiling touch-up scheduled before leasing.', 'AC duct leakage near conference bay', NULL, NULL, '2026-12-22', '2026-12-17 16:13:55');

DROP TABLE IF EXISTS `property_types`;
CREATE TABLE `property_types` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(80) NOT NULL,
  `code` varchar(30) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `property_types` (`id`, `name`, `code`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('1', 'Residential', 'RES', 'Apartments, villas and penthouses', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `property_types` (`id`, `name`, `code`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('2', 'Commercial', 'COM', 'Offices, retail shops and showrooms', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `property_types` (`id`, `name`, `code`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('3', 'Industrial', 'IND', 'Warehouses and logistics units', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `property_types` (`id`, `name`, `code`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('4', 'Plot / Land', 'PLT', 'NA plots and development land', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');

DROP TABLE IF EXISTS `referrals`;
CREATE TABLE `referrals` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `channel_partner_id` int(11) unsigned NOT NULL,
  `lead_id` int(11) unsigned DEFAULT NULL,
  `customer_id` int(11) unsigned DEFAULT NULL,
  `property_id` int(11) unsigned DEFAULT NULL,
  `referral_code_used` varchar(30) NOT NULL,
  `status` enum('Submitted','Qualified','Deal Created','Converted','Rejected') NOT NULL DEFAULT 'Submitted',
  `notes` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `referrals_channel_partner_id_foreign` (`channel_partner_id`),
  KEY `referrals_lead_id_foreign` (`lead_id`),
  CONSTRAINT `referrals_channel_partner_id_foreign` FOREIGN KEY (`channel_partner_id`) REFERENCES `channel_partners` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `referrals_lead_id_foreign` FOREIGN KEY (`lead_id`) REFERENCES `leads` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `referrals` (`id`, `channel_partner_id`, `lead_id`, `customer_id`, `property_id`, `referral_code_used`, `status`, `notes`, `created_at`, `updated_at`) VALUES ('1', '1', '1', '3', '3', 'HORIZON-BR26', 'Converted', 'High-value Worli buyer referral', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `referrals` (`id`, `channel_partner_id`, `lead_id`, `customer_id`, `property_id`, `referral_code_used`, `status`, `notes`, `created_at`, `updated_at`) VALUES ('2', '1', '2', '6', '6', 'HORIZON-BR26', 'Deal Created', 'Andheri West 3 BHK booking', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `referrals` (`id`, `channel_partner_id`, `lead_id`, `customer_id`, `property_id`, `referral_code_used`, `status`, `notes`, `created_at`, `updated_at`) VALUES ('3', '1', '6', NULL, '1', 'HORIZON-BR26', 'Qualified', 'NRI buyer inquiry for Bandra West', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `referrals` (`id`, `channel_partner_id`, `lead_id`, `customer_id`, `property_id`, `referral_code_used`, `status`, `notes`, `created_at`, `updated_at`) VALUES ('4', '2', '4', NULL, '5', 'PRIME-PUN26', 'Qualified', 'Baner showroom prospect', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `referrals` (`id`, `channel_partner_id`, `lead_id`, `customer_id`, `property_id`, `referral_code_used`, `status`, `notes`, `created_at`, `updated_at`) VALUES ('8', '1', '11', NULL, '1', 'HORIZON-BR26', 'Submitted', NULL, '2026-12-18 16:40:50', '2026-12-18 16:40:50');

DROP TABLE IF EXISTS `role_permissions`;
CREATE TABLE `role_permissions` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `role_id` int(11) unsigned NOT NULL,
  `permission_id` int(11) unsigned NOT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `role_id_permission_id` (`role_id`,`permission_id`),
  KEY `role_permissions_permission_id_foreign` (`permission_id`),
  CONSTRAINT `role_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `role_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=191 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('1', '1', '1', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('2', '1', '2', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('3', '1', '3', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('4', '1', '4', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('5', '1', '5', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('6', '1', '6', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('7', '1', '7', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('8', '1', '8', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('9', '1', '9', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('10', '1', '10', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('11', '1', '11', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('12', '1', '12', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('13', '1', '13', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('14', '1', '14', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('15', '1', '15', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('16', '1', '16', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('17', '1', '17', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('18', '1', '18', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('19', '1', '19', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('20', '1', '20', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('21', '1', '21', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('22', '1', '22', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('23', '1', '23', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('24', '1', '24', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('25', '1', '25', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('26', '1', '26', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('27', '1', '27', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('28', '1', '28', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('29', '1', '29', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('30', '1', '30', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('31', '1', '31', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('32', '1', '32', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('33', '1', '33', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('34', '1', '34', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('35', '1', '35', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('36', '1', '36', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('37', '1', '37', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('38', '1', '38', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('39', '1', '39', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('40', '1', '40', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('41', '1', '41', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('42', '1', '42', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('43', '1', '43', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('44', '1', '44', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('45', '1', '45', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('46', '1', '46', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('47', '1', '47', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('48', '1', '48', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('49', '1', '49', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('50', '1', '50', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('51', '1', '51', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('52', '1', '52', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('53', '1', '53', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('73', '3', '11', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('74', '3', '12', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('75', '3', '13', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('76', '3', '42', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('77', '3', '43', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('78', '3', '3', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('79', '3', '7', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('80', '3', '38', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('81', '3', '40', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('82', '4', '3', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('83', '4', '5', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('84', '4', '7', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('85', '4', '10', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('86', '4', '23', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('87', '4', '24', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('88', '4', '25', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('89', '4', '26', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('90', '4', '19', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('91', '4', '20', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('92', '4', '21', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('93', '4', '22', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('94', '4', '27', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('95', '4', '28', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('96', '4', '29', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('97', '4', '31', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('98', '4', '32', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('99', '4', '33', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('100', '4', '34', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('101', '4', '35', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('102', '4', '38', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('103', '4', '40', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('104', '4', '47', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('105', '5', '44', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('106', '5', '11', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('107', '5', '12', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('108', '5', '15', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('109', '5', '3', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('110', '6', '3', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('111', '6', '19', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('112', '6', '23', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('113', '6', '26', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('114', '6', '27', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('115', '6', '31', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('116', '6', '34', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('117', '7', '19', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('118', '7', '23', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('119', '7', '26', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('120', '7', '27', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('121', '7', '31', '2026-12-17 16:13:55');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('122', '4', '74', '2026-12-17 20:37:34');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('123', '4', '75', '2026-12-17 20:37:34');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('124', '4', '76', '2026-12-17 20:37:34');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('125', '4', '77', '2026-12-17 20:37:34');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('126', '4', '78', '2026-12-17 20:37:34');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('127', '4', '79', '2026-12-17 20:37:34');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('128', '4', '80', '2026-12-17 20:37:34');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('129', '4', '81', '2026-12-17 20:37:34');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('130', '4', '44', '2026-12-17 20:37:34');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('131', '4', '84', '2026-12-17 20:37:34');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('136', '1', '63', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('137', '1', '64', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('138', '1', '88', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('139', '1', '82', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('140', '1', '83', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('141', '1', '84', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('142', '1', '93', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('143', '1', '56', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('144', '1', '57', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('145', '1', '61', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('146', '1', '62', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('147', '1', '65', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('148', '1', '70', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('149', '1', '71', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('150', '1', '74', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('151', '1', '75', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('152', '1', '76', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('153', '1', '77', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('154', '1', '91', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('155', '1', '66', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('156', '1', '67', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('157', '1', '68', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('158', '1', '58', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('159', '1', '59', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('160', '1', '86', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('161', '1', '78', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('162', '1', '79', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('163', '1', '80', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('164', '1', '81', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('165', '1', '92', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('166', '1', '69', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('167', '1', '54', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('168', '1', '55', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('169', '1', '85', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('170', '1', '72', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('171', '1', '73', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('172', '1', '89', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('173', '1', '90', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('174', '1', '60', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('175', '1', '87', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('176', '4', '48', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('177', '2', '3', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('178', '2', '4', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('179', '2', '5', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('180', '2', '7', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('181', '2', '8', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('182', '2', '9', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('183', '2', '11', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('184', '2', '12', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('185', '2', '13', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('186', '2', '15', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('187', '2', '16', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('188', '2', '17', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('189', '2', '38', '2026-12-17 21:19:44');
INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES ('190', '2', '40', '2026-12-17 21:19:44');

DROP TABLE IF EXISTS `roles`;
CREATE TABLE `roles` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(80) NOT NULL,
  `slug` varchar(50) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `dashboard_route` varchar(100) NOT NULL DEFAULT '/dashboard',
  `is_system` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `roles` (`id`, `name`, `slug`, `description`, `dashboard_route`, `is_system`, `is_active`, `created_at`, `updated_at`) VALUES ('1', 'Super Admin', 'super_admin', 'Unrestricted administrative control over Balaji Realty ERP', '/admin/dashboard', '1', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `roles` (`id`, `name`, `slug`, `description`, `dashboard_route`, `is_system`, `is_active`, `created_at`, `updated_at`) VALUES ('2', 'Staff', 'staff', 'Sales & relationship executive managing assigned leads, properties, customers and tasks', '/staff/dashboard', '1', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `roles` (`id`, `name`, `slug`, `description`, `dashboard_route`, `is_system`, `is_active`, `created_at`, `updated_at`) VALUES ('3', 'Telecaller', 'telecaller', 'Authorized Telecalling Staff inside Staff Dashboard', '/staff/dashboard', '1', '1', '2026-12-17 16:13:55', '2026-12-17 21:19:44');
INSERT INTO `roles` (`id`, `name`, `slug`, `description`, `dashboard_route`, `is_system`, `is_active`, `created_at`, `updated_at`) VALUES ('4', 'Operations Executive', 'operations', 'Operations manager overseeing KYC, documents, agreements, property status and invoices', '/operations/dashboard', '1', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `roles` (`id`, `name`, `slug`, `description`, `dashboard_route`, `is_system`, `is_active`, `created_at`, `updated_at`) VALUES ('5', 'Channel Partner', 'channel_partner', 'External broker/channel partner tracking referrals, deals and commissions', '/partner/dashboard', '1', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `roles` (`id`, `name`, `slug`, `description`, `dashboard_route`, `is_system`, `is_active`, `created_at`, `updated_at`) VALUES ('6', 'Property Owner', 'owner', 'Property owner portal for properties, agreements, rental income and expenses', '/portal', '1', '1', '2026-12-17 16:13:55', '2026-12-17 21:19:44');
INSERT INTO `roles` (`id`, `name`, `slug`, `description`, `dashboard_route`, `is_system`, `is_active`, `created_at`, `updated_at`) VALUES ('7', 'Tenant', 'tenant', 'Tenant portal for rented property, agreements, rent payments and maintenance', '/portal', '1', '1', '2026-12-17 16:13:55', '2026-12-17 21:19:44');

DROP TABLE IF EXISTS `service_types`;
CREATE TABLE `service_types` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(60) NOT NULL,
  `code` varchar(30) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `service_types` (`id`, `name`, `code`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('1', 'Buy', 'BUY', 'Property purchase advisory', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `service_types` (`id`, `name`, `code`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('2', 'Sell', 'SELL', 'Property sale mandate', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `service_types` (`id`, `name`, `code`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('3', 'Rent', 'RENT', 'Residential & commercial leasing', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');

DROP TABLE IF EXISTS `site_visits`;
CREATE TABLE `site_visits` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `lead_id` int(11) unsigned NOT NULL,
  `inquiry_id` int(11) unsigned DEFAULT NULL,
  `property_id` int(11) unsigned NOT NULL,
  `customer_id` int(11) unsigned DEFAULT NULL,
  `staff_id` int(11) unsigned NOT NULL,
  `scheduled_at` datetime NOT NULL,
  `visited_at` datetime DEFAULT NULL,
  `status` enum('Scheduled','Completed','Cancelled','No Show') NOT NULL DEFAULT 'Scheduled',
  `interest_rating` tinyint(2) DEFAULT NULL,
  `feedback` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `site_visits_lead_id_foreign` (`lead_id`),
  KEY `site_visits_property_id_foreign` (`property_id`),
  KEY `site_visits_staff_id_foreign` (`staff_id`),
  CONSTRAINT `site_visits_lead_id_foreign` FOREIGN KEY (`lead_id`) REFERENCES `leads` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `site_visits_property_id_foreign` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `site_visits_staff_id_foreign` FOREIGN KEY (`staff_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `site_visits` (`id`, `lead_id`, `inquiry_id`, `property_id`, `customer_id`, `staff_id`, `scheduled_at`, `visited_at`, `status`, `interest_rating`, `feedback`, `created_at`, `updated_at`) VALUES ('1', '2', NULL, '6', '6', '2', '2026-12-15 11:00:00', '2026-12-15 11:15:00', 'Completed', '5', 'Very happy with natural light and parking bay. Moving to booking.', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `site_visits` (`id`, `lead_id`, `inquiry_id`, `property_id`, `customer_id`, `staff_id`, `scheduled_at`, `visited_at`, `status`, `interest_rating`, `feedback`, `created_at`, `updated_at`) VALUES ('2', '3', NULL, '1', NULL, '2', '2026-12-19 16:30:00', NULL, 'Scheduled', NULL, NULL, '2026-12-17 16:13:55', '2026-12-17 16:13:55');

DROP TABLE IF EXISTS `staff_announcements`;
CREATE TABLE `staff_announcements` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(180) NOT NULL,
  `message` text NOT NULL,
  `target_user_id` int(11) unsigned DEFAULT NULL,
  `priority` enum('Normal','High','Urgent') NOT NULL DEFAULT 'Normal',
  `created_by` int(11) unsigned NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `target_user_id` (`target_user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `staff_announcements` (`id`, `title`, `message`, `target_user_id`, `priority`, `created_by`, `created_at`, `updated_at`) VALUES ('1', 'Q4 Site Visit Verification Protocol', 'All scheduled site visits must have customer consent captured and a follow-up note logged within 4 hours.', NULL, 'High', '1', '2026-12-17 21:19:44', '2026-12-17 21:19:44');
INSERT INTO `staff_announcements` (`id`, `title`, `message`, `target_user_id`, `priority`, `created_by`, `created_at`, `updated_at`) VALUES ('2', 'Bandra West Listing Proof Required', 'Rajesh: Please upload signed inspection photos for BRP-2026-001 before 6 PM.', '2', 'Urgent', '1', '2026-12-17 21:19:44', '2026-12-17 21:19:44');

DROP TABLE IF EXISTS `staff_profiles`;
CREATE TABLE `staff_profiles` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) unsigned NOT NULL,
  `staff_code` varchar(30) NOT NULL,
  `staff_type_id` int(11) unsigned DEFAULT NULL,
  `zone_id` int(11) unsigned DEFAULT NULL,
  `location_id` int(11) unsigned DEFAULT NULL,
  `assigned_zone_ids` text DEFAULT NULL,
  `assigned_location_ids` text DEFAULT NULL,
  `designation` varchar(100) DEFAULT NULL,
  `department` varchar(80) DEFAULT NULL,
  `joining_date` date DEFAULT NULL,
  `salary` decimal(12,2) NOT NULL DEFAULT 0.00,
  `commission_eligible` tinyint(1) NOT NULL DEFAULT 1,
  `reporting_manager_id` int(11) unsigned DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `kyc_status` enum('Pending','Submitted','Verified','Rejected') DEFAULT 'Pending',
  `kyc_verified_by` int(11) unsigned DEFAULT NULL,
  `kyc_remarks` varchar(255) DEFAULT NULL,
  `kyc_verified_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`),
  UNIQUE KEY `staff_code` (`staff_code`),
  KEY `staff_profiles_staff_type_id_foreign` (`staff_type_id`),
  KEY `staff_profiles_zone_id_foreign` (`zone_id`),
  KEY `staff_profiles_location_id_foreign` (`location_id`),
  CONSTRAINT `staff_profiles_location_id_foreign` FOREIGN KEY (`location_id`) REFERENCES `locations` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `staff_profiles_staff_type_id_foreign` FOREIGN KEY (`staff_type_id`) REFERENCES `staff_types` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `staff_profiles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `staff_profiles_zone_id_foreign` FOREIGN KEY (`zone_id`) REFERENCES `zones` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `staff_profiles` (`id`, `user_id`, `staff_code`, `staff_type_id`, `zone_id`, `location_id`, `assigned_zone_ids`, `assigned_location_ids`, `designation`, `department`, `joining_date`, `salary`, `commission_eligible`, `reporting_manager_id`, `is_active`, `kyc_status`, `kyc_verified_by`, `kyc_remarks`, `kyc_verified_at`, `created_at`, `updated_at`) VALUES ('1', '2', 'EMP-101', '1', '1', '1', '[1,2]', '[1,2,3]', 'Senior Relationship Manager', 'Sales & Leasing', '2024-04-01', '65000.00', '1', '1', '1', 'Verified', '4', NULL, NULL, '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `staff_profiles` (`id`, `user_id`, `staff_code`, `staff_type_id`, `zone_id`, `location_id`, `assigned_zone_ids`, `assigned_location_ids`, `designation`, `department`, `joining_date`, `salary`, `commission_eligible`, `reporting_manager_id`, `is_active`, `kyc_status`, `kyc_verified_by`, `kyc_remarks`, `kyc_verified_at`, `created_at`, `updated_at`) VALUES ('2', '3', 'EMP-102', '3', '1', '2', '[1,2,3]', '[1,2,3,4,5]', 'Lead Telecaller', 'Inside Sales', '2024-06-15', '32000.00', '0', '1', '1', 'Pending', NULL, NULL, NULL, '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `staff_profiles` (`id`, `user_id`, `staff_code`, `staff_type_id`, `zone_id`, `location_id`, `assigned_zone_ids`, `assigned_location_ids`, `designation`, `department`, `joining_date`, `salary`, `commission_eligible`, `reporting_manager_id`, `is_active`, `kyc_status`, `kyc_verified_by`, `kyc_remarks`, `kyc_verified_at`, `created_at`, `updated_at`) VALUES ('3', '4', 'EMP-103', '4', '2', '4', '[1,2,3,4]', '[1,2,3,4,5,6]', 'Operations Executive', 'Operations & Finance', '2024-03-10', '55000.00', '0', '1', '1', 'Pending', NULL, NULL, NULL, '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `staff_profiles` (`id`, `user_id`, `staff_code`, `staff_type_id`, `zone_id`, `location_id`, `assigned_zone_ids`, `assigned_location_ids`, `designation`, `department`, `joining_date`, `salary`, `commission_eligible`, `reporting_manager_id`, `is_active`, `kyc_status`, `kyc_verified_by`, `kyc_remarks`, `kyc_verified_at`, `created_at`, `updated_at`) VALUES ('4', '8', 'EMP-104', '2', '2', '3', '[2,3]', '[3,4,5]', 'Property Consultant', 'Sales & Leasing', '2024-08-01', '45000.00', '1', '1', '1', 'Pending', NULL, NULL, NULL, '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `staff_profiles` (`id`, `user_id`, `staff_code`, `staff_type_id`, `zone_id`, `location_id`, `assigned_zone_ids`, `assigned_location_ids`, `designation`, `department`, `joining_date`, `salary`, `commission_eligible`, `reporting_manager_id`, `is_active`, `kyc_status`, `kyc_verified_by`, `kyc_remarks`, `kyc_verified_at`, `created_at`, `updated_at`) VALUES ('5', '9', 'EMP-105', '2', '4', '6', '[4]', '[6]', 'Property Consultant', 'Pune Desk', '2025-01-10', '42000.00', '1', '1', '1', 'Pending', NULL, NULL, NULL, '2026-12-17 16:13:55', '2026-12-17 16:13:55');

DROP TABLE IF EXISTS `staff_types`;
CREATE TABLE `staff_types` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(80) NOT NULL,
  `code` varchar(30) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `staff_types` (`id`, `name`, `code`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('1', 'Senior Relationship Manager', 'SRM', 'Handles luxury & commercial deals', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `staff_types` (`id`, `name`, `code`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('2', 'Property Consultant', 'PC', 'Handles residential sales & rentals', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `staff_types` (`id`, `name`, `code`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('3', 'Telecalling Executive', 'TC', 'Handles inbound/outbound inquiries', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `staff_types` (`id`, `name`, `code`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('4', 'Operations & Compliance Lead', 'OPS', 'Handles KYC, agreements and billing', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');

DROP TABLE IF EXISTS `sub_locations`;
CREATE TABLE `sub_locations` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `location_id` int(11) unsigned NOT NULL,
  `name` varchar(120) NOT NULL,
  `landmark` varchar(150) DEFAULT NULL,
  `pincode` varchar(15) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `location_id` (`location_id`),
  CONSTRAINT `sub_locations_location_id_foreign` FOREIGN KEY (`location_id`) REFERENCES `locations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `sub_locations` (`id`, `location_id`, `name`, `landmark`, `pincode`, `is_active`, `created_at`, `updated_at`) VALUES ('1', '1', 'Pali Hill', 'Near Carter Road', '400050', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `sub_locations` (`id`, `location_id`, `name`, `landmark`, `pincode`, `is_active`, `created_at`, `updated_at`) VALUES ('2', '2', 'Lokhandwala Complex', 'Infinity Mall Road', '400053', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `sub_locations` (`id`, `location_id`, `name`, `landmark`, `pincode`, `is_active`, `created_at`, `updated_at`) VALUES ('3', '3', 'Hiranandani Gardens', 'Powai Lake Front', '400076', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `sub_locations` (`id`, `location_id`, `name`, `landmark`, `pincode`, `is_active`, `created_at`, `updated_at`) VALUES ('4', '4', 'Worli Sea Face', 'Coastal Promenade', '400018', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `sub_locations` (`id`, `location_id`, `name`, `landmark`, `pincode`, `is_active`, `created_at`, `updated_at`) VALUES ('5', '5', 'Sector 17 Vashi', 'Palm Beach Road', '400703', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `sub_locations` (`id`, `location_id`, `name`, `landmark`, `pincode`, `is_active`, `created_at`, `updated_at`) VALUES ('6', '6', 'Balewadi High Street', 'Pune IT Corridor', '411045', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');

DROP TABLE IF EXISTS `sub_property_types`;
CREATE TABLE `sub_property_types` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `property_type_id` int(11) unsigned NOT NULL,
  `name` varchar(80) NOT NULL,
  `code` varchar(30) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `property_type_id` (`property_type_id`),
  CONSTRAINT `sub_property_types_property_type_id_foreign` FOREIGN KEY (`property_type_id`) REFERENCES `property_types` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `sub_property_types` (`id`, `property_type_id`, `name`, `code`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('1', '1', '2 BHK Apartment', '2BHK', NULL, '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `sub_property_types` (`id`, `property_type_id`, `name`, `code`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('2', '1', '3 BHK Luxury Flat', '3BHK', NULL, '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `sub_property_types` (`id`, `property_type_id`, `name`, `code`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('3', '1', '4 BHK / Penthouse', 'PH', NULL, '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `sub_property_types` (`id`, `property_type_id`, `name`, `code`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('4', '2', 'Grade-A Office Space', 'OFF', NULL, '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `sub_property_types` (`id`, `property_type_id`, `name`, `code`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('5', '2', 'High-Street Retail Shop', 'RET', NULL, '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `sub_property_types` (`id`, `property_type_id`, `name`, `code`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('6', '3', 'Logistics Warehouse', 'WH', NULL, '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `sub_property_types` (`id`, `property_type_id`, `name`, `code`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('7', '4', 'Residential NA Plot', 'NAP', NULL, '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');

DROP TABLE IF EXISTS `system_settings`;
CREATE TABLE `system_settings` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `setting_group` varchar(60) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` longtext DEFAULT NULL,
  `value_type` enum('string','number','boolean','json') NOT NULL DEFAULT 'string',
  `description` varchar(255) DEFAULT NULL,
  `updated_by` int(11) unsigned DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`),
  KEY `setting_group` (`setting_group`)
) ENGINE=InnoDB AUTO_INCREMENT=44 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `system_settings` (`id`, `setting_group`, `setting_key`, `setting_value`, `value_type`, `description`, `updated_by`, `updated_at`) VALUES ('1', 'company', 'company_name', 'Balaji Realty', 'string', 'Registered company name', '1', '2026-12-17 16:13:55');
INSERT INTO `system_settings` (`id`, `setting_group`, `setting_key`, `setting_value`, `value_type`, `description`, `updated_by`, `updated_at`) VALUES ('2', 'company', 'company_tagline', 'Smart Real Estate Business Management ERP & CRM', 'string', 'Platform subtitle', '1', '2026-12-17 16:13:55');
INSERT INTO `system_settings` (`id`, `setting_group`, `setting_key`, `setting_value`, `value_type`, `description`, `updated_by`, `updated_at`) VALUES ('3', 'company', 'company_email', 'desk@balajirealty.com', 'string', 'Official contact email', '1', '2026-12-17 16:13:55');
INSERT INTO `system_settings` (`id`, `setting_group`, `setting_key`, `setting_value`, `value_type`, `description`, `updated_by`, `updated_at`) VALUES ('4', 'company', 'company_phone', '+91 22 4890 7700', 'string', 'Official helpline', '1', '2026-12-17 16:13:55');
INSERT INTO `system_settings` (`id`, `setting_group`, `setting_key`, `setting_value`, `value_type`, `description`, `updated_by`, `updated_at`) VALUES ('5', 'company', 'company_address', '1204, Balaji Trade Centre, Bandra Kurla Complex, Mumbai 400051', 'string', 'Registered office address', '1', '2026-12-17 16:13:55');
INSERT INTO `system_settings` (`id`, `setting_group`, `setting_key`, `setting_value`, `value_type`, `description`, `updated_by`, `updated_at`) VALUES ('6', 'company', 'company_gstin', '27AABCB4455M1Z8', 'string', 'Company GSTIN', '1', '2026-12-17 16:13:55');
INSERT INTO `system_settings` (`id`, `setting_group`, `setting_key`, `setting_value`, `value_type`, `description`, `updated_by`, `updated_at`) VALUES ('7', 'company', 'financial_year', '2026-27', 'string', 'Active financial year', '1', '2026-12-17 16:13:55');
INSERT INTO `system_settings` (`id`, `setting_group`, `setting_key`, `setting_value`, `value_type`, `description`, `updated_by`, `updated_at`) VALUES ('8', 'company', 'currency_symbol', 'INR', 'string', 'Display currency code', '1', '2026-12-17 16:13:55');
INSERT INTO `system_settings` (`id`, `setting_group`, `setting_key`, `setting_value`, `value_type`, `description`, `updated_by`, `updated_at`) VALUES ('9', 'workflow', 'require_consent_for_opportunity', '1', 'boolean', 'Require customer consent before moving lead to Opportunity', '1', '2026-12-17 16:13:55');
INSERT INTO `system_settings` (`id`, `setting_group`, `setting_key`, `setting_value`, `value_type`, `description`, `updated_by`, `updated_at`) VALUES ('10', 'workflow', 'auto_escalate_overdue_tasks', '1', 'boolean', 'Automatically flag and escalate overdue tasks', '1', '2026-12-17 16:13:55');
INSERT INTO `system_settings` (`id`, `setting_group`, `setting_key`, `setting_value`, `value_type`, `description`, `updated_by`, `updated_at`) VALUES ('11', 'workflow', 'task_escalation_hours', '24', 'number', 'Hours after deadline before escalation', '1', '2026-12-17 16:13:55');
INSERT INTO `system_settings` (`id`, `setting_group`, `setting_key`, `setting_value`, `value_type`, `description`, `updated_by`, `updated_at`) VALUES ('12', 'workflow', 'expense_approval_threshold', '10000', 'number', 'Expenses above threshold require Super Admin approval', '1', '2026-12-17 16:13:55');
INSERT INTO `system_settings` (`id`, `setting_group`, `setting_key`, `setting_value`, `value_type`, `description`, `updated_by`, `updated_at`) VALUES ('13', 'financial', 'invoice_prefix', 'BR', 'string', 'Invoice number prefix', '1', '2026-12-17 16:13:55');
INSERT INTO `system_settings` (`id`, `setting_group`, `setting_key`, `setting_value`, `value_type`, `description`, `updated_by`, `updated_at`) VALUES ('14', 'financial', 'default_tax_id', '1', 'number', 'Default tax rule ID', '1', '2026-12-17 16:13:55');
INSERT INTO `system_settings` (`id`, `setting_group`, `setting_key`, `setting_value`, `value_type`, `description`, `updated_by`, `updated_at`) VALUES ('15', 'financial', 'default_commission_percent', '2.00', 'number', 'Default brokerage percentage', '1', '2026-12-17 16:13:55');
INSERT INTO `system_settings` (`id`, `setting_group`, `setting_key`, `setting_value`, `value_type`, `description`, `updated_by`, `updated_at`) VALUES ('16', 'financial', 'default_partner_share_percent', '1.50', 'number', 'Default channel partner commission %', '1', '2026-12-17 16:13:55');
INSERT INTO `system_settings` (`id`, `setting_group`, `setting_key`, `setting_value`, `value_type`, `description`, `updated_by`, `updated_at`) VALUES ('17', 'financial', 'default_tds_percent', '5.00', 'number', 'TDS deduction % on partner commissions', '1', '2026-12-17 16:13:55');
INSERT INTO `system_settings` (`id`, `setting_group`, `setting_key`, `setting_value`, `value_type`, `description`, `updated_by`, `updated_at`) VALUES ('18', 'financial', 'late_fee_percent', '2.00', 'number', 'Late payment charge percentage', '1', '2026-12-17 16:13:55');
INSERT INTO `system_settings` (`id`, `setting_group`, `setting_key`, `setting_value`, `value_type`, `description`, `updated_by`, `updated_at`) VALUES ('19', 'notifications', 'whatsapp_provider', 'Demo Mode (Not Configured)', 'string', 'WhatsApp API mode', '1', '2026-12-17 16:13:55');
INSERT INTO `system_settings` (`id`, `setting_group`, `setting_key`, `setting_value`, `value_type`, `description`, `updated_by`, `updated_at`) VALUES ('20', 'notifications', 'sms_provider', 'Demo Mode (Not Configured)', 'string', 'SMS gateway mode', '1', '2026-12-17 16:13:55');
INSERT INTO `system_settings` (`id`, `setting_group`, `setting_key`, `setting_value`, `value_type`, `description`, `updated_by`, `updated_at`) VALUES ('21', 'notifications', 'smtp_status', 'Demo Mode (Local Log)', 'string', 'SMTP email status', '1', '2026-12-17 16:13:55');
INSERT INTO `system_settings` (`id`, `setting_group`, `setting_key`, `setting_value`, `value_type`, `description`, `updated_by`, `updated_at`) VALUES ('22', 'notifications', 'ai_chatbot_mode', 'Demo Mode (Rule-Based Realty Assistant)', 'string', 'AI Realty Chatbot mode', '1', '2026-12-17 16:13:55');
INSERT INTO `system_settings` (`id`, `setting_group`, `setting_key`, `setting_value`, `value_type`, `description`, `updated_by`, `updated_at`) VALUES ('23', 'notifications', 'expiry_alert_days', '[60,45,30,15,7]', 'json', 'Agreement expiry reminder intervals in days', '1', '2026-12-17 16:13:55');
INSERT INTO `system_settings` (`id`, `setting_group`, `setting_key`, `setting_value`, `value_type`, `description`, `updated_by`, `updated_at`) VALUES ('24', 'security', 'password_min_length', '8', 'number', 'Minimum password length', '1', '2026-12-17 16:13:55');
INSERT INTO `system_settings` (`id`, `setting_group`, `setting_key`, `setting_value`, `value_type`, `description`, `updated_by`, `updated_at`) VALUES ('25', 'security', 'max_login_attempts', '5', 'number', 'Failed attempts before temporary lockout', '1', '2026-12-17 16:13:55');
INSERT INTO `system_settings` (`id`, `setting_group`, `setting_key`, `setting_value`, `value_type`, `description`, `updated_by`, `updated_at`) VALUES ('26', 'security', 'lockout_minutes', '15', 'number', 'Account lockout duration in minutes', '1', '2026-12-17 16:13:55');
INSERT INTO `system_settings` (`id`, `setting_group`, `setting_key`, `setting_value`, `value_type`, `description`, `updated_by`, `updated_at`) VALUES ('27', 'security', 'session_timeout_minutes', '120', 'number', 'Idle session timeout', '1', '2026-12-17 16:13:55');
INSERT INTO `system_settings` (`id`, `setting_group`, `setting_key`, `setting_value`, `value_type`, `description`, `updated_by`, `updated_at`) VALUES ('28', 'security', 'enable_2fa_demo', '0', 'boolean', 'Two-factor authentication enforcement', '1', '2026-12-17 16:13:55');
INSERT INTO `system_settings` (`id`, `setting_group`, `setting_key`, `setting_value`, `value_type`, `description`, `updated_by`, `updated_at`) VALUES ('29', 'system', 'maintenance_mode', '0', 'boolean', 'Platform maintenance mode flag', '1', '2026-12-17 16:13:55');
INSERT INTO `system_settings` (`id`, `setting_group`, `setting_key`, `setting_value`, `value_type`, `description`, `updated_by`, `updated_at`) VALUES ('30', 'system', 'max_upload_mb', '10', 'number', 'Maximum file upload size in MB', '1', '2026-12-17 16:13:55');
INSERT INTO `system_settings` (`id`, `setting_group`, `setting_key`, `setting_value`, `value_type`, `description`, `updated_by`, `updated_at`) VALUES ('31', 'system', 'allowed_upload_extensions', 'jpg,jpeg,png,webp,pdf,doc,docx,xls,xlsx', 'string', 'Allowed file extensions', '1', '2026-12-17 16:13:55');
INSERT INTO `system_settings` (`id`, `setting_group`, `setting_key`, `setting_value`, `value_type`, `description`, `updated_by`, `updated_at`) VALUES ('32', 'workflow', 'task_priorities', 'Low,Medium,High,Urgent', 'string', 'Configured task priority levels', '1', '2026-12-17 20:37:34');
INSERT INTO `system_settings` (`id`, `setting_group`, `setting_key`, `setting_value`, `value_type`, `description`, `updated_by`, `updated_at`) VALUES ('33', 'workflow', 'lead_inactivity_hours', '48', 'number', 'Hours without follow-up before smart reminder fires', '1', '2026-12-17 20:37:34');
INSERT INTO `system_settings` (`id`, `setting_group`, `setting_key`, `setting_value`, `value_type`, `description`, `updated_by`, `updated_at`) VALUES ('34', 'workflow', 'enable_auto_reminders', '1', 'boolean', 'Enable smart follow-up & expiry reminder automation', '1', '2026-12-17 20:37:34');
INSERT INTO `system_settings` (`id`, `setting_group`, `setting_key`, `setting_value`, `value_type`, `description`, `updated_by`, `updated_at`) VALUES ('35', 'system', 'dashboard_show_charts', '1', 'boolean', 'Show analytics charts on dashboards', '1', '2026-12-17 20:37:34');
INSERT INTO `system_settings` (`id`, `setting_group`, `setting_key`, `setting_value`, `value_type`, `description`, `updated_by`, `updated_at`) VALUES ('36', 'system', 'dashboard_show_recent_activity', '1', 'boolean', 'Show audit activity feed on Super Admin dashboard', '1', '2026-12-17 20:37:34');
INSERT INTO `system_settings` (`id`, `setting_group`, `setting_key`, `setting_value`, `value_type`, `description`, `updated_by`, `updated_at`) VALUES ('37', 'notifications', 'ai_api_key', '', 'string', 'External AI API Key (leave empty for Demo Mode)', '1', '2026-12-17 20:37:34');
INSERT INTO `system_settings` (`id`, `setting_group`, `setting_key`, `setting_value`, `value_type`, `description`, `updated_by`, `updated_at`) VALUES ('38', 'notifications', 'ai_provider', 'Demo Mode', 'string', 'AI provider (OpenAI / Gemini / Demo Mode)', '1', '2026-12-17 20:37:34');
INSERT INTO `system_settings` (`id`, `setting_group`, `setting_key`, `setting_value`, `value_type`, `description`, `updated_by`, `updated_at`) VALUES ('39', 'system', 'map_api_key', '', 'string', 'Commercial Map API Key (empty = OpenStreetMap Demo Mode)', '1', '2026-12-17 20:37:34');
INSERT INTO `system_settings` (`id`, `setting_group`, `setting_key`, `setting_value`, `value_type`, `description`, `updated_by`, `updated_at`) VALUES ('40', 'notifications', 'ai_api_url', 'https://api.openai.com/v1/chat/completions', 'string', 'External AI chat completions endpoint', '1', '2026-12-17 21:19:43');
INSERT INTO `system_settings` (`id`, `setting_group`, `setting_key`, `setting_value`, `value_type`, `description`, `updated_by`, `updated_at`) VALUES ('41', 'notifications', 'ai_model', 'gpt-4o-mini', 'string', 'External AI model identifier when API key is configured', '1', '2026-12-17 21:19:43');
INSERT INTO `system_settings` (`id`, `setting_group`, `setting_key`, `setting_value`, `value_type`, `description`, `updated_by`, `updated_at`) VALUES ('42', 'workflow', 'staff_monthly_deals_target', '3', 'number', 'Monthly closed deals target per staff member', '1', '2026-12-18 16:11:00');
INSERT INTO `system_settings` (`id`, `setting_group`, `setting_key`, `setting_value`, `value_type`, `description`, `updated_by`, `updated_at`) VALUES ('43', 'workflow', 'staff_monthly_calls_target', '30', 'number', 'Monthly telecalling / follow-up target per staff member', '1', '2026-12-18 16:11:00');

DROP TABLE IF EXISTS `task_updates`;
CREATE TABLE `task_updates` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `task_id` int(11) unsigned NOT NULL,
  `user_id` int(11) unsigned NOT NULL,
  `update_type` enum('Comment','Status Change','Attachment','Escalation','Reassignment') NOT NULL DEFAULT 'Comment',
  `comment` text NOT NULL,
  `attachment_path` varchar(255) DEFAULT NULL,
  `old_status` varchar(30) DEFAULT NULL,
  `new_status` varchar(30) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `task_updates_task_id_foreign` (`task_id`),
  KEY `task_updates_user_id_foreign` (`user_id`),
  CONSTRAINT `task_updates_task_id_foreign` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `task_updates_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `task_updates` (`id`, `task_id`, `user_id`, `update_type`, `comment`, `attachment_path`, `old_status`, `new_status`, `created_at`) VALUES ('1', '1', '2', 'Status Change', 'Collected PAN copy; awaiting HDFC sanction letter by tomorrow.', NULL, 'Pending', 'In Progress', '2026-12-17 16:13:55');
INSERT INTO `task_updates` (`id`, `task_id`, `user_id`, `update_type`, `comment`, `attachment_path`, `old_status`, `new_status`, `created_at`) VALUES ('2', '5', '4', 'Status Change', 'Uploaded certified Index II and stamped receipt.', NULL, 'In Progress', 'Completed', '2026-12-17 16:13:55');
INSERT INTO `task_updates` (`id`, `task_id`, `user_id`, `update_type`, `comment`, `attachment_path`, `old_status`, `new_status`, `created_at`) VALUES ('3', '1', '2', '', 'Verified lock & keys live test', NULL, 'In Progress', 'Completed', '2026-12-17 21:27:51');
INSERT INTO `task_updates` (`id`, `task_id`, `user_id`, `update_type`, `comment`, `attachment_path`, `old_status`, `new_status`, `created_at`) VALUES ('4', '1', '2', '', 'Verified lock & keys live test', NULL, 'Completed', 'Completed', '2026-12-17 21:28:28');
INSERT INTO `task_updates` (`id`, `task_id`, `user_id`, `update_type`, `comment`, `attachment_path`, `old_status`, `new_status`, `created_at`) VALUES ('5', '2', '1', 'Escalation', 'Automatically escalated due to missed deadline.', NULL, 'Overdue', 'Escalated', '2026-12-18 15:47:17');
INSERT INTO `task_updates` (`id`, `task_id`, `user_id`, `update_type`, `comment`, `attachment_path`, `old_status`, `new_status`, `created_at`) VALUES ('6', '4', '1', 'Escalation', 'Automatically escalated due to missed deadline.', NULL, 'Pending', 'Escalated', '2026-12-18 15:47:17');

DROP TABLE IF EXISTS `tasks`;
CREATE TABLE `tasks` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `task_code` varchar(30) NOT NULL,
  `title` varchar(180) NOT NULL,
  `description` text DEFAULT NULL,
  `assigned_to` int(11) unsigned NOT NULL,
  `assigned_by` int(11) unsigned NOT NULL,
  `team_label` varchar(80) DEFAULT NULL,
  `property_id` int(11) unsigned DEFAULT NULL,
  `customer_id` int(11) unsigned DEFAULT NULL,
  `lead_id` int(11) unsigned DEFAULT NULL,
  `deal_id` int(11) unsigned DEFAULT NULL,
  `priority` enum('Low','Medium','High','Urgent') NOT NULL DEFAULT 'Medium',
  `start_date` date DEFAULT NULL,
  `deadline` datetime NOT NULL,
  `status` enum('Pending','In Progress','Completed','Overdue','Escalated') NOT NULL DEFAULT 'Pending',
  `review_status` enum('None','Pending Review','Approved','Revision Requested') DEFAULT 'None',
  `escalated_to` int(11) unsigned DEFAULT NULL,
  `escalated_at` datetime DEFAULT NULL,
  `completion_notes` text DEFAULT NULL,
  `admin_feedback` text DEFAULT NULL,
  `completion_proof_path` varchar(255) DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `task_code` (`task_code`),
  KEY `tasks_assigned_to_foreign` (`assigned_to`),
  KEY `tasks_assigned_by_foreign` (`assigned_by`),
  CONSTRAINT `tasks_assigned_by_foreign` FOREIGN KEY (`assigned_by`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `tasks_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tasks` (`id`, `task_code`, `title`, `description`, `assigned_to`, `assigned_by`, `team_label`, `property_id`, `customer_id`, `lead_id`, `deal_id`, `priority`, `start_date`, `deadline`, `status`, `review_status`, `escalated_to`, `escalated_at`, `completion_notes`, `admin_feedback`, `completion_proof_path`, `completed_at`, `created_at`, `updated_at`) VALUES ('1', 'TSK-2026-001', 'Complete KYC & Loan Sanction Verification for Ritesh Agarwal', 'Collect bank sanction letter and verify PAN/Aadhaar for Lokhandwala 3 BHK deal.', '2', '1', NULL, '6', '6', '2', '4', 'High', '2026-12-12', '2026-12-19 18:00:00', 'Completed', 'Pending Review', NULL, NULL, 'Verified lock & keys live test', NULL, NULL, '2026-12-17 21:28:28', '2026-12-17 16:13:55', '2026-12-17 21:28:28');
INSERT INTO `tasks` (`id`, `task_code`, `title`, `description`, `assigned_to`, `assigned_by`, `team_label`, `property_id`, `customer_id`, `lead_id`, `deal_id`, `priority`, `start_date`, `deadline`, `status`, `review_status`, `escalated_to`, `escalated_at`, `completion_notes`, `admin_feedback`, `completion_proof_path`, `completed_at`, `created_at`, `updated_at`) VALUES ('2', 'TSK-2026-002', 'Follow up on Overdue Corporate Rent Invoice (Apex FinTech)', 'Coordinate with Apex FinTech accounts team for December invoice BR/26-27/0004.', '4', '1', NULL, '4', '4', NULL, NULL, 'Urgent', '2026-12-08', '2026-12-15 18:00:00', 'Escalated', 'None', '1', '2026-12-18 15:47:17', NULL, NULL, NULL, NULL, '2026-12-17 16:13:55', '2026-12-18 15:47:17');
INSERT INTO `tasks` (`id`, `task_code`, `title`, `description`, `assigned_to`, `assigned_by`, `team_label`, `property_id`, `customer_id`, `lead_id`, `deal_id`, `priority`, `start_date`, `deadline`, `status`, `review_status`, `escalated_to`, `escalated_at`, `completion_notes`, `admin_feedback`, `completion_proof_path`, `completed_at`, `created_at`, `updated_at`) VALUES ('3', 'TSK-2026-003', 'Initiate Powai Leave & License Renewal Discussion', 'Agreement AGR-2026-001 expiring in 12 days. Confirm 5% escalation with owner & tenant.', '4', '1', NULL, '2', '2', NULL, NULL, 'High', '2026-12-14', '2026-12-20 18:00:00', 'Pending', 'None', NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `tasks` (`id`, `task_code`, `title`, `description`, `assigned_to`, `assigned_by`, `team_label`, `property_id`, `customer_id`, `lead_id`, `deal_id`, `priority`, `start_date`, `deadline`, `status`, `review_status`, `escalated_to`, `escalated_at`, `completion_notes`, `admin_feedback`, `completion_proof_path`, `completed_at`, `created_at`, `updated_at`) VALUES ('4', 'TSK-2026-004', 'Call Back NRI Prospect Deepak Bhatia', 'Share Bandra West floor plans and schedule virtual walkthrough.', '3', '2', NULL, '1', NULL, '6', NULL, 'Medium', '2026-12-15', '2026-12-17 19:00:00', 'Escalated', 'None', '1', '2026-12-18 15:47:17', NULL, NULL, NULL, NULL, '2026-12-17 16:13:55', '2026-12-18 15:47:17');
INSERT INTO `tasks` (`id`, `task_code`, `title`, `description`, `assigned_to`, `assigned_by`, `team_label`, `property_id`, `customer_id`, `lead_id`, `deal_id`, `priority`, `start_date`, `deadline`, `status`, `review_status`, `escalated_to`, `escalated_at`, `completion_notes`, `admin_feedback`, `completion_proof_path`, `completed_at`, `created_at`, `updated_at`) VALUES ('5', 'TSK-2026-005', 'Upload Worli Registered Sale Deed Archive', 'Scan and archive Index II & Sale Deed copy into Document Vault.', '4', '1', NULL, '3', NULL, NULL, '1', 'Medium', '2026-11-01', '2026-11-05 18:00:00', 'Completed', 'None', NULL, NULL, 'Verified and archived in Document Vault v1.', NULL, NULL, '2026-11-04 16:40:00', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `tasks` (`id`, `task_code`, `title`, `description`, `assigned_to`, `assigned_by`, `team_label`, `property_id`, `customer_id`, `lead_id`, `deal_id`, `priority`, `start_date`, `deadline`, `status`, `review_status`, `escalated_to`, `escalated_at`, `completion_notes`, `admin_feedback`, `completion_proof_path`, `completed_at`, `created_at`, `updated_at`) VALUES ('8', 'TSK-2026-006', 'rtr', 'trter', '1', '1', NULL, NULL, NULL, NULL, NULL, 'Medium', '2026-12-17', '2026-12-19 21:31:00', 'Pending', 'None', NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-17 21:32:16', '2026-12-17 21:32:16');

DROP TABLE IF EXISTS `tax_types`;
CREATE TABLE `tax_types` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(80) NOT NULL,
  `code` varchar(30) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tax_types` (`id`, `name`, `code`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('1', 'Goods & Services Tax (GST)', 'GST', 'Standard Indian GST', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `tax_types` (`id`, `name`, `code`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('2', 'Zero Rated / Exempt', 'EXEMPT', 'Tax-exempt residential rent / security deposit', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');

DROP TABLE IF EXISTS `taxes`;
CREATE TABLE `taxes` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `tax_type_id` int(11) unsigned NOT NULL,
  `name` varchar(80) NOT NULL,
  `rate_percent` decimal(5,2) NOT NULL DEFAULT 18.00,
  `cgst_percent` decimal(5,2) NOT NULL DEFAULT 9.00,
  `sgst_percent` decimal(5,2) NOT NULL DEFAULT 9.00,
  `igst_percent` decimal(5,2) NOT NULL DEFAULT 18.00,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `taxes_tax_type_id_foreign` (`tax_type_id`),
  CONSTRAINT `taxes_tax_type_id_foreign` FOREIGN KEY (`tax_type_id`) REFERENCES `tax_types` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `taxes` (`id`, `tax_type_id`, `name`, `rate_percent`, `cgst_percent`, `sgst_percent`, `igst_percent`, `is_default`, `is_active`, `created_at`, `updated_at`) VALUES ('1', '1', 'GST 18% (Brokerage & Commercial)', '18.00', '9.00', '9.00', '18.00', '1', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `taxes` (`id`, `tax_type_id`, `name`, `rate_percent`, `cgst_percent`, `sgst_percent`, `igst_percent`, `is_default`, `is_active`, `created_at`, `updated_at`) VALUES ('2', '1', 'GST 5% (Under-Construction)', '5.00', '2.50', '2.50', '5.00', '0', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `taxes` (`id`, `tax_type_id`, `name`, `rate_percent`, `cgst_percent`, `sgst_percent`, `igst_percent`, `is_default`, `is_active`, `created_at`, `updated_at`) VALUES ('3', '2', 'Exempt 0% (Residential Rent)', '0.00', '0.00', '0.00', '0.00', '0', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');

DROP TABLE IF EXISTS `tenants`;
CREATE TABLE `tenants` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `customer_id` int(11) unsigned NOT NULL,
  `user_id` int(11) unsigned DEFAULT NULL,
  `tenant_code` varchar(30) NOT NULL,
  `occupation` varchar(100) DEFAULT NULL,
  `employer_name` varchar(120) DEFAULT NULL,
  `emergency_contact_name` varchar(100) DEFAULT NULL,
  `emergency_contact_mobile` varchar(25) DEFAULT NULL,
  `police_verification_status` enum('Pending','Submitted','Verified') NOT NULL DEFAULT 'Pending',
  `notes` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `customer_id` (`customer_id`),
  UNIQUE KEY `tenant_code` (`tenant_code`),
  KEY `tenants_user_id_foreign` (`user_id`),
  CONSTRAINT `tenants_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `tenants_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tenants` (`id`, `customer_id`, `user_id`, `tenant_code`, `occupation`, `employer_name`, `emergency_contact_name`, `emergency_contact_mobile`, `police_verification_status`, `notes`, `is_active`, `created_at`, `updated_at`) VALUES ('1', '2', '7', 'TEN-001', 'Senior Product Manager', 'Infosys Finacle', 'Sanjay Kapoor', '9820998877', 'Verified', NULL, '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `tenants` (`id`, `customer_id`, `user_id`, `tenant_code`, `occupation`, `employer_name`, `emergency_contact_name`, `emergency_contact_mobile`, `police_verification_status`, `notes`, `is_active`, `created_at`, `updated_at`) VALUES ('2', '4', NULL, 'TEN-002', 'FinTech Enterprise', 'Apex FinTech Pvt Ltd', 'Vivek Rao', '9820554422', 'Verified', NULL, '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');

DROP TABLE IF EXISTS `user_permissions`;
CREATE TABLE `user_permissions` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) unsigned NOT NULL,
  `permission_id` int(11) unsigned NOT NULL,
  `allowed` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id_permission_id` (`user_id`,`permission_id`),
  KEY `user_permissions_permission_id_foreign` (`permission_id`),
  CONSTRAINT `user_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `user_permissions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `role_id` int(11) unsigned NOT NULL,
  `user_code` varchar(30) NOT NULL,
  `full_name` varchar(120) NOT NULL,
  `email` varchar(150) NOT NULL,
  `mobile` varchar(25) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `failed_login_attempts` int(5) NOT NULL DEFAULT 0,
  `locked_until` datetime DEFAULT NULL,
  `two_factor_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `last_login_at` datetime DEFAULT NULL,
  `last_login_ip` varchar(45) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_code` (`user_code`),
  UNIQUE KEY `email` (`email`),
  KEY `role_id` (`role_id`),
  CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id`, `role_id`, `user_code`, `full_name`, `email`, `mobile`, `password_hash`, `avatar`, `is_active`, `failed_login_attempts`, `locked_until`, `two_factor_enabled`, `last_login_at`, `last_login_ip`, `created_at`, `updated_at`, `deleted_at`) VALUES ('1', '1', 'USR-001', 'Aarav Deshmukh', 'admin@balajirealty.com', '9820100001', '$2y$10$u0.tf6OB1NHeAiqIupVUU.UHdwMepXE5GvSzGPdQZ6cDY1Ri7Wwi6', NULL, '1', '0', NULL, '0', '2026-12-18 16:56:42', '127.0.0.1', '2026-12-17 16:13:55', '2026-12-17 16:13:55', NULL);
INSERT INTO `users` (`id`, `role_id`, `user_code`, `full_name`, `email`, `mobile`, `password_hash`, `avatar`, `is_active`, `failed_login_attempts`, `locked_until`, `two_factor_enabled`, `last_login_at`, `last_login_ip`, `created_at`, `updated_at`, `deleted_at`) VALUES ('2', '2', 'USR-002', 'Rajesh Sharma', 'staff@balajirealty.com', '9820100002', '$2y$10$u0.tf6OB1NHeAiqIupVUU.UHdwMepXE5GvSzGPdQZ6cDY1Ri7Wwi6', NULL, '1', '0', NULL, '0', '2026-12-18 16:56:45', '127.0.0.1', '2026-12-17 16:13:55', '2026-12-17 16:13:55', NULL);
INSERT INTO `users` (`id`, `role_id`, `user_code`, `full_name`, `email`, `mobile`, `password_hash`, `avatar`, `is_active`, `failed_login_attempts`, `locked_until`, `two_factor_enabled`, `last_login_at`, `last_login_ip`, `created_at`, `updated_at`, `deleted_at`) VALUES ('3', '3', 'USR-003', 'Priya Nair', 'telecaller@balajirealty.com', '9820100003', '$2y$10$u0.tf6OB1NHeAiqIupVUU.UHdwMepXE5GvSzGPdQZ6cDY1Ri7Wwi6', NULL, '1', '0', NULL, '0', '2026-12-18 15:53:06', '127.0.0.1', '2026-12-17 16:13:55', '2026-12-17 16:13:55', NULL);
INSERT INTO `users` (`id`, `role_id`, `user_code`, `full_name`, `email`, `mobile`, `password_hash`, `avatar`, `is_active`, `failed_login_attempts`, `locked_until`, `two_factor_enabled`, `last_login_at`, `last_login_ip`, `created_at`, `updated_at`, `deleted_at`) VALUES ('4', '4', 'USR-004', 'Vikram Kulkarni', 'operations@balajirealty.com', '9820100004', '$2y$10$u0.tf6OB1NHeAiqIupVUU.UHdwMepXE5GvSzGPdQZ6cDY1Ri7Wwi6', NULL, '1', '0', NULL, '0', '2026-12-18 16:56:44', '127.0.0.1', '2026-12-17 16:13:55', '2026-12-17 16:13:55', NULL);
INSERT INTO `users` (`id`, `role_id`, `user_code`, `full_name`, `email`, `mobile`, `password_hash`, `avatar`, `is_active`, `failed_login_attempts`, `locked_until`, `two_factor_enabled`, `last_login_at`, `last_login_ip`, `created_at`, `updated_at`, `deleted_at`) VALUES ('5', '5', 'USR-005', 'Siddharth Malhotra', 'partner@balajirealty.com', '9820100005', '$2y$10$u0.tf6OB1NHeAiqIupVUU.UHdwMepXE5GvSzGPdQZ6cDY1Ri7Wwi6', NULL, '1', '0', NULL, '0', '2026-12-18 16:43:53', '127.0.0.1', '2026-12-17 16:13:55', '2026-12-17 16:13:55', NULL);
INSERT INTO `users` (`id`, `role_id`, `user_code`, `full_name`, `email`, `mobile`, `password_hash`, `avatar`, `is_active`, `failed_login_attempts`, `locked_until`, `two_factor_enabled`, `last_login_at`, `last_login_ip`, `created_at`, `updated_at`, `deleted_at`) VALUES ('6', '6', 'USR-006', 'Arvind Mehta', 'owner@balajirealty.com', '9820100006', '$2y$10$u0.tf6OB1NHeAiqIupVUU.UHdwMepXE5GvSzGPdQZ6cDY1Ri7Wwi6', NULL, '1', '0', NULL, '0', '2026-12-18 15:53:21', '127.0.0.1', '2026-12-17 16:13:55', '2026-12-17 16:13:55', NULL);
INSERT INTO `users` (`id`, `role_id`, `user_code`, `full_name`, `email`, `mobile`, `password_hash`, `avatar`, `is_active`, `failed_login_attempts`, `locked_until`, `two_factor_enabled`, `last_login_at`, `last_login_ip`, `created_at`, `updated_at`, `deleted_at`) VALUES ('7', '7', 'USR-007', 'Neha Kapoor', 'tenant@balajirealty.com', '9820100007', '$2y$10$u0.tf6OB1NHeAiqIupVUU.UHdwMepXE5GvSzGPdQZ6cDY1Ri7Wwi6', NULL, '1', '0', NULL, '0', '2026-12-18 15:53:19', '127.0.0.1', '2026-12-17 16:13:55', '2026-12-17 16:13:55', NULL);
INSERT INTO `users` (`id`, `role_id`, `user_code`, `full_name`, `email`, `mobile`, `password_hash`, `avatar`, `is_active`, `failed_login_attempts`, `locked_until`, `two_factor_enabled`, `last_login_at`, `last_login_ip`, `created_at`, `updated_at`, `deleted_at`) VALUES ('8', '2', 'USR-008', 'Sneha Patil', 'sneha.staff@balajirealty.com', '9820100008', '$2y$10$u0.tf6OB1NHeAiqIupVUU.UHdwMepXE5GvSzGPdQZ6cDY1Ri7Wwi6', NULL, '1', '0', NULL, '0', NULL, NULL, '2026-12-17 16:13:55', '2026-12-17 16:13:55', NULL);
INSERT INTO `users` (`id`, `role_id`, `user_code`, `full_name`, `email`, `mobile`, `password_hash`, `avatar`, `is_active`, `failed_login_attempts`, `locked_until`, `two_factor_enabled`, `last_login_at`, `last_login_ip`, `created_at`, `updated_at`, `deleted_at`) VALUES ('9', '2', 'USR-009', 'Rohan Joshi', 'rohan.staff@balajirealty.com', '9820100009', '$2y$10$u0.tf6OB1NHeAiqIupVUU.UHdwMepXE5GvSzGPdQZ6cDY1Ri7Wwi6', NULL, '1', '0', NULL, '0', NULL, NULL, '2026-12-17 16:13:55', '2026-12-17 16:13:55', NULL);

DROP TABLE IF EXISTS `zones`;
CREATE TABLE `zones` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `code` varchar(30) NOT NULL,
  `state` varchar(80) NOT NULL DEFAULT 'Maharashtra',
  `description` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `zones` (`id`, `name`, `code`, `state`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('1', 'Mumbai Western Suburbs', 'MUM-W', 'Maharashtra', 'Bandra to Borivali prime corridor', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `zones` (`id`, `name`, `code`, `state`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('2', 'Mumbai South & Central', 'MUM-SC', 'Maharashtra', 'Worli, Lower Parel, Dadar and Powai', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `zones` (`id`, `name`, `code`, `state`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('3', 'Navi Mumbai', 'NAVI-M', 'Maharashtra', 'Vashi, Nerul, Kharghar business nodes', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');
INSERT INTO `zones` (`id`, `name`, `code`, `state`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('4', 'Pune Metro West', 'PUN-W', 'Maharashtra', 'Baner, Wakad and Hinjewadi IT belt', '1', '2026-12-17 16:13:55', '2026-12-17 16:13:55');

SET FOREIGN_KEY_CHECKS = 1;
