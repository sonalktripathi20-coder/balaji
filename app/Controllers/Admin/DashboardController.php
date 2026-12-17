<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class DashboardController extends BaseController
{
    public function index()
    {
        $db = $this->db;

        $totalStaff     = $db->table('users u')->join('roles r', 'r.id = u.role_id')->whereIn('r.slug', ['staff', 'telecaller', 'operations'])->where('u.deleted_at', null)->countAllResults();
        $activeStaff    = $db->table('users u')->join('roles r', 'r.id = u.role_id')->whereIn('r.slug', ['staff', 'telecaller', 'operations'])->where(['u.deleted_at' => null, 'u.is_active' => 1])->countAllResults();
        $tasksTotal     = $db->table('tasks')->countAllResults();
        $tasksDone      = $db->table('tasks')->where('status', 'Completed')->countAllResults();
        $tasksOverdue   = $db->table('tasks')->whereIn('status', ['Overdue', 'Escalated'])->countAllResults();
        $pendingReview  = $db->table('tasks')->where('review_status', 'Pending Review')->countAllResults();
        $pendingExp     = $db->table('expenses')->where('approval_status', 'Pending')->countAllResults();
        $pendingComm    = $db->table('commissions')->where('approval_status', 'Pending')->countAllResults();

        // 15+ Executive KPIs computed directly from MySQL
        $kpis = [
            'total_properties'     => $db->table('properties')->where('deleted_at', null)->countAllResults(),
            'available_properties' => $db->table('properties')->where(['deleted_at' => null, 'status' => 'Available'])->countAllResults(),
            'rented_properties'    => $db->table('properties')->where(['deleted_at' => null, 'status' => 'Rented'])->countAllResults(),
            'sold_properties'      => $db->table('properties')->where(['deleted_at' => null, 'status' => 'Sold'])->countAllResults(),
            'total_customers'      => $db->table('customers')->where('deleted_at', null)->countAllResults(),
            'total_owners'         => $db->table('owners')->where('is_active', 1)->countAllResults(),
            'total_tenants'        => $db->table('tenants')->where('is_active', 1)->countAllResults(),
            'total_staff'          => $totalStaff,
            'active_staff'         => $activeStaff,
            'tasks_total'          => $tasksTotal,
            'tasks_completed'      => $tasksDone,
            'tasks_overdue'        => $tasksOverdue,
            'task_completion_rate' => $tasksTotal > 0 ? round(($tasksDone / $tasksTotal) * 100) : 100,
            'pending_approvals'    => $pendingExp + $pendingComm + $pendingReview,
            'pending_expenses'     => $pendingExp,
            'pending_review_tasks' => $pendingReview,
            'active_inquiries'     => $db->table('leads')->where('status', 'Active')->countAllResults(),
            'successful_deals'     => $db->table('deals')->where('stage', 'Deal Successful')->countAllResults(),
            'pending_deals'        => $db->table('deals')->whereNotIn('stage', ['Deal Successful', 'Deal Unsuccessful'])->countAllResults(),
            'total_revenue'        => (float) ($db->table('payments')->where('is_refund', 0)->selectSum('amount')->get()->getRow()->amount ?? 0),
            'total_expenses'       => (float) ($db->table('expenses')->where('approval_status !=', 'Rejected')->selectSum('amount')->get()->getRow()->amount ?? 0),
            'outstanding_payments' => (float) ($db->table('invoices')->whereNotIn('status', ['Cancelled', 'Refunded'])->selectSum('balance_amount')->get()->getRow()->balance_amount ?? 0),
            'pending_commissions'  => (float) ($db->table('commissions')->where('payout_status', 'Pending')->selectSum('net_payable')->get()->getRow()->net_payable ?? 0),
        ];

        // Property distribution by location
        $byLocation = $db->table('properties p')
            ->select('l.name as label, COUNT(p.id) as total')
            ->join('locations l', 'l.id = p.location_id', 'left')
            ->where('p.deleted_at', null)
            ->groupBy('p.location_id')
            ->get()->getResultArray();

        // Property distribution by type
        $byType = $db->table('properties p')
            ->select('pt.name as label, COUNT(p.id) as total')
            ->join('property_types pt', 'pt.id = p.property_type_id', 'left')
            ->where('p.deleted_at', null)
            ->groupBy('p.property_type_id')
            ->get()->getResultArray();

        // Inquiry conversion funnel
        $funnel = $db->table('inquiry_stages s')
            ->select('s.name as label, COUNT(l.id) as total')
            ->join('leads l', 'l.stage_id = s.id', 'left')
            ->groupBy('s.id')
            ->orderBy('s.sort_order', 'ASC')
            ->get()->getResultArray();

        // Staff performance (deals closed / pipeline)
        $staffPerf = $db->table('users u')
            ->select('u.full_name as label, COUNT(d.id) as deal_count, COALESCE(SUM(d.deal_amount), 0) as deal_value')
            ->join('roles r', 'r.id = u.role_id')
            ->join('deals d', 'd.assigned_staff_id = u.id', 'left')
            ->whereIn('r.slug', ['staff', 'operations'])
            ->groupBy('u.id')
            ->get()->getResultArray();

        // Channel partner performance
        $partnerPerf = $db->table('channel_partners cp')
            ->select('cp.company_name as label, COUNT(DISTINCT r.id) as referrals, COUNT(DISTINCT d.id) as deals')
            ->join('referrals r', 'r.channel_partner_id = cp.id', 'left')
            ->join('deals d', 'd.channel_partner_id = cp.id', 'left')
            ->groupBy('cp.id')
            ->get()->getResultArray();

        // Monthly revenue vs expenses (last 6 months)
        $months = [];
        $revSeries = [];
        $expSeries = [];
        for ($i = 5; $i >= 0; $i--) {
            $ym = date('Y-m', strtotime("-{$i} months"));
            $months[] = date('M Y', strtotime("-{$i} months"));
            $rev = $db->table('payments')->where('is_refund', 0)->like('payment_date', $ym, 'after')->selectSum('amount')->get()->getRow()->amount ?? 0;
            $exp = $db->table('expenses')->where('approval_status !=', 'Rejected')->like('expense_date', $ym, 'after')->selectSum('amount')->get()->getRow()->amount ?? 0;
            $revSeries[] = (float) $rev;
            $expSeries[] = (float) $exp;
        }

        // Payment collection overview
        $paymentSummary = $db->table('invoices')
            ->select('status, COUNT(id) as cnt, COALESCE(SUM(total_amount),0) as total, COALESCE(SUM(balance_amount),0) as balance')
            ->groupBy('status')
            ->get()->getResultArray();

        // Upcoming agreement expiries (within 60 days)
        $expiringAgreements = $db->table('agreements a')
            ->select('a.*, p.title as property_title, p.property_code, c.full_name as tenant_name')
            ->join('properties p', 'p.id = a.property_id')
            ->join('tenants t', 't.id = a.tenant_id', 'left')
            ->join('customers c', 'c.id = t.customer_id', 'left')
            ->where('a.end_date !=', null)
            ->where('a.end_date <=', date('Y-m-d', strtotime('+60 days')))
            ->whereIn('a.status', ['Active', 'Expiring Soon'])
            ->orderBy('a.end_date', 'ASC')
            ->limit(6)
            ->get()->getResultArray();

        // Pending / Overdue tasks
        $pendingTasks = $db->table('tasks t')
            ->select('t.*, u.full_name as assignee_name')
            ->join('users u', 'u.id = t.assigned_to')
            ->whereIn('t.status', ['Pending', 'In Progress', 'Overdue', 'Escalated'])
            ->orderBy('t.deadline', 'ASC')
            ->limit(6)
            ->get()->getResultArray();

        // Live Staff Activity Feed (recent work updates & proof uploads)
        $staffActivityFeed = $db->table('task_updates tu')
            ->select('tu.*, t.task_code, t.title as task_title, u.full_name as staff_name')
            ->join('tasks t', 't.id = tu.task_id')
            ->join('users u', 'u.id = tu.user_id')
            ->orderBy('tu.id', 'DESC')->limit(8)->get()->getResultArray();

        // Recent audit activities
        $recentActivities = $db->table('audit_logs')
            ->orderBy('id', 'DESC')
            ->limit(8)
            ->get()->getResultArray();

        return $this->renderView('admin/dashboard', [
            'pageTitle'          => 'Super Admin Control Centre',
            'pageSubtitle'       => 'Company-wide portfolio, staff monitoring, approvals, financials & platform governance',
            'kpis'               => $kpis,
            'charts'             => [
                'months'      => $months,
                'revSeries'   => $revSeries,
                'expSeries'   => $expSeries,
                'byLocation'  => $byLocation,
                'byType'      => $byType,
                'funnel'      => $funnel,
                'staffPerf'   => $staffPerf,
                'partnerPerf' => $partnerPerf,
            ],
            'paymentSummary'     => $paymentSummary,
            'expiringAgreements' => $expiringAgreements,
            'pendingTasks'       => $pendingTasks,
            'staffActivityFeed'  => $staffActivityFeed,
            'recentActivities'   => $recentActivities,
        ]);
    }
}
