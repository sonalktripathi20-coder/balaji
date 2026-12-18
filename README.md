# Balaji Realty — Smart Real Estate Business Management System (ERP + CRM)

A full-stack **Real Estate Business Management ERP + CRM** built strictly on **PHP 8.x, CodeIgniter 4 (MVC), MySQL (`balaji_realty_db`), HTML5, CSS3, JavaScript, Bootstrap 5, Bootstrap Icons, Chart.js, and Fetch/AJAX**.

---

## 1. Strictly 4 Main Dashboards + Customer Self-Service Portal

1. **Super Admin Dashboard** (`/login/admin` -> `/admin/dashboard`):
   - Unrestricted platform control, 15 executive KPIs, analytics charts, Profit & Loss Analytics (`/admin/profit-loss`), Staff Performance Scorecard (`/admin/scorecard`), Staff & Activity Monitoring (`/admin/users`), Master Management (`/masters`), Audit Trail (`/admin/audit`), and **Platform Settings** (`/admin/settings`) with **Global Module Activation** & **User/Staff-Wise Dynamic Feature Access Control**.
2. **Staff Dashboard** (`/login/staff` -> `/staff/dashboard`):
   - Personal workspace with assigned tasks, deadlines, progress proof uploads, assigned/self-added properties, leads, follow-ups, deals, dynamic module shortcuts enabled by Super Admin, and the **Dedicated Telecalling Module** (`/staff/telecalling`) visible only to authorized callers.
3. **Channel Partner Dashboard** (`/login/partner` -> `/partner/dashboard`):
   - Partner profile, KYC uploads, customer inquiry submission, referral & deal status tracking, **Automated Commission Calculator** (driven by Super Admin `commission_rules` without duplicate entries), commission ledger, and PDF statements.
4. **Operations Dashboard** (`/login/operations` -> `/operations/dashboard`):
   - Customer KYC, Channel Partner KYC, Staff KYC management, property document verification, property availability/occupancy updates, tenant/owner invoices, expense bills, payment tracking, rental agreements, **Property Inspection Tracker** (`/inspections`), **Maintenance Tracker** (`/maintenance`), and possession handover activities.
5. **Owner & Tenant Self-Service Portal** (`/login/portal` -> `/portal`):
   - Secure customer-facing portal (without creating extra main ERP dashboards) where verified **Owners** and **Tenants** access their own properties, agreements, invoices, payment receipts, documents, expiry alerts, and maintenance requests.
6. **Customer AI Realty Assistant** (`/chat`):
   - Conversational assistant grounded in live MySQL property data, with configurable API key in Platform Settings (**Demo Mode** when no external AI key is configured).

> **Demo Mode Notice:** External third-party integrations (WhatsApp API, SMS Gateway, SMTP Email, Click-to-Call Telephony, Commercial Map Keys, and External AI API) operate in clearly labelled **Demo Mode** unless live credentials are configured in Platform Settings.

---

## 2. Database & ER Diagram (`balaji_realty_db`)

- **Database Name:** `balaji_realty_db`
- **SQL Dump File:** [db/balaji_realty_db.sql](db/balaji_realty_db.sql) (65 tables including `migrations`, primary keys, foreign keys, and seeded demo data).
- **Entity-Relationship Diagram:** [ER_DIAGRAM.md](ER_DIAGRAM.md).

### Import into phpMyAdmin (XAMPP)
1. Start **Apache** and **MySQL** in XAMPP Control Panel.
2. Open `http://localhost/phpmyadmin` -> **Import** tab -> select `db/balaji_realty_db.sql` -> click **Import**.

*(Or via CodeIgniter CLI: `php spark migrate`, `php spark db:seed BalajiRealtySeeder`.)*

---

## 3. Running Locally in XAMPP (`http://localhost/balaji/`)

1. Link or copy this project to `C:\xampp\htdocs\balaji`:
   ```cmd
   mklink /J "C:\xampp\htdocs\balaji" "C:\Users\Sonal Tripathi\OneDrive\Desktop\balaji"
   ```
2. Open **`http://localhost/balaji/`** in your browser (or run `php spark serve --host 127.0.0.1 --port 8080` and open **`http://localhost:8080/`**).

---

## 4. Demo Login Accounts

Password for all demo accounts: **`Balaji@2026`**

| Role | Email | Portal Login | Redirect Destination |
| :--- | :--- | :--- | :--- |
| Super Admin | `admin@balajirealty.com` | `/login/admin` | `/admin/dashboard` |
| Staff (Sales) | `staff@balajirealty.com` | `/login/staff` | `/staff/dashboard` |
| Staff (Telecaller) | `telecaller@balajirealty.com` | `/login/staff` | `/staff/dashboard` (with Telecalling module) |
| Operations Executive | `operations@balajirealty.com` | `/login/operations` | `/operations/dashboard` |
| Channel Partner | `partner@balajirealty.com` | `/login/partner` | `/partner/dashboard` |
| Property Owner | `owner@balajirealty.com` | `/login/portal` | `/portal` |
| Tenant | `tenant@balajirealty.com` | `/login/portal` | `/portal` |
