<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class DashboardController extends BaseController
{
    public function index()
    {
        $db = $this->db;

        $totalStaff    = $db->table('users u')->join('roles r', 'r.id = u.role_id')->whereIn('r.slug', ['staff', 'telecaller', 'operations'])->where('u.deleted_at', null)->countAllResults();
        $activeStaff   = $db->table('users u')->join('roles r', 'r.id = u.role_id')->whereIn('r.slug', ['staff', 'telecaller', 'operations'])->where(['u.deleted_at' => null, 'u.is_active' => 1])->countAllResults();
        $tasksTotal    = $db->table('tasks')->countAllResults();
        $tasksDone     = $db->table('tasks')->where('status', 'Completed')->countAllResults();
        $tasksOverdue  = $db->table('tasks')->whereIn('status', ['Overdue', 'Escalated'])->countAllResults();
        $pendingReview = $db->table('tasks')->where('review_status', 'Pending Review')->countAllResults();
        $pendingExp    = $db->table('expenses')->where('approval_status', 'Pending')->countAllResults();
        $pendingComm   = $db->table('commissions')->where('approval_status', 'Pending')->countAllResults();

        $verifiedRevenue = (float) ($db->table('payments')
            ->where(['is_refund' => 0, 'reconciliation_status' => 'Reconciled'])
            ->selectSum('amount')->get()->getRow()->amount ?? 0);
        $unreconciledPay = (float) ($db->table('payments')
            ->where(['is_refund' => 0, 'reconciliation_status !=' => 'Reconciled'])
            ->selectSum('amount')->get()->getRow()->amount ?? 0);
        $verifiedExpense = (float) ($db->table('expenses')
            ->where('approval_status', 'Approved')
            ->selectSum('amount')->get()->getRow()->amount ?? 0);

        // Executive KPIs computed directly from live MySQL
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
            'pending_comm_approvals' => $pendingComm,
            'pending_review_tasks' => $pendingReview,
            'active_inquiries'     => $db->table('leads')->where('status', 'Active')->countAllResults(),
            'successful_deals'     => $db->table('deals')->whereIn('stage', ['Deal Successful', 'Successful'])->countAllResults(),
            'pending_deals'        => $db->table('deals')->whereNotIn('stage', ['Deal Successful', 'Successful', 'Deal Unsuccessful', 'Unsuccessful'])->countAllResults(),
            'total_revenue'        => $verifiedRevenue,
            'unreconciled_revenue' => $unreconciledPay,
            'total_expenses'       => $verifiedExpense,
            'outstanding_payments' => (float) ($db->table('invoices')->whereNotIn('status', ['Cancelled', 'Refunded'])->selectSum('balance_amount')->get()->getRow()->balance_amount ?? 0),
            'pending_commissions'  => (float) ($db->table('commissions')->where('payout_status', 'Pending')->selectSum('net_payable')->get()->getRow()->net_payable ?? 0),
        ];

        // Property distribution by location
        $byLocation = $db->table('properties p')
            ->select("COALESCE(l.name, 'Unassigned') as label, COUNT(p.id) as total")
            ->join('locations l', 'l.id = p.location_id', 'left')
            ->where('p.deleted_at', null)
            ->groupBy('p.location_id')
            ->get()->getResultArray();

        // Property distribution by type
        $byType = $db->table('properties p')
            ->select("COALESCE(pt.name, 'Other') as label, COUNT(p.id) as total")
            ->join('property_types pt', 'pt.id = p.property_type_id', 'left')
            ->where('p.deleted_at', null)
            ->groupBy('p.property_type_id')
            ->get()->getResultArray();

        // 1. Inquiry Conversion Funnel (actual stage counts + % of total + step progression)
        $rawFunnel = $db->table('inquiry_stages s')
            ->select('s.id, s.name as label, s.color, s.sort_order, COUNT(l.id) as total')
            ->join('leads l', 'l.stage_id = s.id', 'left')
            ->where('s.is_active', 1)
            ->groupBy('s.id')
            ->orderBy('s.sort_order', 'ASC')
            ->get()->getResultArray();

        $totalLeads = array_sum(array_map(fn($r) => (int) $r['total'], $rawFunnel));
        $convertedLeads = $db->table('leads')->where('status', 'Converted')->countAllResults();
        $overallConvPct = $totalLeads > 0 ? round(($convertedLeads / $totalLeads) * 100, 1) : 0.0;
        $funnel = [];
        foreach ($rawFunnel as $row) {
            $cnt = (int) $row['total'];
            $pct = $totalLeads > 0 ? round(($cnt / $totalLeads) * 100, 1) : 0.0;
            $funnel[] = [
                'label' => $row['label'],
                'total' => $cnt,
                'pct'   => $pct,
            ];
        }

        // 4. Staff Performance from live MySQL (tasks completed, overdue, follow-ups, calls, conversions)
        $staffRows = $db->table('users u')
            ->select('u.id, u.full_name as label')
            ->join('roles r', 'r.id = u.role_id')
            ->whereIn('r.slug', ['staff', 'telecaller', 'operations'])
            ->where('u.deleted_at', null)
            ->orderBy('u.id', 'ASC')
            ->get()->getResultArray();

        $staffPerf = [];
        foreach ($staffRows as $sr) {
            $uid = (int) $sr['id'];
            $tDone = $db->table('tasks')->where(['assigned_to' => $uid, 'status' => 'Completed'])->countAllResults();
            $tOver = $db->table('tasks')->where('assigned_to', $uid)->whereIn('status', ['Overdue', 'Escalated'])->countAllResults();
            $fUp   = $db->table('followups')->where('user_id', $uid)->countAllResults();
            $calls = $db->table('call_logs')->where('telecaller_id', $uid)->countAllResults();
            $leadConv = $db->table('leads')->where('status', 'Converted')
                ->groupStart()->where('assigned_staff_id', $uid)->orWhere('assigned_telecaller_id', $uid)->groupEnd()
                ->countAllResults();
            $dealWins = $db->table('deals')->where('assigned_staff_id', $uid)
                ->whereIn('stage', ['Deal Successful', 'Successful'])
                ->countAllResults();

            $staffPerf[] = [
                'label'           => $sr['label'],
                'tasks_completed' => $tDone,
                'tasks_overdue'   => $tOver,
                'followups'       => $fUp,
                'calls'           => $calls,
                'conversions'     => max($leadConv, $dealWins),
                'deals_won'       => $dealWins,
            ];
        }

        // Channel partner performance
        $partnerPerf = $db->table('channel_partners cp')
            ->select('cp.company_name as label, COUNT(DISTINCT r.id) as referrals, COUNT(DISTINCT d.id) as deals')
            ->join('referrals r', 'r.channel_partner_id = cp.id', 'left')
            ->join('deals d', 'd.channel_partner_id = cp.id', 'left')
            ->groupBy('cp.id')
            ->get()->getResultArray();

        // 2. Verified Monthly Revenue vs Expenses (last 6 months + spike detection)
        $months    = [];
        $revSeries = [];
        $expSeries = [];
        $unrecSeries = [];
        for ($i = 5; $i >= 0; $i--) {
            $ym       = date('Y-m', strtotime("-{$i} months"));
            $months[] = date('M Y', strtotime("-{$i} months"));

            $rev = (float) ($db->table('payments')
                ->where(['is_refund' => 0, 'reconciliation_status' => 'Reconciled'])
                ->like('payment_date', $ym, 'after')
                ->selectSum('amount')->get()->getRow()->amount ?? 0);
            $unrec = (float) ($db->table('payments')
                ->where(['is_refund' => 0, 'reconciliation_status !=' => 'Reconciled'])
                ->like('payment_date', $ym, 'after')
                ->selectSum('amount')->get()->getRow()->amount ?? 0);
            $exp = (float) ($db->table('expenses')
                ->where('approval_status', 'Approved')
                ->like('expense_date', $ym, 'after')
                ->selectSum('amount')->get()->getRow()->amount ?? 0);

            $revSeries[]   = $rev;
            $unrecSeries[] = $unrec;
            $expSeries[]   = $exp;
        }

        // Detect unusual spike so chart scales accurately without hiding smaller bars
        $nonZeroVals = array_values(array_filter(array_merge($revSeries, $expSeries), fn($v) => $v > 0));
        $hasSpike    = false;
        $spikeMonths = [];
        if (count($nonZeroVals) >= 3) {
            sort($nonZeroVals);
            $median = $nonZeroVals[(int) floor(count($nonZeroVals) / 2)];
            $maxVal = max($nonZeroVals);
            if ($median > 0 && ($maxVal / $median) >= 5.0) {
                $hasSpike = true;
            }
            foreach ($revSeries as $idx => $v) {
                if ($median > 0 && ($v / $median) >= 5.0) {
                    $spikeMonths[$idx] = true;
                }
            }
        }

        // Payment collection overview
        $paymentSummary = $db->table('invoices')
            ->select('status, COUNT(id) as cnt, COALESCE(SUM(total_amount),0) as total, COALESCE(SUM(balance_amount),0) as balance')
            ->groupBy('status')
            ->get()->getResultArray();

        // 3. Upcoming agreement expiries with 60, 45, 30, 15, 7-day reminder tracking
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
        foreach ($expiringAgreements as &$ag) {
            $ag['days_left'] = (int) floor((strtotime($ag['end_date']) - strtotime(date('Y-m-d'))) / 86400);
        }
        unset($ag);

        // 5. Pending, Overdue, Escalated & Pending Review tasks with escalation/review history
        $pendingTasks = $db->table('tasks t')
            ->select('t.*, u.full_name as assignee_name, p.property_code, esc_u.full_name as escalated_to_name')
            ->join('users u', 'u.id = t.assigned_to')
            ->join('properties p', 'p.id = t.property_id', 'left')
            ->join('users esc_u', 'esc_u.id = t.escalated_to', 'left')
            ->groupStart()
                ->whereIn('t.status', ['Pending', 'In Progress', 'Overdue', 'Escalated'])
                ->orWhere('t.review_status', 'Pending Review')
            ->groupEnd()
            ->orderBy("FIELD(t.status, 'Escalated', 'Overdue', 'Pending', 'In Progress', 'Completed')", '', false)
            ->orderBy('t.deadline', 'ASC')
            ->limit(8)
            ->get()->getResultArray();

        $taskIds = array_column($pendingTasks, 'id');
        $taskHistoryMap = [];
        if (! empty($taskIds)) {
            $updates = $db->table('task_updates tu')
                ->select('tu.*, uu.full_name as actor_name')
                ->join('users uu', 'uu.id = tu.user_id', 'left')
                ->whereIn('tu.task_id', $taskIds)
                ->orderBy('tu.id', 'DESC')
                ->get()->getResultArray();
            foreach ($updates as $up) {
                $taskHistoryMap[(int) $up['task_id']][] = $up;
            }
        }
        foreach ($pendingTasks as &$tk) {
            $tk['history']    = $taskHistoryMap[(int) $tk['id']] ?? [];
            $tk['is_overdue'] = ($tk['status'] !== 'Completed' && strtotime($tk['deadline']) < time());
        }
        unset($tk);

        // Live Staff Activity Feed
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
            'funnelMeta'         => ['total' => $totalLeads, 'converted' => $convertedLeads, 'rate' => $overallConvPct],
            'charts'             => [
                'months'      => $months,
                'revSeries'   => $revSeries,
                'expSeries'   => $expSeries,
                'unrecSeries' => $unrecSeries,
                'hasSpike'    => $hasSpike,
                'spikeMonths' => $spikeMonths,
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
