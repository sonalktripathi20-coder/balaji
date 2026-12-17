<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\ExportService;

class ReportController extends BaseController
{
    private array $catalog = [
        'total_properties'     => 'Total Property Report',
        'available_properties' => 'Available Property Report',
        'rented_properties'    => 'Rented Property Report',
        'sold_properties'      => 'Sold Property Report',
        'location_properties'  => 'Location-wise Property Report',
        'customers'            => 'Customer Report',
        'owners_tenants'       => 'Owner and Tenant Report',
        'inquiries'            => 'Inquiry Report',
        'lead_conversion'      => 'Lead Conversion Report',
        'deals'                => 'Successful & Unsuccessful Deal Report',
        'staff_tasks'          => 'Staff Task Report',
        'staff_performance'    => 'Staff Performance Report',
        'telecalling'          => 'Telecalling Report',
        'channel_partners'     => 'Channel Partner Report',
        'commissions'          => 'Commission Report',
        'invoices'             => 'Invoice Report',
        'payments_received'    => 'Payment Received Report',
        'outstanding_payments' => 'Outstanding Payment Report',
        'expenses'             => 'Expense Report',
        'monthly_revenue'      => 'Monthly Revenue Report',
        'profit_loss'          => 'Profit and Loss Report',
        'agreement_expiry'     => 'Agreement Expiry Report',
        'rent_agreements'      => 'Rent Agreement Download Report',
        'property_financial'   => 'Property-wise Financial Report',
    ];

    public function index(string $type = 'total_properties')
    {
        if (! isset($this->catalog[$type])) {
            $type = 'total_properties';
        }
        $filters = [
            'from'    => $this->request->getGet('from'),
            'to'      => $this->request->getGet('to'),
            'zone_id' => $this->request->getGet('zone_id'),
        ];
        $dataset = $this->buildDataset($type, $filters);

        return $this->renderView('reports/index', [
            'pageTitle'    => 'Reports & Analytics',
            'pageSubtitle' => '24 operational & financial reports with PDF and Excel (.xlsx) export',
            'catalog'      => $this->catalog,
            'activeType'   => $type,
            'activeTitle'  => $this->catalog[$type],
            'dataset'      => $dataset,
            'filters'      => $filters,
            'zones'        => $this->db->table('zones')->where('is_active', 1)->get()->getResultArray(),
        ]);
    }

    public function export(string $format, string $type)
    {
        if (! isset($this->catalog[$type])) {
            $type = 'total_properties';
        }
        $filters = [
            'from'    => $this->request->getGet('from'),
            'to'      => $this->request->getGet('to'),
            'zone_id' => $this->request->getGet('zone_id'),
        ];
        $dataset = $this->buildDataset($type, $filters);
        $title   = $this->catalog[$type];
        $exp     = new ExportService();

        if ($format === 'excel') {
            $rows = array_merge([$dataset['headers']], $dataset['rows']);
            return $exp->streamExcel($rows, $type . '_' . date('Ymd') . '.xlsx');
        }

        $html = view('pdf/report', [
            'title'       => $title,
            'headers'     => $dataset['headers'],
            'rows'        => $dataset['rows'],
            'companyName' => get_setting('company_name', 'Balaji Realty'),
        ]);
        return $exp->streamPdf($html, $type . '_' . date('Ymd') . '.pdf', 'A4', 'landscape');
    }

    private function buildDataset(string $type, array $filters): array
    {
        $db = $this->db;
        $zoneId = ! empty($filters['zone_id']) ? (int) $filters['zone_id'] : null;

        switch ($type) {
            case 'available_properties':
            case 'rented_properties':
            case 'sold_properties':
            case 'total_properties':
                $b = $db->table('properties p')
                    ->select('p.property_code, p.title, z.name as zone_name, l.name as location_name, pt.name as type_name, p.carpet_area, p.expected_sale_price, p.expected_rent, p.status')
                    ->join('zones z', 'z.id = p.zone_id', 'left')
                    ->join('locations l', 'l.id = p.location_id', 'left')
                    ->join('property_types pt', 'pt.id = p.property_type_id', 'left')
                    ->where('p.deleted_at', null);
                if ($type === 'available_properties') $b->where('p.status', 'Available');
                if ($type === 'rented_properties') $b->where('p.status', 'Rented');
                if ($type === 'sold_properties') $b->where('p.status', 'Sold');
                if ($zoneId) $b->where('p.zone_id', $zoneId);
                $data = $b->get()->getResultArray();
                return [
                    'headers' => ['Code', 'Title', 'Zone', 'Location', 'Type', 'Area (SqFt)', 'Expected Sale', 'Expected Rent', 'Status'],
                    'rows'    => array_map(fn($r) => [$r['property_code'], $r['title'], $r['zone_name'] ?? '-', $r['location_name'] ?? '-', $r['type_name'] ?? '-', $r['carpet_area'], $r['expected_sale_price'], $r['expected_rent'], $r['status']], $data),
                ];

            case 'location_properties':
                $data = $db->table('properties p')
                    ->select('z.name as zone_name, l.name as location_name, COUNT(p.id) as total_props, SUM(p.status = "Available") as avail, SUM(p.status = "Rented") as rented, SUM(p.status = "Sold") as sold')
                    ->join('zones z', 'z.id = p.zone_id', 'left')
                    ->join('locations l', 'l.id = p.location_id', 'left')
                    ->where('p.deleted_at', null)->groupBy('p.location_id')->get()->getResultArray();
                return [
                    'headers' => ['Zone', 'Location', 'Total Properties', 'Available', 'Rented', 'Sold'],
                    'rows'    => array_map(fn($r) => [$r['zone_name'] ?? '-', $r['location_name'] ?? '-', $r['total_props'], $r['avail'], $r['rented'], $r['sold']], $data),
                ];

            case 'customers':
                $data = $db->table('customers')->where('deleted_at', null)->get()->getResultArray();
                return [
                    'headers' => ['Code', 'Full Name', 'Mobile', 'Email', 'City', 'PAN', 'KYC Status', 'Registered'],
                    'rows'    => array_map(fn($r) => [$r['customer_code'], $r['full_name'], $r['mobile'], $r['email'] ?? '-', $r['city'] ?? '-', $r['pan_number'] ?? '-', $r['kyc_status'], $r['registration_date'] ?? '-'], $data),
                ];

            case 'owners_tenants':
                $owners  = $db->table('owners o')->select('"Owner" as kind, o.owner_code as code, c.full_name, c.mobile, c.email, o.bank_name as extra')->join('customers c', 'c.id = o.customer_id')->get()->getResultArray();
                $tenants = $db->table('tenants t')->select('"Tenant" as kind, t.tenant_code as code, c.full_name, c.mobile, c.email, t.police_verification_status as extra')->join('customers c', 'c.id = t.customer_id')->get()->getResultArray();
                $merged = array_merge($owners, $tenants);
                return [
                    'headers' => ['Role', 'Code', 'Full Name', 'Mobile', 'Email', 'Bank / Verification'],
                    'rows'    => array_map(fn($r) => [$r['kind'], $r['code'], $r['full_name'], $r['mobile'], $r['email'] ?? '-', $r['extra'] ?? '-'], $merged),
                ];

            case 'inquiries':
            case 'lead_conversion':
                $data = $db->table('leads l')
                    ->select('l.lead_code, l.customer_name, l.mobile, ls.name as source, s.name as stage, l.priority, l.consent_status, l.status')
                    ->join('lead_sources ls', 'ls.id = l.lead_source_id', 'left')
                    ->join('inquiry_stages s', 's.id = l.stage_id', 'left')
                    ->get()->getResultArray();
                return [
                    'headers' => ['Lead ID', 'Prospect', 'Mobile', 'Source', 'Stage', 'Priority', 'Consent', 'Status'],
                    'rows'    => array_map(fn($r) => [$r['lead_code'], $r['customer_name'], $r['mobile'], $r['source'] ?? '-', $r['stage'] ?? '-', $r['priority'], $r['consent_status'], $r['status']], $data),
                ];

            case 'deals':
                $data = $db->table('deals d')
                    ->select('d.deal_code, p.property_code, c.full_name as customer, d.deal_type, d.deal_amount, d.commission_amount, d.stage, d.deal_date')
                    ->join('properties p', 'p.id = d.property_id')
                    ->join('customers c', 'c.id = d.customer_id')
                    ->get()->getResultArray();
                return [
                    'headers' => ['Deal Code', 'Property', 'Customer', 'Type', 'Deal Amount', 'Brokerage', 'Stage', 'Deal Date'],
                    'rows'    => array_map(fn($r) => [$r['deal_code'], $r['property_code'], $r['customer'], $r['deal_type'], $r['deal_amount'], $r['commission_amount'], $r['stage'], $r['deal_date']], $data),
                ];

            case 'staff_tasks':
                $data = $db->table('tasks t')->select('t.task_code, t.title, u.full_name as staff, t.priority, t.deadline, t.status')->join('users u', 'u.id = t.assigned_to')->get()->getResultArray();
                return [
                    'headers' => ['Task Code', 'Title', 'Assigned To', 'Priority', 'Deadline', 'Status'],
                    'rows'    => array_map(fn($r) => [$r['task_code'], $r['title'], $r['staff'], $r['priority'], $r['deadline'], $r['status']], $data),
                ];

            case 'staff_performance':
                $data = $db->table('users u')
                    ->select('u.full_name, COUNT(DISTINCT l.id) as leads_cnt, COUNT(DISTINCT d.id) as deals_cnt, COALESCE(SUM(d.deal_amount),0) as deal_vol')
                    ->join('roles r', 'r.id = u.role_id')
                    ->join('leads l', 'l.assigned_staff_id = u.id', 'left')
                    ->join('deals d', 'd.assigned_staff_id = u.id', 'left')
                    ->whereIn('r.slug', ['staff', 'operations'])
                    ->groupBy('u.id')->get()->getResultArray();
                return [
                    'headers' => ['Staff Name', 'Assigned Leads', 'Deals Handled', 'Total Deal Value (INR)'],
                    'rows'    => array_map(fn($r) => [$r['full_name'], $r['leads_cnt'], $r['deals_cnt'], $r['deal_vol']], $data),
                ];

            case 'telecalling':
                $data = $db->table('call_logs cl')->select('cl.called_at, u.full_name as caller, cl.phone_number, cl.call_type, cl.outcome, cl.duration_seconds')->join('users u', 'u.id = cl.telecaller_id')->get()->getResultArray();
                return [
                    'headers' => ['Date/Time', 'Telecaller', 'Phone', 'Call Type', 'Outcome', 'Duration (s)'],
                    'rows'    => array_map(fn($r) => [$r['called_at'], $r['caller'], $r['phone_number'], $r['call_type'], $r['outcome'], $r['duration_seconds']], $data),
                ];

            case 'channel_partners':
                $data = $db->table('channel_partners cp')
                    ->select('cp.partner_code, cp.company_name, cp.referral_code, cp.commission_rate_percent, cp.kyc_status, COUNT(r.id) as ref_cnt')
                    ->join('referrals r', 'r.channel_partner_id = cp.id', 'left')->groupBy('cp.id')->get()->getResultArray();
                return [
                    'headers' => ['Partner Code', 'Company', 'Referral Code', 'Rate %', 'KYC', 'Total Referrals'],
                    'rows'    => array_map(fn($r) => [$r['partner_code'], $r['company_name'], $r['referral_code'], $r['commission_rate_percent'], $r['kyc_status'], $r['ref_cnt']], $data),
                ];

            case 'commissions':
                $data = $db->table('commissions co')->select('co.commission_code, cp.company_name, d.deal_code, co.commission_amount, co.tds_amount, co.net_payable, co.approval_status, co.payout_status')->join('channel_partners cp', 'cp.id = co.channel_partner_id', 'left')->join('deals d', 'd.id = co.deal_id')->get()->getResultArray();
                return [
                    'headers' => ['Code', 'Partner', 'Deal', 'Gross', 'TDS', 'Net Payable', 'Approval', 'Payout'],
                    'rows'    => array_map(fn($r) => [$r['commission_code'], $r['company_name'] ?? '-', $r['deal_code'], $r['commission_amount'], $r['tds_amount'], $r['net_payable'], $r['approval_status'], $r['payout_status']], $data),
                ];

            case 'invoices':
            case 'outstanding_payments':
                $b = $db->table('invoices i')->select('i.invoice_number, i.category, c.full_name, i.issue_date, i.due_date, i.total_amount, i.paid_amount, i.balance_amount, i.status')->join('customers c', 'c.id = i.customer_id');
                if ($type === 'outstanding_payments') $b->where('i.balance_amount >', 0);
                $data = $b->get()->getResultArray();
                return [
                    'headers' => ['Invoice No', 'Category', 'Customer', 'Issue Date', 'Due Date', 'Total', 'Paid', 'Balance', 'Status'],
                    'rows'    => array_map(fn($r) => [$r['invoice_number'], $r['category'], $r['full_name'], $r['issue_date'], $r['due_date'], $r['total_amount'], $r['paid_amount'], $r['balance_amount'], $r['status']], $data),
                ];

            case 'payments_received':
                $data = $db->table('payments pm')->select('pm.receipt_number, i.invoice_number, c.full_name, pm.payment_date, pm.amount, pm.reference_number, pm.reconciliation_status')->join('invoices i', 'i.id = pm.invoice_id')->join('customers c', 'c.id = pm.customer_id')->get()->getResultArray();
                return [
                    'headers' => ['Receipt No', 'Invoice', 'Customer', 'Date', 'Amount', 'Reference', 'Reconciliation'],
                    'rows'    => array_map(fn($r) => [$r['receipt_number'], $r['invoice_number'], $r['full_name'], $r['payment_date'], $r['amount'], $r['reference_number'] ?? '-', $r['reconciliation_status']], $data),
                ];

            case 'expenses':
                $data = $db->table('expenses e')->select('e.expense_code, e.title, ec.name as cat, p.property_code, e.expense_date, e.amount, e.approval_status')->join('expense_categories ec', 'ec.id = e.expense_category_id', 'left')->join('properties p', 'p.id = e.property_id', 'left')->get()->getResultArray();
                return [
                    'headers' => ['Code', 'Title', 'Category', 'Property', 'Date', 'Amount', 'Approval'],
                    'rows'    => array_map(fn($r) => [$r['expense_code'], $r['title'], $r['cat'] ?? '-', $r['property_code'] ?? 'Overhead', $r['expense_date'], $r['amount'], $r['approval_status']], $data),
                ];

            case 'monthly_revenue':
            case 'profit_loss':
                $rows = [];
                for ($i = 5; $i >= 0; $i--) {
                    $ym = date('Y-m', strtotime("-{$i} months"));
                    $rev = (float) ($db->table('payments')->where('is_refund', 0)->like('payment_date', $ym, 'after')->selectSum('amount')->get()->getRow()->amount ?? 0);
                    $exp = (float) ($db->table('expenses')->where('approval_status !=', 'Rejected')->like('expense_date', $ym, 'after')->selectSum('amount')->get()->getRow()->amount ?? 0);
                    $rows[] = [date('M Y', strtotime("-{$i} months")), $rev, $exp, $rev - $exp];
                }
                return [
                    'headers' => ['Month', 'Total Revenue (INR)', 'Total Expenses (INR)', 'Net Profit / (Loss) (INR)'],
                    'rows'    => $rows,
                ];

            case 'agreement_expiry':
            case 'rent_agreements':
                $data = $db->table('agreements a')->select('a.agreement_code, a.agreement_type, p.property_code, a.start_date, a.end_date, a.monthly_rent, a.status')->join('properties p', 'p.id = a.property_id')->get()->getResultArray();
                return [
                    'headers' => ['Agreement Code', 'Type', 'Property', 'Start Date', 'End Date', 'Monthly Rent', 'Status'],
                    'rows'    => array_map(fn($r) => [$r['agreement_code'], $r['agreement_type'], $r['property_code'], $r['start_date'], $r['end_date'] ?? 'Ongoing', $r['monthly_rent'], $r['status']], $data),
                ];

            case 'property_financial':
                $data = $db->table('properties p')
                    ->select('p.property_code, p.title, COALESCE(SUM(DISTINCT i.paid_amount),0) as collected, COALESCE(SUM(DISTINCT e.amount),0) as expenses')
                    ->join('invoices i', 'i.property_id = p.id', 'left')
                    ->join('expenses e', 'e.property_id = p.id', 'left')
                    ->where('p.deleted_at', null)->groupBy('p.id')->get()->getResultArray();
                return [
                    'headers' => ['Property Code', 'Property Title', 'Collected Revenue (INR)', 'Expenses (INR)', 'Net Cashflow (INR)'],
                    'rows'    => array_map(fn($r) => [$r['property_code'], $r['title'], $r['collected'], $r['expenses'], ((float)$r['collected'] - (float)$r['expenses'])], $data),
                ];
        }
        return ['headers' => [], 'rows' => []];
    }
}
